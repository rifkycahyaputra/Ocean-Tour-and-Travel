@extends('layout.admin')

@section('title', 'Edit Tour')
@section('page-title', 'Edit Tour')

@section('content')
<div class="max-w-5xl mx-auto flex flex-col gap-6">
    <div>
        <a href="{{ route('admin.tours.index') }}" class="text-sm text-[#8a9aaa] hover:text-[#1a2a3a]">&larr; Kembali ke daftar tour</a>
        <h2 class="mt-3 text-xl font-semibold text-[#1a2a3a]">Edit {{ $tour->name }}</h2>
        <p class="mt-1 text-sm text-[#1a2a3a]/55">Perubahan di sini tidak mengubah harga, itinerary, atau gallery paket.</p>
        <a href="{{ route('admin.tours.pricing.edit', $tour) }}" class="mt-3 inline-flex rounded-lg border border-[#c9a84c] px-4 py-2 text-sm font-medium text-[#8a6b20] hover:bg-[#c9a84c]/10">Kelola Harga WNI/WNA</a>
        <a href="{{ route('admin.tours.itinerary.index', $tour) }}" class="ml-2 mt-3 inline-flex rounded-lg border border-[#d9dee5] px-4 py-2 text-sm font-medium text-[#1a2a3a] hover:bg-gray-50">Kelola Itinerary</a>
        <a href="{{ route('admin.tours.gallery.index', $tour) }}" class="ml-2 mt-3 inline-flex rounded-lg border border-[#d9dee5] px-4 py-2 text-sm font-medium text-[#1a2a3a] hover:bg-gray-50">Kelola Gallery</a>
    </div>

    @include('admin.tours._form', [
        'tour' => $tour,
        'action' => route('admin.tours.update', $tour),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
</div>
@endsection
