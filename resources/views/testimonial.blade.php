@extends('main')

@section('content')
<section class="bg-white px-8 pb-24 pt-36 lg:px-16" aria-labelledby="testimonials-title">
    <div class="mx-auto max-w-7xl">
        <header class="mb-12 text-center">
            <span class="font-sans text-xs uppercase tracking-[0.3em] text-[#c9a84c]">{{ __('home.testimonial_badge') }}</span>
            <h1 id="testimonials-title" class="mt-4 font-jakarta text-4xl leading-tight text-[#1a2a3a] md:text-6xl">
                {!! __('home.testimonial_title') !!}
            </h1>
        </header>

        @include('customer-reviews.public-cards', ['preview' => false])

        <div class="mt-8">{{ $reviews->links() }}</div>
    </div>
</section>
@endsection
