@extends('layout.admin')

@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')
<div class="mx-auto flex max-w-7xl flex-col gap-6">
    <div>
        <h2 class="text-xl font-semibold text-[#1a2a3a]">Pengguna</h2>
        <p class="mt-1 text-sm text-[#1a2a3a]/55">Lihat dan kelola akun yang terdaftar.</p>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-[#e5e7eb] bg-white p-5">
            <p class="text-sm text-[#1a2a3a]/55">Total pengguna</p>
            <p class="mt-2 text-2xl font-semibold text-[#1a2a3a]">{{ number_format($totalUsers) }}</p>
        </div>
        <div class="rounded-xl border border-[#e5e7eb] bg-white p-5">
            <p class="text-sm text-[#1a2a3a]/55">Total admin</p>
            <p class="mt-2 text-2xl font-semibold text-[#1a2a3a]">{{ number_format($totalAdmins) }}</p>
        </div>
    </div>

    <div class="rounded-xl border border-[#e5e7eb] bg-white p-4 sm:p-5">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-3 sm:flex-row">
            <label for="user-search" class="sr-only">Cari pengguna</label>
            <input id="user-search" name="q" type="search" value="{{ $search }}" placeholder="Cari nama atau email..."
                class="min-w-0 flex-1 rounded-lg border border-[#d9dee5] px-4 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            <button type="submit" class="rounded-lg border border-[#1a2a3a] px-5 py-2.5 text-sm font-medium text-[#1a2a3a] hover:bg-[#1a2a3a] hover:text-white">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.users.index') }}" class="rounded-lg px-4 py-2.5 text-center text-sm text-[#1a2a3a]/65 hover:bg-gray-50">Reset</a>
            @endif
        </form>
    </div>

    <section class="overflow-hidden rounded-xl border border-[#e5e7eb] bg-white">
        @if ($users->isEmpty())
            <div class="px-6 py-16 text-center">
                <i class="fa-solid fa-users text-3xl text-[#1a2a3a]/20"></i>
                <h3 class="mt-4 font-semibold text-[#1a2a3a]">{{ $search !== '' ? 'Pengguna tidak ditemukan' : 'Belum ada pengguna' }}</h3>
                <p class="mt-1 text-sm text-[#1a2a3a]/55">{{ $search !== '' ? 'Coba kata kunci lain.' : 'Akun akan muncul di sini setelah terdaftar.' }}</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left">
                    <thead class="bg-[#f8f9fb] text-xs uppercase tracking-wide text-[#1a2a3a]/55">
                        <tr>
                            <th class="px-5 py-4 font-semibold">ID</th>
                            <th class="px-5 py-4 font-semibold">Pengguna</th>
                            <th class="px-5 py-4 font-semibold">Role</th>
                            <th class="px-5 py-4 font-semibold">Terdaftar</th>
                            <th class="px-5 py-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#edf0f3]">
                        @foreach ($users as $user)
                            <tr class="align-top text-sm">
                                <td class="px-5 py-4 text-[#1a2a3a]/55">#{{ $user->id }}</td>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-[#1a2a3a]">{{ $user->name }}</p>
                                    <p class="mt-1 text-xs text-[#1a2a3a]/55">{{ $user->email }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($user->isAdmin())
                                        <span class="rounded-full bg-[#c9a84c]/15 px-2.5 py-1 text-xs font-medium text-[#8a6b20]">Admin</span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">User</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs text-[#1a2a3a]/65">{{ $user->created_at?->format('d M Y') ?? '—' }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.users.show', $user) }}" class="rounded-md border border-[#d9dee5] px-3 py-1.5 text-xs font-medium text-[#1a2a3a] hover:bg-gray-50">Detail</a>
                                        <a href="{{ route('admin.users.edit', $user) }}" class="rounded-md border border-[#d9dee5] px-3 py-1.5 text-xs font-medium text-[#1a2a3a] hover:bg-gray-50">Edit</a>
                                        @if ((int) $user->id !== $currentAdminId && ! ($user->isAdmin() && $totalAdmins <= 1))
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini? Tindakan ini tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">Hapus</button>
                                            </form>
                                        @else
                                            <span class="px-2 py-1.5 text-xs text-[#1a2a3a]/40" title="Akun sendiri atau admin terakhir tidak dapat dihapus">Dilindungi</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-[#edf0f3] px-5 py-4">{{ $users->links() }}</div>
        @endif
    </section>
</div>
@endsection
