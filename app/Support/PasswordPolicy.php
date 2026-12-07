<?php

namespace App\Support;

use App\Models\User;
use InvalidArgumentException;

class PasswordPolicy
{
    public static function minimumLengthForRole(string $role): int
    {
        return match ($role) {
            User::ROLE_USER, User::ROLE_ADMIN => 8,
            User::ROLE_IT => 12,
            default => throw new InvalidArgumentException('Password policy requested for an unsupported role.'),
        };
    }

    /**
     * @return list<string>
     */
    public static function rulesForRole(string $role, bool $optional = false, bool $confirmed = true): array
    {
        $rules = [
            $optional ? 'nullable' : 'required',
            'string',
            'min:'.self::minimumLengthForRole($role),
        ];

        if ($confirmed) {
            $rules[] = 'confirmed';
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public static function messagesForRole(string $role): array
    {
        return [
            'password.required' => trans('auth.validation.password_required'),
            'password.min' => trans('auth.validation.password_min', [
                'min' => self::minimumLengthForRole($role),
            ]),
            'password.confirmed' => trans('auth.validation.password_confirmed'),
        ];
    }
}
