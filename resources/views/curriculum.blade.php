<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Mi currículum · AIRA Conecta</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<!-- Acceso al menu principal -->
<body class="bg-[#F1F5F9] min-h-screen flex">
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

            <div class="text-[11px] font-bold text-gray-400 tracking-wider mb-4">MENÚ PRINCIPAL</div>

            <nav class="space-y-1 text-sm font-medium">
                <a href="/" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 transition">
                    <span>
                        <svg width="18" height="20" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_36_271)">
                            <path d="M31.5 28.5V18.4005C31.5 17.5867 31.3344 16.7813 31.0134 16.0335C30.6923 15.2857 30.2225 14.611 29.6325 14.0505L20.067 4.96499C19.5095 4.43532 18.7698 4.13998 18.0007 4.13998C17.2317 4.13998 16.492 4.43532 15.9345 4.96499L6.3675 14.0505C5.77748 14.611 5.30765 15.2857 4.98661 16.0335C4.66556 16.7813 4.5 17.5867 4.5 18.4005V28.5C4.5 29.2956 4.81607 30.0587 5.37868 30.6213C5.94129 31.1839 6.70435 31.5 7.5 31.5H28.5C29.2956 31.5 30.0587 31.1839 30.6213 30.6213C31.1839 30.0587 31.5 29.2956 31.5 28.5Z" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" stroke="black" stroke-opacity="0.6"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_36_271">
                            <rect width="36" height="36" fill="white"/>
                            </clipPath>
                            </defs>
                        </svg>
                    </span> Inicio
                </a>
                <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 transition">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 24 24">
                        	<path d="M0 0h24v24H0z" fill="none" />
                        	<path fill="currentColor" d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5s-5 2.24-5 5s2.24 5 5 5m0-8c1.65 0 3 1.35 3 3s-1.35 3-3 3s-3-1.35-3-3s1.35-3 3-3M4 22h16c.55 0 1-.45 1-1v-1c0-3.86-3.14-7-7-7h-4c-3.86 0-7 3.14-7 7v1c0 .55.45 1 1 1m6-7h4c2.76 0 5 2.24 5 5H5c0-2.76 2.24-5 5-5" />
                        </svg>
                    </span> Mi perfil
                </a>

                <a href="/curriculum" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-50 text-[#2563EB] transition">
                    <span>
                        <svg width="18" height="20" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_33_121)">
                            <path d="M10.8002 6.29998H17.1002V11.25C17.1002 13.4887 18.9114 15.3 21.1502 15.3H26.1002V28.8C26.1002 29.295 25.6952 29.7 25.2002 29.7H10.8002C10.3052 29.7 9.9002 29.295 9.9002 28.8V7.19998C9.9002 6.70498 10.3052 6.29998 10.8002 6.29998ZM19.8002 7.41935L24.9808 12.6H21.1502C20.4021 12.6 19.8002 11.9981 19.8002 11.25V7.41935ZM10.8002 3.59998C8.81457 3.59998 7.2002 5.21435 7.2002 7.19998V28.8C7.2002 30.7856 8.81457 32.4 10.8002 32.4H25.2002C27.1858 32.4 28.8002 30.7856 28.8002 28.8V14.0906C28.8002 13.1344 28.4233 12.2175 27.7483 11.5425L20.8521 4.65185C20.1771 3.97685 19.2658 3.59998 18.3096 3.59998H10.8002ZM13.9502 18C13.2021 18 12.6002 18.6019 12.6002 19.35C12.6002 20.0981 13.2021 20.7 13.9502 20.7H22.0502C22.7983 20.7 23.4002 20.0981 23.4002 19.35C23.4002 18.6019 22.7983 18 22.0502 18H13.9502ZM13.9502 23.4C13.2021 23.4 12.6002 24.0019 12.6002 24.75C12.6002 25.4981 13.2021 26.1 13.9502 26.1H22.0502C22.7983 26.1 23.4002 25.4981 23.4002 24.75C23.4002 24.0019 22.7983 23.4 22.0502 23.4H13.9502Z" fill="black" fill-opacity="0.6"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_33_121">
                            <rect width="36" height="36" fill="white"/>
                            </clipPath>
                            </defs>
                        </svg>
                    </span> Mi currículum
                </a>

                <a href="/ofertas" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 transition">
                    <span>
                        <svg width="18" height="20" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_33_118)">
                            <path d="M11.25 9V5.625C11.25 4.72989 11.6056 3.87145 12.2385 3.23851C12.8714 2.60558 13.7299 2.25 14.625 2.25H21.375C22.2701 2.25 23.1286 2.60558 23.7615 3.23851C24.3944 3.87145 24.75 4.72989 24.75 5.625V9H29.25C30.4435 9 31.5881 9.47411 32.432 10.318C33.2759 11.1619 33.75 12.3065 33.75 13.5V29.25C33.75 30.4435 33.2759 31.5881 32.432 32.432C31.5881 33.2759 30.4435 33.75 29.25 33.75H6.75C5.55653 33.75 4.41193 33.2759 3.56802 32.432C2.72411 31.5881 2.25 30.4435 2.25 29.25V13.5C2.25 12.3065 2.72411 11.1619 3.56802 10.318C4.41193 9.47411 5.55653 9 6.75 9H11.25ZM13.5 5.625V9H22.5V5.625C22.5 5.32663 22.3815 5.04048 22.1705 4.8295C21.9595 4.61853 21.6734 4.5 21.375 4.5H14.625C14.3266 4.5 14.0405 4.61853 13.8295 4.8295C13.6185 5.04048 13.5 5.32663 13.5 5.625ZM4.5 21.375V29.25C4.5 29.8467 4.73705 30.419 5.15901 30.841C5.58097 31.2629 6.15326 31.5 6.75 31.5H29.25C29.8467 31.5 30.419 31.2629 30.841 30.841C31.2629 30.419 31.5 29.8467 31.5 29.25V21.375C30.5595 22.0815 29.3918 22.5 28.125 22.5H20.25V23.625C20.25 23.9234 20.1315 24.2095 19.9205 24.4205C19.7095 24.6315 19.4234 24.75 19.125 24.75H16.875C16.5766 24.75 16.2905 24.6315 16.0795 24.4205C15.8685 24.2095 15.75 23.9234 15.75 23.625V22.5H7.875C6.65792 22.5 5.47367 22.1052 4.5 21.375ZM15.75 20.25V19.125C15.75 18.8266 15.8685 18.5405 16.0795 18.3295C16.2905 18.1185 16.5766 18 16.875 18H19.125C19.4234 18 19.7095 18.1185 19.9205 18.3295C20.1315 18.5405 20.25 18.8266 20.25 19.125V20.25H28.125C29.0201 20.25 29.8786 19.8944 30.5115 19.2615C31.1444 18.6286 31.5 17.7701 31.5 16.875V13.5C31.5 12.9033 31.2629 12.331 30.841 11.909C30.419 11.4871 29.8467 11.25 29.25 11.25H6.75C6.15326 11.25 5.58097 11.4871 5.15901 11.909C4.73705 12.331 4.5 12.9033 4.5 13.5V16.875C4.5 17.7701 4.85558 18.6286 5.48851 19.2615C6.12145 19.8944 6.97989 20.25 7.875 20.25H15.75Z" fill="black" fill-opacity="0.6"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_33_118">
                            <rect width="36" height="36" fill="white"/>
                            </clipPath>
                            </defs>
                        </svg>
                    </span> Ofertas
                </a>

                <a href="/postulaciones" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 transition">
                    <span>
                        <svg width="18" height="20" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_36_277)">
                            <path d="M26 6H27C27.7957 6 28.5587 6.31607 29.1213 6.87868C29.6839 7.44129 30 8.20435 30 9V28.5C30 29.2957 29.6839 30.0587 29.1213 30.6213C28.5587 31.1839 27.7957 31.5 27 31.5H9C8.20435 31.5 7.44129 31.1839 6.87868 30.6213C6.31607 30.0587 6 29.2957 6 28.5V9C6 8.20435 6.31607 7.44129 6.87868 6.87868C7.44129 6.31607 8.20435 6 9 6H10" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" stroke="black" stroke-opacity="0.6"/>
                            <path d="M12.9315 5.2725C13.0937 4.62348 13.4682 4.04731 13.9955 3.63556C14.5228 3.22381 15.1725 3.0001 15.8415 3H20.157C20.826 3.0001 21.4757 3.22381 22.003 3.63556C22.5303 4.04731 22.9048 4.62348 23.067 5.2725L24 9H12L12.9315 5.2725Z" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" stroke="black" stroke-opacity="0.6"/>
                            <path d="M13.5 18H22.5M13.5 24H22.5" stroke-width="3" stroke-linecap="round" stroke="black" stroke-opacity="0.6"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_36_277">
                            <rect width="36" height="36" fill="white"/>
                            </clipPath>
                            </defs>
                        </svg>
                    </span> Postulaciones
                </a>
            </nav>
        </div>
    </aside>

    <main class="flex-grow p-6 md:p-10 overflow-y-auto min-w-0">
        @php
            $hasOldInput = session()->hasOldInput();

            $init = [
                'name' => old('name', $cv['name']),
                'location' => old('location', $cv['location']),
                'phone' => old('phone', $cv['phone']),
                'email' => old('email', $cv['email']),
                'extra' => old('extra', $cv['extra']),
                'summary' => old('summary', $cv['summary']),
                'skills_text' => old('skills_text', $cv['skills_text']),
                'experiences' => $hasOldInput ? array_values((array) old('experiences', [])) : $cv['experiences'],
                'education' => $hasOldInput ? array_values((array) old('education', [])) : $cv['education'],
                'languages' => $hasOldInput ? array_values((array) old('languages', [])) : $cv['languages'],
                'references' => $hasOldInput ? array_values((array) old('references', [])) : $cv['references'],
            ];

            $tarjeta = 'bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm space-y-4';
            $titulo = 'text-sm font-bold text-gray-900';
            $etiqueta = 'block text-xs font-medium text-gray-700 mb-1';
            $campo = 'focus:ring-0 w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-[#2563EB]';
            $enlaceAccion = 'text-xs font-semibold text-[#2563EB] hover:underline';
            $enlaceQuitar = 'text-xs font-semibold text-red-600 hover:underline';
            $cajaItem = 'border border-gray-200 rounded-xl p-4 space-y-3 bg-gray-50/50';
        @endphp

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Mi currículum</h1>
                <p class="text-sm text-gray-500 mt-0.5">Revisa y ajusta tu hoja de vida antes de descargarla en PDF.</p>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('profile.edit') }}" class="border border-[#2563EB] text-[#2563EB] px-5 py-2 rounded-lg text-sm font-semibold hover:bg-[#2563EB] hover:text-white transition">
                    Editar perfil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="border border-[#2563EB] text-[#2563EB] px-5 py-2 rounded-lg text-sm font-semibold hover:bg-[#2563EB] hover:text-white transition">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </div>

        <div class="mb-6 rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-xs text-blue-700">
            Los datos se cargan desde tu perfil. Lo que cambies aquí solo se aplica a este documento y no modifica tu perfil.
            Las secciones que dejes vacías no aparecerán en el PDF.
        </div>

        <div x-data="curriculum(@js($init), '{{ route('curriculum.preview') }}')" class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

            {{-- ===================== EDITOR ===================== --}}
            <form id="cv-form" x-ref="formulario" method="POST" action="{{ route('curriculum.pdf') }}"
                  class="xl:col-span-5 space-y-6"
                  @input="programar()" @change="programar()"
                  @keydown.enter="if ($event.target.tagName === 'INPUT') $event.preventDefault()">
                @csrf

                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                        <p class="font-semibold mb-1">No se pudo generar el PDF. Revisa la información:</p>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div x-show="errores.length > 0" x-cloak class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                    <p class="font-semibold mb-1">Revisa la información para actualizar la vista previa:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        <template x-for="(mensaje, i) in errores" :key="i">
                            <li x-text="mensaje"></li>
                        </template>
                    </ul>
                </div>

                {{-- Datos personales --}}
                <div class="{{ $tarjeta }}">
                    <h2 class="{{ $titulo }} pb-2 border-b border-gray-100">Datos personales</h2>

                    <div>
                        <label class="{{ $etiqueta }}">Nombre completo</label>
                        <input type="text" name="name" x-model="name" class="{{ $campo }}">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="{{ $etiqueta }}">Ubicación</label>
                            <input type="text" name="location" x-model="location" class="{{ $campo }}">
                        </div>
                        <div>
                            <label class="{{ $etiqueta }}">Teléfono</label>
                            <input type="text" name="phone" x-model="phone" class="{{ $campo }}">
                        </div>
                    </div>

                    <div>
                        <label class="{{ $etiqueta }}">Correo electrónico</label>
                        <input type="text" name="email" x-model="email" class="{{ $campo }}">
                    </div>

                    <div>
                        <label class="{{ $etiqueta }}">Otros datos (opcional)</label>
                        <input type="text" name="extra" x-model="extra" placeholder="Ej.: edad, cédula, enlace a portafolio..." class="{{ $campo }}">
                    </div>
                </div>

                {{-- Perfil profesional --}}
                <div class="{{ $tarjeta }}">
                    <h2 class="{{ $titulo }} pb-2 border-b border-gray-100">Perfil profesional</h2>
                    <div>
                        <label class="{{ $etiqueta }}">Resumen (opcional)</label>
                        <textarea name="summary" x-model="summary" rows="4"
                                  placeholder="Describe en pocas líneas quién eres, tus fortalezas y qué tipo de trabajo buscas."
                                  class="{{ $campo }}"></textarea>
                    </div>
                </div>

                {{-- Experiencia laboral --}}
                <div class="{{ $tarjeta }}">
                    <div class="flex items-center justify-between pb-2 border-b border-gray-100">
                        <h2 class="{{ $titulo }}">Experiencia laboral</h2>
                        <button type="button" class="{{ $enlaceAccion }}"
                                @click="agregar('experiences', { title: '', company: '', period: '', functions_text: '' })">+ Agregar</button>
                    </div>

                    <template x-for="(item, i) in experiences" :key="i">
                        <div class="{{ $cajaItem }}">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="{{ $etiqueta }}">Puesto</label>
                                    <input type="text" x-model="item.title" :name="'experiences[' + i + '][title]'" class="{{ $campo }}">
                                </div>
                                <div>
                                    <label class="{{ $etiqueta }}">Empresa</label>
                                    <input type="text" x-model="item.company" :name="'experiences[' + i + '][company]'" class="{{ $campo }}">
                                </div>
                            </div>
                            <div>
                                <label class="{{ $etiqueta }}">Periodo (opcional)</label>
                                <input type="text" x-model="item.period" :name="'experiences[' + i + '][period]'" placeholder="Ej.: Mayo 2026 – Julio 2026" class="{{ $campo }}">
                            </div>
                            <div>
                                <label class="{{ $etiqueta }}">Funciones (una por línea)</label>
                                <textarea x-model="item.functions_text" :name="'experiences[' + i + '][functions_text]'" rows="4" class="{{ $campo }}"></textarea>
                            </div>
                            <button type="button" class="{{ $enlaceQuitar }}" @click="quitar('experiences', i)">Quitar esta experiencia</button>
                        </div>
                    </template>

                    <p x-show="experiences.length === 0" x-cloak class="text-xs text-gray-400">Sin experiencia: esta sección no aparecerá en el PDF.</p>
                </div>

                {{-- Educación --}}
                <div class="{{ $tarjeta }}">
                    <div class="flex items-center justify-between pb-2 border-b border-gray-100">
                        <h2 class="{{ $titulo }}">Educación</h2>
                        <button type="button" class="{{ $enlaceAccion }}"
                                @click="agregar('education', { title: '', detail: '', period: '' })">+ Agregar</button>
                    </div>

                    <template x-for="(item, i) in education" :key="i">
                        <div class="{{ $cajaItem }}">
                            <div>
                                <label class="{{ $etiqueta }}">Título o curso</label>
                                <input type="text" x-model="item.title" :name="'education[' + i + '][title]'" class="{{ $campo }}">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="{{ $etiqueta }}">Institución o detalle</label>
                                    <input type="text" x-model="item.detail" :name="'education[' + i + '][detail]'" class="{{ $campo }}">
                                </div>
                                <div>
                                    <label class="{{ $etiqueta }}">Año o estado</label>
                                    <input type="text" x-model="item.period" :name="'education[' + i + '][period]'" placeholder="Ej.: 2023 o Completado" class="{{ $campo }}">
                                </div>
                            </div>
                            <button type="button" class="{{ $enlaceQuitar }}" @click="quitar('education', i)">Quitar esta educación</button>
                        </div>
                    </template>

                    <p x-show="education.length === 0" x-cloak class="text-xs text-gray-400">Sin educación: esta sección no aparecerá en el PDF.</p>
                </div>

                {{-- Habilidades --}}
                <div class="{{ $tarjeta }}">
                    <h2 class="{{ $titulo }} pb-2 border-b border-gray-100">Habilidades</h2>
                    <div>
                        <label class="{{ $etiqueta }}">Una habilidad por línea</label>
                        <textarea name="skills_text" x-model="skills_text" rows="5" class="{{ $campo }}"></textarea>
                    </div>
                </div>

                {{-- Idiomas --}}
                <div class="{{ $tarjeta }}">
                    <div class="flex items-center justify-between pb-2 border-b border-gray-100">
                        <h2 class="{{ $titulo }}">Idiomas</h2>
                        <button type="button" class="{{ $enlaceAccion }}"
                                @click="agregar('languages', { name: '', level: '' })">+ Agregar</button>
                    </div>

                    <template x-for="(item, i) in languages" :key="i">
                        <div class="{{ $cajaItem }}">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="{{ $etiqueta }}">Idioma</label>
                                    <input type="text" x-model="item.name" :name="'languages[' + i + '][name]'" class="{{ $campo }}">
                                </div>
                                <div>
                                    <label class="{{ $etiqueta }}">Nivel</label>
                                    <select x-model="item.level" :name="'languages[' + i + '][level]'" class="{{ $campo }} cursor-pointer">
                                        <option value="">Sin especificar</option>
                                        <option value="Nativo">Nativo</option>
                                        <option value="Básico">Básico</option>
                                        <option value="Intermedio">Intermedio</option>
                                        <option value="Avanzado">Avanzado</option>
                                    </select>
                                </div>
                            </div>
                            <button type="button" class="{{ $enlaceQuitar }}" @click="quitar('languages', i)">Quitar este idioma</button>
                        </div>
                    </template>

                    <p x-show="languages.length === 0" x-cloak class="text-xs text-gray-400">Sin idiomas: no aparecerán en el PDF.</p>
                </div>

                {{-- Referencias --}}
                <div class="{{ $tarjeta }}">
                    <div class="flex items-center justify-between pb-2 border-b border-gray-100">
                        <h2 class="{{ $titulo }}">Referencias (opcional)</h2>
                        <button type="button" class="{{ $enlaceAccion }}"
                                @click="agregar('references', { name: '', phone: '' })">+ Agregar</button>
                    </div>

                    <template x-for="(item, i) in references" :key="i">
                        <div class="{{ $cajaItem }}">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="{{ $etiqueta }}">Nombre</label>
                                    <input type="text" x-model="item.name" :name="'references[' + i + '][name]'" class="{{ $campo }}">
                                </div>
                                <div>
                                    <label class="{{ $etiqueta }}">Teléfono</label>
                                    <input type="text" x-model="item.phone" :name="'references[' + i + '][phone]'" class="{{ $campo }}">
                                </div>
                            </div>
                            <button type="button" class="{{ $enlaceQuitar }}" @click="quitar('references', i)">Quitar esta referencia</button>
                        </div>
                    </template>

                    <p x-show="references.length === 0" x-cloak class="text-xs text-gray-400">Sin referencias: esta sección no aparecerá en el PDF.</p>
                </div>
            </form>

            {{-- ===================== VISTA PREVIA ===================== --}}
            <div class="xl:col-span-7 xl:sticky xl:top-6">
                <div class="bg-white border border-gray-200/80 rounded-2xl p-4 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                        <div>
                            <h2 class="{{ $titulo }}">Vista previa</h2>
                            <p class="text-xs text-gray-500" x-text="cargando ? 'Actualizando...' : 'Así se verá tu PDF.'"></p>
                        </div>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('curriculum.index') }}"
                               onclick="return confirm('Se descartarán tus cambios y se volverá a cargar la información de tu perfil. ¿Continuar?')"
                               class="text-xs font-semibold text-gray-500 hover:text-[#2563EB]">Restaurar desde mi perfil</a>
                            <button type="submit" form="cv-form" formaction="{{ route('curriculum.pdf') }}"
                                    class="bg-[#2563EB] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 transition shadow-sm">
                                Descargar PDF
                            </button>
                        </div>
                    </div>

                    <div class="bg-gray-100 rounded-xl p-3">
                        <iframe x-ref="vista" title="Vista previa del currículum"
                                class="w-full h-[75vh] min-h-[600px] bg-white rounded-lg border border-gray-200"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('curriculum', (datos, urlVistaPrevia) => ({
                ...datos,
                errores: [],
                cargando: false,
                temporizador: null,
                ultimaPeticion: 0,

                init() {
                    this.refrescar();
                },

                programar() {
                    clearTimeout(this.temporizador);
                    this.temporizador = setTimeout(() => this.refrescar(), 600);
                },

                agregar(lista, plantilla) {
                    this[lista].push({ ...plantilla });
                    this.programar();
                },

                quitar(lista, indice) {
                    this[lista].splice(indice, 1);
                    this.programar();
                },

                async refrescar() {
                    const peticion = ++this.ultimaPeticion;
                    this.cargando = true;

                    try {
                        const respuesta = await fetch(urlVistaPrevia, {
                            method: 'POST',
                            body: new FormData(this.$refs.formulario),
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });

                        if (peticion !== this.ultimaPeticion) {
                            return;
                        }

                        if (respuesta.status === 422) {
                            const json = await respuesta.json();
                            this.errores = Object.values(json.errors || {}).flat();
                            return;
                        }

                        if (!respuesta.ok) {
                            throw new Error('Respuesta no válida');
                        }

                        this.errores = [];
                        this.$refs.vista.srcdoc = await respuesta.text();
                    } catch (error) {
                        if (peticion === this.ultimaPeticion) {
                            this.errores = ['No se pudo actualizar la vista previa. Recarga la página e inténtalo de nuevo.'];
                        }
                    } finally {
                        if (peticion === this.ultimaPeticion) {
                            this.cargando = false;
                        }
                    }
                },
            }));
        });
    </script>
</body>
</html>