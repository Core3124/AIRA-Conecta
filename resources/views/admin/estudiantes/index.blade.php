@extends('layouts.admin')

@section('titulo', 'Estudiantes')

@section('contenido')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Estudiantes</h1>
        <p class="text-sm text-gray-500 mt-0.5">Busca y filtra estudiantes por especialidad y disponibilidad para revisar su perfil.</p>
    </div>

    <form method="GET" action="{{ route('admin.estudiantes.index') }}" class="bg-white border border-gray-200/80 rounded-2xl p-4 shadow-sm mb-6 grid grid-cols-1 md:grid-cols-12 gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre o correo..."
               class="md:col-span-4 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2563EB]">
        <select name="especialidad" class="md:col-span-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2563EB] cursor-pointer">
            <option value="">Todas las especialidades</option>
            @foreach (\App\Models\User::SPECIALTIES as $option)
                <option value="{{ $option }}" {{ $especialidad === $option ? 'selected' : '' }}>{{ $option }}</option>
            @endforeach
        </select>
        <select name="disponibilidad" class="md:col-span-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2563EB] cursor-pointer">
            <option value="">Cualquier disponibilidad</option>
            @foreach (\App\Models\User::AVAILABILITY_STATUSES as $option)
                <option value="{{ $option }}" {{ $disponibilidad === $option ? 'selected' : '' }}>{{ $option }}</option>
            @endforeach
        </select>
        <button type="submit" class="md:col-span-2 bg-[#2563EB] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 transition">
            Filtrar
        </button>
    </form>

    <div class="bg-white border border-gray-200/80 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-bold text-gray-900">Listado de estudiantes</h2>
            <span class="text-xs text-gray-500 font-medium">{{ $students->count() }} estudiante(s)</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-[11px] font-bold text-gray-400 tracking-wider uppercase border-b border-gray-100">
                        <th class="py-3.5 px-6">Estudiante</th>
                        <th class="py-3.5 px-6">Especialidad</th>
                        <th class="py-3.5 px-6">Disponibilidad</th>
                        <th class="py-3.5 px-6">Cuenta</th>
                        <th class="py-3.5 px-6">Postulaciones</th>
                        <th class="py-3.5 px-6 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs text-gray-700">
                    @forelse ($students as $student)
                        @php
                            $statusClasses = match($student->availability_status) {
                                'Disponible para trabajar' => 'bg-green-100 text-green-700 border-green-200',
                                'Disponible próximamente' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                'No disponible' => 'bg-red-100 text-red-700 border-red-200',
                                default => 'bg-gray-100 text-gray-500 border-gray-200',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6">
                                <span class="font-bold text-gray-900">{{ $student->name }}</span>
                                <p class="text-gray-500 mt-0.5">{{ $student->email }}</p>
                            </td>
                            <td class="py-4 px-6 font-medium">{{ $student->specialty ?? 'No especificada' }}</td>
                            <td class="py-4 px-6">
                                <span class="border font-medium px-3 py-0.5 rounded-full text-[11px] {{ $statusClasses }}">
                                    {{ $student->availability_status ?? 'No registrada' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                @if ($student->isActive())
                                    <span class="border font-semibold px-3 py-0.5 rounded-full text-[11px] bg-green-100 text-green-700 border-green-200">Activa</span>
                                @else
                                    <span class="border font-semibold px-3 py-0.5 rounded-full text-[11px] bg-red-100 text-red-700 border-red-200">Desactivada</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-gray-500">{{ $student->job_applications_count }}</td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.estudiantes.show', $student) }}" class="text-[#2563EB] font-semibold hover:underline">Ver perfil</a>
                                    @include('admin.estudiantes.acciones', ['student' => $student, 'total' => $student->job_applications_count])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 px-6 text-center text-gray-400">No hay estudiantes que coincidan con los filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection