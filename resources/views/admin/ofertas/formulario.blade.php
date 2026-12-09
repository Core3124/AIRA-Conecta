@extends('layouts.admin')

@php
    $editando = $offer->exists;
    $inputClase = 'focus:ring-0 w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2563EB]';
@endphp

@section('titulo', $editando ? 'Editar oferta' : 'Nueva oferta')

@section('contenido')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">{{ $editando ? 'Editar oferta' : 'Nueva oferta' }}</h1>
        <p class="text-sm text-gray-500 mt-0.5">
            {{ $editando ? 'Modifica los datos de la oferta publicada.' : 'Completa los datos para publicar una oferta. Se creará abierta.' }}
        </p>
    </div>

    <form method="POST"
          action="{{ $editando ? route('admin.ofertas.update', $offer) : route('admin.ofertas.store') }}"
          class="space-y-6">
        @csrf
        @if ($editando)
            @method('PUT')
        @endif

        <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm space-y-5">
            <h2 class="text-sm font-bold text-gray-900 pb-2 border-b border-gray-100">Información del puesto</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Título del puesto</label>
                    <input type="text" name="title" value="{{ old('title', $offer->title) }}" class="{{ $inputClase }}" required>
                    @error('title')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Empresa</label>
                    <input type="text" name="company" value="{{ old('company', $offer->company) }}" class="{{ $inputClase }}" required>
                    @error('company')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Especialidad requerida</label>
                    <select name="specialty" class="{{ $inputClase }} rounded-t-xl rounded-b-none cursor-pointer">
                        <option value="">Todas las especialidades</option>
                        @foreach (\App\Models\User::SPECIALTIES as $option)
                            <option value="{{ $option }}" {{ old('specialty', $offer->specialty) === $option ? 'selected' : '' }}>{{ $option }}</option>
                        @endforeach
                    </select>
                    @error('specialty')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Ubicación (Ciudad, País)</label>
                    <input type="text" name="location" value="{{ old('location', $offer->location) }}" class="{{ $inputClase }}">
                    @error('location')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Tipo de jornada</label>
                    <select name="job_type" class="{{ $inputClase }} rounded-t-xl rounded-b-none cursor-pointer">
                        <option value="">Sin especificar</option>
                        @foreach (\App\Models\Offer::JOB_TYPES as $option)
                            <option value="{{ $option }}" {{ old('job_type', $offer->job_type) === $option ? 'selected' : '' }}>{{ $option }}</option>
                        @endforeach
                    </select>
                    @error('job_type')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Modalidad</label>
                    <select name="modality" class="{{ $inputClase }} rounded-t-xl rounded-b-none cursor-pointer">
                        <option value="">Sin especificar</option>
                        @foreach (\App\Models\Offer::MODALITIES as $option)
                            <option value="{{ $option }}" {{ old('modality', $offer->modality) === $option ? 'selected' : '' }}>{{ $option }}</option>
                        @endforeach
                    </select>
                    @error('modality')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm space-y-5">
            <h2 class="text-sm font-bold text-gray-900 pb-2 border-b border-gray-100">Detalle de la oferta</h2>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Descripción del puesto</label>
                <textarea name="description" rows="5" class="{{ $inputClase }}" required>{{ old('description', $offer->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Requisitos (uno por línea)</label>
                <textarea name="requirements" rows="5" placeholder="Conocimientos en programación web&#10;Capacidad para trabajar en equipo" class="{{ $inputClase }}">{{ old('requirements', $offer->requirements) }}</textarea>
                @error('requirements')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
            <a href="{{ route('admin.ofertas.index') }}" class="px-6 py-2.5 rounded-xl text-sm font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50 transition">
                Cancelar
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-semibold bg-[#2563EB] text-white hover:bg-blue-700 transition shadow-sm">
                {{ $editando ? 'Guardar cambios' : 'Publicar oferta' }}
            </button>
        </div>
    </form>
@endsection