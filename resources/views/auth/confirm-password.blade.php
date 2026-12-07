@extends('main')

@section('content')
<main class="min-h-[70vh] bg-[#f5f7fa] px-4 py-16 sm:px-6">
    <section class="mx-auto max-w-xl bg-white p-6 shadow-sm sm:p-10">
        <h1 class="font-jakarta text-2xl font-bold text-[#1a2a3a]">{{ __('auth.confirm_password_title') }}</h1>
        <p class="mt-3 text-sm leading-6 text-[#4a5a6a]">{{ __('auth.confirm_password_subtitle') }}</p>

        <form method="POST" action="{{ route('password.confirm') }}" class="mt-7 space-y-5">
            @csrf
            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-[#1a2a3a]">{{ __('auth.password_label') }}</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" autofocus
                    class="w-full border border-[#1a2a3a]/15 px-4 py-3 text-sm text-[#1a2a3a] focus:border-[#c9a84c] focus:outline-none">
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="w-full bg-[#1a2a3a] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#c9a84c]">
                {{ __('auth.confirm_button') }}
            </button>
        </form>
    </section>
</main>
@endsection
