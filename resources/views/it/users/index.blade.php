@extends('layout.it')

@section('title', __('it.accounts'))
@section('page-title', __('it.accounts'))

@section('content')
<div class="mx-auto flex max-w-7xl flex-col gap-5">
    <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold">{{ __('it.accounts') }}</h2>
            <p class="mt-1 text-sm text-[#1a2a3a]/55">{{ __('it.total_users') }}: {{ number_format($users->total()) }}</p>
        </div>
        <a href="{{ route('it.users.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#1a2a3a] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#243c54]">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>{{ __('it.create_account') }}
        </a>
    </header>

    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="GET" action="{{ route('it.users.index') }}" class="flex flex-col gap-3 rounded-xl border border-[#e5e7eb] bg-white p-4 sm:flex-row">
        <label for="account-search" class="sr-only">{{ __('it.search') }}</label>
        <input id="account-search" type="search" name="q" value="{{ $search }}" placeholder="{{ __('it.search') }}" class="min-w-0 flex-1 rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none">
        <label for="account-role" class="sr-only">{{ __('it.filter_role') }}</label>
        <select id="account-role" name="role" class="rounded-lg border border-[#d9dee5] bg-white px-3.5 py-2.5 text-sm">
            <option value="">{{ __('it.filter_role') }}</option>
            @foreach ($roles as $availableRole)
                <option value="{{ $availableRole }}" @selected($role === $availableRole)>{{ ucfirst($availableRole) }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg border border-[#1a2a3a] px-4 py-2.5 text-sm font-medium hover:bg-[#1a2a3a] hover:text-white">{{ __('it.apply_filter') }}</button>
        @if ($search !== '' || $role !== '')
            <a href="{{ route('it.users.index') }}" class="rounded-lg px-4 py-2.5 text-center text-sm text-[#1a2a3a]/65 hover:bg-gray-50">{{ __('it.reset') }}</a>
        @endif
    </form>

    <section class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
        @if ($users->isEmpty())
            <p class="px-6 py-16 text-center text-sm text-[#1a2a3a]/55">{{ __('it.empty_users') }}</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left">
                    <thead class="bg-[#f8f9fb] text-xs uppercase tracking-wide text-[#1a2a3a]/55">
                        <tr>
                            <th class="px-5 py-4">#</th>
                            <th class="px-5 py-4">{{ __('it.name') }}</th>
                            <th class="px-5 py-4">{{ __('it.role') }}</th>
                            <th class="px-5 py-4">{{ __('it.created_at') }}</th>
                            <th class="px-5 py-4 text-right">{{ __('it.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#edf0f3]">
                        @foreach ($users as $user)
                            <tr class="align-top text-sm">
                                <td class="px-5 py-4 text-[#1a2a3a]/55">{{ $user->id }}</td>
                                <td class="px-5 py-4"><p class="font-semibold">{{ $user->name }}</p><p class="mt-1 text-xs text-[#1a2a3a]/55">{{ $user->email }}</p></td>
                                <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $user->isIT() ? 'bg-violet-100 text-violet-800' : ($user->isAdmin() ? 'bg-[#c9a84c]/15 text-[#8a6b20]' : 'bg-gray-100 text-gray-700') }}">{{ strtoupper($user->role) }}</span></td>
                                <td class="px-5 py-4 text-[#1a2a3a]/60">{{ $user->created_at?->locale(app()->getLocale())->translatedFormat('d M Y') }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('it.users.edit', $user) }}" class="rounded-md border border-[#d9dee5] px-3 py-1.5 text-xs font-medium hover:bg-gray-50">{{ __('it.edit') }}</a>
                                        @if ((int) $user->id !== $currentITId && ! ($user->isIT() && $totalITAccounts <= 1))
                                            <form method="POST" action="{{ route('it.users.destroy', $user) }}" onsubmit="return confirm(@js(__('it.confirm_delete')))" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">{{ __('it.delete') }}</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
    {{ $users->links() }}
</div>
@endsection
