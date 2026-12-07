<nav
    x-data="{ scrolled: false, dropOpen: false, currentLocale: '{{ app()->getLocale() }}' }"
    x-init="
        window.addEventListener('scroll', () => scrolled = window.scrollY > 60);
        currentLocale = '{{ app()->getLocale() }}';
    "
    :class="scrolled
        ? 'bg-white shadow-md border-b border-[#c9a84c]/20 py-4'
        : 'bg-transparent border-b border-[#c9a84c]/10 py-4'"
    class="hidden lg:block fixed top-0 inset-x-0 z-50 font-sans transition-all duration-500">

    <div :class="scrolled ? 'opacity-100' : 'opacity-0'"
        class="absolute top-0 inset-x-0 h-[3px] bg-gradient-to-r from-transparent via-[#c9a84c] to-transparent transition-opacity duration-500"></div>

    <div class="mx-auto px-8 lg:px-12">
        <div class="grid grid-cols-[1fr_auto_1fr] items-center justify-center gap-6">

            {{-- LEFT LINKS (desktop only) --}}
            <nav class="hidden lg:flex items-center gap-8">
                @foreach([
                    ['href'=>route('tours.index'),'label'=>__('nav.tours')],
                    ['href'=>route('about'),'label'=>__('nav.about')],
                    ['href'=>route('transportation'),'label'=>__('nav.transportation')]
                ] as $link)
                <a href="{{ $link['href'] }}"
                    :class="scrolled ? 'text-gray-700 hover:text-[#c9a84c]' : 'text-gray-800 hover:text-[#c9a84c]'"
                    class="relative group text-[0.78rem] font-semibold tracking-widest uppercase transition-colors pb-1">
                    {{ $link['label'] }}
                    <span class="absolute -bottom-0.5 left-0 h-[2px] w-0 group-hover:w-full bg-[#c9a84c] rounded-full transition-all duration-300"></span>
                </a>
                @endforeach
            </nav>

            <a href="{{ route('home') }}">
                <img class="h-auto w-32 lg:w-40"
                    :src="scrolled ? '{{ asset('img/LogoOcean2.png') }}' : '{{ asset('img/LogoOcean1.png') }}'"
                    class="transition-all duration-300" alt="Logo">
            </a>

            {{-- RIGHT ACTIONS (desktop only) --}}
            <div class="hidden lg:flex items-center justify-end gap-3.5">

                <div
                    class="lt-pill{{ app()->getLocale() === 'id' ? ' is-id' : '' }}"
                    :class="scrolled ? '' : 'lt-pill--dark'"
                    role="group"
                    aria-label="{{ __('nav.language') }}">
                    <span class="lt-knob"></span>
                    <a href="{{ route('lang.switch', 'en') }}"
                        aria-label="{{ __('nav.switch_to_english') }}"
                        @if(app()->getLocale() === 'en') aria-current="page" @endif
                        class="lt-opt lt-opt--en no-underline">
                        <span class="lt-flag lt-flag--en"><span class="lt-flag-t"></span></span>
                        EN
                    </a>
                    <a href="{{ route('lang.switch', 'id') }}"
                        aria-label="{{ __('nav.switch_to_indonesian') }}"
                        @if(app()->getLocale() === 'id') aria-current="page" @endif
                        class="lt-opt lt-opt--id no-underline">
                        <span class="lt-flag lt-flag--id"><span class="lt-flag-t"></span><span class="lt-flag-b"></span></span>
                        ID
                    </a>
                </div>

                <span class="lt-vline"></span>

                @auth
                {{-- Avatar dropdown --}}
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                        class="relative flex items-center p-0.5 bg-none border-none cursor-pointer">
                        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=c9a84c&color=fff&bold=true"
                            alt="Avatar"
                            class="w-9 h-9 rounded-full object-cover ring-2 ring-[#c9a84c] hover:ring-[3px] hover:shadow-[0_0_12px_rgba(201,168,76,.4)] transition-all">
                    </button>

                    <div x-show="open" @click.outside="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-2 scale-[.97]"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 -translate-y-1.5 scale-[.97]"
                        class="absolute right-0 top-[calc(100%+12px)] w-48 bg-white border border-[#c9a84c]/20 rounded-xl shadow-lg overflow-hidden z-50">

                        <div class="px-4 pt-3.5 pb-2.5 flex flex-col gap-0.5">
                            <span class="font-semibold text-[0.85rem] text-gray-900">{{ auth()->user()->name }}</span>
                            <span class="text-[0.7rem] text-[#c9a84c] uppercase tracking-widest">{{ __('nav.traveler') }}</span>
                        </div>
                        <div class="h-px bg-[#c9a84c]/15 mx-4"></div>

                        <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-[0.82rem] text-gray-600 hover:bg-gray-50 hover:text-[#c9a84c] transition-colors">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            {{ __('nav.profile') }}
                        </a>
                        @if (auth()->user()->isIT())
                        <a href="{{ route('it.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-[0.82rem] text-gray-600 hover:bg-gray-50 hover:text-[#c9a84c] transition-colors">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7" />
                                <rect x="14" y="3" width="7" height="7" />
                                <rect x="14" y="14" width="7" height="7" />
                                <rect x="3" y="14" width="7" height="7" />
                            </svg>
                            {{ __('it.dashboard') }}
                        </a>
                        @elseif (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-[0.82rem] text-gray-600 hover:bg-gray-50 hover:text-[#c9a84c] transition-colors">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7" />
                                <rect x="14" y="3" width="7" height="7" />
                                <rect x="14" y="14" width="7" height="7" />
                                <rect x="3" y="14" width="7" height="7" />
                            </svg>
                            {{ __('nav.dashboard') }}
                        </a>
                        @endif
                        <div class="h-px bg-[#c9a84c]/15 mx-4"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-2.5 w-full px-4 py-2.5 text-[0.82rem] text-red-600 hover:bg-red-50 transition-colors cursor-pointer bg-none border-none text-left font-[inherit]">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" y1="12" x2="9" y2="12" />
                                </svg>
                                {{ __('nav.logout') }}
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}"
                    :class="scrolled
                       ? 'text-[#1a2a3a] border-[#c9a84c] hover:bg-[#c9a84c] hover:text-white'
                       : 'text-[#1a2a3a] border-[#c9a84c] hover:bg-[#c9a84c] hover:text-white'"
                    class="text-[0.7rem] font-medium tracking-widest uppercase px-5 py-2 rounded border transition-all duration-300">
                    {{ __('nav.login') }}
                </a>
                @endauth
            </div>

        </div>
    </div>
</nav>


{{-- ═══════════════════════════════════════════
     MOBILE TOP BAR — fixed, always visible
     (toggle bahasa ada di sini saja)
════════════════════════════════════════════ --}}
<div class="lg:hidden fixed top-0 inset-x-0 z-50 mob-topbar">
    <div class="flex items-center justify-between px-4 h-12">

        {{-- Logo text / brand --}}
        <a href="{{ route('home') }}" class="mob-topbar-logo">
            <img src="{{ asset('img/LogoOcean1.png') }}" alt="Logo" class="h-7 w-auto">
        </a>

        <div class="flex items-center gap-2.5">
            {{-- TOGGLE BAHASA MOBILE — hanya di sini --}}
            <details class="relative">
                <summary aria-label="{{ __('nav.preferences') }}"
                    class="flex cursor-pointer list-none items-center gap-1 rounded-full border border-[#c9a84c]/35 px-2.5 py-1.5 text-[9px] font-bold tracking-wider text-[#f0e0a0]">
                    {{ strtoupper(app()->getLocale()) }}
                </summary>
                <div class="absolute right-0 top-[calc(100%+10px)] z-[60] w-56 rounded-xl border border-[#c9a84c]/20 bg-white p-4 shadow-xl">
                    <p class="mb-2 text-[0.65rem] font-semibold uppercase tracking-widest text-gray-400">{{ __('nav.language') }}</p>
                    <div class="mb-4 flex gap-2">
                        <a href="{{ route('lang.switch', 'id') }}" aria-label="{{ __('nav.switch_to_indonesian') }}"
                            @if(app()->getLocale() === 'id') aria-current="page" @endif
                            class="rounded-lg px-3 py-2 text-xs {{ app()->getLocale() === 'id' ? 'bg-[#c9a84c]/10 font-bold text-[#8a6b20]' : 'text-gray-600 hover:bg-gray-50' }}">ID</a>
                        <a href="{{ route('lang.switch', 'en') }}" aria-label="{{ __('nav.switch_to_english') }}"
                            @if(app()->getLocale() === 'en') aria-current="page" @endif
                            class="rounded-lg px-3 py-2 text-xs {{ app()->getLocale() === 'en' ? 'bg-[#c9a84c]/10 font-bold text-[#8a6b20]' : 'text-gray-600 hover:bg-gray-50' }}">EN</a>
                    </div>
                </div>
            </details>

            @auth
            <a href="{{ route('home') }}">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=c9a84c&color=fff&bold=true&size=64"
                    alt="Avatar"
                    class="w-7 h-7 rounded-full ring-2 ring-[#c9a84c]/60 object-cover">
            </a>
            @else
            <a href="{{ route('login') }}" class="mob-topbar-login">{{ __('nav.login') }}</a>
            @endauth
        </div>
    </div>
</div>


{{-- ═══════════════════════════════════════════
     MOBILE BOTTOM NAVBAR — bersih, tanpa toggle
════════════════════════════════════════════ --}}
<nav class="lg:hidden fixed bottom-0 inset-x-0 z-50 mob-botnav" style="padding-bottom: env(safe-area-inset-bottom, 0px);">
    <div class="flex items-center h-16 px-2">

        <a href="{{ route('home') }}" class="bnav-item {{ request()->routeIs('home') ? 'bnav-item--active' : '' }}">
            <svg class="bnav-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V9.5z" />
                <path d="M9 21V12h6v9" />
            </svg>
            <span class="bnav-dot"></span>
            <span class="bnav-label">{{ __('nav.home') }}</span>
        </a>

        <a href="{{ route('tours.index') }}" class="bnav-item {{ request()->routeIs('tours.index') ? 'bnav-item--active' : '' }}">
            <svg class="bnav-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <rect x="1" y="3" width="15" height="13" rx="1" />
                <path d="M16 8h4l3 5v3h-7V8z" />
                <circle cx="5.5" cy="18.5" r="2.5" />
                <circle cx="18.5" cy="18.5" r="2.5" />
            </svg>
            <span class="bnav-dot"></span>
            <span class="bnav-label">{{ __('nav.tours') }}</span>
        </a>

        <a href="{{ route('about') }}" class="bnav-item {{ request()->routeIs('about') ? 'bnav-item--active' : '' }}">
            <svg class="bnav-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="16" x2="12" y2="12" />
                <circle cx="12" cy="8" r="0.5" fill="currentColor" stroke="none" />
            </svg>
            <span class="bnav-dot"></span>
            <span class="bnav-label">{{ __('nav.about') }}</span>
        </a>

        <a href="{{ route('transportation') }}" class="bnav-item {{ request()->routeIs('transportation') ? 'bnav-item--active' : '' }}">
            <svg class="bnav-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                <path d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10h2M8 16h8" />
            </svg>
            <span class="bnav-dot"></span>
            <span class="bnav-label">{{ __('nav.transportation') }}</span>
        </a>

        @auth
        <a href="{{ route('home') }}" class="bnav-item">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=c9a84c&color=fff&bold=true&size=64"
                alt="Avatar"
                class="bnav-avatar">
            <span class="bnav-dot"></span>
            <span class="bnav-label">{{ __('nav.account') }}</span>
        </a>
        @else
        
        <a href="{{ route('login') }}" class="bnav-item {{ request()->is('login') ? 'bnav-item--active' : '' }}">
            <svg class="bnav-icon" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                <polyline points="10 17 15 12 10 7" />
                <line x1="15" y1="12" x2="3" y2="12" />
            </svg>
            <span class="bnav-dot"></span>
            <span class="bnav-label">{{ __('nav.login') }}</span>
        </a>
        @endauth

    </div>
</nav>


<style>
/* ═══════════════════════════════════════════════
   LANGUAGE TOGGLE — shared base
═══════════════════════════════════════════════ */

/* --- Flag micro --- */
.lt-flag {
    width: 13px;
    height: 9px;
    border-radius: 2px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    border: 0.5px solid rgba(0, 0, 0, .12);
    flex-shrink: 0;
}
.lt-flag-t,
.lt-flag-b { flex: 1; }
.lt-flag--en .lt-flag-t { background: #012169; }
.lt-flag--id .lt-flag-t { background: #CE1126; }
.lt-flag--id .lt-flag-b { background: #ffffff; }

/* ─── Desktop pill ─── */
.lt-pill {
    position: relative;
    display: flex;
    align-items: center;
    height: 30px;
    border-radius: 100px;
    border: 1px solid rgba(201, 168, 76, .38);
    background: rgba(201, 168, 76, .07);
    cursor: pointer;
    overflow: hidden;
    transition: border-color .3s, box-shadow .3s;
    user-select: none;
}
.lt-pill:hover {
    border-color: rgba(201, 168, 76, .75);
    box-shadow: 0 0 0 3px rgba(201, 168, 76, .1), 0 2px 10px rgba(201, 168, 76, .12);
}
.lt-pill--dark {
    background: rgba(201, 168, 76, .05);
    border-color: rgba(201, 168, 76, .25);
}
.lt-pill--dark:hover {
    border-color: rgba(201, 168, 76, .55);
}

/* Knob */
.lt-knob {
    position: absolute;
    top: 3px;
    bottom: 3px;
    left: 3px;
    width: calc(50% - 3px);
    background: linear-gradient(135deg, #d4b460 0%, #c9a84c 55%, #b8933a 100%);
    border-radius: 100px;
    transition: transform .4s cubic-bezier(.34, 1.56, .64, 1);
    pointer-events: none;
    box-shadow: 0 1px 4px rgba(140, 100, 20, .25);
}
.lt-knob::after {
    content: '';
    position: absolute;
    inset: 1px;
    border-radius: 100px;
    background: linear-gradient(180deg, rgba(255,255,255,.22) 0%, transparent 58%);
    pointer-events: none;
}
.lt-pill.is-id .lt-knob {
    transform: translateX(calc(100% - 2px));
}

/* Options */
.lt-opt {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 0 13px;
    height: 100%;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .13em;
    text-transform: uppercase;
    white-space: nowrap;
    line-height: 1;
    transition: color .3s;
}
/* Light bg states */
.lt-opt--en { color: #fff; }
.lt-opt--id { color: rgba(160, 120, 40, .5); }
.lt-pill.is-id .lt-opt--en { color: rgba(160, 120, 40, .5); }
.lt-pill.is-id .lt-opt--id { color: #fff; }
/* Dark bg states */
.lt-pill--dark .lt-opt--en { color: #f0e0a0; }
.lt-pill--dark .lt-opt--id { color: rgba(201, 168, 76, .38); }
.lt-pill--dark.is-id .lt-opt--en { color: rgba(201, 168, 76, .38); }
.lt-pill--dark.is-id .lt-opt--id { color: #f0e0a0; }

/* Divider line beside toggle */
.lt-vline {
    display: block;
    width: 1px;
    height: 20px;
    background: rgba(201, 168, 76, .2);
}

/* ─── Mobile mini pill (top bar) ─── */
.lt-mini {
    position: relative;
    display: flex;
    align-items: center;
    height: 26px;
    border-radius: 100px;
    border: 1px solid rgba(201, 168, 76, .28);
    background: rgba(201, 168, 76, .06);
    cursor: pointer;
    overflow: hidden;
    transition: border-color .3s;
    user-select: none;
}
.lt-mini:hover {
    border-color: rgba(201, 168, 76, .55);
}
.lt-mini-knob {
    position: absolute;
    top: 2.5px;
    bottom: 2.5px;
    left: 2.5px;
    width: calc(50% - 2.5px);
    background: linear-gradient(135deg, #d4b460 0%, #c9a84c 55%, #b8933a 100%);
    border-radius: 100px;
    transition: transform .4s cubic-bezier(.34, 1.56, .64, 1);
    pointer-events: none;
}
.lt-mini-knob::after {
    content: '';
    position: absolute;
    inset: 1px;
    border-radius: 100px;
    background: linear-gradient(180deg, rgba(255,255,255,.2) 0%, transparent 55%);
    pointer-events: none;
}
.lt-mini.is-id .lt-mini-knob {
    transform: translateX(calc(100% - 2px));
}
.lt-mini-opt {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 4px;
    padding: 0 11px;
    height: 100%;
    font-size: 9.5px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    white-space: nowrap;
    line-height: 1;
    transition: color .3s;
}
.lt-mini-opt--en { color: #f0e0a0; }
.lt-mini-opt--id { color: rgba(201, 168, 76, .38); }
.lt-mini.is-id .lt-mini-opt--en { color: rgba(201, 168, 76, .38); }
.lt-mini.is-id .lt-mini-opt--id { color: #f0e0a0; }


/* ═══════════════════════════════════════════════
   MOBILE TOP BAR
═══════════════════════════════════════════════ */
.mob-topbar {
    background: linear-gradient(135deg, #0c1927 0%, #172840 100%);
    border-bottom: 1px solid rgba(201, 168, 76, .18);
    box-shadow: 0 2px 16px rgba(0, 0, 0, .18);
}
.mob-topbar-login {
    font-size: 9.5px;
    font-weight: 700;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: rgba(201, 168, 76, .8);
    border: 1px solid rgba(201, 168, 76, .35);
    border-radius: 100px;
    padding: 4px 10px;
    transition: all .25s;
}
.mob-topbar-login:hover {
    background: rgba(201, 168, 76, .1);
    color: #c9a84c;
}


/* ═══════════════════════════════════════════════
   MOBILE BOTTOM NAVBAR
═══════════════════════════════════════════════ */
.mob-botnav {
    background: rgba(255, 255, 255, .96);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-top: 1px solid rgba(201, 168, 76, .15);
    box-shadow: 0 -6px 32px rgba(0, 0, 0, .07);
}

.bnav-item {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 2px;
    padding: 4px 2px;
    text-decoration: none;
    color: #b0b8c4;
    transition: color .2s;
    -webkit-tap-highlight-color: transparent;
    position: relative;
}
.bnav-item:active { transform: scale(.93); }

.bnav-icon {
    width: 21px;
    height: 21px;
    stroke: currentColor;
    flex-shrink: 0;
    transition: stroke .2s;
}

.bnav-avatar {
    width: 21px;
    height: 21px;
    border-radius: 50%;
    object-fit: cover;
    border: 1.5px solid rgba(201, 168, 76, .45);
    flex-shrink: 0;
}

/* Active dot indicator */
.bnav-dot {
    width: 3px;
    height: 3px;
    border-radius: 50%;
    background: #c9a84c;
    opacity: 0;
    transition: opacity .2s, transform .2s;
    transform: scale(0);
}

.bnav-label {
    font-size: 8px;
    font-weight: 600;
    letter-spacing: .09em;
    text-transform: uppercase;
    line-height: 1;
    white-space: nowrap;
}

/* Active state */
.bnav-item--active,
.bnav-item--active .bnav-icon {
    color: #c9a84c;
    stroke: #c9a84c;
}
.bnav-item--active .bnav-dot {
    opacity: 1;
    transform: scale(1);
}

/* Hover state */
.bnav-item:hover {
    color: #c9a84c;
}
.bnav-item:hover .bnav-icon {
    stroke: #c9a84c;
}
</style>
