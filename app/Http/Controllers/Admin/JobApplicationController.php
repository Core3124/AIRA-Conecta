<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Offer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JobApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $oferta = $request->input('oferta');
        $estado = $request->input('estado');

        $applications = JobApplication::with(['user', 'offer'])
            ->when($oferta, function ($query, $oferta) {
                $query->where('offer_id', $oferta);
            })
            ->when($estado, function ($query, $estado) {
                $query->where('status', $estado);
            })
            ->latest()
            ->get();

        $offers = Offer::orderBy('title')->get(['id', 'title', 'company']);

        return view('admin.postulaciones.index', compact('applications', 'offers', 'oferta', 'estado'));
    }

    public function update(Request $request, JobApplication $jobApplication): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(JobApplication::STATUSES)],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'in' => 'El estado elegido no es válido.',
        ], [
            'status' => 'estado',
        ]);

        $jobApplication->status = $validated['status'];
        $jobApplication->save();

        return Redirect::back()->with('success', 'El estado de la postulación se actualizó.');
    }
}