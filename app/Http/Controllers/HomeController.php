<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $recentOffers = Offer::open()
            ->latest()
            ->latest('id')
            ->take(4)
            ->get();

        return view('welcome', compact('recentOffers'));
    }
}