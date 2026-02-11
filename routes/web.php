<?php

use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Everything inside this group requires the user to be logged in
Route::middleware(['auth', 'verified'])->group(function () {

    // 1. Dashboard - Handled by the Controller to fetch Job data
    Route::get('/dashboard', [JobPostingController::class, 'index'])->name('dashboard');

    // 2. Create Page - This allows the "Post Job" button to work
    Route::get('/jobs/create', [JobPostingController::class, 'create'])->name('jobs.create');

    // 3. Store Action - This processes the form submission
    Route::post('/jobs', [JobPostingController::class, 'store'])->name('jobs.store');

    // Profile Routes (Default Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
