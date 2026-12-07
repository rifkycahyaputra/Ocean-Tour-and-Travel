<?php

namespace App\Services;

use App\Models\ITAccountAuditLog;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ITAccountService
{
    /**
     * @param  array{name: string, email: string, role: string, password: string}  $attributes
     */
    public function create(User $actor, array $attributes): User
    {
        return DB::transaction(function () use ($actor, $attributes): User {
            $target = User::query()->create([
                ...$attributes,
            ]);

            $this->writeAuditLog($actor, $target, 'account.created', null, [
                'name' => $target->name,
                'email' => $target->email,
                'role' => $target->role,
            ]);

            return $target;
        }, attempts: 3);
    }

    /**
     * @param  array{name: string, email: string, role: string, password?: string|null}  $attributes
     */
    public function update(User $actor, User $target, array $attributes): bool
    {
        return DB::transaction(function () use ($actor, $target, $attributes): bool {
            $itAccountIds = $this->lockITAccounts();
            $lockedTarget = User::query()->lockForUpdate()->findOrFail($target->getKey());

            $roleChanged = $lockedTarget->role !== $attributes['role'];
            if ($roleChanged && (int) $actor->getKey() === (int) $lockedTarget->getKey() && $lockedTarget->isIT()) {
                throw ValidationException::withMessages([
                    'role' => __('it.errors.self_role_change'),
                ]);
            }

            if ($lockedTarget->isIT() && $attributes['role'] !== User::ROLE_IT && $itAccountIds->count() <= 1) {
                throw ValidationException::withMessages([
                    'role' => __('it.errors.last_it_role'),
                ]);
            }

            $passwordChanged = isset($attributes['password']) && $attributes['password'] !== '';
            $oldValues = [];
            $newValues = [];

            foreach (['name', 'email', 'role'] as $field) {
                if ($lockedTarget->{$field} !== $attributes[$field]) {
                    $oldValues[$field] = $lockedTarget->{$field};
                    $newValues[$field] = $attributes[$field];
                }
            }

            $accountAttributes = array_intersect_key($attributes, array_flip(['name', 'email', 'role']));
            if ($passwordChanged) {
                $accountAttributes['password'] = $attributes['password'];
                $accountAttributes['remember_token'] = Str::random(60);
            }

            $lockedTarget->forceFill($accountAttributes)->save();

            if ($passwordChanged) {
                $this->deleteDatabaseSessions($lockedTarget);
            }

            if ($oldValues !== []) {
                $this->writeAuditLog($actor, $lockedTarget, 'account.updated', $oldValues, $newValues);

                if ($roleChanged) {
                    $this->writeAuditLog(
                        $actor,
                        $lockedTarget,
                        'role.changed',
                        ['role' => $oldValues['role']],
                        ['role' => $newValues['role']],
                    );
                }
            }

            if ($passwordChanged) {
                $this->writeAuditLog($actor, $lockedTarget, 'account.password_changed', null, null);
            }

            return $passwordChanged;
        }, attempts: 3);
    }

    public function delete(User $actor, User $target): void
    {
        DB::transaction(function () use ($actor, $target): void {
            $itAccountIds = $this->lockITAccounts();
            $lockedTarget = User::query()->lockForUpdate()->findOrFail($target->getKey());

            if ((int) $actor->getKey() === (int) $lockedTarget->getKey()) {
                throw ValidationException::withMessages([
                    'delete' => __('it.errors.self_delete'),
                ]);
            }

            if ($lockedTarget->isIT() && $itAccountIds->count() <= 1) {
                throw ValidationException::withMessages([
                    'delete' => __('it.errors.last_it_delete'),
                ]);
            }

            $this->writeAuditLog($actor, $lockedTarget, 'account.deleted', [
                'name' => $lockedTarget->name,
                'email' => $lockedTarget->email,
                'role' => $lockedTarget->role,
            ], null);

            $this->deleteDatabaseSessions($lockedTarget);

            $lockedTarget->deleteOrFail();
        }, attempts: 3);
    }

    private function deleteDatabaseSessions(User $user): void
    {
        $table = config('session.table', 'sessions');

        if (config('session.driver') === 'database' && Schema::hasTable($table)) {
            DB::table($table)->where('user_id', $user->getKey())->delete();
        }
    }

    private function lockITAccounts(): Collection
    {
        return User::query()
            ->where('role', User::ROLE_IT)
            ->orderBy('id')
            ->lockForUpdate()
            ->get(['id']);
    }

    /**
     * @param  array<string, string>|null  $oldValues
     * @param  array<string, string>|null  $newValues
     */
    private function writeAuditLog(User $actor, User $target, string $action, ?array $oldValues, ?array $newValues): void
    {
        ITAccountAuditLog::query()->create([
            'actor_user_id' => $actor->getKey(),
            'actor_name' => $actor->name,
            'actor_email' => $actor->email,
            'target_user_id' => $target->getKey(),
            'target_name' => $target->name,
            'target_email' => $target->email,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
        ]);
    }
}
