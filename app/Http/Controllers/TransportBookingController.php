<?php

namespace App\Http\Controllers;

use App\Models\Transport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransportBookingController extends Controller
{
    public function store(Request $request, string $locale): RedirectResponse
    {
        abort_unless(in_array($locale, ['id', 'en'], true), 404);

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'transport_id' => ['required', 'integer', Rule::exists('transports', 'id')->where('is_active', true)],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:30'],
            'pickup_location' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $transport = Transport::active()->findOrFail($validated['transport_id']);
        $price = $locale === 'en'
            ? ($transport->price_usd === null ? 'USD price on request; this is not a final booking price.' : 'USD '.number_format((float) $transport->price_usd, 2, '.', ','))
            : 'IDR '.number_format((float) $transport->price_per_day, 0, ',', '.');
        $capacity = $transport->seat_capacity === null
            ? ''
            : ($locale === 'en' ? "\nSeats: {$transport->seat_capacity}" : "\nKapasitas: {$transport->seat_capacity} kursi");
        $message = $locale === 'en'
            ? "Transport booking request\nName: {$validated['customer_name']}\nWhatsApp: {$validated['customer_phone']}\nVehicle: {$transport->name}{$capacity}\nPrice/day: {$price}\nStart date: {$validated['start_date']}\nDuration: {$validated['duration_days']} days\nPickup: {$validated['pickup_location']}\nNotes: ".($validated['notes'] ?? '-')
            : "Permintaan pemesanan transportasi\nNama: {$validated['customer_name']}\nWhatsApp: {$validated['customer_phone']}\nKendaraan: {$transport->name}{$capacity}\nHarga/hari: {$price}\nTanggal mulai: {$validated['start_date']}\nDurasi: {$validated['duration_days']} hari\nPenjemputan: {$validated['pickup_location']}\nCatatan: ".($validated['notes'] ?? '-');

        $phone = preg_replace('/\D+/', '', (string) config('services.whatsapp.transport_phone', '6285111031831'));

        return redirect()->away('https://wa.me/'.$phone.'?text='.rawurlencode($message));
    }
}
