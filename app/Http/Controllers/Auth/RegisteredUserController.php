<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\PasswordPolicy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan halaman registrasi.
     */
    public function create(): View
    {
        return view('layout.register');
    }

    /**
     * Proses permintaan registrasi yang masuk.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => PasswordPolicy::rulesForRole(User::ROLE_USER),
            'terms' => ['accepted'],
        ], [
            'name.required' => trans('auth.validation.name_required'),
            'email.required' => trans('auth.validation.email_required'),
            'email.email' => trans('auth.validation.email_invalid'),
            ...PasswordPolicy::messagesForRole(User::ROLE_USER),
            'terms.accepted' => trans('auth.validation.terms_required'),
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => User::ROLE_USER, // registrasi publik selalu jadi 'user', admin dibuat manual/seeder
        ]);

        Auth::login($user);

        $locale = $request->session()->get('locale');
        $locale = is_string($locale) && in_array($locale, ['id', 'en'], true) ? $locale : 'id';

        return redirect(route('home', ['locale' => $locale], absolute: false));
    }
}
