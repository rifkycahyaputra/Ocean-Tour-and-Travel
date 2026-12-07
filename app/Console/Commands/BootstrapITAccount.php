<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\PasswordPolicy;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

#[Signature('it:bootstrap')]
#[Description('Create the first IT account from IT_EMAIL and IT_PASSWORD configuration.')]
class BootstrapITAccount extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = config('services.it_account.email');
        $password = config('services.it_account.password');

        $validator = Validator::make([
            'email' => $email,
            'password' => $password,
        ], [
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'password' => PasswordPolicy::rulesForRole(User::ROLE_IT, confirmed: false),
        ]);

        if ($validator->fails()) {
            $this->error('Set a valid IT_EMAIL and an IT_PASSWORD with at least 12 characters before bootstrapping.');

            return self::FAILURE;
        }

        $email = strtolower($email);

        $result = DB::transaction(function () use ($email, $password): string {
            $existingIT = User::query()->where('role', User::ROLE_IT)->lockForUpdate()->first();

            if ($existingIT !== null) {
                return 'exists';
            }

            if (User::query()->where('email', $email)->exists()) {
                return 'email_taken';
            }

            User::query()->create([
                'name' => 'IT Administrator',
                'email' => strtolower($email),
                'password' => $password,
                'role' => User::ROLE_IT,
            ]);

            return 'created';
        }, attempts: 3);

        if ($result === 'email_taken') {
            $this->error('IT_EMAIL already belongs to an account. No account was changed.');

            return self::FAILURE;
        }

        if ($result === 'exists') {
            $this->info('An IT account already exists. No account was changed.');

            return self::SUCCESS;
        }

        $this->info('Initial IT account created. Sign in with the configured credentials.');

        return self::SUCCESS;
    }
}
