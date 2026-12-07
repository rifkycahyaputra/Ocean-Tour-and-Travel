@extends('main')

@section('content')
<div class="min-h-screen relative flex items-center justify-center overflow-hidden font-sans" x-data="{ showPass: false, showConfirm: false }">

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
            <a href="/" class="inline-block">
                <img src="{{ asset('img/LogoOcean1.png') }}" alt="Logo" class="h-12 w-auto mx-auto mb-5">
            </a>
            <h1 class="text-[1.6rem] font-semibold text-white tracking-tight">{{ __('auth.register_title') }}</h1>
            <p class="text-[0.82rem] text-[#c9a84c]/70 uppercase tracking-[0.2em] mt-2">{{ __('auth.register_subtitle') }}</p>
        </div>

        <div class="bg-white/[0.04] backdrop-blur-xl border border-[#c9a84c]/20 rounded-2xl shadow-2xl px-7 py-8 sm:px-9 sm:py-9">

            <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-5">
                @csrf

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-[0.72rem] font-semibold tracking-widest uppercase text-[#c9a84c]/80 mb-2">
                        {{ __('auth.name') }}
                    </label>
                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#c9a84c]/50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                            placeholder="Nama lengkap"
                            class="w-full pl-10 pr-4 py-3 bg-white/[0.06] border border-[#c9a84c]/25 rounded-lg text-[0.9rem] text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/50 focus:border-[#c9a84c]/60 transition-all">
                    </div>
                    @error('name')
                        <p class="mt-1.5 text-[0.75rem] text-red-400">{{ $message }}</p>
                    @enderror
                </div>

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
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                            placeholder="you@example.com"
                            class="w-full pl-10 pr-4 py-3 bg-white/[0.06] border border-[#c9a84c]/25 rounded-lg text-[0.9rem] text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/50 focus:border-[#c9a84c]/60 transition-all">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-[0.75rem] text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-[0.72rem] font-semibold tracking-widest uppercase text-[#c9a84c]/80 mb-2">
                        {{ __('auth.password_label') }}
                    </label>
                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#c9a84c]/50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="4" y="10" width="16" height="10" rx="1.5" />
                            <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                        </svg>
                        <input :type="showPass ? 'text' : 'password'" id="password" name="password" required autocomplete="new-password"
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

                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation" class="block text-[0.72rem] font-semibold tracking-widest uppercase text-[#c9a84c]/80 mb-2">
                        {{ __('auth.confirm_password') }}
                    </label>
                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#c9a84c]/50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="4" y="10" width="16" height="10" rx="1.5" />
                            <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                        </svg>
                        <input :type="showConfirm ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                            placeholder="••••••••"
                            class="w-full pl-10 pr-11 py-3 bg-white/[0.06] border border-[#c9a84c]/25 rounded-lg text-[0.9rem] text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/50 focus:border-[#c9a84c]/60 transition-all">
                        <button type="button" @click="showConfirm = !showConfirm"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[#c9a84c]/50 hover:text-[#c9a84c] transition-colors">
                            <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg x-show="showConfirm" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a21.62 21.62 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 5c7 0 11 7 11 7a21.6 21.6 0 0 1-2.68 3.69" />
                                <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                                <line x1="1" y1="1" x2="23" y2="23" />
                            </svg>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <p class="mt-1.5 text-[0.75rem] text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Terms & Privacy --}}
                <div>
                    <label class="flex items-start gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" name="terms" required
                            class="mt-0.5 w-4 h-4 rounded border-[#c9a84c]/40 bg-white/10 text-[#c9a84c] focus:ring-[#c9a84c]/40 focus:ring-offset-0">
                        <span class="text-[0.8rem] text-white/70 leading-snug">
                            {{ __('auth.agree_terms', ['terms' => '', 'privacy' => '']) }}
                            <a href="#" class="text-[#c9a84c] hover:underline">{{ __('auth.terms_of_service') }}</a>
                            &amp;
                            <a href="#" class="text-[#c9a84c] hover:underline">{{ __('auth.privacy_policy') }}</a>
                        </span>
                    </label>
                    @error('terms')
                        <p class="mt-1.5 text-[0.75rem] text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit"
                    class="mt-2 w-full py-3 rounded-lg bg-gradient-to-r from-[#d4b460] via-[#c9a84c] to-[#b8933a] text-[#12202f] text-[0.78rem] font-bold tracking-widest uppercase shadow-lg shadow-[#c9a84c]/20 hover:shadow-[#c9a84c]/35 hover:brightness-105 active:scale-[.98] transition-all duration-200">
                    {{ __('auth.register_button') }}
                </button>
            </form>

            {{-- Divider --}}
            <div class="flex items-center gap-3 my-6">
                <span class="h-px flex-1 bg-[#c9a84c]/15"></span>
                <span class="text-[0.68rem] uppercase tracking-widest text-white/30">{{ __('auth.or') }}</span>
                <span class="h-px flex-1 bg-[#c9a84c]/15"></span>
            </div>

            <p class="text-center text-[0.82rem] text-white/60">
                {{ __('auth.already_have_account') }}
                <a href="{{ route('login') }}" class="text-[#c9a84c] font-semibold hover:underline">
                    {{ __('auth.sign_in_instead') }}
                </a>
            </p>
        </div>

        <p class="text-center text-[0.72rem] text-white/25 tracking-wide mt-6">
            {{ __('auth.secure_note') }}
        </p>
    </div>
</div>
@endsection