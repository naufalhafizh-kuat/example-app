<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;

Auth::routes();

Route::get('/', function () {
    return view('page.home');
});

Route::get('/about', function () {
    return view('page.about');
});

Route::get('/profile', [MahasiswaController::class, 'index']);
Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('projects/pdf', [AdminProjectController::class, 'exportPdf'])
        ->name('admin.projects.pdf');

    Route::resource('projects', AdminProjectController::class)
        ->except('show')
        ->names('admin.projects');

    // Halaman Data User (CRUD lewat AJAX ke /api/users)
    Route::view('users', 'admin.users.index')->name('admin.users.index');
});