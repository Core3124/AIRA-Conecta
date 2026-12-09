<?php

use App\Http\Controllers\Admin\JobApplicationController as AdminJobApplicationController;
use App\Http\Controllers\Admin\OfferController as AdminOfferController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('inicio');

Route::get('/ofertas', [OfferController::class, 'index'])->name('ofertas.index');

Route::get('/dashboard', [ProfileController::class, 'show'])
    ->middleware(['auth', 'redirect.admin', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'redirect.admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->middleware('student.active')->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/photo', [ProfileController::class, 'updatePhoto'])->middleware('student.active')->name('profile.photo.update');
});

Route::middleware(['auth', 'role:estudiante'])->group(function () {
    Route::get('/postulaciones', [JobApplicationController::class, 'index'])->name('postulaciones.index');
    Route::post('/ofertas/{offer}/postular', [JobApplicationController::class, 'store'])->middleware('student.active')->name('postulaciones.store');

    Route::get('/curriculum', [CurriculumController::class, 'show'])->name('curriculum.index');
    Route::post('/curriculum/vista-previa', [CurriculumController::class, 'preview'])->name('curriculum.preview');
    Route::post('/curriculum/pdf', [CurriculumController::class, 'pdf'])->name('curriculum.pdf');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/ofertas')->name('panel');

    Route::get('/ofertas', [AdminOfferController::class, 'index'])->name('ofertas.index');
    Route::get('/ofertas/crear', [AdminOfferController::class, 'create'])->name('ofertas.create');
    Route::post('/ofertas', [AdminOfferController::class, 'store'])->name('ofertas.store');
    Route::get('/ofertas/{offer}/editar', [AdminOfferController::class, 'edit'])->name('ofertas.edit');
    Route::put('/ofertas/{offer}', [AdminOfferController::class, 'update'])->name('ofertas.update');
    Route::patch('/ofertas/{offer}/estado', [AdminOfferController::class, 'toggleStatus'])->name('ofertas.status');
    Route::delete('/ofertas/{offer}', [AdminOfferController::class, 'destroy'])->name('ofertas.destroy');

    Route::get('/postulaciones', [AdminJobApplicationController::class, 'index'])->name('postulaciones.index');
    Route::patch('/postulaciones/{jobApplication}', [AdminJobApplicationController::class, 'update'])->name('postulaciones.update');

    Route::get('/estudiantes', [AdminStudentController::class, 'index'])->name('estudiantes.index');
    Route::get('/estudiantes/{user}', [AdminStudentController::class, 'show'])->name('estudiantes.show');
    Route::patch('/estudiantes/{user}/estado', [AdminStudentController::class, 'toggleStatus'])->name('estudiantes.status');
    Route::delete('/estudiantes/{user}', [AdminStudentController::class, 'destroy'])->name('estudiantes.destroy');
});

require __DIR__.'/auth.php';