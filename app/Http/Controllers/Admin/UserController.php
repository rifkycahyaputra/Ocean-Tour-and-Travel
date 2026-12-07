<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $search = is_string($search) ? trim($search) : '';

        $users = User::query()
            ->select(['id', 'name', 'email', 'role', 'created_at'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'totalUsers' => User::query()->count(),
            'totalAdmins' => User::query()->where('role', User::ROLE_ADMIN)->count(),
            'currentAdminId' => (int) $request->user()->getKey(),
        ]);
    }

    public function show(User $user): View
    {
        return view('admin.users.show', [
            'user' => $user,
            'totalAdmins' => User::query()->where('role', User::ROLE_ADMIN)->count(),
            'currentAdminId' => (int) auth()->id(),
        ]);
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
            'totalAdmins' => User::query()->where('role', User::ROLE_ADMIN)->count(),
            'currentAdminId' => (int) auth()->id(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
            'role' => ['required', Rule::in([User::ROLE_USER, User::ROLE_ADMIN])],
        ]);

        DB::transaction(function () use ($request, $user, $validated): void {
            $adminIds = User::query()
                ->where('role', User::ROLE_ADMIN)
                ->orderBy('id')
                ->lockForUpdate()
                ->pluck('id');
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());
            $isDemotingAdmin = $lockedUser->isAdmin() && $validated['role'] === User::ROLE_USER;

            if ($isDemotingAdmin && (int) $request->user()->getKey() === (int) $lockedUser->getKey()) {
                throw ValidationException::withMessages([
                    'role' => 'Anda tidak dapat menghapus hak admin dari akun sendiri.',
                ]);
            }

            if ($isDemotingAdmin && $adminIds->count() <= 1) {
                throw ValidationException::withMessages([
                    'role' => 'Admin terakhir tidak dapat kehilangan hak admin.',
                ]);
            }

            $attributes = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
            ];

            $lockedUser->forceFill($attributes)->save();
        }, attempts: 3);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('status', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        DB::transaction(function () use ($request, $user): void {
            $adminIds = User::query()
                ->where('role', User::ROLE_ADMIN)
                ->orderBy('id')
                ->lockForUpdate()
                ->pluck('id');
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());

            if ((int) $request->user()->getKey() === (int) $lockedUser->getKey()) {
                throw ValidationException::withMessages([
                    'delete' => 'Anda tidak dapat menghapus akun sendiri melalui User Management.',
                ]);
            }

            if ($lockedUser->isAdmin() && $adminIds->count() <= 1) {
                throw ValidationException::withMessages([
                    'delete' => 'Admin terakhir tidak dapat dihapus.',
                ]);
            }

            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $lockedUser->getKey())
                    ->delete();
            }

            $lockedUser->deleteOrFail();
        }, attempts: 3);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil dihapus.');
    }
}
