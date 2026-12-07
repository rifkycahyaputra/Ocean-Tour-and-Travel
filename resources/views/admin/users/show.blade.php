@extends('layout.admin')

@section('title', 'Detail Pengguna')
@section('page-title', 'Detail Pengguna')

@section('content')
<div class="mx-auto flex max-w-4xl flex-col gap-6">
    <div>
        <a href="{{ route('admin.users.index') }}" class="text-sm text-[#8a9aaa] hover:text-[#1a2a3a]">&larr; Kembali ke daftar pengguna</a>
        <h2 class="mt-3 text-xl font-semibold text-[#1a2a3a]">Detail pengguna</h2>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <section class="rounded-xl border border-[#e5e7eb] bg-white p-5 sm:p-7">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-[#1a2a3a]/45">ID pengguna #{{ $user->id }}</p>
                <h3 class="mt-2 text-2xl font-semibold text-[#1a2a3a]">{{ $user->name }}</h3>
                <p class="mt-1 text-sm text-[#1a2a3a]/60">{{ $user->email }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if ($user->isAdmin())
                    <span class="rounded-full bg-[#c9a84c]/15 px-3 py-1.5 text-xs font-medium text-[#8a6b20]">Admin</span>
                @else
                    <span class="rounded-full bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-600">User</span>
                @endif
            </div>
        </div>

        <dl class="mt-7 grid grid-cols-1 gap-5 border-t border-[#edf0f3] pt-6 sm:grid-cols-2">
            <div>
                <dt class="text-xs text-[#1a2a3a]/50">Terdaftar</dt>
                <dd class="mt-1 text-sm font-medium text-[#1a2a3a]">{{ $user->created_at?->format('d M Y, H:i') ?? '—' }}</dd>
            </div>
        </dl>

        <div class="mt-7 flex flex-col gap-3 border-t border-[#edf0f3] pt-5 sm:flex-row sm:justify-between">
            <a href="{{ route('admin.users.edit', $user) }}" class="rounded-lg bg-[#1a2a3a] px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-[#243c54]">Edit Pengguna</a>
            @if ((int) $user->id !== $currentAdminId && ! ($user->isAdmin() && $totalAdmins <= 1))
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full rounded-lg border border-red-200 px-5 py-2.5 text-sm font-medium text-red-700 hover:bg-red-50 sm:w-auto">Hapus Pengguna</button>
                </form>
            @else
                <p class="text-sm text-[#1a2a3a]/50">Akun sendiri atau admin terakhir dilindungi dari penghapusan.</p>
            @endif
        </div>
    </section>
</div>
@endsection
