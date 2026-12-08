@if ($reviews->isEmpty())
    <p class="border border-[#1a2a3a]/10 bg-[#f5f7fa] px-6 py-12 text-center font-sans text-sm text-[#4a5a6a]">
        {{ __('reviews.empty') }}
    </p>
@else
    <div data-public-reviews>
        <div @class([
            'grid gap-4',
            'grid-flow-col auto-cols-[min(85%,24rem)] snap-x snap-mandatory overflow-x-auto pb-4 lg:grid-flow-row lg:auto-cols-auto lg:grid-cols-3' => $preview,
            'sm:grid-cols-2 lg:grid-cols-3' => ! $preview,
        ]) @if ($preview) data-lenis-prevent tabindex="0" role="region" aria-labelledby="home-testimonials-title" @endif>
            @foreach ($reviews as $review)
                @php
                    $name = $review->customer?->name ?: __('reviews.traveler');
                    $initials = Str::of($name)->squish()->explode(' ')->take(2)
                        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');
                    $comment = Str::squish($review->comment ?? '');
                    $excerpt = Str::limit($comment, 220);
                @endphp
                <article class="flex min-w-0 snap-start flex-col rounded-xl border border-[#1a2a3a]/10 border-b-2 border-b-[#c9a84c] bg-[#f5f7fa] p-5 shadow-sm sm:p-7">
                    <div class="flex items-center gap-3">
                        <span class="grid size-11 shrink-0 place-items-center rounded-full bg-[#1a2a3a] font-sans text-sm font-semibold text-[#e4c873]" aria-hidden="true">{{ $initials }}</span>
                        <div class="min-w-0 break-words">
                            <p class="font-jakarta text-sm font-bold text-[#1a2a3a]">{{ $name }}</p>
                            @if ($review->customer?->country)
                                <p class="text-xs text-[#4a5a6a]">{{ $review->customer->country }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-x-3 gap-y-1">
                        <span class="text-lg tracking-wide text-[#8b6914]" role="img" aria-label="{{ __('reviews.rating', ['rating' => $review->rating]) }}">
                            <span aria-hidden="true">@for ($star = 1; $star <= 5; $star++){{ $star <= $review->rating ? '★' : '☆' }}@endfor</span>
                        </span>
                        @if ($review->created_at)
                            <time class="text-xs text-[#4a5a6a]" datetime="{{ $review->created_at->toDateString() }}">{{ $review->created_at->locale(app()->getLocale())->translatedFormat('j M Y') }}</time>
                        @endif
                    </div>

                    @if ($comment !== '')
                        <p class="mt-3 break-words font-jakarta text-sm leading-relaxed text-[#1a2a3a]">{{ $excerpt }}</p>
                        @if ($excerpt !== $comment)
                            <button type="button" class="mt-2 self-start text-sm font-semibold text-[#70551d] underline underline-offset-4" data-review-comment aria-haspopup="dialog">{{ __('reviews.read_more') }}</button>
                            <template data-review-full-comment><p class="whitespace-pre-wrap break-words text-sm leading-relaxed text-[#1a2a3a]">{{ $review->comment }}</p></template>
                        @endif
                    @endif

                    @if ($review->media->isNotEmpty())
                        <div class="mt-4 flex gap-2 overflow-x-auto pb-1" data-lenis-prevent>
                            @foreach ($review->media as $media)
                                @if ($media->type === 'image')
                                    <a href="{{ $media->url }}" data-review-photo class="h-24 w-28 shrink-0 overflow-hidden rounded-md bg-white" aria-label="{{ __('reviews.open_photo', ['number' => $loop->iteration]) }}" aria-haspopup="dialog">
                                        <img src="{{ $media->thumbnail_url ?? $media->url }}" alt="" loading="lazy" decoding="async" class="size-full object-cover">
                                    </a>
                                @elseif ($media->type === 'video')
                                    <video class="h-24 w-36 shrink-0 rounded-md bg-[#1a2a3a] object-contain" controls preload="none" playsinline data-review-poster="{{ $media->thumbnail_url }}" aria-label="{{ __('reviews.video', ['number' => $loop->iteration]) }}">
                                        <source src="{{ $media->url }}" type="{{ $media->mime_type }}">
                                    </video>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-auto pt-5">
                        <p class="break-words border-t border-[#1a2a3a]/10 pt-3 font-jakarta text-xs font-semibold text-[#4a5a6a]">{{ $review->tour?->localized_name }}</p>
                    </div>
                </article>
            @endforeach
        </div>

        <dialog class="m-auto max-h-[90dvh] w-[calc(100%-2rem)] max-w-3xl overflow-y-auto rounded-xl bg-white p-4 shadow-xl backdrop:bg-[#1a2a3a]/80 sm:p-6" data-review-dialog data-lenis-prevent aria-label="{{ __('home.testimonial_badge') }}">
            <form method="dialog" class="mb-3 flex justify-end">
                <button class="rounded-md bg-[#1a2a3a] px-3 py-2 text-sm text-white" autofocus>{{ __('reviews.close') }}</button>
            </form>
            <div data-review-dialog-content></div>
        </dialog>
    </div>

    <script>
        (() => {
            const reviews = document.currentScript.previousElementSibling;
            const dialog = reviews.querySelector('[data-review-dialog]');
            const content = dialog.querySelector('[data-review-dialog-content]');

            reviews.addEventListener('click', event => {
                const trigger = event.target.closest('[data-review-photo], [data-review-comment]');
                if (!trigger || typeof dialog.showModal !== 'function') return;

                if (trigger.matches('[data-review-photo]')) {
                    if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
                    event.preventDefault();
                    const photo = document.createElement('img');
                    photo.src = trigger.href;
                    photo.alt = trigger.getAttribute('aria-label');
                    photo.className = 'mx-auto max-h-[75dvh] max-w-full object-contain';
                    content.replaceChildren(photo);
                } else {
                    const comment = trigger.closest('article').querySelector('[data-review-full-comment]');
                    content.replaceChildren(comment.content.cloneNode(true));
                }
                dialog.showModal();
            });

            dialog.addEventListener('close', () => content.replaceChildren());

            const videos = reviews.querySelectorAll('[data-review-poster]');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(entries => {
                    entries.filter(entry => entry.isIntersecting).forEach(({target}) => {
                        target.poster = target.dataset.reviewPoster;
                        observer.unobserve(target);
                    });
                });
                videos.forEach(video => observer.observe(video));
            } else {
                videos.forEach(video => { video.poster = video.dataset.reviewPoster; });
            }
        })();
    </script>
@endif
