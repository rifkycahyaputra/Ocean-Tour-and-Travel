@extends('main')

@section('content')
<div class="min-h-screen relative flex items-center justify-center overflow-hidden font-sans" x-data="{ showPass: false }">

    {{-- ═══════════════════════════════════════════
         BACKGROUND — deep ocean gradient + glow
    ════════════════════════════════════════════ --}}
    <div class="absolute inset-0 bg-gradient-to-br from-[#0c1927] via-[#13233a] to-[#1a2a3a]"></div>

    {{-- Ambient gold glows --}}
    <div class="absolute -top-32 -left-32 w-[420px] h-[420px] rounded-full bg-[#c9a84c]/10 blur-[110px]"></div>
    <div class="absolute -bottom-40 -right-24 w-[480px] h-[480px] rounded-full bg-[#c9a84c]/10 blur-[130px]"></div>

    {{-- Subtle horizon line, evokes the sea meeting sky --}}
    <div class="absolute inset-x-0 top-[58%] h-px bg-gradient-to-r from-transparent via-[#c9a84c]/25 to-transparent"></div>

    {{-- Drifting wave texture (decorative, non-interactive) --}}
    <svg class="absolute bottom-0 inset-x-0 w-full opacity-[0.06]" viewBox="0 0 1440 220" preserveAspectRatio="none" aria-hidden="true">
        <path fill="#c9a84c" d="M0,96 C240,160 480,32 720,64 C960,96 1200,192 1440,128 L1440,220 L0,220 Z"></path>
    </svg>

    {{-- ═══════════════════════════════════════════
         CARD
    ════════════════════════════════════════════ --}}
    <div class="relative z-10 w-full max-w-[400px] mx-4 my-16">

        {{-- Top hairline accent --}}
        <div class="h-[3px] w-full bg-gradient-to-r from-transparent via-[#c9a84c] to-transparent rounded-full mb-8"></div>

        <div class="text-center mb-8">
            <h1 class="text-[1.6rem] font-semibold text-white tracking-tight">{{ __('auth.welcome_back') }}</h1>
            <p class="text-[0.82rem] text-[#c9a84c]/70 uppercase tracking-[0.2em] mt-2">{{ __('auth.sign_in_subtitle') }}</p>
        </div>

        <div class="bg-white/[0.04] backdrop-blur-xl border border-[#c9a84c]/20 rounded-2xl shadow-2xl px-7 py-8 sm:px-9 sm:py-9">

            {{-- Session status --}}
            @if (session('status'))
            <div class="mb-5 text-[0.8rem] text-emerald-300 bg-emerald-400/10 border border-emerald-400/25 rounded-lg px-4 py-2.5">
                {{ session('status') }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-[0.72rem] font-semibold tracking-widest uppercase text-[#c9a84c]/80 mb-2">
                        {{ __('auth.email') }}
                    </label>
                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#c9a84c]/50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M4 4h16v16H4z" stroke="none" />
                            <path d="M22 6l-10 7L2 6" />
                            <path d="M2 6h20v12H2z" />
                        </svg>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                            placeholder="you@example.com"
                            class="w-full pl-10 pr-4 py-3 bg-white/[0.06] border border-[#c9a84c]/25 rounded-lg text-[0.9rem] text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/50 focus:border-[#c9a84c]/60 transition-all">
                    </div>
                    @error('email')
                    <p class="mt-1.5 text-[0.75rem] text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-[0.72rem] font-semibold tracking-widest uppercase text-[#c9a84c]/80">
                            {{ __('auth.password_label') }}
                        </label>
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-[0.72rem] text-[#c9a84c]/70 hover:text-[#c9a84c] transition-colors">
                            {{ __('auth.forgot_password') }}
                        </a>
                        @endif
                    </div>
                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#c9a84c]/50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="4" y="10" width="16" height="10" rx="1.5" />
                            <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                        </svg>
                        <input :type="showPass ? 'text' : 'password'" id="password" name="password" required autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full pl-10 pr-11 py-3 bg-white/[0.06] border border-[#c9a84c]/25 rounded-lg text-[0.9rem] text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/50 focus:border-[#c9a84c]/60 transition-all">
                        <button type="button" @click="showPass = !showPass"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[#c9a84c]/50 hover:text-[#c9a84c] transition-colors">
                            <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg x-show="showPass" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a21.62 21.62 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 5c7 0 11 7 11 7a21.6 21.6 0 0 1-2.68 3.69" />
                                <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                                <line x1="1" y1="1" x2="23" y2="23" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                    <p class="mt-1.5 text-[0.75rem] text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember me --}}
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-[#c9a84c]/40 bg-white/10 text-[#c9a84c] focus:ring-[#c9a84c]/40 focus:ring-offset-0">
                    <span class="text-[0.8rem] text-white/70">{{ __('auth.remember_me') }}</span>
                </label>

                {{-- Submit --}}
                <button type="submit"
                    class="mt-2 w-full py-3 rounded-lg bg-gradient-to-r from-[#d4b460] via-[#c9a84c] to-[#b8933a] text-[#12202f] text-[0.78rem] font-bold tracking-widest uppercase shadow-lg shadow-[#c9a84c]/20 hover:shadow-[#c9a84c]/35 hover:brightness-105 active:scale-[.98] transition-all duration-200">
                    {{ __('auth.sign_in') }}
                </button>
            </form>

            {{-- Divider --}}
            <div class="flex items-center gap-3 my-6">
                <span class="h-px flex-1 bg-[#c9a84c]/15"></span>
                <span class="text-[0.68rem] uppercase tracking-widest text-white/30">{{ __('auth.or') }}</span>
                <span class="h-px flex-1 bg-[#c9a84c]/15"></span>
            </div>

            <p class="text-center text-[0.82rem] text-white/60">
                {{ __('auth.no_account') }}
                <a href="{{ route('register') }}" class="text-[#c9a84c] font-semibold hover:underline">
                    {{ __('auth.create_account') }}
                </a>
            </p>
        </div>

        <p class="text-center text-[0.72rem] text-white/25 tracking-wide mt-6">
            {{ __('auth.secure_note') }}
        </p>
    </div>
</div>
@endsection