@extends('main')

@section('content')
<main class="min-h-[70vh] bg-[#f5f7fa] px-4 py-16 sm:px-6">
    <section class="mx-auto max-w-xl bg-white p-6 shadow-sm sm:p-10">
        <h1 class="font-jakarta text-2xl font-bold text-[#1a2a3a]">{{ __('auth.forgot_password_title') }}</h1>
        <p class="mt-3 text-sm leading-6 text-[#4a5a6a]">{{ __('auth.forgot_password_subtitle') }}</p>

        @if (session('status'))
            <p role="status" class="mt-5 rounded border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-5">
            @csrf
            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-[#1a2a3a]">{{ __('auth.email') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                    class="w-full border border-[#1a2a3a]/15 px-4 py-3 text-sm text-[#1a2a3a] focus:border-[#c9a84c] focus:outline-none">
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="w-full bg-[#1a2a3a] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#c9a84c]">
                {{ __('auth.send_reset_link') }}
            </button>
        </form>

        <a href="{{ route('login') }}" class="mt-6 inline-block text-sm font-medium text-[#8a6b20] hover:underline">{{ __('auth.back_to_login') }}</a>
    </section>
</main>
@endsection
