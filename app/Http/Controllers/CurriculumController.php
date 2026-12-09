<?php

namespace App\Http\Controllers;

use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CurriculumController extends Controller
{
    public function show(Request $request): View
    {
        return view('curriculum', [
            'cv' => $this->defaults($request->user()),
        ]);
    }

    public function preview(Request $request): View
    {
        return view('curriculum.hoja', [
            'cv' => $this->sheetData($request),
            'preview' => true,
        ]);
    }

    public function pdf(Request $request): StreamedResponse
    {
        $cv = $this->sheetData($request);

        $html = view('curriculum.hoja', [
            'cv' => $cv,
            'preview' => false,
        ])->render();

        $options = new Options();
        $options->set('defaultFont', 'Helvetica');
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'Curriculum-' . (Str::slug($cv['name']) ?: 'estudiante') . '.pdf';

        return response()->streamDownload(function () use ($dompdf) {
            echo $dompdf->output();
        }, $filename, ['Content-Type' => 'application/pdf']);
    }

    private function defaults(User $user): array
    {
        $text = fn ($value): string => is_string($value) ? trim($value) : '';
        $notEmpty = fn (string $value): bool => $value !== '';

        $experiences = [];
        foreach ((array) $user->experiences as $experience) {
            if (! is_array($experience)) {
                continue;
            }

            $puesto = $text($experience['puesto'] ?? null);
            $empresa = $text($experience['empresa'] ?? null);

            if ($puesto === '' && $empresa === '') {
                continue;
            }

            $functions = array_filter(array_map($text, (array) ($experience['functions'] ?? [])), $notEmpty);

            $experiences[] = [
                'title' => $puesto !== '' ? $puesto : $empresa,
                'company' => $puesto !== '' ? $empresa : '',
                'period' => '',
                'functions_text' => implode("\n", $functions),
            ];
        }

        $education = [];
        $specialty = $text($user->specialty);
        $level = $text($user->academic_level);

        if ($specialty !== '' || $level !== '') {
            $education[] = [
                'title' => $specialty !== '' ? 'Especialidad en ' . $specialty : $level,
                'detail' => $specialty !== '' ? $level : '',
                'period' => '',
            ];
        }

        foreach ((array) $user->courses as $course) {
            if (! is_array($course)) {
                continue;
            }

            $name = $text($course['name'] ?? null);

            if ($name === '') {
                continue;
            }

            $education[] = [
                'title' => $name,
                'detail' => $text($course['institution'] ?? null),
                'period' => $text($course['status'] ?? null),
            ];
        }

        $languages = [];
        foreach ((array) $user->languages as $language) {
            if (! is_array($language)) {
                continue;
            }

            $name = $text($language['name'] ?? null);

            if ($name === '') {
                continue;
            }

            $languages[] = [
                'name' => $name,
                'level' => $text($language['level'] ?? null),
            ];
        }

        $skills = array_filter(array_map($text, (array) $user->skills), $notEmpty);

        return [
            'name' => $text($user->name),
            'location' => $text($user->location),
            'phone' => $text($user->phone),
            'email' => $text($user->email),
            'extra' => '',
            'summary' => '',
            'skills_text' => implode("\n", $skills),
            'experiences' => $experiences,
            'education' => $education,
            'languages' => $languages,
            'references' => [],
        ];
    }

    private function sheetData(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
            'extra' => ['nullable', 'string', 'max:200'],
            'summary' => ['nullable', 'string', 'max:1200'],
            'skills_text' => ['nullable', 'string', 'max:2000'],

            'experiences' => ['nullable', 'array', 'max:15'],
            'experiences.*.title' => ['required', 'string', 'max:100'],
            'experiences.*.company' => ['nullable', 'string', 'max:100'],
            'experiences.*.period' => ['nullable', 'string', 'max:60'],
            'experiences.*.functions_text' => ['nullable', 'string', 'max:4000'],

            'education' => ['nullable', 'array', 'max:25'],
            'education.*.title' => ['required', 'string', 'max:150'],
            'education.*.detail' => ['nullable', 'string', 'max:150'],
            'education.*.period' => ['nullable', 'string', 'max:60'],

            'languages' => ['nullable', 'array', 'max:10'],
            'languages.*.name' => ['required', 'string', 'max:50'],
            'languages.*.level' => ['nullable', Rule::in(['Nativo', 'Básico', 'Intermedio', 'Avanzado'])],

            'references' => ['nullable', 'array', 'max:5'],
            'references.*.name' => ['required', 'string', 'max:100'],
            'references.*.phone' => ['nullable', 'string', 'max:50'],
        ], $this->validationMessages(), $this->validationAttributes());

        $lines = fn (?string $text): array => array_values(array_filter(
            array_map('trim', preg_split('/\R/u', (string) $text) ?: []),
            fn (string $line): bool => $line !== ''
        ));

        return [
            'name' => trim($validated['name']),
            'contact' => array_values(array_filter([
                $validated['location'] ?? null,
                $validated['phone'] ?? null,
                $validated['email'] ?? null,
                $validated['extra'] ?? null,
            ], fn ($item) => filled($item))),
            'summary' => trim((string) ($validated['summary'] ?? '')),
            'experiences' => array_values(array_map(fn (array $experience) => [
                'title' => trim($experience['title']),
                'company' => trim((string) ($experience['company'] ?? '')),
                'period' => trim((string) ($experience['period'] ?? '')),
                'functions' => $lines($experience['functions_text'] ?? ''),
            ], $validated['experiences'] ?? [])),
            'education' => array_values(array_map(fn (array $item) => [
                'title' => trim($item['title']),
                'detail' => trim((string) ($item['detail'] ?? '')),
                'period' => trim((string) ($item['period'] ?? '')),
            ], $validated['education'] ?? [])),
            'skills' => $lines($validated['skills_text'] ?? ''),
            'languages' => array_values(array_map(fn (array $language) => [
                'name' => trim($language['name']),
                'level' => trim((string) ($language['level'] ?? '')),
            ], $validated['languages'] ?? [])),
            'references' => array_values(array_map(fn (array $reference) => [
                'name' => trim($reference['name']),
                'phone' => trim((string) ($reference['phone'] ?? '')),
            ], $validated['references'] ?? [])),
        ];
    }

    private function validationMessages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'array' => 'El campo :attribute no tiene un formato válido.',
            'email' => 'Escribe un correo electrónico válido.',
            'in' => 'La opción elegida en :attribute no es válida.',
            'max' => [
                'string' => 'El campo :attribute no puede superar los :max caracteres.',
                'array' => 'No puedes agregar más de :max elementos en :attribute.',
            ],
        ];
    }

    private function validationAttributes(): array
    {
        return [
            'name' => 'nombre',
            'location' => 'ubicación',
            'phone' => 'teléfono',
            'email' => 'correo electrónico',
            'extra' => 'otros datos',
            'summary' => 'perfil profesional',
            'skills_text' => 'habilidades',
            'experiences' => 'experiencia laboral',
            'experiences.*.title' => 'puesto',
            'experiences.*.company' => 'empresa',
            'experiences.*.period' => 'periodo de la experiencia',
            'experiences.*.functions_text' => 'funciones',
            'education' => 'educación',
            'education.*.title' => 'título de la educación',
            'education.*.detail' => 'institución',
            'education.*.period' => 'periodo de la educación',
            'languages' => 'idiomas',
            'languages.*.name' => 'idioma',
            'languages.*.level' => 'nivel del idioma',
            'references' => 'referencias',
            'references.*.name' => 'nombre de la referencia',
            'references.*.phone' => 'teléfono de la referencia',
        ];
    }
}