@extends('layout.admin')

@section('title', 'Tambah Itinerary')
@section('page-title', 'Tambah Itinerary')

@section('content')
<div class="mx-auto flex max-w-3xl flex-col gap-6">
    <div>
        <a href="{{ route('admin.tours.itinerary.index', $tour) }}" class="text-sm text-[#8a9aaa] hover:text-[#1a2a3a]">&larr; Kembali ke itinerary</a>
        <h2 class="mt-3 text-xl font-semibold text-[#1a2a3a]">Tambah Aktivitas — {{ $tour->name }}</h2>
    </div>

    @include('admin.tours.itinerary._form', [
        'tour' => $tour,
        'itinerary' => $itinerary,
        'action' => route('admin.tours.itinerary.store', $tour),
        'method' => 'POST',
        'submitLabel' => 'Tambah Aktivitas',
    ])
</div>
@endsection
