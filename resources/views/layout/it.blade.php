<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('it.title')) — Ocean Tour</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('img/iconocean.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-[#f4f6f8] font-sans text-[#1a2a3a]" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen lg:flex">
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-black/40 lg:hidden" x-cloak></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col bg-gradient-to-b from-[#0c1927] via-[#13233a] to-[#1a2a3a] transition-transform duration-200 lg:translate-x-0">
            <a href="{{ route('it.dashboard') }}" class="flex h-16 items-center justify-center gap-2 border-b border-[#c9a84c]/15">
                <img src="{{ asset('img/LogoOcean1.png') }}" alt="Ocean Tour" class="h-8 w-auto">
                <span class="text-sm font-semibold tracking-wide text-white">{{ __('it.title') }}</span>
            </a>
            <nav class="flex flex-col gap-1 px-3 py-6">
                <a href="{{ route('it.dashboard') }}" class="flex items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-medium {{ request()->routeIs('it.dashboard') ? 'bg-[#c9a84c]/15 text-[#c9a84c]' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-gauge w-4"></i>{{ __('it.dashboard') }}
                </a>
                <a href="{{ route('it.users.index') }}" class="flex items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-medium {{ request()->routeIs('it.users.*') ? 'bg-[#c9a84c]/15 text-[#c9a84c]' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-users w-4"></i>{{ __('it.accounts') }}
                </a>
                <a href="{{ route('it.audit-logs.index') }}" class="flex items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-medium {{ request()->routeIs('it.audit-logs.*') ? 'bg-[#c9a84c]/15 text-[#c9a84c]' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-clipboard-list w-4"></i>{{ __('it.audit_logs') }}
                </a>
                <div class="my-3 h-px bg-[#c9a84c]/10"></div>
                <a href="{{ route('root') }}" class="flex items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-medium text-white/70 hover:bg-white/5 hover:text-white">
                    <i class="fa-solid fa-arrow-up-right-from-square w-4"></i>{{ __('it.view_site') }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-4 py-2.5 text-left text-sm font-medium text-red-300/80 hover:bg-red-500/10 hover:text-red-300">
                        <i class="fa-solid fa-right-from-bracket w-4"></i>{{ __('auth.logout') }}
                    </button>
                </form>
            </nav>
        </aside>

        <div class="min-w-0 flex-1 lg:ml-72">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-[#e5e7eb] bg-white px-4 sm:px-6">
                <div class="flex items-center gap-4">
                    <button type="button" @click="sidebarOpen = !sidebarOpen" class="text-[#1a2a3a]/60 hover:text-[#1a2a3a] lg:hidden" aria-label="Menu">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <h1 class="text-base font-semibold">@yield('page-title', __('it.title'))</h1>
                </div>
                <span class="text-sm font-medium text-[#1a2a3a]/70">{{ auth()->user()->name }}</span>
            </header>

            @if (session('status'))
                <div role="status" class="mx-4 mt-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 sm:mx-6">{{ session('status') }}</div>
            @endif
            <main class="p-4 sm:p-6">@yield('content')</main>
        </div>
    </div>
    @vite('resources/js/app.js')
</body>

</html>
