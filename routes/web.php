<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/design', [ProjectController::class, 'design'])->name('design');
Route::get('/design/all', function() {
    return redirect()->route('design');
})->name('design.all');
Route::get('/design/posters', function() {
    return redirect()->route('design', ['subcategory' => 'posters']);
})->name('design.posters');
Route::get('/design/banners', function() {
    return redirect()->route('design', ['subcategory' => 'banners']);
})->name('design.banners');
Route::get('/design/social-media', function() {
    return redirect()->route('design', ['subcategory' => 'social-media']);
})->name('design.social-media');

Route::get('/video', [ProjectController::class, 'video'])->name('video');
Route::get('/website', [ProjectController::class, 'website'])->name('website');


Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/test', function () {
    $project = \App\Models\Project::with('media')->first();

    if (!$project) {
        return response()->json(['error' => 'No projects found']);
    }

    try {
        $projectData = \App\Data\ProjectData::fromModel($project);
        return response()->json([
            'success' => true,
            'data' => $projectData->toArray()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
    }
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
