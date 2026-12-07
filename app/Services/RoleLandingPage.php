<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;

class RoleLandingPage
{
    public function for(User $user, Request $request): string
    {
        if ($user->isIT()) {
            return route('it.dashboard', absolute: false);
        }

        if ($user->isAdmin()) {
            return route('admin.dashboard', absolute: false);
        }

        $locale = $request->session()->get('locale');
        $locale = is_string($locale) && in_array($locale, ['id', 'en'], true) ? $locale : 'id';

        return route('home', ['locale' => $locale], absolute: false);
    }
}
