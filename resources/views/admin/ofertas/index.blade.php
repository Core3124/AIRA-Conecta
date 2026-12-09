@extends('layouts.admin')

@section('titulo', 'Ofertas')

@section('contenido')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Ofertas de empleo</h1>
            <p class="text-sm text-gray-500 mt-0.5">Crea, edita, cierra o elimina las ofertas que ven los estudiantes.</p>
        </div>
        <a href="{{ route('admin.ofertas.create') }}" class="bg-[#2563EB] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 transition shadow-sm text-center">
            Nueva oferta
        </a>
    </div>

    <form method="GET" action="{{ route('admin.ofertas.index') }}" class="bg-white border border-gray-200/80 rounded-2xl p-4 shadow-sm mb-6 flex flex-col md:flex-row gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por puesto, empresa o especialidad..."
               class="focus:ring-0 flex-grow bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2563EB]">
        <select name="estado" class="focus:ring-0 rounded-t-xl rounded-b-none bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2563EB] cursor-pointer">
            <option value="">Todas</option>
            <option value="{{ \App\Models\Offer::STATUS_OPEN }}" {{ $estado === \App\Models\Offer::STATUS_OPEN ? 'selected' : '' }}>Abiertas</option>
            <option value="{{ \App\Models\Offer::STATUS_CLOSED }}" {{ $estado === \App\Models\Offer::STATUS_CLOSED ? 'selected' : '' }}>Cerradas</option>
        </select>
        <button type="submit" class="bg-[#2563EB] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 transition">
            Filtrar
        </button>
    </form>

    <div class="bg-white border border-gray-200/80 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-bold text-gray-900">Listado de ofertas</h2>
            <span class="text-xs text-gray-500 font-medium">{{ $offers->count() }} oferta(s)</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-[11px] font-bold text-gray-400 tracking-wider uppercase border-b border-gray-100">
                        <th class="py-3.5 px-6">Puesto</th>
                        <th class="py-3.5 px-6">Empresa</th>
                        <th class="py-3.5 px-6">Especialidad</th>
                        <th class="py-3.5 px-6">Estado</th>
                        <th class="py-3.5 px-6">Postulaciones</th>
                        <th class="py-3.5 px-6 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs text-gray-700">
                    @forelse ($offers as $offer)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-bold text-gray-900">{{ $offer->title }}</td>
                            <td class="py-4 px-6 font-medium">{{ $offer->company }}</td>
                            <td class="py-4 px-6 text-gray-500">{{ $offer->specialty ?? 'Todas' }}</td>
                            <td class="py-4 px-6">
                                @if ($offer->isOpen())
                                    <span class="border font-semibold px-3 py-1 rounded-full text-[11px] bg-green-100 text-green-700 border-green-200">Abierta</span>
                                @else
                                    <span class="border font-semibold px-3 py-1 rounded-full text-[11px] bg-gray-100 text-gray-500 border-gray-200">Cerrada</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <a href="{{ route('admin.postulaciones.index', ['oferta' => $offer->id]) }}" class="text-[#2563EB] font-semibold hover:underline">
                                    {{ $offer->job_applications_count }}
                                </a>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.ofertas.edit', $offer) }}" class="text-[#2563EB] font-semibold hover:underline">Editar</a>

                                    <form method="POST" action="{{ route('admin.ofertas.status', $offer) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-amber-600 font-semibold hover:underline">
                                            {{ $offer->isOpen() ? 'Cerrar' : 'Reabrir' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.ofertas.destroy', $offer) }}"
                                          onsubmit="return confirm('¿Eliminar esta oferta? También se eliminarán sus {{ $offer->job_applications_count }} postulación(es). Esta acción no se puede deshacer.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 font-semibold hover:underline">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 px-6 text-center text-gray-400">
                                No hay ofertas que coincidan.
                                <a href="{{ route('admin.ofertas.create') }}" class="text-[#2563EB] font-semibold hover:underline">Crear una oferta</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection