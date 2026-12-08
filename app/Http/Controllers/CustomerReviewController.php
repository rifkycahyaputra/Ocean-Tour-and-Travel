<?php

namespace App\Http\Controllers;

use App\Contracts\CustomerReviewMediaProcessor;
use App\Exceptions\ReviewMediaProcessingException;
use App\Models\Customer;
use App\Models\CustomerReviewLink;
use App\Models\Review;
use App\Models\ReviewHelpfulVote;
use App\Models\Tour;
use App\Services\ReviewMediaStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class CustomerReviewController extends Controller
{
    public function create(string $token, CustomerReviewMediaProcessor $mediaProcessor): Response
    {
        $link = $this->availableLink($token);

        return response()->view('customer-reviews.create', [
            'tour' => $link->tour,
            'token' => $token,
            'videoCompressionEnabled' => $mediaProcessor->supportsVideoCompression(),
        ])->header('Referrer-Policy', 'no-referrer')
            ->header('Cache-Control', 'no-store, private')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function store(Request $request, string $token, ReviewMediaStorage $mediaStorage, CustomerReviewMediaProcessor $mediaProcessor): RedirectResponse|JsonResponse
    {
        $stage = 'link_lookup';
        $context = ['submission_id' => $request->attributes->get('review_submission_id')];
        $storedMedia = [];

        try {
            $link = $this->availableLink($token);
            $context['review_link_id'] = $link->id;
            Log::debug('Customer review link accepted.', $context);
            $stage = 'validation';
            $validated = $this->validateSubmission($request, $mediaProcessor);
            Log::debug('Customer review validation passed.', $context);

            $stage = 'media_storage';
            if ($request->hasFile('images') || $request->hasFile('video')) {
                $storedMedia = $mediaStorage->store(array_values($request->file('images') ?? []), $request->file('video'));
            }
            Log::debug('Customer review media prepared.', $context + ['media_count' => count($storedMedia)]);

            $stage = 'transaction_start';
            $review = DB::transaction(function () use ($link, $validated, $storedMedia, $context, &$stage): ?Review {
                $stage = 'link_lock';
                $lockedLink = CustomerReviewLink::query()->lockForUpdate()->findOrFail($link->id);
                if ($lockedLink->used_at !== null) {
                    return null;
                }
                abort_unless($lockedLink->tour?->is_active, 404);

                $stage = 'customer_insert';
                $customer = Customer::query()->create([
                    'name' => $validated['full_name'],
                    'email' => null,
                    'country' => $validated['country'],
                ]);
                $stage = 'review_insert';
                $review = $lockedLink->tour->reviews()->create([
                    'customer_id' => $customer->id,
                    'rating' => $validated['rating'],
                    'comment' => $validated['description'],
                    'is_approved' => true,
                    'customer_review_link_id' => $lockedLink->id,
                    'publication_consent_at' => now(),
                    'admin_seen_at' => null,
                ]);

                $stage = 'media_insert';
                foreach ($storedMedia as $media) {
                    $review->media()->create($media);
                }

                $stage = 'link_consume';
                $lockedLink->forceFill(['used_at' => now()])->save();
                $stage = 'transaction_commit';
                Log::debug('Customer review writes ready to commit.', $context);

                return $review;
            });

            abort_if($review === null, 410);
        } catch (ValidationException $exception) {
            Log::notice('Customer review validation rejected.', $context + [
                'failed_fields' => array_values(array_unique(array_map(
                    static fn (string $field): string => str_starts_with($field, 'images.') ? 'images.*' : $field,
                    array_keys($exception->errors()),
                ))),
            ]);

            if ($request->expectsJson()) {
                return response()->json(['errors' => $exception->errors()], 422);
            }

            return redirect()->route('customer-reviews.create', $token)->withInput()->withErrors($exception->errors());
        } catch (Throwable $exception) {
            $details = ['stage' => $stage, 'exception_class' => $exception::class];
            if ($exception instanceof QueryException) {
                $details['sqlstate'] = $exception->errorInfo[0] ?? null;
                $details['driver_code'] = $exception->errorInfo[1] ?? null;
            }

            $status = match (true) {
                $exception instanceof ModelNotFoundException => 404,
                $exception instanceof HttpExceptionInterface => $exception->getStatusCode(),
                default => 500,
            };
            if ($status < 500) {
                Log::notice('Customer review link rejected.', $context + $details + ['status' => $status]);
                $this->cleanUpSubmissionMedia($mediaStorage, $storedMedia, $context);
                throw $exception;
            }

            Log::error('Customer review submission failed.', $context + $details);
            $this->cleanUpSubmissionMedia($mediaStorage, $storedMedia, $context);
            $message = $exception instanceof ReviewMediaProcessingException
                ? $exception->getMessage()
                : 'We could not confirm your review submission. Reload this link to check its status or contact Ocean Tour.';

            if ($request->expectsJson()) {
                return response()->json(['errors' => ['review' => [$message]]], $exception instanceof ReviewMediaProcessingException ? 422 : 500);
            }

            return redirect()->route('customer-reviews.create', $token)->withInput()->withErrors(['review' => $message]);
        }

        Log::info('Customer review published.', $context + ['review_id' => $review->id]);
        session()->flash('reviewTourName', $link->tour->name_en ?: $link->tour->name);

        return $request->expectsJson()
            ? response()->json(['redirect' => route('customer-reviews.success', absolute: false)], 201)
            : redirect()->route('customer-reviews.success');
    }

    private function validateSubmission(Request $request, CustomerReviewMediaProcessor $mediaProcessor): array
    {
        foreach (['full_name', 'country', 'description'] as $field) {
            $value = $request->input($field);
            if (is_string($value)) {
                $request->merge([$field => trim(strip_tags($value))]);
            }
        }

        $videoCompressionEnabled = $request->hasFile('video') && $mediaProcessor->supportsVideoCompression();
        $videoRules = $videoCompressionEnabled
            ? ['nullable', 'file', 'mimetypes:video/mp4,video/quicktime,video/webm', 'max:51200']
            : ['nullable', 'file', 'mimetypes:video/mp4', 'mimes:mp4', 'extensions:mp4', 'max:10240'];

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'country' => ['required', 'string', 'min:2', 'max:80'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'publication_consent' => ['accepted'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'video' => $videoRules,
        ]);

        if ($request->hasFile('video') && ! $videoCompressionEnabled
            && ! $mediaProcessor->isValidDirectMp4($request->file('video'))) {
            throw ValidationException::withMessages([
                'video' => 'Please upload a valid MP4 video no larger than 10 MB.',
            ]);
        }

        return $validated;
    }

    private function cleanUpSubmissionMedia(ReviewMediaStorage $mediaStorage, array $storedMedia, array $context): void
    {
        if ($storedMedia === []) {
            return;
        }

        try {
            $mediaStorage->deleteStored($storedMedia);
        } catch (Throwable $exception) {
            Log::error('Customer review media cleanup failed.', $context + ['exception_class' => $exception::class]);
        }
    }

    public function success(): View
    {
        return view('customer-reviews.success', ['tourName' => session('reviewTourName')]);
    }

    public function index(string $locale, string $slug, Request $request): View
    {
        $tour = Tour::query()->active()->where('slug', $slug)->firstOrFail();
        $filters = $request->validate(['filter' => ['nullable', 'in:all,5,4,3,2,1,with_photos,with_videos']]);
        $filter = $filters['filter'] ?? 'all';
        $approved = Review::query()->approved()->where('tour_id', $tour->id);
        $distribution = (clone $approved)->selectRaw('rating, COUNT(*) as aggregate')->groupBy('rating')->pluck('aggregate', 'rating');
        $total = (clone $approved)->count();
        $average = (clone $approved)->avg('rating');
        $reviews = (clone $approved)
            ->with(['customer:id,name,country', 'media'])
            ->withCount('helpfulVotes')
            ->when(is_numeric($filter), fn (Builder $query) => $query->where('rating', (int) $filter))
            ->when($filter === 'with_photos', fn (Builder $query) => $query->whereHas('media', fn (Builder $media) => $media->where('type', 'image')))
            ->when($filter === 'with_videos', fn (Builder $query) => $query->whereHas('media', fn (Builder $media) => $media->where('type', 'video')))
            ->latest('created_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('customer-reviews.index', [
            'tour' => $tour,
            'reviews' => $reviews,
            'filter' => $filter,
            'averageRating' => $average,
            'totalReviews' => $total,
            'ratingDistribution' => collect(range(1, 5))->mapWithKeys(fn (int $rating): array => [$rating => (int) ($distribution[$rating] ?? 0)]),
        ]);
    }

    public function helpful(Request $request, Review $review): RedirectResponse
    {
        abort_unless($review->is_approved, 404);
        $voter = $request->cookie('customer_review_voter');
        $hasCookieIdentity = is_string($voter) && preg_match('/^[A-Za-z0-9_-]{40,80}$/', $voter) === 1;
        if (! $hasCookieIdentity) {
            $voter = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
        }
        $identity = $hasCookieIdentity ? 'cookie:'.$voter : 'client:'.$request->ip().'|'.$request->userAgent();
        $voterHash = hash_hmac('sha256', $identity, (string) config('app.key'));
        $inserted = ReviewHelpfulVote::query()->insertOrIgnore([
            'review_id' => $review->id,
            'voter_hash' => $voterHash,
            'created_at' => now(),
        ]);

        return redirect()->back()
            ->with('helpfulStatus', $inserted === 1 ? 'Thanks for your feedback.' : 'You already marked this review helpful.')
            ->withCookie(cookie('customer_review_voter', $voter, 525600, '/', null, $request->isSecure(), true, false, 'lax'));
    }

    private function availableLink(string $token): CustomerReviewLink
    {
        $link = CustomerReviewLink::query()->with('tour')->where('token_hash', hash('sha256', $token))->firstOrFail();
        abort_if($link->used_at !== null, 410);
        abort_unless($link->tour?->is_active, 404);

        return $link;
    }
}
