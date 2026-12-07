<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\PasswordPolicy;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Tampilkan halaman reset kata sandi.
     */
    public function create(Request $request): View
    {
        return view('auth.reset-password', [
            'email' => $request->email,
            'token' => $request->route('token'),
        ]);
    }

    /**
     * Proses permintaan reset kata sandi yang masuk.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'confirmed'],
        ], [
            'password.required' => trans('auth.validation.password_required'),
            'password.confirmed' => trans('auth.validation.password_confirmed'),
        ]);

        // Kita akan mencoba mereset kata sandi pengguna. Jika berhasil kita
        // akan memperbarui kata sandi dan sesi pengguna sebelum token dikonsumsi broker.
        $userWhosePasswordWasReset = null;
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user) use ($request, &$userWhosePasswordWasReset): void {
                $validatedPassword = Validator::make(
                    $request->only('password', 'password_confirmation'),
                    ['password' => PasswordPolicy::rulesForRole($user->role)],
                    PasswordPolicy::messagesForRole($user->role),
                )->validate();

                DB::transaction(function () use ($user, $validatedPassword): void {
                    $user->forceFill([
                        'password' => Hash::make($validatedPassword['password']),
                        'remember_token' => Str::random(60),
                    ])->save();

                    if (config('session.driver') === 'database') {
                        DB::table(config('session.table', 'sessions'))
                            ->where('user_id', $user->getKey())
                            ->delete();
                    }
                });

                $userWhosePasswordWasReset = $user;
            }
        );

        // Jika reset kata sandi berhasil, kita akan redirect pengguna kembali
        // ke halaman login dengan pesan sukses. Jika gagal, kita akan
        // mengembalikan error tersebut agar pengguna bisa mencoba lagi.
        if ($status === Password::PASSWORD_RESET) {
            event(new PasswordReset($userWhosePasswordWasReset));

            return redirect()->route('login')->with('status', trans($status));
        }

        throw ValidationException::withMessages([
            'email' => [trans($status)],
        ]);
    }
}
