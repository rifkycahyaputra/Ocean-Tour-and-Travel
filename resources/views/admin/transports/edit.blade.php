@extends('layout.admin')

@section('title', 'Edit Kendaraan')

@section('content')
<div class="mx-auto max-w-4xl space-y-5 p-4 sm:p-6 lg:p-8">
    <a href="{{ route('admin.transports.index') }}" class="inline-flex min-h-10 items-center gap-2 rounded-lg text-sm font-medium text-gray-600 hover:text-[#1a2a3a] focus:outline-none focus:ring-2 focus:ring-[#c9a84c]/50"><span aria-hidden="true">←</span> Kembali ke armada</a>
    <div><p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#c9a84c]">{{ $transport->slug }}</p><h1 class="mt-2 text-2xl font-bold text-[#1a2a3a] sm:text-3xl">Edit {{ $transport->name }}</h1><p class="mt-2 text-sm text-gray-500">Perubahan harga IDR/USD disimpan terpisah. Mengosongkan USD akan menampilkan Price on Request untuk pengunjung English.</p></div>
    @include('admin.transports._form', ['action' => route('admin.transports.update', $transport), 'method' => 'PUT'])
</div>
@endsection
