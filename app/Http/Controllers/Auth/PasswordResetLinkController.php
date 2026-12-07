<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use Throwable;

class PasswordResetLinkController extends Controller
{
    /**
     * Tampilkan halaman permintaan link reset kata sandi.
     */
    public function create(): View
    {
        return view('auth.forgot-password', [
            'status' => session('status'),
        ]);
    }

    /**
     * Proses permintaan link reset kata sandi.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        try {
            Password::sendResetLink(
                ['email' => $validated['email']],
                function (User $user, string $token): string {
                    try {
                        $user->sendPasswordResetNotification($token);
                    } catch (Throwable $exception) {
                        Password::getRepository()->delete($user);

                        throw $exception;
                    }

                    return Password::RESET_LINK_SENT;
                },
            );
        } catch (Throwable $exception) {
            Log::warning('Password reset notification delivery failed.', [
                'exception_class' => $exception::class,
            ]);
        }

        return back()->with('status', trans('auth.password_reset_if_exists'));
    }
}
