@extends('layout.admin')

@section('title', 'Detail Review')
@section('page-title', 'Detail Review')

@section('content')
<div class="mx-auto flex max-w-4xl flex-col gap-6">
    <div>
        <a href="{{ route('admin.reviews.index') }}" class="text-sm text-[#8a9aaa] hover:text-[#1a2a3a]">&larr; Kembali ke daftar review</a>
        <h2 class="mt-3 text-xl font-semibold text-[#1a2a3a]">Detail review #{{ $review->id }}</h2>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <section class="rounded-xl border border-[#e5e7eb] bg-white p-5 sm:p-7">
        <div class="flex flex-col gap-4 border-b border-[#edf0f3] pb-5 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-[#1a2a3a]/45">Reviewer</p>
                <h3 class="mt-2 text-xl font-semibold text-[#1a2a3a]">{{ $review->customer?->name ?? 'Pelanggan tidak tersedia' }}</h3>
                <p class="mt-1 text-sm text-[#1a2a3a]/60">{{ $review->tour?->name ?? 'Tour tidak tersedia' }}</p>
            </div>
            @if ($review->is_approved)
                <span class="w-fit rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-700">Dipublikasikan</span>
            @else
                <span class="w-fit rounded-full bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-700">Menunggu moderasi</span>
            @endif
        </div>

        <dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <dt class="text-xs text-[#1a2a3a]/50">Rating</dt>
                <dd class="mt-1 text-lg font-semibold text-[#1a2a3a]"><span class="text-[#c9a84c]">{{ str_repeat('★', max(0, min(5, $review->rating))) }}</span> {{ $review->rating }} / 5</dd>
            </div>
            <div>
                <dt class="text-xs text-[#1a2a3a]/50">Tanggal review</dt>
                <dd class="mt-1 text-sm font-medium text-[#1a2a3a]">{{ $review->created_at?->format('d M Y, H:i') ?? '—' }}</dd>
            </div>
        </dl>

        <div class="mt-6 border-t border-[#edf0f3] pt-5">
            <h4 class="text-sm font-semibold text-[#1a2a3a]">Komentar</h4>
            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#1a2a3a]/75">{{ $review->comment ?: 'Review ini tidak memiliki komentar.' }}</p>
        </div>

        <div class="mt-7 flex flex-col gap-3 border-t border-[#edf0f3] pt-5 sm:flex-row sm:justify-between">
            <form method="POST" action="{{ route('admin.reviews.approval', $review) }}" onsubmit="return confirm('{{ $review->is_approved ? 'Sembunyikan review ini dari publik?' : 'Publikasikan review ini?' }}')">
                @csrf
                @method('PATCH')
                <input type="hidden" name="is_approved" value="{{ $review->is_approved ? '0' : '1' }}">
                <button type="submit" class="w-full rounded-lg bg-[#1a2a3a] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#243c54] sm:w-auto">{{ $review->is_approved ? 'Batalkan publikasi' : 'Publikasikan review' }}</button>
            </form>
            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Hapus review ini secara permanen? Tour dan data terkait lainnya tidak akan dihapus.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full rounded-lg border border-red-200 px-5 py-2.5 text-sm font-medium text-red-700 hover:bg-red-50 sm:w-auto">Hapus review</button>
            </form>
        </div>
    </section>
</div>
@endsection
