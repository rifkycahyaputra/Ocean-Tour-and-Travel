<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Transport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class ClientSideController extends Controller
{
    public function Home(): View
    {
        return view('home', ['reviews' => $this->publicReviews()->limit(3)->get()]);
    }

    public function About()
    {
        return View('about');
    }

    public function Transportation(): View
    {
        $transports = Transport::active()->orderBy('sort_order')->orderBy('id')->get();

        return view('tranportation', compact('transports'));
    }

    public function Testimonial(): View
    {
        return view('testimonial', ['reviews' => $this->publicReviews()->paginate(12)]);
    }

    private function publicReviews(): Builder
    {
        return Review::query()
            ->approved()
            ->with(['customer:id,name,country', 'tour:id,name,name_en', 'media'])
            ->latest('created_at')
            ->latest('id');
    }
}
