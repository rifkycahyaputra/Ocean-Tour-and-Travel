<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\RoleLandingPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConfirmablePasswordController extends Controller
{
    /**
     * Tampilkan halaman konfirmasi kata sandi.
     */
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    /**
     * Konfirmasi kata sandi pengguna yang sedang login.
     */
    public function store(Request $request, RoleLandingPage $roleLandingPage): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $validated['password'],
        ])) {
            throw ValidationException::withMessages([
                'password' => trans('auth.password_confirmation_failed'),
            ]);
        }

        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->to($roleLandingPage->for($request->user(), $request));
    }
}
