<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// --- Public Routes ---
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.home');
Route::post('/send-message', [PortfolioController::class, 'sendMessage'])->name('contact.send');

// --- Admin Auth Routes ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Protected Admin Routes ---
Route::middleware(['is_admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Yahan route Controller ke dashboard method ko hit karega
    Route::get('/', [AuthController::class, 'dashboard'])->name('dashboard');
    
    // Resource Routes
    Route::resource('projects', ProjectController::class);
    Route::resource('skills', SkillController::class);
    Route::resource('education', EducationController::class);
    Route::resource('experience', ExperienceController::class);
    Route::resource('messages', MessageController::class);
}); 

Route::get('/resume', function () {
    $path = storage_path('app/public/resume.pdf'); // ← apni file ka naam yahan likhein

    if (!file_exists($path)) {
        abort(404, 'Resume not found.');
    }

    return response()->file($path, [
        'Content-Type'        => 'application/pdf',
        'Content-Disposition' => 'inline; filename="Naveed_Ahmed_Resume.pdf"',
        // "inline" = new tab mein open hoga, browser download button bhi dega
    ]);
})->name('resume.view');