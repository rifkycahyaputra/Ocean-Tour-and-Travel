<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourPrice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TourController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $search = is_string($search) ? trim($search) : '';

        $tours = Tour::query()
            ->withCount(['prices', 'itineraries', 'galleries', 'reviews'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('name_en', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%')
                        ->orWhere('destination', 'like', '%'.$search.'%');
                });
            })
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tours.index', [
            'tours' => $tours,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.tours.create', [
            'tour' => new Tour([
                'destination' => 'bali',
                'duration' => '1 Day',
                'max_pax' => 10,
                'rating' => 5.0,
                'is_active' => false,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedTourData($request);

        $tour = Tour::create([
            ...$validated,
            'price' => 0,
            'original_price' => null,
        ]);

        return redirect()
            ->route('admin.tours.edit', $tour)
            ->with('status', 'Tour berhasil dibuat. Atur harga WNI/WNA pada modul Pricing saat tersedia.');
    }

    public function edit(Tour $tour): View
    {
        return view('admin.tours.edit', [
            'tour' => $tour,
        ]);
    }

    public function editPricing(Tour $tour): View
    {
        $prices = $tour->prices()
            ->whereIn('category', [TourPrice::CATEGORY_WNI, TourPrice::CATEGORY_WNA])
            ->get()
            ->keyBy('category');

        return view('admin.tours.pricing', [
            'tour' => $tour,
            'prices' => $prices,
        ]);
    }

    public function updatePricing(Request $request, Tour $tour): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'prices' => ['required', 'array:wni,wna'],
            'prices.wni' => ['sometimes', 'array:amount,original_amount'],
            'prices.wni.amount' => ['present_with:prices.wni', 'nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'prices.wni.original_amount' => ['present_with:prices.wni', 'nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'prices.wna' => ['sometimes', 'array:amount_usd,original_amount_usd'],
            'prices.wna.amount_usd' => ['present_with:prices.wna', 'nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'prices.wna.original_amount_usd' => ['present_with:prices.wna', 'nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
        ], [
            'prices.*.*.decimal' => 'Harga harus memiliki maksimal dua angka desimal.',
            'prices.*.*.max' => 'Harga melebihi batas maksimum yang dapat disimpan.',
        ]);

        $validator->after(function ($validator) use ($request): void {
            foreach ([
                TourPrice::CATEGORY_WNI => ['amount', 'original_amount'],
                TourPrice::CATEGORY_WNA => ['amount_usd', 'original_amount_usd'],
            ] as $category => [$amountField, $originalField]) {
                if (! $request->has("prices.{$category}")) {
                    continue;
                }

                $amount = $request->input("prices.{$category}.{$amountField}");
                $originalAmount = $request->input("prices.{$category}.{$originalField}");

                if ($amount !== null && $amount !== '' && $this->compareDecimalStrings((string) $amount, '0') <= 0) {
                    $validator->errors()->add("prices.{$category}.{$amountField}", 'Harga jual harus lebih besar dari nol.');
                }

                if ($originalAmount !== null && $originalAmount !== '') {
                    if ($amount === null || $amount === '') {
                        $validator->errors()->add("prices.{$category}.{$originalField}", 'Harga original memerlukan harga jual.');
                    } elseif ($this->compareDecimalStrings((string) $originalAmount, (string) $amount) <= 0) {
                        $validator->errors()->add("prices.{$category}.{$originalField}", 'Harga original harus lebih besar daripada harga jual.');
                    }
                }
            }
        });

        $validated = $validator->validate();

        DB::transaction(function () use ($tour, $validated): void {
            $lockedTour = Tour::query()->lockForUpdate()->findOrFail($tour->getKey());

            if (isset($validated['prices'][TourPrice::CATEGORY_WNI])) {
                $priceData = $validated['prices'][TourPrice::CATEGORY_WNI];
                $amount = $priceData['amount'];

                if ($amount === null || $amount === '') {
                    $lockedTour->prices()->where('category', TourPrice::CATEGORY_WNI)->delete();
                } else {
                    $lockedTour->prices()->updateOrCreate(
                        ['category' => TourPrice::CATEGORY_WNI],
                        [
                            'amount' => $amount,
                            'original_amount' => ($priceData['original_amount'] ?? '') === '' ? null : $priceData['original_amount'],
                        ],
                    );
                }
            }

            if (isset($validated['prices'][TourPrice::CATEGORY_WNA])) {
                $priceData = $validated['prices'][TourPrice::CATEGORY_WNA];
                $amountUsd = ($priceData['amount_usd'] ?? '') === '' ? null : $priceData['amount_usd'];
                $originalAmountUsd = ($priceData['original_amount_usd'] ?? '') === '' ? null : $priceData['original_amount_usd'];
                $existingWnaPrice = $lockedTour->prices()->where('category', TourPrice::CATEGORY_WNA)->first();

                if ($existingWnaPrice !== null) {
                    $existingWnaPrice->update([
                        'amount_usd' => $amountUsd,
                        'original_amount_usd' => $originalAmountUsd,
                    ]);
                } elseif ($amountUsd !== null || $originalAmountUsd !== null) {
                    $lockedTour->prices()->create([
                        'category' => TourPrice::CATEGORY_WNA,
                        'amount' => null,
                        'amount_usd' => $amountUsd,
                        'original_amount_usd' => $originalAmountUsd,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.tours.pricing.edit', $tour)
            ->with('status', 'Harga WNI dan WNA berhasil diperbarui. Status tour tidak berubah.');
    }

    public function update(Request $request, Tour $tour): RedirectResponse
    {
        $tour->update($this->validatedTourData($request, $tour));

        return redirect()
            ->route('admin.tours.index')
            ->with('status', 'Perubahan tour berhasil disimpan. Data harga dan relasi tetap dipertahankan.');
    }

    public function updateStatus(Request $request, Tour $tour): RedirectResponse
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $tour->update([
            'is_active' => (bool) $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.tours.index', $request->query())
            ->with('status', $tour->is_active ? 'Tour diaktifkan.' : 'Tour dinonaktifkan.');
    }

    public function destroy(Tour $tour): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($tour): bool {
            $lockedTour = Tour::query()->lockForUpdate()->findOrFail($tour->getKey());

            if (
                $lockedTour->prices()->exists()
                || $lockedTour->itineraries()->exists()
                || $lockedTour->galleries()->exists()
                || $lockedTour->reviews()->exists()
            ) {
                return false;
            }

            $lockedTour->delete();

            return true;
        });

        if (! $deleted) {
            return redirect()
                ->route('admin.tours.index')
                ->withErrors([
                    'delete' => 'Tour tidak dapat dihapus karena memiliki data harga, itinerary, gallery, atau review. Nonaktifkan tour untuk menyembunyikannya tanpa menghapus data terkait.',
                ]);
        }

        return redirect()
            ->route('admin.tours.index')
            ->with('status', 'Tour berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedTourData(Request $request, ?Tour $tour = null): array
    {
        $slugRule = Rule::unique('tours', 'slug');
        if ($tour !== null) {
            $slugRule->ignore($tour->getKey());
        }

        return $request->validate([
            'name' => [$tour === null ? 'required' : 'sometimes', 'string', 'max:200'],
            'name_en' => ['sometimes', 'nullable', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:220', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $slugRule],
            'destination' => ['required', Rule::in(['bali', 'lombok', 'gili'])],
            'short_description' => [$tour === null ? 'required' : 'sometimes', 'string', 'max:500'],
            'short_description_en' => ['sometimes', 'nullable', 'string', 'max:500'],
            'description' => ['sometimes', 'nullable', 'string'],
            'description_en' => ['sometimes', 'nullable', 'string'],
            'image_url' => ['required', 'url', 'max:500'],
            'duration' => [$tour === null ? 'required' : 'sometimes', 'string', 'max:50'],
            'duration_en' => ['sometimes', 'nullable', 'string', 'max:50'],
            'max_pax' => ['required', 'integer', 'min:1', 'max:127'],
            'badge' => ['sometimes', 'nullable', 'string', 'max:50'],
            'badge_en' => ['sometimes', 'nullable', 'string', 'max:50'],
            'includes' => [$tour === null ? 'required' : 'sometimes', 'string', 'max:500'],
            'includes_en' => ['sometimes', 'nullable', 'string', 'max:500'],
            'excludes' => ['sometimes', 'nullable', 'string', 'max:500'],
            'excludes_en' => ['sometimes', 'nullable', 'string', 'max:500'],
            'rating' => ['required', 'numeric', 'between:0,5'],
            'is_active' => ['required', 'boolean'],
        ], [], [
            'short_description' => 'deskripsi singkat',
            'image_url' => 'URL gambar utama',
            'max_pax' => 'batas peserta',
            'is_active' => 'status tour',
        ]);
    }

    private function compareDecimalStrings(string $left, string $right): int
    {
        $leftParts = explode('.', $left, 2);
        $rightParts = explode('.', $right, 2);
        $leftWhole = $leftParts[0];
        $leftFraction = $leftParts[1] ?? '';
        $rightWhole = $rightParts[0];
        $rightFraction = $rightParts[1] ?? '';

        $leftWhole = ltrim($leftWhole, '0') ?: '0';
        $rightWhole = ltrim($rightWhole, '0') ?: '0';

        if (strlen($leftWhole) !== strlen($rightWhole)) {
            return strlen($leftWhole) <=> strlen($rightWhole);
        }

        $wholeComparison = strcmp($leftWhole, $rightWhole);
        if ($wholeComparison !== 0) {
            return $wholeComparison <=> 0;
        }

        $leftFraction = str_pad($leftFraction, 2, '0');
        $rightFraction = str_pad($rightFraction, 2, '0');

        return strcmp(substr($leftFraction, 0, 2), substr($rightFraction, 0, 2)) <=> 0;
    }
}
