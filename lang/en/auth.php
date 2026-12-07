<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for
    | various messages that we need to display to the user.
    |
    */

    // === Laravel default system messages ===
    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',

    // === Login Page ===
    'welcome_back' => 'Welcome Back',
    'sign_in_subtitle' => 'Sign in to continue',
    'sign_in' => 'Sign In',
    'sign_in_button' => 'Sign In Now',
    'email' => 'Email Address',
    'password_label' => 'Password',
    'remember_me' => 'Remember me',
    'forgot_password' => 'Forgot password?',
    'no_account' => "Don't have an account?",
    'create_account' => 'Sign up now',
    'or' => 'or',
    'secure_note' => 'Your connection to this page is secure and encrypted.',

    // === Register Page ===
    'register_title' => 'Create a New Account',
    'register_subtitle' => 'Join us today',
    'name' => 'Full Name',
    'confirm_password' => 'Confirm Password',
    'already_have_account' => 'Already have an account?',
    'sign_in_instead' => 'Sign in here',
    'agree_terms' => 'I agree to the :terms and :privacy',
    'terms_of_service' => 'Terms of Service',
    'privacy_policy' => 'Privacy Policy',
    'register_button' => 'Register',

    // === Forgot Password Page ===
    'forgot_password_title' => 'Forgot Your Password?',
    'forgot_password_subtitle' => "Enter your email and we'll send you a link to reset your password",
    'send_reset_link' => 'Send Reset Link',
    'back_to_login' => 'Back to login',
    'back_to_home' => 'Back to home',

    // === Reset Password Page ===
    'reset_password_title' => 'Reset Password',
    'reset_password_subtitle' => 'Enter your new password below',
    'new_password' => 'New Password',
    'reset_password_button' => 'Reset Password',
    'reset' => 'Your password has been reset!',
    'sent' => 'We have emailed your password reset link!',
    'throttled' => 'Please wait before retrying.',
    'user' => "We can't find a user with that email address.",
    'token' => 'This password reset token is invalid or has expired.',

    // === Password Confirmation (for sensitive actions) ===
    'confirm_password_title' => 'Confirm Password',
    'confirm_password_subtitle' => 'This is a secure area of the application. Please confirm your password before continuing.',
    'confirm_button' => 'Confirm',
    'password_confirmation_failed' => 'The provided password is incorrect.',
    'password_reset_if_exists' => 'If an account exists for that email address, we will send password reset instructions.',
    'password_reset_mail_subject' => 'Reset your Ocean Tour password',
    'password_reset_mail_greeting' => 'Hello :name,',
    'password_reset_mail_line' => 'We received a request to reset your Ocean Tour account password.',
    'password_reset_mail_expiry' => 'This link expires in :minutes minutes.',
    'password_reset_mail_ignore' => 'If you did not request a password reset, you can ignore this email.',

    // === Two-Factor Authentication (optional) ===
    '2fa_title' => 'Two-Factor Authentication',
    '2fa_subtitle' => 'Enter the code from your authenticator app',
    '2fa_code' => 'Authentication Code',
    '2fa_recovery_code' => 'Recovery Code',
    '2fa_use_recovery' => 'Use a recovery code',
    '2fa_use_code' => 'Use an authentication code',
    '2fa_verify_button' => 'Verify',

    // === Logout ===
    'logout' => 'Log Out',
    'logout_confirm' => 'Are you sure you want to log out?',

    // === Additional validation (custom messages) ===
    'validation' => [
        'email_required' => 'The email address is required.',
        'email_invalid' => 'Please enter a valid email address.',
        'password_required' => 'The password is required.',
        'password_min' => 'The password must be at least :min characters.',
        'password_confirmed' => 'The password confirmation does not match.',
        'name_required' => 'The name is required.',
        'terms_required' => 'You must agree to the terms and conditions.',
    ],

];
