@extends('layout.it')

@section('title', __('it.audit_logs'))
@section('page-title', __('it.audit_logs'))

@section('content')
<div class="mx-auto flex max-w-7xl flex-col gap-5">
    <header><h2 class="text-xl font-semibold">{{ __('it.audit_logs') }}</h2></header>

    <form method="GET" action="{{ route('it.audit-logs.index') }}" class="flex flex-col gap-3 rounded-xl border border-[#e5e7eb] bg-white p-4 sm:flex-row">
        <label for="audit-search" class="sr-only">{{ __('it.search_logs') }}</label>
        <input id="audit-search" type="search" name="q" value="{{ $search }}" placeholder="{{ __('it.search_logs') }}" class="min-w-0 flex-1 rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none">
        <label for="audit-action" class="sr-only">{{ __('it.all_actions') }}</label>
        <select id="audit-action" name="action" class="rounded-lg border border-[#d9dee5] bg-white px-3.5 py-2.5 text-sm">
            <option value="">{{ __('it.all_actions') }}</option>
            @foreach ($actions as $availableAction)
                <option value="{{ $availableAction }}" @selected($action === $availableAction)>{{ __('it.actions_map.'.$availableAction) }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg border border-[#1a2a3a] px-4 py-2.5 text-sm font-medium hover:bg-[#1a2a3a] hover:text-white">{{ __('it.apply_filter') }}</button>
        @if ($search !== '' || $action !== '')
            <a href="{{ route('it.audit-logs.index') }}" class="rounded-lg px-4 py-2.5 text-center text-sm text-[#1a2a3a]/65 hover:bg-gray-50">{{ __('it.reset') }}</a>
        @endif
    </form>

    <section class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
        @if ($logs->isEmpty())
            <p class="px-6 py-16 text-center text-sm text-[#1a2a3a]/55">{{ __('it.empty_audit') }}</p>
        @else
            <div class="divide-y divide-[#edf0f3]">
                @foreach ($logs as $log)
                    @php
                        $oldValues = is_array($log->old_values) ? $log->old_values : (json_decode($log->old_values ?? '[]', true) ?: []);
                        $newValues = is_array($log->new_values) ? $log->new_values : (json_decode($log->new_values ?? '[]', true) ?: []);
                    @endphp
                    <article class="p-5">
                        <div class="grid gap-3 text-sm sm:grid-cols-2 xl:grid-cols-4">
                            <div><p class="text-xs font-medium uppercase text-[#1a2a3a]/45">{{ __('it.action') }}</p><p class="mt-1 font-semibold">{{ __('it.actions_map.'.$log->action) }}</p></div>
                            <div><p class="text-xs font-medium uppercase text-[#1a2a3a]/45">{{ __('it.actor') }}</p><p class="mt-1">{{ $log->actor_name }} <span class="text-[#1a2a3a]/50">#{{ $log->actor_user_id }}</span></p><p class="text-xs text-[#1a2a3a]/55">{{ $log->actor_email }}</p></div>
                            <div><p class="text-xs font-medium uppercase text-[#1a2a3a]/45">{{ __('it.target') }}</p><p class="mt-1">{{ $log->target_name }} <span class="text-[#1a2a3a]/50">#{{ $log->target_user_id }}</span></p><p class="text-xs text-[#1a2a3a]/55">{{ $log->target_email }}</p></div>
                            <div><p class="text-xs font-medium uppercase text-[#1a2a3a]/45">{{ __('it.date') }}</p><time class="mt-1 block">{{ \Illuminate\Support\Carbon::parse($log->created_at)->locale(app()->getLocale())->translatedFormat('d M Y H:i') }}</time></div>
                        </div>
                        @if ($oldValues !== [] || $newValues !== [])
                            <details class="mt-4 rounded-lg bg-[#f8f9fb] px-4 py-3">
                                <summary class="cursor-pointer text-sm font-medium">{{ __('it.details') }}</summary>
                                <div class="mt-3 grid gap-4 text-sm sm:grid-cols-2">
                                    @foreach ([['label' => __('it.old_values'), 'values' => $oldValues], ['label' => __('it.new_values'), 'values' => $newValues]] as $valueGroup)
                                        <div>
                                            <h3 class="mb-2 font-semibold">{{ $valueGroup['label'] }}</h3>
                                            @if ($valueGroup['values'] === [])
                                                <p class="text-[#1a2a3a]/45">—</p>
                                            @else
                                                <dl class="space-y-1">
                                                    @foreach ($valueGroup['values'] as $field => $value)
                                                        <div class="grid grid-cols-[auto_1fr] gap-3"><dt class="text-[#1a2a3a]/55">{{ __('it.field_map.'.$field) }}</dt><dd class="break-all">{{ $value }}</dd></div>
                                                    @endforeach
                                                </dl>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </details>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
    {{ $logs->links() }}
</div>
@endsection
