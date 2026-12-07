<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourItinerary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourItineraryController extends Controller
{
    public function index(Tour $tour): View
    {
        $itinerariesByDay = $tour->itineraries()
            ->orderBy('day_number')
            ->orderBy('id')
            ->get()
            ->groupBy('day_number');

        return view('admin.tours.itinerary.index', [
            'tour' => $tour,
            'itinerariesByDay' => $itinerariesByDay,
        ]);
    }

    public function create(Tour $tour): View
    {
        $lastDay = $tour->itineraries()->max('day_number');
        $itinerary = new TourItinerary([
            'day_number' => max(1, (int) $lastDay),
        ]);

        return view('admin.tours.itinerary.create', [
            'tour' => $tour,
            'itinerary' => $itinerary,
        ]);
    }

    public function store(Request $request, Tour $tour): RedirectResponse
    {
        $tour->itineraries()->create($this->validatedItineraryData($request));

        return redirect()
            ->route('admin.tours.itinerary.index', $tour)
            ->with('status', 'Itinerary berhasil ditambahkan.');
    }

    public function edit(Tour $tour, TourItinerary $itinerary): View
    {
        $itinerary = $this->findItineraryForTour($tour, $itinerary);

        return view('admin.tours.itinerary.edit', [
            'tour' => $tour,
            'itinerary' => $itinerary,
        ]);
    }

    public function update(Request $request, Tour $tour, TourItinerary $itinerary): RedirectResponse
    {
        $itinerary = $this->findItineraryForTour($tour, $itinerary);
        $itinerary->update($this->validatedItineraryData($request));

        return redirect()
            ->route('admin.tours.itinerary.index', $tour)
            ->with('status', 'Itinerary berhasil diperbarui.');
    }

    public function destroy(Tour $tour, TourItinerary $itinerary): RedirectResponse
    {
        $this->findItineraryForTour($tour, $itinerary)->delete();

        return redirect()
            ->route('admin.tours.itinerary.index', $tour)
            ->with('status', 'Itinerary berhasil dihapus.');
    }

    private function findItineraryForTour(Tour $tour, TourItinerary $itinerary): TourItinerary
    {
        return $tour->itineraries()->whereKey($itinerary->getKey())->firstOrFail();
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedItineraryData(Request $request): array
    {
        return $request->validate([
            'day_number' => ['required', 'integer', 'min:1', 'max:127'],
            'title' => ['required', 'string', 'max:200'],
            'title_en' => ['sometimes', 'nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'description_en' => ['sometimes', 'nullable', 'string'],
        ], [], [
            'day_number' => 'hari perjalanan',
            'title' => 'judul aktivitas',
        ]);
    }
}
