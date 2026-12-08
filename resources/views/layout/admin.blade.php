<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Ocean Tour and Travel</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/iconocean.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-[#f4f6f8] font-sans text-[#1a2a3a]" x-data="{ sidebarOpen: true }">

    <div class="flex min-h-screen">

        {{-- ═══════════════════════════════════════════
             SIDEBAR
        ════════════════════════════════════════════ --}}
        <aside
            class="fixed inset-y-0 left-0 z-30 w-64 bg-gradient-to-b from-[#0c1927] via-[#13233a] to-[#1a2a3a] transition-transform duration-200"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            <div class="h-16 flex items-center justify-center border-b border-[#c9a84c]/15">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <img src="{{ asset('img/LogoOcean1.png') }}" alt="Logo" class="h-8 w-auto">
                    <span class="text-white font-semibold tracking-wide text-sm">Admin Panel</span>
                </a>
            </div>

            <nav class="px-3 py-6 flex flex-col gap-1">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-[0.85rem] font-medium transition-colors
                        {{ request()->routeIs('admin.dashboard') ? 'bg-[#c9a84c]/15 text-[#c9a84c]' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-gauge w-4"></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.tours.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-[0.85rem] font-medium transition-colors {{ request()->routeIs('admin.tours.*') ? 'bg-[#c9a84c]/15 text-[#c9a84c]' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-map-location-dot w-4"></i>
                    Kelola Tour
                </a>

                <a href="{{ route('admin.reviews.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-[0.85rem] font-medium transition-colors {{ request()->routeIs('admin.reviews.*') ? 'bg-[#c9a84c]/15 text-[#c9a84c]' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-star w-4"></i>
                    <span class="flex-1">Testimoni</span>
                    @if (($newCustomerReviewsCount ?? $newReviewsCount ?? 0) > 0)
                        <span class="rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-bold text-white">{{ min($newCustomerReviewsCount ?? $newReviewsCount, 99) }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.transports.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-[0.85rem] font-medium transition-colors {{ request()->routeIs('admin.transports.*') ? 'bg-[#c9a84c]/15 text-[#c9a84c]' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-van-shuttle w-4"></i>
                    Transportasi
                </a>

                <div class="h-px bg-[#c9a84c]/10 my-3"></div>

                <a href="/" target="_blank"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-[0.85rem] font-medium text-white/70 hover:bg-white/5 hover:text-white transition-colors">
                    <i class="fa-solid fa-arrow-up-right-from-square w-4"></i>
                    Lihat Situs
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-2.5 rounded-lg text-[0.85rem] font-medium text-red-300/80 hover:bg-red-500/10 hover:text-red-300 transition-colors">
                        <i class="fa-solid fa-right-from-bracket w-4"></i>
                        {{ __('auth.logout') }}
                    </button>
                </form>
            </nav>
        </aside>

        {{-- ═══════════════════════════════════════════
             MAIN CONTENT
        ════════════════════════════════════════════ --}}
        <div class="flex-1 flex flex-col min-w-0" :class="sidebarOpen ? 'lg:ml-64' : 'ml-0'">

            {{-- Topbar --}}
            <header class="h-16 bg-white border-b border-[#e5e7eb] flex items-center justify-between px-6 sticky top-0 z-20">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-[#1a2a3a]/60 hover:text-[#1a2a3a] transition-colors">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <h1 class="text-[1rem] font-semibold text-[#1a2a3a]">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-4">
                    <button class="relative text-[#1a2a3a]/50 hover:text-[#1a2a3a] transition-colors">
                        <i class="fa-solid fa-bell text-[1.05rem]"></i>
                        <span class="absolute -top-1 -right-1 w-2 h-2 bg-[#c9a84c] rounded-full"></span>
                    </button>

                    <div class="flex items-center gap-2.5 pl-4 border-l border-[#e5e7eb]">
                        <div class="w-8 h-8 rounded-full bg-[#c9a84c]/15 text-[#b8933a] flex items-center justify-center text-[0.8rem] font-semibold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <span class="text-[0.82rem] font-medium text-[#1a2a3a]">{{ auth()->user()->name ?? 'Admin' }}</span>
                    </div>
                </div>
            </header>

            {{-- Session status --}}
            @if (session('status'))
            <div class="mx-6 mt-6 text-[0.8rem] text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-lg px-4 py-2.5">
                {{ session('status') }}
            </div>
            @endif

            {{-- Page content --}}
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @vite('resources/js/app.js')
</body>

</html>
