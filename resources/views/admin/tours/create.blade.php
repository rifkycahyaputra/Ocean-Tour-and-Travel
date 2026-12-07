@extends('layout.admin')

@section('title', 'Tambah Tour')
@section('page-title', 'Tambah Tour')

@section('content')
<div class="max-w-5xl mx-auto flex flex-col gap-6">
    <div>
        <a href="{{ route('admin.tours.index') }}" class="text-sm text-[#8a9aaa] hover:text-[#1a2a3a]">&larr; Kembali ke daftar tour</a>
        <h2 class="mt-3 text-xl font-semibold text-[#1a2a3a]">Tambah Paket Tour</h2>
        <p class="mt-1 text-sm text-[#1a2a3a]/55">Isi informasi utama paket. Harga, itinerary, dan gallery dikelola pada modul terpisah.</p>
    </div>

    @include('admin.tours._form', [
        'tour' => $tour,
        'action' => route('admin.tours.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Tour',
    ])
</div>
@endsection
