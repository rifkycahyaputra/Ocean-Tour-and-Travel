<?php

namespace App\Http\Controllers;

use App\Models\Transport;
use Illuminate\View\View;

class ClientSideController extends Controller
{
    public function Home()
    {
        return View('home');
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

    public function Testimonial()
    {
        return View('testimonial');
    }
}
