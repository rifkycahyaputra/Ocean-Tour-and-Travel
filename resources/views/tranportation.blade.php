@extends('main')

@section('content')

<section class="relative h-[75vh] min-h-[560px] flex items-end overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img
            src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=1920&h=1080&fit=crop&q=90"
            alt="Premium Car Rental"
            class="w-full h-full object-cover"
            id="transport-hero-img">
        <div class="absolute inset-0 bg-gradient-to-t from-white via-white/45 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-white/75 via-white/20 to-transparent"></div>
    </div>

    <div class="relative z-20 w-full px-8 lg:px-16 pb-20 lg:pb-28">
        <div class="max-w-4xl">
            <div class="flex items-center gap-3 mb-3 tr-anim" style="animation-delay:0.1s">
                <div class="w-12 h-px bg-[#1a2a3a]"></div>
                <span class="font-sans text-[#1a2a3a] text-xs tracking-[0.25em] uppercase">Ocean Tour & Travel</span>
            </div>
            <h1 class="font-jakarta text-[#1a2a3a] leading-none mb-5 tr-anim" style="animation-delay:0.25s; font-size: clamp(3rem, 8vw, 6.5rem);">
                Rental <em class="text-[#c9a84c] not-italic">Mobil</em><br>Premium
            </h1>
            <p class="font-sans text-[#4a5a6a] text-base lg:text-lg max-w-lg leading-relaxed tr-anim" style="animation-delay:0.4s">
                Armada kendaraan premium dengan pengemudi profesional. siap mengantarkan Anda ke mana saja dengan nyaman, aman, dan penuh gaya.
            </p>

            <div class="flex flex-wrap items-center gap-4 mt-8 tr-anim" style="animation-delay:0.55s">
                <a href="#fleet"
                    class="group inline-flex items-center gap-3 bg-[#c9a84c] hover:bg-[#b8943d] text-white font-sans font-medium text-sm tracking-widest uppercase px-8 py-4 transition-all duration-300">
                    Lihat Armada
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
                <a href="#booking"
                    class="group inline-flex items-center gap-3 border border-[#1a2a3a]/25 hover:border-[#c9a84c] text-[#1a2a3a] font-sans font-medium text-sm tracking-widest uppercase px-8 py-4 transition-all duration-300">
                    Pesan Sekarang
                </a>
            </div>
        </div>
    </div>

    {{-- Quick stats bar --}}
    <div class="absolute bottom-0 right-0 z-20 hidden lg:flex tr-anim" style="animation-delay:0.8s">
        <div class="flex divide-x divide-[#1a2a3a]/10">
            <div class="bg-white/90 backdrop-blur-sm px-8 py-5 text-center">
                <div class="font-jakarta text-[#1a2a3a] text-2xl font-bold">20+</div>
                <div class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase mt-0.5">Armada</div>
            </div>
            <div class="bg-white/90 backdrop-blur-sm px-8 py-5 text-center">
                <div class="font-jakarta text-[#c9a84c] text-2xl font-bold">24/7</div>
                <div class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase mt-0.5">Siap Jemput</div>
            </div>
            <div class="bg-white/90 backdrop-blur-sm px-8 py-5 text-center">
                <div class="font-jakarta text-[#1a2a3a] text-2xl font-bold">100%</div>
                <div class="font-sans text-[#8a9aaa] text-xs tracking-widest uppercase mt-0.5">Terasuransi</div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- WHY RENT WITH US --}}
{{-- ============================================================ --}}
<section class="bg-white py-20 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-0.5 reveal">
            <div class="group flex flex-col items-center text-center p-8 lg:p-10 bg-[#f5f7fa] hover:bg-[#c9a84c] transition-all duration-500 cursor-default">
                <div class="w-12 h-12 bg-white border border-[#c9a84c]/30 flex items-center justify-center mb-5 group-hover:bg-[#1a2a3a] group-hover:border-[#1a2a3a] transition-all duration-500">
                    <svg class="w-6 h-6 text-[#c9a84c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h4 class="font-sans font-semibold text-[#1a2a3a] group-hover:text-white text-xs tracking-widest uppercase mb-2 transition-colors duration-300">Pengemudi Berlisensi</h4>
                <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-xs leading-relaxed transition-colors duration-300">Semua pengemudi berpengalaman, berlisensi resmi & ramah</p>
            </div>
            <div class="group flex flex-col items-center text-center p-8 lg:p-10 bg-[#f5f7fa] hover:bg-[#c9a84c] transition-all duration-500 cursor-default">
                <div class="w-12 h-12 bg-white border border-[#c9a84c]/30 flex items-center justify-center mb-5 group-hover:bg-[#1a2a3a] group-hover:border-[#1a2a3a] transition-all duration-500">
                    <svg class="w-6 h-6 text-[#c9a84c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="font-sans font-semibold text-[#1a2a3a] group-hover:text-white text-xs tracking-widest uppercase mb-2 transition-colors duration-300">Tepat Waktu</h4>
                <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-xs leading-relaxed transition-colors duration-300">Penjemputan & pengantaran selalu tepat waktu tanpa penundaan</p>
            </div>
            <div class="group flex flex-col items-center text-center p-8 lg:p-10 bg-[#f5f7fa] hover:bg-[#c9a84c] transition-all duration-500 cursor-default">
                <div class="w-12 h-12 bg-white border border-[#c9a84c]/30 flex items-center justify-center mb-5 group-hover:bg-[#1a2a3a] group-hover:border-[#1a2a3a] transition-all duration-500">
                    <svg class="w-6 h-6 text-[#c9a84c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                </div>
                <h4 class="font-sans font-semibold text-[#1a2a3a] group-hover:text-white text-xs tracking-widest uppercase mb-2 transition-colors duration-300">Harga Transparan</h4>
                <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-xs leading-relaxed transition-colors duration-300">Tidak ada biaya tersembunyi, semua sudah termasuk dalam paket</p>
            </div>
            <div class="group flex flex-col items-center text-center p-8 lg:p-10 bg-[#f5f7fa] hover:bg-[#c9a84c] transition-all duration-500 cursor-default">
                <div class="w-12 h-12 bg-white border border-[#c9a84c]/30 flex items-center justify-center mb-5 group-hover:bg-[#1a2a3a] group-hover:border-[#1a2a3a] transition-all duration-500">
                    <svg class="w-6 h-6 text-[#c9a84c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </div>
                <h4 class="font-sans font-semibold text-[#1a2a3a] group-hover:text-white text-xs tracking-widest uppercase mb-2 transition-colors duration-300">Support 24/7</h4>
                <p class="font-sans text-[#8a9aaa] group-hover:text-white/70 text-xs leading-relaxed transition-colors duration-300">Tim kami siap dihubungi kapan saja lewat WhatsApp & telepon</p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- FLEET SECTION --}}
{{-- ============================================================ --}}
<section id="fleet" class="bg-white py-10 pb-28 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 reveal">
            <div>
                <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">Pilihan Kendaraan</span>
                <h2 class="font-jakarta text-[#1a2a3a] mt-4 leading-tight" style="font-size: clamp(2.2rem, 5vw, 3.8rem);">
                    Armada <em class="text-[#c9a84c]">Premium</em> Kami
                </h2>
            </div>
            <p class="font-sans text-[#8a9aaa] text-sm max-w-xs leading-relaxed mt-4 md:mt-0">
                Pilih kendaraan sesuai kebutuhan perjalanan Anda, tersedia dengan atau tanpa pengemudi.
            </p>
        </div>

        @php($english = app()->getLocale() === 'en')
        <div class="flex flex-wrap gap-2 mb-12 reveal" id="fleet-tabs">
            <button onclick="filterFleet('all')" data-filter="all" class="fleet-tab active border px-6 py-2.5 text-xs uppercase tracking-widest">{{ $english ? 'All vehicles' : 'Semua kendaraan' }}</button>
            @foreach ($transports->pluck('category')->unique() as $category)
                <button onclick="filterFleet('{{ $category }}')" data-filter="{{ $category }}" class="fleet-tab border border-[#1a2a3a]/15 px-6 py-2.5 text-xs uppercase tracking-widest text-[#8a9aaa] hover:border-[#c9a84c] hover:text-[#c9a84c]">{{ __('transport.categories.'.$category) }}</button>
            @endforeach
        </div>
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6" id="fleet-grid">
            @forelse ($transports as $transport)
                <article class="fleet-card group flex h-full flex-col overflow-hidden rounded-2xl border border-[#1a2a3a]/10 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl reveal" data-type="{{ $transport->category }}">
                    <div class="relative aspect-[16/10] overflow-hidden bg-[#eef1f4]">
                        <img src="{{ $transport->image_url }}" alt="{{ $transport->name }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#1a2a3a]/55 to-transparent"></div>
                        @if($transport->badge)<div class="absolute left-4 top-4"><span class="rounded-full bg-[#c9a84c] px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-white shadow">{{ __('transport.badges.'.$transport->badge) }}</span></div>@endif
                        <span class="absolute bottom-4 left-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-semibold text-[#1a2a3a] shadow-sm">{{ __('transport.categories.'.$transport->category) }}</span>
                    </div>
                    <div class="flex flex-1 flex-col p-5 sm:p-6">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0"><h3 class="text-xl font-bold leading-snug text-[#1a2a3a]">{{ $transport->name }}</h3> @if ($transport->seat_capacity !== null)<p class="mt-1 text-xs font-medium text-[#8a9aaa]">{{ $transport->seat_capacity }} {{ $english ? 'seats' : 'kursi' }}</p> @endif</div>
                            <div class="shrink-0 rounded-xl bg-[#fbf8ef] px-3.5 py-2.5 sm:text-right"><p class="text-[10px] font-semibold uppercase tracking-wider text-[#8a9aaa]">{{ $english ? 'Full Day' : 'Sehari Penuh' }}</p><p class="mt-0.5 text-lg font-bold leading-tight text-[#a77e20]">{{ $transport->formattedPrice(app()->getLocale()) }}</p></div>
                        </div>
                        @if($transport->localizedDescription())<p class="mt-4 text-sm leading-relaxed text-[#4a5a6a]">{{ $transport->localizedDescription() }}</p> @endif
                        @if($transport->localizedFeatures())<ul class="mt-5 grid grid-cols-1 gap-2 border-t border-gray-100 pt-4 sm:grid-cols-2">@foreach($transport->localizedFeatures() as $feature)<li class="flex items-start gap-2 text-xs leading-relaxed text-[#4a5a6a]"><span aria-hidden="true" class="mt-0.5 text-[#b8943f]">&#10003;</span><span>{{ $feature }}</span></li>@endforeach</ul>@endif
                        <a href="#booking" aria-label="{{ $english ? 'Book '.$transport->name.' via WhatsApp' : 'Pesan '.$transport->name.' melalui WhatsApp' }}" onclick="document.getElementById('transport_id').value='{{ $transport->id }}'" class="mt-auto inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-lg bg-[#1a2a3a] px-4 py-3 text-xs font-semibold uppercase tracking-wider text-white transition-colors hover:bg-[#c9a84c] focus:outline-none focus:ring-2 focus:ring-[#c9a84c] focus:ring-offset-2 sm:mt-6">
                            <span>{{ $english ? 'Book via WhatsApp' : 'Pesan via WhatsApp' }}</span><span aria-hidden="true">&#8594;</span>
                        </a>
                    </div>
                </article>            @empty
                <div class="col-span-full py-16 text-center text-sm text-[#8a9aaa]">{{ $english ? 'No vehicles are available at the moment.' : 'Belum ada kendaraan yang tersedia.' }}</div>
            @endforelse
        </div>
        <div id="fleet-empty" class="hidden py-16 text-center"><p class="text-sm uppercase tracking-widest text-[#8a9aaa]">{{ $english ? 'No vehicles found' : 'Tidak ada kendaraan ditemukan' }}</p></div>    </div>
</section>

{{-- ============================================================ --}}
{{-- INCLUDED IN ALL PACKAGES --}}
{{-- ============================================================ --}}
<section class="bg-[#1a2a3a] py-24 px-8 lg:px-16 overflow-hidden relative">
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none overflow-hidden">
        <span class="font-jakarta text-white/[0.025] font-bold select-none" style="font-size: clamp(4rem, 14vw, 11rem); white-space: nowrap;">INCLUDED</span>
    </div>
    <div class="max-w-7xl mx-auto relative">
        <div class="text-center mb-16 reveal">
            <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">Sudah Termasuk</span>
            <h2 class="font-jakarta text-white mt-4 leading-tight" style="font-size: clamp(2rem, 4.5vw, 3.5rem);">
                Yang Sudah <em class="text-[#c9a84c]">Ada di Paket</em>
            </h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-0.5 reveal">
            <div class="group flex flex-col items-center text-center p-6 lg:p-8 border border-white/5 hover:border-[#c9a84c]/40 hover:bg-[#c9a84c]/5 transition-all duration-400">
                <svg class="w-8 h-8 text-[#c9a84c] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="font-sans text-white text-xs tracking-widest uppercase leading-tight">Pengemudi Profesional</span>
            </div>
            <div class="group flex flex-col items-center text-center p-6 lg:p-8 border border-white/5 hover:border-[#c9a84c]/40 hover:bg-[#c9a84c]/5 transition-all duration-400">
                <svg class="w-8 h-8 text-[#c9a84c] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                </svg>
                <span class="font-sans text-white text-xs tracking-widest uppercase leading-tight">Bahan Bakar Penuh</span>
            </div>
            <div class="group flex flex-col items-center text-center p-6 lg:p-8 border border-white/5 hover:border-[#c9a84c]/40 hover:bg-[#c9a84c]/5 transition-all duration-400">
                <svg class="w-8 h-8 text-[#c9a84c] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span class="font-sans text-white text-xs tracking-widest uppercase leading-tight">Asuransi Penumpang</span>
            </div>
            <div class="group flex flex-col items-center text-center p-6 lg:p-8 border border-white/5 hover:border-[#c9a84c]/40 hover:bg-[#c9a84c]/5 transition-all duration-400">
                <svg class="w-8 h-8 text-[#c9a84c] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="font-sans text-white text-xs tracking-widest uppercase leading-tight">Penjemputan Hotel</span>
            </div>
            
            <div class="group flex flex-col items-center text-center p-6 lg:p-8 border border-white/5 hover:border-[#c9a84c]/40 hover:bg-[#c9a84c]/5 transition-all duration-400">
                <svg class="w-8 h-8 text-[#c9a84c] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span class="font-sans text-white text-xs tracking-widest uppercase leading-tight">Dukungan 24/7</span>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- BOOKING FORM --}}
{{-- ============================================================ --}}
<section id="booking" class="bg-[#f5f7fa] py-28 px-8 lg:px-16">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-start">

        {{-- Left: Info --}}
        <div class="reveal">
            <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">Reservasi Mudah</span>
            <h2 class="font-jakarta text-[#1a2a3a] mt-4 mb-6 leading-tight" style="font-size: clamp(2.2rem, 4.5vw, 3.5rem);">
                Pesan Kendaraan<br><em class="text-[#c9a84c]">Sekarang</em>
            </h2>
            <div class="w-14 h-px bg-[#c9a84c] mb-8"></div>

            <p class="font-sans text-[#4a5a6a] leading-relaxed mb-10">
                Isi formulir di samping atau hubungi kami langsung via WhatsApp. Tim kami akan merespons dalam waktu kurang dari 1 jam.
            </p>

            {{-- Steps --}}
            <div class="space-y-6">
                <div class="flex items-start gap-5">
                    <div class="w-10 h-10 bg-[#c9a84c] flex items-center justify-center flex-shrink-0">
                        <span class="font-jakarta text-white font-bold text-sm">1</span>
                    </div>
                    <div>
                        <h4 class="font-sans font-semibold text-[#1a2a3a] text-sm tracking-wide mb-1">Isi Formulir</h4>
                        <p class="font-sans text-[#8a9aaa] text-xs leading-relaxed">Pilih kendaraan, tanggal, dan detail perjalanan Anda</p>
                    </div>
                </div>
                <div class="flex items-start gap-5">
                    <div class="w-10 h-10 bg-[#c9a84c] flex items-center justify-center flex-shrink-0">
                        <span class="font-jakarta text-white font-bold text-sm">2</span>
                    </div>
                    <div>
                        <h4 class="font-sans font-semibold text-[#1a2a3a] text-sm tracking-wide mb-1">Konfirmasi & Pembayaran</h4>
                        <p class="font-sans text-[#8a9aaa] text-xs leading-relaxed">Tim kami akan menghubungi untuk konfirmasi dan pembayaran</p>
                    </div>
                </div>
                <div class="flex items-start gap-5">
                    <div class="w-10 h-10 bg-[#c9a84c] flex items-center justify-center flex-shrink-0">
                        <span class="font-jakarta text-white font-bold text-sm">3</span>
                    </div>
                    <div>
                        <h4 class="font-sans font-semibold text-[#1a2a3a] text-sm tracking-wide mb-1">Siap Berangkat!</h4>
                        <p class="font-sans text-[#8a9aaa] text-xs leading-relaxed">Pengemudi kami siap menjemput Anda tepat waktu</p>
                    </div>
                </div>
            </div>

            {{-- WhatsApp Button --}}
            <a href="https://wa.me/6285111031831?text=Halo, saya ingin memesan kendaraan Ocean Tour"
                class="group inline-flex items-center gap-3 mt-10 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-sans font-medium text-sm tracking-widest uppercase px-8 py-4 transition-all duration-300">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                </svg>
                Chat via WhatsApp
            </a>
        </div>

        {{-- Right: Form --}}
        <div class="bg-white p-8 lg:p-10 shadow-sm reveal">
            @php($english = app()->getLocale() === 'en')
            <h3 class="font-jakarta mb-8 text-xl font-bold text-[#1a2a3a]">{{ $english ? 'Booking form' : 'Form Pemesanan' }}</h3>
            <form method="POST" action="{{ route('transportation.booking.whatsapp', ['locale' => app()->getLocale()]) }}" class="space-y-5">
                @csrf
                @if($errors->any())<div class="rounded bg-red-50 p-3 text-sm text-red-700">{{ $english ? 'Please review the booking details.' : 'Periksa kembali detail pemesanan.' }}<ul class="mt-2 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2"><div><label for="customer_name" class="mb-2 block text-xs uppercase tracking-widest">{{ $english ? 'Full name' : 'Nama lengkap' }} *</label><input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="120" autocomplete="name" class="w-full border border-[#1a2a3a]/10 bg-[#f5f7fa] px-4 py-3 text-sm"></div><div><label for="customer_phone" class="mb-2 block text-xs uppercase tracking-widest">WhatsApp *</label><input id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" required maxlength="30" type="tel" autocomplete="tel" class="w-full border border-[#1a2a3a]/10 bg-[#f5f7fa] px-4 py-3 text-sm"></div></div>
                <div><label for="transport_id" class="mb-2 block text-xs uppercase tracking-widest">{{ $english ? 'Select vehicle' : 'Pilih kendaraan' }} *</label><select id="transport_id" name="transport_id" required class="w-full border border-[#1a2a3a]/10 bg-[#f5f7fa] px-4 py-3 text-sm"><option value="">{{ $english ? '-- Select vehicle --' : '-- Pilih kendaraan --' }}</option>@foreach($transports as $transport)<option value="{{ $transport->id }}" @selected((string)old('transport_id')===(string)$transport->id)>{{ $transport->name }}@if($transport->seat_capacity !== null) · {{ $transport->seat_capacity }} {{ $english ? 'seats' : 'kursi' }}@endif · {{ $transport->formattedPrice(app()->getLocale()) }}/{{ $english ? 'Full Day' : 'Sehari Penuh' }}</option>@endforeach</select></div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2"><div><label for="start_date" class="mb-2 block text-xs uppercase tracking-widest">{{ $english ? 'Start date' : 'Tanggal mulai' }} *</label><input id="start_date" name="start_date" type="date" min="{{ now()->toDateString() }}" value="{{ old('start_date') }}" required class="w-full border border-[#1a2a3a]/10 bg-[#f5f7fa] px-4 py-3 text-sm"></div><div><label for="duration_days" class="mb-2 block text-xs uppercase tracking-widest">{{ $english ? 'Duration (days)' : 'Durasi (hari)' }} *</label><input id="duration_days" name="duration_days" type="number" min="1" max="30" value="{{ old('duration_days', 1) }}" required class="w-full border border-[#1a2a3a]/10 bg-[#f5f7fa] px-4 py-3 text-sm"></div></div>
                <div><label for="pickup_location" class="mb-2 block text-xs uppercase tracking-widest">{{ $english ? 'Pickup location' : 'Lokasi penjemputan' }} *</label><input id="pickup_location" name="pickup_location" value="{{ old('pickup_location') }}" required maxlength="500" class="w-full border border-[#1a2a3a]/10 bg-[#f5f7fa] px-4 py-3 text-sm"></div>
                <div><label for="notes" class="mb-2 block text-xs uppercase tracking-widest">{{ $english ? 'Additional notes' : 'Catatan tambahan' }}</label><textarea id="notes" name="notes" rows="3" maxlength="1000" class="w-full border border-[#1a2a3a]/10 bg-[#f5f7fa] px-4 py-3 text-sm">{{ old('notes') }}</textarea></div>
                <button type="submit" class="w-full bg-[#c9a84c] py-4 text-sm font-medium uppercase tracking-widest text-white transition-colors hover:bg-[#b8943d]">{{ $english ? 'Continue to WhatsApp' : 'Lanjutkan ke WhatsApp' }}</button>
            </form>
        </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- FAQ SECTION --}}
{{-- ============================================================ --}}
<section class="bg-white py-28 px-8 lg:px-16">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-16 reveal">
            <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">Pertanyaan Umum</span>
            <h2 class="font-jakarta text-[#1a2a3a] mt-4 leading-tight" style="font-size: clamp(2.2rem, 5vw, 3.5rem);">
                FAQ <em class="text-[#c9a84c]">Rental Mobil</em>
            </h2>
        </div>

        <div class="divide-y divide-[#1a2a3a]/8 reveal" id="faq-list">
            <div class="faq-item py-6 cursor-pointer group" onclick="toggleFaq(this)">
                <div class="flex items-center justify-between gap-6">
                    <h4 class="font-sans font-semibold text-[#1a2a3a] text-sm leading-relaxed pr-4">Apakah harga sudah termasuk pengemudi dan bahan bakar?</h4>
                    <div class="faq-icon w-8 h-8 border border-[#1a2a3a]/15 flex items-center justify-center flex-shrink-0 group-hover:border-[#c9a84c] transition-colors duration-300">
                        <svg class="w-4 h-4 text-[#c9a84c] transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                </div>
                <div class="faq-answer hidden mt-4 pr-14">
                    <p class="font-sans text-[#4a5a6a] text-sm leading-relaxed">Ya, semua paket rental sudah termasuk pengemudi profesional, dan bahan bakar penuh. Tidak ada biaya tersembunyi apapun.</p>
                </div>
            </div>

            <div class="faq-item py-6 cursor-pointer group" onclick="toggleFaq(this)">
                <div class="flex items-center justify-between gap-6">
                    <h4 class="font-sans font-semibold text-[#1a2a3a] text-sm leading-relaxed pr-4">Berapa jam operasional kendaraan per hari?</h4>
                    <div class="faq-icon w-8 h-8 border border-[#1a2a3a]/15 flex items-center justify-center flex-shrink-0 group-hover:border-[#c9a84c] transition-colors duration-300">
                        <svg class="w-4 h-4 text-[#c9a84c] transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                </div>
                <div class="faq-answer hidden mt-4 pr-14">
                    <p class="font-sans text-[#4a5a6a] text-sm leading-relaxed">Setiap paket harian mencakup 10 jam operasional (biasanya pukul 08.00â€“18.00 WITA). Overtime dapat disesuaikan dengan biaya tambahan Rp 50.000 per jam.</p>
                </div>
            </div>

            <div class="faq-item py-6 cursor-pointer group" onclick="toggleFaq(this)">
                <div class="flex items-center justify-between gap-6">
                    <h4 class="font-sans font-semibold text-[#1a2a3a] text-sm leading-relaxed pr-4">Apakah bisa menyewa kendaraan untuk airport transfer?</h4>
                    <div class="faq-icon w-8 h-8 border border-[#1a2a3a]/15 flex items-center justify-center flex-shrink-0 group-hover:border-[#c9a84c] transition-colors duration-300">
                        <svg class="w-4 h-4 text-[#c9a84c] transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                </div>
                <div class="faq-answer hidden mt-4 pr-14">
                    <p class="font-sans text-[#4a5a6a] text-sm leading-relaxed">Tentu! Kami menyediakan layanan airport transfer dari/ke Bandara Ngurah Rai Bali dengan harga spesial. Pengemudi akan menunggu di area kedatangan dengan name board.</p>
                </div>
            </div>

            <div class="faq-item py-6 cursor-pointer group" onclick="toggleFaq(this)">
                <div class="flex items-center justify-between gap-6">
                    <h4 class="font-sans font-semibold text-[#1a2a3a] text-sm leading-relaxed pr-4">Berapa minimal pemesanan dan bagaimana cara pembayaran?</h4>
                    <div class="faq-icon w-8 h-8 border border-[#1a2a3a]/15 flex items-center justify-center flex-shrink-0 group-hover:border-[#c9a84c] transition-colors duration-300">
                        <svg class="w-4 h-4 text-[#c9a84c] transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                </div>
                <div class="faq-answer hidden mt-4 pr-14">
                    <p class="font-sans text-[#4a5a6a] text-sm leading-relaxed">Minimal pemesanan adalah 1 hari. Pembayaran dapat dilakukan melalui transfer bank (BCA/Mandiri/BNI), tunai, atau QRIS. Deposit 30% diperlukan untuk mengkonfirmasi pemesanan.</p>
                </div>
            </div>

            <div class="faq-item py-6 cursor-pointer group" onclick="toggleFaq(this)">
                <div class="flex items-center justify-between gap-6">
                    <h4 class="font-sans font-semibold text-[#1a2a3a] text-sm leading-relaxed pr-4">Apakah pengemudi bisa berbahasa Inggris?</h4>
                    <div class="faq-icon w-8 h-8 border border-[#1a2a3a]/15 flex items-center justify-center flex-shrink-0 group-hover:border-[#c9a84c] transition-colors duration-300">
                        <svg class="w-4 h-4 text-[#c9a84c] transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                </div>
                <div class="faq-answer hidden mt-4 pr-14">
                    <p class="font-sans text-[#4a5a6a] text-sm leading-relaxed">Ya, semua pengemudi kami dapat berkomunikasi dalam Bahasa Inggris. Untuk paket premium (Fortuner, Alphard), kami menyediakan pengemudi yang fasih berbahasa Inggris dan berpengetahuan luas tentang destinasi wisata.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- CTA --}}
{{-- ============================================================ --}}
<section class="relative bg-[#f5f7fa] py-28 px-8 lg:px-16 overflow-hidden">
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none overflow-hidden">
        <span class="font-jakarta text-[#1a2a3a]/[0.03] font-bold select-none" style="font-size: clamp(5rem, 18vw, 14rem); white-space: nowrap;">DRIVE</span>
    </div>
    <div class="relative max-w-3xl mx-auto text-center reveal">
        <span class="font-sans text-[#c9a84c] text-xs tracking-[0.3em] uppercase">Butuh Bantuan?</span>
        <h2 class="font-jakarta text-[#1a2a3a] mt-5 mb-5 leading-tight" style="font-size: clamp(2rem, 5vw, 4rem);">
            Masih Ada<br><em class="text-[#c9a84c]">Pertanyaan?</em>
        </h2>
        <p class="font-sans text-[#8a9aaa] text-sm mb-10 max-w-md mx-auto leading-relaxed">
            Tim kami siap membantu Anda menemukan kendaraan yang tepat untuk setiap kebutuhan perjalanan.
        </p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="https://wa.me/6285111031831"
                class="group inline-flex items-center gap-3 bg-[#c9a84c] hover:bg-[#b8943d] text-white font-sans font-medium text-sm tracking-widest uppercase px-10 py-4 transition-all duration-300">
                Hubungi Kami
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
            <a href="{{ route('tours.index') }}"
                class="group inline-flex items-center gap-3 border border-[#1a2a3a]/20 hover:border-[#c9a84c] text-[#1a2a3a] font-sans font-medium text-sm tracking-widest uppercase px-10 py-4 transition-all duration-300">
                Lihat Tour Paket
            </a>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- STYLES --}}
{{-- ============================================================ --}}
<style>
    /* Hero animations */
    .tr-anim {
        opacity: 0;
        transform: translateY(28px);
        animation: trFadeUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @keyframes trFadeUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Scroll reveal */
    .reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.9s cubic-bezier(0.22, 1, 0.36, 1),
            transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .reveal.visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* Fleet card hover lift */
    .fleet-card {
        transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.4s ease;
    }

    .fleet-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 50px rgba(26, 42, 58, 0.10);
    }

    /* Filter tab active state */
    .fleet-tab.active {
        background: #c9a84c;
        color: white;
        border-color: #c9a84c;
    }

    /* Fleet card hidden state */
    .fleet-card.hidden-card {
        display: none;
    }

    /* FAQ open state */
    .faq-item.open .faq-answer {
        display: block;
    }

    .faq-item.open .faq-icon svg {
        transform: rotate(45deg);
    }

    .faq-item.open .faq-icon {
        border-color: #c9a84c;
        background: #c9a84c;
    }

    .faq-item.open .faq-icon svg {
        color: white;
    }
</style>

{{-- ============================================================ --}}
{{-- SCRIPTS --}}
{{-- ============================================================ --}}
<script>
    // Scroll reveal
    const reveals = document.querySelectorAll('.reveal');
    const revealObs = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
            if (e.isIntersecting) {
                setTimeout(() => e.target.classList.add('visible'), i * 80);
                revealObs.unobserve(e.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -60px 0px'
    });
    reveals.forEach(el => revealObs.observe(el));

    // Hero parallax
    const heroImg = document.getElementById('transport-hero-img');
    if (heroImg) {
        window.addEventListener('scroll', () => {
            const y = window.scrollY;
            if (y < window.innerHeight) {
                heroImg.style.transform = `translateY(${y * 0.25}px)`;
            }
        }, {
            passive: true
        });
    }

    // Fleet filter
    function filterFleet(type) {
        const cards = document.querySelectorAll('.fleet-card');
        const tabs = document.querySelectorAll('.fleet-tab');
        const empty = document.getElementById('fleet-empty');
        let visible = 0;

        tabs.forEach(t => {
            t.classList.remove('active');
            t.classList.add('border-[#1a2a3a]/15', 'text-[#8a9aaa]');
        });
        const activeTab = document.querySelector(`[data-filter="${type}"]`);
        if (activeTab) {
            activeTab.classList.add('active');
            activeTab.classList.remove('border-[#1a2a3a]/15', 'text-[#8a9aaa]');
        }

        cards.forEach(card => {
            if (type === 'all' || card.dataset.type === type) {
                card.classList.remove('hidden-card');
                visible++;
            } else {
                card.classList.add('hidden-card');
            }
        });

        empty.classList.toggle('hidden', visible > 0);
    }

    // FAQ accordion
    function toggleFaq(item) {
        const isOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item').forEach(el => el.classList.remove('open'));
        if (!isOpen) item.classList.add('open');
    }

    // Set minimum date to today
    const dateInput = document.querySelector('input[type="date"]');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.min = today;
    }
</script>

@endsection
