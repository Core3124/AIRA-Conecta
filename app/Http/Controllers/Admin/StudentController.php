<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $especialidad = $request->input('especialidad');
        $disponibilidad = $request->input('disponibilidad');

        $students = User::where('role', User::ROLE_STUDENT)
            ->withCount('jobApplications')
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($especialidad, function ($query, $especialidad) {
                $query->where('specialty', $especialidad);
            })
            ->when($disponibilidad, function ($query, $disponibilidad) {
                $query->where('availability_status', $disponibilidad);
            })
            ->orderBy('name')
            ->get();

        return view('admin.estudiantes.index', compact('students', 'search', 'especialidad', 'disponibilidad'));
    }

    public function show(User $user): View
    {
        abort_unless($user->isStudent(), 404);

        $applications = $user->jobApplications()->with('offer')->latest()->get();

        return view('admin.estudiantes.show', [
            'student' => $user,
            'applications' => $applications,
        ]);
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        abort_unless($user->isStudent(), 404);

        $user->is_active = ! $user->isActive();
        $user->save();

        $message = $user->isActive()
            ? "La cuenta de {$user->name} se activó."
            : "La cuenta de {$user->name} se desactivó. No podrá postularse ni modificar su perfil.";

        return Redirect::back()->with('success', $message);
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_unless($user->isStudent(), 404);

        $name = $user->name;
        $photo = $user->photo;
        $total = $user->jobApplications()->count();

        DB::transaction(function () use ($user) {
            $user->jobApplications()->delete();

            DB::table('sessions')->where('user_id', $user->id)->delete();

            $user->delete();
        });

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return Redirect::route('admin.estudiantes.index')
            ->with('success', "La cuenta de {$name} y sus {$total} postulación(es) se eliminaron.");
    }
}