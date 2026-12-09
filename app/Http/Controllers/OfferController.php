<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index(Request $request)
    {
        $param = fn (string $clave): string => is_string($request->input($clave))
            ? trim($request->input($clave))
            : '';

        $search = $param('search');
        $especialidad = $param('especialidad');
        $modalidad = $param('modalidad');
        $jornada = $param('jornada');

        $offers = Offer::open()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%")
                        ->orWhere('specialty', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($especialidad !== '', fn ($query) => $query->where('specialty', $especialidad))
            ->when($modalidad !== '', fn ($query) => $query->where('modality', $modalidad))
            ->when($jornada !== '', fn ($query) => $query->where('job_type', $jornada))
            ->latest()
            ->get();

        $appliedOfferIds = $request->user()
            ? $request->user()->jobApplications()->pluck('offer_id')
            : collect();

        return view('ofertas', compact('offers', 'appliedOfferIds', 'especialidad', 'modalidad', 'jornada'));
    }
}