<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\TourPrice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WhatsAppBookingController extends Controller
{
    public function store(Request $request, string $locale, int $tourId): RedirectResponse
    {
        abort_unless(in_array($locale, ['id', 'en'], true), 404);

        $tour = Tour::query()->active()->findOrFail($tourId);
        $validated = $request->validate([
            'participants' => ['required', 'integer', 'min:1', 'max:'.$tour->max_pax],
        ], [
            'participants.required' => __('tour_detail.validation.participants_required'),
            'participants.integer' => __('tour_detail.validation.participants_integer'),
            'participants.min' => __('tour_detail.validation.participants_min'),
            'participants.max' => __('tour_detail.validation.participants_max', ['max' => $tour->max_pax]),
        ]);

        $category = TourPrice::categoryForLocale($locale);

        $price = $tour->prices()->where('category', $category)->first();
        if (! $price || $price->amountForLocale($locale) === null) {
            throw ValidationException::withMessages([
                'booking' => __('tour.price_unavailable'),
            ]);
        }

        $phone = config('services.whatsapp.phone');
        if (! is_string($phone) || preg_match('/\A[1-9][0-9]{7,14}\z/', $phone) !== 1) {
            abort(503, 'WhatsApp booking is not configured.');
        }

        $participants = (int) $validated['participants'];
        $activeAmount = (float) $price->amountForLocale($locale);
        $total = $activeAmount * $participants;
        $formattedTotal = $price->formatAmountForLocale($total, $locale);
        $formattedUnitPrice = $price->formatAmountForLocale($activeAmount, $locale);
        $tourUrl = route('tours.show', ['locale' => $locale, 'slug' => $tour->slug]);
        $localizedTourName = $tour->localized_name;

        if ($locale === 'en') {
            $categoryLabel = $category === TourPrice::CATEGORY_WNI
                ? 'Indonesian citizen (WNI)'
                : 'Foreign visitor (WNA)';
            $message = implode("\n", [
                'Hello Ocean Tour, I would like to check availability and make a reservation.',
                'Tour package: '.$localizedTourName,
                'Customer category: '.$categoryLabel,
                'Participants: '.$participants,
                'Currency: USD',
                'Price per person: '.$formattedUnitPrice,
                'Number of participants: '.$participants,
                'Total price: '.$formattedTotal,
                'Tour details: '.$tourUrl,
            ]);
        } else {
            $categoryLabel = $category === TourPrice::CATEGORY_WNI
                ? 'WNI (Warga Negara Indonesia)'
                : 'WNA (Warga Negara Asing)';
            $message = implode("\n", [
                'Halo Ocean Tour, saya ingin menanyakan ketersediaan dan melakukan reservasi.',
                'Paket tour: '.$localizedTourName,
                'Kategori pelanggan: '.$categoryLabel,
                'Jumlah peserta: '.$participants,
                'Mata uang: IDR',
                'Harga per peserta: '.$formattedUnitPrice,
                'Total harga: '.$formattedTotal,
                'Detail tour: '.$tourUrl,
            ]);
        }

        return redirect()->away('https://wa.me/'.$phone.'?text='.rawurlencode($message));
    }
}
