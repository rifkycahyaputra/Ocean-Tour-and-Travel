@extends('layout.admin')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')
<div class="mx-auto flex max-w-3xl flex-col gap-6">
    <div>
        <a href="{{ route('admin.users.show', $user) }}" class="text-sm text-[#8a9aaa] hover:text-[#1a2a3a]">&larr; Kembali ke detail</a>
        <h2 class="mt-3 text-xl font-semibold text-[#1a2a3a]">Edit {{ $user->name }}</h2>
        <p class="mt-1 text-sm text-[#1a2a3a]/55">Password tidak dapat diubah melalui form ini. Mengubah email akan menghapus status verifikasi sebelumnya.</p>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="rounded-xl border border-[#e5e7eb] bg-white p-5 sm:p-7">
        @csrf
        @method('PUT')
        <div class="space-y-5">
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Nama</label>
                <input id="name" name="name" type="text" maxlength="255" required value="{{ old('name', $user->name) }}"
                    class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            </div>
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Email</label>
                <input id="email" name="email" type="email" maxlength="255" required value="{{ old('email', $user->email) }}"
                    class="w-full rounded-lg border border-[#d9dee5] px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
            </div>
            <div>
                <label for="role" class="mb-1.5 block text-sm font-medium text-[#1a2a3a]">Role</label>
                <select id="role" name="role" required class="w-full rounded-lg border border-[#d9dee5] bg-white px-3.5 py-2.5 text-sm focus:border-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/20">
                    <option value="user" @selected(old('role', $user->role) === 'user') @disabled(((int) $user->id === $currentAdminId && $user->isAdmin()) || ($user->isAdmin() && $totalAdmins <= 1))>User</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                </select>
                @if ((int) $user->id === $currentAdminId && $user->isAdmin())
                    <p class="mt-1 text-xs text-[#1a2a3a]/50">Admin tidak dapat menghapus hak admin dari akunnya sendiri.</p>
                @elseif ($user->isAdmin() && $totalAdmins <= 1)
                    <p class="mt-1 text-xs text-[#1a2a3a]/50">Admin terakhir tidak dapat diturunkan menjadi user.</p>
                @endif
            </div>
        </div>

        <div class="mt-7 flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <a href="{{ route('admin.users.show', $user) }}" class="rounded-lg border border-[#d9dee5] px-5 py-2.5 text-center text-sm font-medium text-[#1a2a3a] hover:bg-gray-50">Batal</a>
            <button type="submit" class="rounded-lg bg-[#1a2a3a] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#243c54]">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
