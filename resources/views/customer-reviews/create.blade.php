<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Share your experience | Ocean Tour</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f6f8] text-[#172b3d] antialiased">
    <main class="mx-auto max-w-3xl px-4 py-8 sm:px-6 sm:py-12">
        <a href="{{ route('home', ['locale' => 'en']) }}" class="text-sm font-semibold tracking-wide text-[#856b30]">OCEAN TOUR</a>
        <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-[0_20px_70px_-40px_rgba(20,42,62,.4)]">
            <div class="bg-[#14283a] px-5 py-7 text-white sm:px-9 sm:py-9">
                <p class="text-xs font-semibold uppercase tracking-[.22em] text-[#d7bc70]">Your trip, your story</p>
                <h1 class="mt-3 text-2xl font-semibold sm:text-3xl">How was your experience?</h1>
                <p class="mt-2 text-sm text-white/70">Your review helps other travelers choose their next journey.</p>
                <div class="mt-6 rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                    <p class="text-xs uppercase tracking-wider text-white/50">Tour package</p>
                    <p class="mt-1 font-semibold">{{ $tour->name_en ?: $tour->name }}</p>
                </div>
            </div>

            <form id="customer-review-form" method="POST" action="{{ route('customer-reviews.store', ['token' => $token], absolute: false) }}" enctype="multipart/form-data" class="space-y-7 p-5 sm:p-9">
                @csrf
                @if ($errors->any())
                    <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                        <p class="font-semibold">Please check your review and try again.</p>
                        <ul class="mt-2 list-inside list-disc space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="full_name" class="mb-2 block text-sm font-semibold">Full Name <span class="text-rose-600">*</span></label>
                        <input id="full_name" name="full_name" value="{{ old('full_name') }}" maxlength="120" autocomplete="name" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#c1a459] focus:ring-4 focus:ring-[#c1a459]/15" placeholder="Your name">
                        @error('full_name')<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="country" class="mb-2 block text-sm font-semibold">Country <span class="text-rose-600">*</span></label>
                        <input id="country" name="country" value="{{ old('country') }}" maxlength="80" autocomplete="country-name" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#c1a459] focus:ring-4 focus:ring-[#c1a459]/15" placeholder="Where are you from?">
                        @error('country')<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror
                    </div>
                </div>

                <fieldset>
                    <legend class="mb-2 text-sm font-semibold">Your rating <span class="text-rose-600">*</span></legend>
                    <div class="flex flex-row-reverse justify-end gap-1" aria-label="Choose a rating from one to five stars">
                        @foreach (range(5, 1) as $rating)
                            <input class="peer sr-only" id="rating-{{ $rating }}" type="radio" name="rating" value="{{ $rating }}" @checked((int) old('rating') === $rating) required>
                            <label for="rating-{{ $rating }}" aria-label="{{ $rating }} stars" class="cursor-pointer text-3xl text-slate-300 transition hover:text-[#c9a84c] peer-checked:text-[#c9a84c] peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-[#c9a84c]">★</label>
                        @endforeach
                    </div>
                    @error('rating')<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror
                </fieldset>

                <div>
                    @php($description = is_string(old('description')) ? old('description') : '')
                    <div class="mb-2 flex items-center justify-between gap-3">
                        <label for="description" class="text-sm font-semibold">Review Description <span class="text-rose-600">*</span></label>
                        <span id="description-count" class="text-xs text-slate-600">{{ mb_strlen($description) }} / 5,000 characters</span>
                    </div>
                    <textarea id="description" name="description" rows="5" minlength="10" maxlength="5000" required aria-describedby="description-hint description-count description-error" @error('description') aria-invalid="true" @enderror class="w-full resize-y rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-[#c1a459] focus:ring-4 focus:ring-[#c1a459]/15" placeholder="Tell other travelers what stood out about your tour...">{{ $description }}</textarea>
                    <p id="description-hint" class="mt-1 text-xs text-slate-600">At least 10 characters.</p>
                    <p id="description-error" class="mt-1 text-xs text-rose-700" aria-live="polite">{{ $errors->first('description') }}</p>
                </div>

                <section>
                    <div class="flex items-end justify-between gap-3">
                        <div><h2 class="text-sm font-semibold">Add photos</h2><p class="mt-1 text-xs text-slate-500">Optional · Up to 5 photos · 10 MB each</p></div>
                        <label for="images" class="cursor-pointer rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold hover:bg-slate-50">Choose photos</label>
                    </div>
                    <input class="sr-only" id="images" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
                    <div id="image-previews" class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3"></div>
                    @error('images')<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror
                    @foreach ($errors->get('images.*') as $messages)@foreach ($messages as $message)<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@endforeach @endforeach
                </section>

                <section>
                    <div class="flex items-end justify-between gap-3">
                        <div><h2 class="text-sm font-semibold">Add a video</h2></div>
                        <label for="video" class="cursor-pointer rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold hover:bg-slate-50">Choose video</label>
                    </div>
                    <input class="sr-only" id="video" name="video" type="file" accept="{{ $videoCompressionEnabled ? 'video/mp4,video/quicktime,video/webm' : 'video/mp4,.mp4' }}">
                    @if ($videoCompressionEnabled)
                        <p class="mt-1 text-xs text-slate-500">Optional · 1 video · Up to 50 MB and 30 seconds. Video is automatically optimized.</p>
                    @else
                        <p class="mt-1 text-xs text-slate-500">Optional · 1 MP4 video · Up to 10 MB. The original video is stored; codec and duration cannot be verified on this server.</p>
                    @endif
                    <div id="video-preview" class="mt-3"></div>
                    @error('video')<p class="mt-1 text-xs text-rose-700">{{ $message }}</p>@enderror
                </section>

                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm leading-5 text-slate-600">
                    <input type="checkbox" name="publication_consent" value="1" @checked(old('publication_consent')) required class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#14283a] focus:ring-[#c1a459]">
                    <span>I agree that Ocean Tour may publish my review, name, country, and uploaded media on its website. <span class="text-rose-600">*</span></span>
                </label>
                @error('publication_consent')<p class="-mt-5 text-xs text-rose-700">{{ $message }}</p>@enderror

                <div id="upload-progress-wrap" class="hidden" aria-live="polite">
                    <div class="mb-1 flex justify-between text-xs text-slate-500"><span>Uploading and preparing your review…</span><span id="upload-progress-label">0%</span></div>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100"><div id="upload-progress" class="h-full w-0 rounded-full bg-[#c9a84c] transition-[width]"></div></div>
                </div>
                <p id="upload-client-error" role="alert" class="hidden text-sm text-rose-700"></p>
                <button id="submit-review" type="submit" class="w-full rounded-xl bg-[#14283a] px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#14283a]/10 transition hover:bg-[#203b53] focus:outline-none focus:ring-4 focus:ring-[#14283a]/20">Submit review</button>
                <p class="text-center text-xs text-slate-400">Your review will be published after it passes automated validation.</p>
            </form>
        </div>
        <p class="mt-5 text-center text-xs text-slate-400">Secure review link · Ocean Tour</p>
    </main>

    <script>
        const imageInput = document.getElementById('images');
        const videoInput = document.getElementById('video');
        const imagePreviews = document.getElementById('image-previews');
        const videoPreview = document.getElementById('video-preview');
        const form = document.getElementById('customer-review-form');
        const description = document.getElementById('description');
        const descriptionCount = document.getElementById('description-count');
        const descriptionError = document.getElementById('description-error');
        const submitButton = document.getElementById('submit-review');
        const clientError = document.getElementById('upload-client-error');
        let imageFiles = [];
        let imageUrls = [];
        let videoUrl = null;

        function updateDescription() {
            const count = Array.from(description.value).length;
            const trimmedCount = Array.from(description.value.trim()).length;
            const tooShort = trimmedCount < description.minLength;
            const message = tooShort ? `Please enter at least ${description.minLength} characters.` : '';

            descriptionCount.textContent = `${count.toLocaleString('en')} / ${description.maxLength.toLocaleString('en')} characters`;
            descriptionError.textContent = message;
            description.setCustomValidity(message);
            if (tooShort) {
                description.setAttribute('aria-invalid', 'true');
            } else {
                description.removeAttribute('aria-invalid');
            }
        }

        description.addEventListener('input', updateDescription);
        description.addEventListener('invalid', updateDescription);

        function removeImage(index) {
            imageFiles.splice(index, 1);
            const transfer = new DataTransfer();
            imageFiles.forEach(file => transfer.items.add(file));
            imageInput.files = transfer.files;
            renderImages();
        }

        function renderImages() {
            imageUrls.forEach(url => URL.revokeObjectURL(url));
            imageUrls = [];
            imagePreviews.replaceChildren();
            imageFiles.forEach((file, index) => {
                const card = document.createElement('div');
                card.className = 'relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50';
                const image = document.createElement('img');
                const url = URL.createObjectURL(file);
                imageUrls.push(url);
                image.src = url;
                image.alt = file.name;
                image.className = 'aspect-square w-full object-cover';
                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'absolute right-2 top-2 rounded-full bg-white/95 px-2.5 py-1 text-xs font-semibold text-slate-700 shadow';
                remove.textContent = 'Remove';
                remove.addEventListener('click', () => removeImage(index));
                card.append(image, remove);
                imagePreviews.append(card);
            });
        }

        imageInput.addEventListener('change', () => {
            const selectedImages = [...imageInput.files];
            const overLimit = selectedImages.length > 5;
            imageFiles = selectedImages.slice(0, 5);
            const transfer = new DataTransfer();
            imageFiles.forEach(file => transfer.items.add(file));
            imageInput.files = transfer.files;
            if (overLimit) {
                clientError.textContent = 'You can attach up to five photos.';
                clientError.classList.remove('hidden');
            } else {
                clientError.classList.add('hidden');
            }
            renderImages();
        });

        videoInput.addEventListener('change', () => {
            if (videoUrl) URL.revokeObjectURL(videoUrl);
            videoUrl = null;
            const videoFile = videoInput.files[0] ?? null;
            videoPreview.replaceChildren();
            if (!videoFile) return;
            videoUrl = URL.createObjectURL(videoFile);
            const wrapper = document.createElement('div');
            wrapper.className = 'space-y-3 rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm';
            const preview = document.createElement('video');
            preview.src = videoUrl;
            preview.controls = true;
            preview.preload = 'none';
            preview.className = 'max-h-64 w-full rounded-lg bg-black';
            preview.setAttribute('aria-label', `Preview of ${videoFile.name}`);
            const details = document.createElement('div');
            details.className = 'flex items-center justify-between gap-3';
            const label = document.createElement('span');
            label.className = 'truncate text-slate-600';
            label.textContent = videoFile.name;
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'shrink-0 font-semibold text-rose-700';
            remove.textContent = 'Remove';
            remove.addEventListener('click', () => {
                videoInput.value = '';
                if (videoUrl) URL.revokeObjectURL(videoUrl);
                videoUrl = null;
                videoPreview.replaceChildren();
            });
            details.append(label, remove);
            wrapper.append(preview, details);
            videoPreview.append(wrapper);
        });

        form.addEventListener('submit', event => {
            updateDescription();
            if (!description.reportValidity()) {
                event.preventDefault();
                return;
            }
            if (!imageInput.files.length && !videoInput.files.length) return;

            event.preventDefault();
            if (submitButton.disabled) return;
            clientError.classList.add('hidden');
            const data = new FormData(form);
            const xhr = new XMLHttpRequest();
            xhr.open('POST', form.action);
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.responseType = 'json';
            const showError = (message, retry = true) => {
                clientError.textContent = message;
                clientError.classList.remove('hidden');
                document.getElementById('upload-progress-wrap').classList.add('hidden');
                submitButton.disabled = !retry;
                submitButton.textContent = 'Submit review';
            };
            xhr.upload.addEventListener('progress', event => {
                if (!event.lengthComputable) return;
                const percent = Math.round((event.loaded / event.total) * 100);
                document.getElementById('upload-progress-wrap').classList.remove('hidden');
                document.getElementById('upload-progress').style.width = `${percent}%`;
                document.getElementById('upload-progress-label').textContent = `${percent}%`;
            });
            xhr.addEventListener('load', () => {
                if (xhr.status === 201 && xhr.response?.redirect) {
                    window.location.assign(xhr.response.redirect);
                    return;
                }
                if (xhr.status === 422 && xhr.response?.errors) {
                    showError(Object.values(xhr.response.errors).flat().join(' '));
                    return;
                }
                const messages = {
                    404: 'This review link is unavailable. Please contact Ocean Tour.',
                    410: 'This review link has already been used.',
                    413: 'Your attachments are too large. Try sending fewer or smaller files.',
                    419: 'Your session expired. Reload this link and try again.',
                    429: 'Too many attempts. Wait a minute and try again.',
                };
                showError(messages[xhr.status] ?? 'We could not confirm your submission. Reload this link to check its status or contact Ocean Tour.', xhr.status !== 404 && xhr.status !== 410);
            });
            xhr.addEventListener('error', () => {
                showError('The connection was interrupted. Reload this link to check your submission status.');
            });
            submitButton.disabled = true;
            submitButton.textContent = 'Submitting…';
            xhr.send(data);
        });
    </script>
</body>
</html>
