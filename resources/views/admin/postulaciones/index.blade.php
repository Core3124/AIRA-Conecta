@extends('layouts.admin')

@section('titulo', 'Postulaciones')

@section('contenido')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Postulaciones</h1>
        <p class="text-sm text-gray-500 mt-0.5">Consulta quién se postuló a cada oferta y actualiza el estado de cada candidatura.</p>
    </div>

    <form method="GET" action="{{ route('admin.postulaciones.index') }}" class="bg-white border border-gray-200/80 p-4 shadow-sm mb-6 flex flex-col md:flex-row gap-3">
        <select name="oferta" class="focus:ring-0 rounded-t-xl rounded-b-none flex-grow bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2563EB] cursor-pointer">
            <option value="">Todas las ofertas</option>
            @foreach ($offers as $offer)
                <option value="{{ $offer->id }}" {{ (string) $oferta === (string) $offer->id ? 'selected' : '' }}>
                    {{ $offer->title }} · {{ $offer->company }}
                </option>
            @endforeach
        </select>
        <select name="estado" class="focus:ring-0 rounded-t-xl rounded-b-none bg-gray-50 border border-gray-200 px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2563EB] cursor-pointer">
            <option value="">Todos los estados</option>
            @foreach (\App\Models\JobApplication::STATUSES as $option)
                <option value="{{ $option }}" {{ $estado === $option ? 'selected' : '' }}>{{ $option }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-[#2563EB] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 transition">
            Filtrar
        </button>
    </form>

    <div class="bg-white border border-gray-200/80 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-bold text-gray-900">Candidaturas recibidas</h2>
            <span class="text-xs text-gray-500 font-medium">{{ $applications->count() }} postulación(es)</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-[11px] font-bold text-gray-400 tracking-wider uppercase border-b border-gray-100">
                        <th class="py-3.5 px-6">Estudiante</th>
                        <th class="py-3.5 px-6">Oferta</th>
                        <th class="py-3.5 px-6">Fecha de envío</th>
                        <th class="py-3.5 px-6">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs text-gray-700">
                    @forelse ($applications as $application)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6">
                                <a href="{{ route('admin.estudiantes.show', $application->user) }}" class="font-bold text-gray-900 hover:text-[#2563EB]">
                                    {{ $application->user->name }}
                                </a>
                                <p class="text-gray-500 mt-0.5">{{ $application->user->specialty ?? 'Especialidad no registrada' }}</p>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-gray-900">{{ $application->offer->title }}</span>
                                <p class="text-gray-500 mt-0.5">{{ $application->offer->company }}</p>
                            </td>
                            <td class="py-4 px-6 text-gray-500">{{ $application->created_at->format('d/m/Y') }}</td>
                            <td class="py-4 px-6">
                                <form method="POST" action="{{ route('admin.postulaciones.update', $application) }}" class="flex items-center gap-20">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="focus:ring-0 rounded-t-xl rounded-b-none bg-gray-50 border border-gray-200 rounded-lg px-3 py-1.5 text-xs text-gray-800 focus:outline-none focus:border-[#2563EB] cursor-pointer">
                                        @foreach (\App\Models\JobApplication::STATUSES as $option)
                                            <option value="{{ $option }}" {{ $application->status === $option ? 'selected' : '' }}>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="border border-[#2563EB] text-[#2563EB] px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-[#2563EB] hover:text-white transition">
                                        Guardar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 px-6 text-center text-gray-400">No hay postulaciones con esos filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection