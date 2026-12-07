@extends('layout.it')

@section('title', __('it.dashboard'))
@section('page-title', __('it.dashboard'))

@section('content')
<div class="mx-auto flex max-w-7xl flex-col gap-6">
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        @foreach ([['label' => __('it.total_users'), 'value' => $totalUsers, 'icon' => 'fa-users'], ['label' => __('it.total_admins'), 'value' => $totalAdmins, 'icon' => 'fa-user-shield'], ['label' => __('it.total_it'), 'value' => $totalITAccounts, 'icon' => 'fa-user-gear']] as $metric)
            <article class="rounded-xl border border-[#e5e7eb] bg-white p-5">
                <div class="flex items-center justify-between text-[#1a2a3a]/55">
                    <h2 class="text-sm font-medium">{{ $metric['label'] }}</h2>
                    <i class="fa-solid {{ $metric['icon'] }} text-[#b8933a]" aria-hidden="true"></i>
                </div>
                <p class="mt-3 text-3xl font-semibold">{{ number_format($metric['value']) }}</p>
            </article>
        @endforeach
    </section>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <a href="{{ route('it.users.index') }}" class="rounded-xl border border-[#e5e7eb] bg-white p-5 transition hover:border-[#c9a84c]">
            <i class="fa-solid fa-users mb-3 text-[#8a6b20]" aria-hidden="true"></i>
            <h2 class="font-semibold">{{ __('it.manage_accounts') }}</h2>
        </a>
        <a href="{{ route('it.audit-logs.index') }}" class="rounded-xl border border-[#e5e7eb] bg-white p-5 transition hover:border-[#c9a84c]">
            <i class="fa-solid fa-clipboard-list mb-3 text-[#8a6b20]" aria-hidden="true"></i>
            <h2 class="font-semibold">{{ __('it.view_audit_logs') }}</h2>
        </a>
    </section>

    <section class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
        <header class="flex items-center justify-between border-b border-[#edf0f3] px-5 py-4">
            <h2 class="font-semibold">{{ __('it.recent_activity') }}</h2>
            <a href="{{ route('it.audit-logs.index') }}" class="text-sm font-medium text-[#8a6b20] hover:underline">{{ __('it.view_audit_logs') }}</a>
        </header>
        @if ($recentAuditLogs->isEmpty())
            <p class="px-5 py-8 text-sm text-[#1a2a3a]/55">{{ __('it.no_activity') }}</p>
        @else
            <ul class="divide-y divide-[#edf0f3]">
                @foreach ($recentAuditLogs as $log)
                    <li class="flex flex-col gap-1 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <span class="font-medium">{{ __('it.actions_map.'.$log->action) }}</span>
                        <span class="text-sm text-[#1a2a3a]/60">{{ $log->actor_name }} → {{ $log->target_name }}</span>
                        <time class="text-xs text-[#1a2a3a]/50">{{ \Illuminate\Support\Carbon::parse($log->created_at)->locale(app()->getLocale())->translatedFormat('d M Y H:i') }}</time>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
@endsection
