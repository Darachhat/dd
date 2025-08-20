<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Public / Marketing
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Contact
|--------------------------------------------------------------------------
*/
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Dynamic Project Browsing
| /projects/{category}                -> list category
| /projects/{category}/{subcategory}  -> list filtered by subcategory
|--------------------------------------------------------------------------
| Examples:
| /projects/design
| /projects/design/posters
| /projects/video/documentary
|--------------------------------------------------------------------------
*/
Route::get('/projects/{category}/{subcategory?}', [ProjectController::class, 'category'])
    ->where([
        // Accept letters, numbers, dashes (subcategory already slug-like)
        'category'    => '[A-Za-z\-]+',
        'subcategory' => '[A-Za-z0-9\-]+',
    ])
    ->name('projects.category');

/*
|--------------------------------------------------------------------------
| Legacy Category-Specific Routes (Backward Compatibility)
| Redirect old paths to new pattern. You can switch to 301 after confirming.
|--------------------------------------------------------------------------
*/
Route::prefix('design')->group(function () {
    Route::get('/', fn() => redirect()->route('projects.category', ['category' => 'design']))->name('design');
    Route::get('/{subcategory}', function (string $subcategory) {
        return redirect()->route('projects.category', ['category' => 'design', 'subcategory' => $subcategory]);
    })->where('subcategory', '[A-Za-z0-9\-]+');
});

Route::prefix('video')->group(function () {
    Route::get('/', fn() => redirect()->route('projects.category', ['category' => 'video']))->name('video');
    Route::get('/{subcategory}', function (string $subcategory) {
        return redirect()->route('projects.category', ['category' => 'video', 'subcategory' => $subcategory]);
    })->where('subcategory', '[A-Za-z0-9\-]+');
});

Route::prefix('website')->group(function () {
    Route::get('/', fn() => redirect()->route('projects.category', ['category' => 'website']))->name('website');
    Route::get('/{subcategory}', function (string $subcategory) {
        return redirect()->route('projects.category', ['category' => 'website', 'subcategory' => $subcategory]);
    })->where('subcategory', '[A-Za-z0-9\-]+');
});

/*
|--------------------------------------------------------------------------
| Auth / Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Test endpoint (debug)
|--------------------------------------------------------------------------
*/
Route::get('/test', function () {
    $project = \App\Models\Project::with('media')->first();

    if (!$project) {
        return response()->json(['error' => 'No projects found']);
    }

    try {
        $projectData = \App\Data\ProjectData::fromModel($project);
        return response()->json([
            'success' => true,
            'data' => $projectData->toArray(),
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
    }
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
