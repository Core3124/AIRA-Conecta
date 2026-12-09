<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('titulo', 'Panel de administración') · AIRA Conecta</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-[#F1F5F9] min-h-screen flex">
    @php
        $menu = [
            ['ruta' => 'admin.ofertas.index', 'patron' => 'admin.ofertas.*', 'texto' => 'Ofertas'],
            ['ruta' => 'admin.postulaciones.index', 'patron' => 'admin.postulaciones.*', 'texto' => 'Postulaciones'],
            ['ruta' => 'admin.estudiantes.index', 'patron' => 'admin.estudiantes.*', 'texto' => 'Estudiantes'],
        ];
    @endphp

    <aside class="w-72 bg-white border-r border-gray-200 hidden md:flex flex-col justify-between p-6 shrink-0">
        <div>
            <div class="flex items-center space-x-2 mb-10">
                <div class="bg-[#2563EB] text-white p-2.5 rounded-xl flex items-center justify-center font-bold text-sm">
                    <svg width="39" height="39" viewBox="0 0 39 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_30_21)">
                        <rect width="39" height="39" rx="8" fill="#2563EB"/>
                        <path d="M31.6875 16.1146L27.625 18.1459M31.6875 26.2709V16.1146L19.5 10.0209L7.3125 16.1146L11.375 18.1459L19.5 22.2084L27.625 18.1459M27.625 18.1459V26.5715C27.625 27.0427 24.9167 28.9792 19.5 28.9792C14.0833 28.9792 11.375 27.1186 11.375 26.5715V18.1459" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="white"/>
                        </g>
                        <defs>
                        <clipPath id="clip0_30_21">
                        <rect width="39" height="39" rx="8" fill="white"/>
                        </clipPath>
                        </defs>
                    </svg>
                </div>
                <span class="text-base font-bold tracking-tight text-gray-900">AIRA Conecta</span>
            </div>

            <div class="text-[11px] font-bold text-gray-400 tracking-wider mb-4">PANEL DE ADMINISTRACIÓN</div>

            <nav class="space-y-1 text-sm font-medium">
                @foreach ($menu as $item)
                    <a href="{{ route($item['ruta']) }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs($item['patron']) ? 'bg-blue-50 text-[#2563EB]' : 'text-gray-600 hover:bg-gray-50' }}">
                        {{ $item['texto'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="space-y-3">
            <p class="text-xs text-gray-500 px-1 truncate">{{ auth()->user()->name }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full border border-[#2563EB] text-[#2563EB] px-5 py-2 rounded-lg text-sm font-semibold hover:bg-[#2563EB] hover:text-white transition">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-grow p-6 md:p-10 overflow-y-auto min-w-0">
        <nav class="md:hidden flex flex-wrap items-center gap-2 mb-6 text-sm font-medium">
            @foreach ($menu as $item)
                <a href="{{ route($item['ruta']) }}"
                   class="px-4 py-2 rounded-xl border {{ request()->routeIs($item['patron']) ? 'bg-blue-50 text-[#2563EB] border-blue-100' : 'bg-white text-gray-600 border-gray-200' }}">
                    {{ $item['texto'] }}
                </a>
            @endforeach
            <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl border border-[#2563EB] text-[#2563EB]">Salir</button>
            </form>
        </nav>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                <p class="font-semibold mb-1">Revisa la información antes de continuar:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')
    </main>
</body>
</html>