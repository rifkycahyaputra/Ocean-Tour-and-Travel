<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Baris Bahasa Otentikasi (Authentication Language Lines)
    |--------------------------------------------------------------------------
    |
    | Baris-baris berikut digunakan selama proses autentikasi untuk
    | berbagai pesan yang perlu kita tampilkan kepada pengguna.
    |
    */

    // === Pesan sistem bawaan Laravel ===
    'failed' => 'Email atau kata sandi yang Anda masukkan salah.',
    'password' => 'Kata sandi yang dimasukkan salah.',
    'throttle' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam :seconds detik.',

    // === Halaman Login ===
    'welcome_back' => 'Selamat Datang Kembali',
    'sign_in_subtitle' => 'Masuk untuk melanjutkan',
    'sign_in' => 'Masuk',
    'sign_in_button' => 'Masuk Sekarang',
    'email' => 'Alamat Email',
    'password_label' => 'Kata Sandi',
    'remember_me' => 'Ingat saya',
    'forgot_password' => 'Lupa kata sandi?',
    'no_account' => 'Belum punya akun?',
    'create_account' => 'Daftar sekarang',
    'or' => 'atau',
    'secure_note' => 'Koneksi Anda ke halaman ini aman dan terenkripsi.',

    // === Halaman Register ===
    'register_title' => 'Buat Akun Baru',
    'register_subtitle' => 'Bergabunglah bersama kami hari ini',
    'name' => 'Nama Lengkap',
    'confirm_password' => 'Konfirmasi Kata Sandi',
    'already_have_account' => 'Sudah punya akun?',
    'sign_in_instead' => 'Masuk di sini',
    'agree_terms' => 'Saya menyetujui :terms dan :privacy',
    'terms_of_service' => 'Syarat Layanan',
    'privacy_policy' => 'Kebijakan Privasi',
    'register_button' => 'Daftar',

    // === Halaman Lupa Kata Sandi ===
    'forgot_password_title' => 'Lupa Kata Sandi Anda?',
    'forgot_password_subtitle' => 'Masukkan email Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi',
    'send_reset_link' => 'Kirim Tautan Reset',
    'back_to_login' => 'Kembali ke halaman masuk',
    'back_to_home' => 'Kembali ke beranda',

    // === Halaman Reset Kata Sandi ===
    'reset_password_title' => 'Atur Ulang Kata Sandi',
    'reset_password_subtitle' => 'Masukkan kata sandi baru Anda di bawah ini',
    'new_password' => 'Kata Sandi Baru',
    'reset_password_button' => 'Atur Ulang Kata Sandi',
    'reset' => 'Kata sandi Anda telah direset!',
    'sent' => 'Kami telah mengirimkan tautan reset kata sandi ke email Anda!',
    'throttled' => 'Mohon tunggu sebelum mencoba lagi.',
    'user' => 'Kami tidak dapat menemukan pengguna dengan alamat email tersebut.',
    'token' => 'Token reset kata sandi ini tidak valid atau telah kedaluwarsa.',

    // === Konfirmasi Kata Sandi (untuk aksi sensitif) ===
    'confirm_password_title' => 'Konfirmasi Kata Sandi',
    'confirm_password_subtitle' => 'Ini adalah area aman aplikasi. Mohon konfirmasi kata sandi Anda sebelum melanjutkan.',
    'confirm_button' => 'Konfirmasi',
    'password_confirmation_failed' => 'Kata sandi yang dimasukkan salah.',
    'password_reset_if_exists' => 'Jika akun dengan alamat email tersebut tersedia, kami akan mengirimkan instruksi reset kata sandi.',
    'password_reset_mail_subject' => 'Atur ulang kata sandi Ocean Tour',
    'password_reset_mail_greeting' => 'Halo :name,',
    'password_reset_mail_line' => 'Kami menerima permintaan untuk mengatur ulang kata sandi akun Ocean Tour Anda.',
    'password_reset_mail_expiry' => 'Tautan ini berlaku selama :minutes menit.',
    'password_reset_mail_ignore' => 'Jika Anda tidak meminta reset kata sandi, Anda dapat mengabaikan email ini.',

    // === Two-Factor Authentication (opsional, jika digunakan) ===
    '2fa_title' => 'Autentikasi Dua Faktor',
    '2fa_subtitle' => 'Masukkan kode dari aplikasi autentikator Anda',
    '2fa_code' => 'Kode Autentikasi',
    '2fa_recovery_code' => 'Kode Pemulihan',
    '2fa_use_recovery' => 'Gunakan kode pemulihan',
    '2fa_use_code' => 'Gunakan kode autentikasi',
    '2fa_verify_button' => 'Verifikasi',

    // === Logout ===
    'logout' => 'Keluar',
    'logout_confirm' => 'Apakah Anda yakin ingin keluar?',

    // === Validasi tambahan (pesan kustom) ===
    'validation' => [
        'email_required' => 'Alamat email wajib diisi.',
        'email_invalid' => 'Format alamat email tidak valid.',
        'password_required' => 'Kata sandi wajib diisi.',
        'password_min' => 'Kata sandi minimal harus terdiri dari :min karakter.',
        'password_confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        'name_required' => 'Nama wajib diisi.',
        'terms_required' => 'Anda harus menyetujui syarat dan ketentuan.',
    ],

];
