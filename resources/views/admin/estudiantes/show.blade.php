@extends('layouts.admin')

@section('titulo', $student->name)

@section('contenido')
    <div class="mb-6">
        <a href="{{ route('admin.estudiantes.index') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">← Volver a estudiantes</a>
    </div>

    @php
        $statusClasses = match($student->availability_status) {
            'Disponible para trabajar' => 'bg-green-100 text-green-700 border-green-200',
            'Disponible próximamente' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'No disponible' => 'bg-red-100 text-red-700 border-red-200',
            default => 'bg-gray-100 text-gray-500 border-gray-200',
        };
    @endphp

    <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm mb-6 flex flex-col sm:flex-row sm:items-center gap-5">
        @if ($student->photo)
            <img src="{{ asset('storage/' . $student->photo) }}" alt="Foto de {{ $student->name }}" class="w-20 h-20 rounded-full object-cover shrink-0">
        @else
            <div class="w-20 h-20 rounded-full bg-blue-50 text-[#2563EB] flex items-center justify-center text-2xl font-bold shrink-0">
                {{ mb_strtoupper(mb_substr($student->name, 0, 1)) }}
            </div>
        @endif

        <div class="flex-grow">
            <h1 class="text-xl font-bold text-gray-900">{{ $student->name }}</h1>
            <p class="text-sm text-gray-600 mt-0.5">Estudiante de {{ $student->specialty ?? 'especialidad no registrada' }}</p>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-2 text-xs text-gray-500">
                <span>{{ $student->email }}</span>
                @if ($student->phone)<span>{{ $student->phone }}</span>@endif
                @if ($student->location)<span>{{ $student->location }}</span>@endif
                <span class="border font-medium px-3 py-0.5 rounded-full text-xs {{ $statusClasses }}">
                    {{ $student->availability_status ?? 'Disponibilidad no registrada' }}
                </span>
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-200/80 rounded-2xl p-4 shadow-sm mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-sm text-gray-600">
            Estado de la cuenta:
            @if ($student->isActive())
                <span class="border font-semibold px-3 py-0.5 rounded-full text-xs bg-green-100 text-green-700 border-green-200 ml-1">Activa</span>
            @else
                <span class="border font-semibold px-3 py-0.5 rounded-full text-xs bg-red-100 text-red-700 border-red-200 ml-1">Desactivada</span>
            @endif
        </p>
        <div class="text-sm">
            @include('admin.estudiantes.acciones', ['student' => $student, 'total' => $applications->count()])
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm">
            <h2 class="text-sm font-bold text-gray-900 pb-2 border-b border-gray-100 mb-4">Formación</h2>
            <p class="text-xs text-gray-500 mb-3">Nivel académico: <span class="font-medium text-gray-700">{{ $student->academic_level ?? 'No especificado' }}</span></p>
            @forelse ($student->courses ?? [] as $course)
                <div class="mb-3 last:mb-0">
                    <p class="text-sm font-semibold text-gray-900">{{ $course['name'] ?? '' }}</p>
                    <p class="text-xs text-gray-500">{{ $course['institution'] ?? '' }} · {{ $course['status'] ?? '' }}</p>
                </div>
            @empty
                <p class="text-xs text-gray-400">Sin formación registrada.</p>
            @endforelse
        </div>

        <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm">
            <h2 class="text-sm font-bold text-gray-900 pb-2 border-b border-gray-100 mb-4">Experiencia laboral</h2>
            @forelse ($student->experiences ?? [] as $experience)
                <div class="mb-4 last:mb-0">
                    <p class="text-sm font-semibold text-gray-900">{{ $experience['puesto'] ?? '' }}</p>
                    <p class="text-xs text-gray-500">{{ $experience['empresa'] ?? '' }}</p>
                    @if (! empty($experience['functions']))
                        <ul class="list-disc list-inside text-xs text-gray-600 mt-1 space-y-0.5">
                            @foreach ($experience['functions'] as $function)
                                <li>{{ $function }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @empty
                <p class="text-xs text-gray-400">Sin experiencia registrada.</p>
            @endforelse
        </div>

        <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm">
            <h2 class="text-sm font-bold text-gray-900 pb-2 border-b border-gray-100 mb-4">Habilidades</h2>
            @forelse ($student->skills ?? [] as $skill)
                <span class="inline-block bg-blue-50 text-[#2563EB] border border-blue-100 px-3 py-1 rounded-full text-xs font-medium mr-1.5 mb-1.5">{{ $skill }}</span>
            @empty
                <p class="text-xs text-gray-400">Sin habilidades registradas.</p>
            @endforelse
        </div>

        <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm">
            <h2 class="text-sm font-bold text-gray-900 pb-2 border-b border-gray-100 mb-4">Idiomas</h2>
            @forelse ($student->languages ?? [] as $language)
                <p class="text-xs text-gray-700 mb-1.5">
                    <span class="font-semibold">{{ $language['name'] ?? '' }}</span> · {{ $language['level'] ?? '' }}
                </p>
            @empty
                <p class="text-xs text-gray-400">Sin idiomas registrados.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white border border-gray-200/80 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-base font-bold text-gray-900">Postulaciones del estudiante</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 text-[11px] font-bold text-gray-400 tracking-wider uppercase border-b border-gray-100">
                        <th class="py-3.5 px-6">Oferta</th>
                        <th class="py-3.5 px-6">Empresa</th>
                        <th class="py-3.5 px-6">Fecha de envío</th>
                        <th class="py-3.5 px-6">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs text-gray-700">
                    @forelse ($applications as $application)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-bold text-gray-900">{{ $application->offer->title }}</td>
                            <td class="py-4 px-6 font-medium">{{ $application->offer->company }}</td>
                            <td class="py-4 px-6 text-gray-500">{{ $application->created_at->format('d/m/Y') }}</td>
                            <td class="py-4 px-6">{{ $application->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 px-6 text-center text-gray-400">Este estudiante aún no se ha postulado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection