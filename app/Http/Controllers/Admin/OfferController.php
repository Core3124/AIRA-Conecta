<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $estado = $request->input('estado');

        $offers = Offer::withCount('jobApplications')
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%")
                        ->orWhere('specialty', 'like', "%{$search}%");
                });
            })
            ->when(in_array($estado, [Offer::STATUS_OPEN, Offer::STATUS_CLOSED], true), function ($query) use ($estado) {
                $query->where('status', $estado);
            })
            ->latest()
            ->get();

        return view('admin.ofertas.index', compact('offers', 'search', 'estado'));
    }

    public function create(): View
    {
        return view('admin.ofertas.formulario', [
            'offer' => new Offer(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Offer::create($this->validated($request));

        return Redirect::route('admin.ofertas.index')->with('success', '¡Oferta creada exitosamente!');
    }

    public function edit(Offer $offer): View
    {
        return view('admin.ofertas.formulario', [
            'offer' => $offer,
        ]);
    }

    public function update(Request $request, Offer $offer): RedirectResponse
    {
        $offer->update($this->validated($request));

        return Redirect::route('admin.ofertas.index')->with('success', 'Oferta actualizada correctamente.');
    }

    public function toggleStatus(Offer $offer): RedirectResponse
    {
        $offer->status = $offer->isOpen() ? Offer::STATUS_CLOSED : Offer::STATUS_OPEN;
        $offer->save();

        $message = $offer->isOpen() ? 'La oferta se reabrió.' : 'La oferta se cerró.';

        return Redirect::back()->with('success', $message);
    }

    public function destroy(Offer $offer): RedirectResponse
    {
        $offer->jobApplications()->delete();
        $offer->delete();

        return Redirect::back()->with('success', 'La oferta y sus postulaciones se eliminaron.');
    }


    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'company' => ['required', 'string', 'max:150'],
            'specialty' => ['nullable', 'string', Rule::in(User::SPECIALTIES)],
            'location' => ['nullable', 'string', 'max:150'],
            'job_type' => ['nullable', 'string', Rule::in(Offer::JOB_TYPES)],
            'modality' => ['nullable', 'string', Rule::in(Offer::MODALITIES)],
            'description' => ['required', 'string', 'max:5000'],
            'requirements' => ['nullable', 'string', 'max:3000'],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'in' => 'La opción elegida en :attribute no es válida.',
            'max' => [
                'string' => 'El campo :attribute no puede superar los :max caracteres.',
            ],
        ], [
            'title' => 'título',
            'company' => 'empresa',
            'specialty' => 'especialidad',
            'location' => 'ubicación',
            'job_type' => 'tipo de jornada',
            'modality' => 'modalidad',
            'description' => 'descripción',
            'requirements' => 'requisitos',
        ]);
    }
}