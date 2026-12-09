<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{

    public function show(Request $request): View
    {
        return view('dashboard', [
            'user' => $request->user(),
        ]);
    }


    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }


    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:50'],
            'location' => ['nullable', 'string', 'max:255'],

            'specialty' => ['nullable', 'string', Rule::in(User::SPECIALTIES)],
            'academic_level' => ['nullable', 'string', Rule::in(User::ACADEMIC_LEVELS)],
            'availability_status' => ['nullable', 'string', Rule::in(User::AVAILABILITY_STATUSES)],

            'skills' => ['nullable', 'array', 'max:30'],
            'skills.*' => ['required', 'string', 'max:50'],

            'experiences' => ['nullable', 'array', 'max:15'],
            'experiences.*.puesto' => ['required', 'string', 'max:100'],
            'experiences.*.empresa' => ['required', 'string', 'max:100'],
            'experiences.*.functions' => ['nullable', 'array', 'max:15'],
            'experiences.*.functions.*' => ['required', 'string', 'max:255'],

            'courses' => ['nullable', 'array', 'max:20'],
            'courses.*.name' => ['required', 'string', 'max:150'],
            'courses.*.institution' => ['required', 'string', 'max:150'],
            'courses.*.status' => ['required', Rule::in(['En curso', 'Completado'])],

            'languages' => ['nullable', 'array', 'max:10'],
            'languages.*.name' => ['required', 'string', 'max:50'],
            'languages.*.level' => ['required', Rule::in(['Nativo', 'Básico', 'Intermedio', 'Avanzado'])],
        ], $this->validationMessages(), $this->validationAttributes());

        foreach (['skills', 'experiences', 'courses', 'languages'] as $section) {
            $validated[$section] = $validated[$section] ?? [];
        }

        $validated['experiences'] = array_map(
            fn (array $experience) => $experience + ['functions' => []],
            $validated['experiences']
        );

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('dashboard')->with('status', 'profile-updated');
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'max:2048'],
        ]);

        $user = $request->user();

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
            $user->photo = $path;
            $user->save();
        }

        return Redirect::route('dashboard');
    }


    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }


    private function validationMessages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'array' => 'El campo :attribute no tiene un formato válido.',
            'email' => 'Escribe un correo electrónico válido.',
            'lowercase' => 'El :attribute debe estar en minúsculas.',
            'unique' => 'Ese :attribute ya está en uso.',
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
            'email' => 'correo electrónico',
            'phone' => 'teléfono',
            'location' => 'ubicación',
            'specialty' => 'especialidad',
            'academic_level' => 'nivel académico',
            'availability_status' => 'disponibilidad',
            'skills' => 'habilidades',
            'skills.*' => 'habilidad',
            'experiences' => 'experiencia laboral',
            'experiences.*.puesto' => 'puesto',
            'experiences.*.empresa' => 'empresa',
            'experiences.*.functions' => 'funciones',
            'experiences.*.functions.*' => 'función',
            'courses' => 'formación académica',
            'courses.*.name' => 'nombre del curso',
            'courses.*.institution' => 'institución',
            'courses.*.status' => 'estado del curso',
            'languages' => 'idiomas',
            'languages.*.name' => 'idioma',
            'languages.*.level' => 'nivel del idioma',
        ];
    }
}