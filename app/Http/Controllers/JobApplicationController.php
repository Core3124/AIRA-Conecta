<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class JobApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = $request->user()
            ->jobApplications()
            ->with('offer')
            ->latest()
            ->get();

        return view('postulaciones', compact('applications'));
    }

    public function store(Request $request, Offer $offer): RedirectResponse
    {
        if (! $offer->isOpen()) {
            return Redirect::route('ofertas.index')->with('status', 'offer-closed');
        }

        $application = $request->user()
            ->jobApplications()
            ->firstOrCreate(['offer_id' => $offer->id]);

        $status = $application->wasRecentlyCreated ? 'application-sent' : 'application-exists';

        return Redirect::route('ofertas.index')->with('status', $status);
    }
}