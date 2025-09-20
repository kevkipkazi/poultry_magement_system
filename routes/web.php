<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FlockController;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\InventoryController;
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

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



// Flock management
Route::resource('flocks', FlockController::class);

Route::prefix('flocks/{flock}')->group(function () {
    Route::post('health-records', [HealthRecordController::class, 'store'])->name('health-records.store');
});
Route::prefix('health-records')->group(function () {
    Route::post('{flock}', [HealthRecordController::class, 'store'])->name('health-records.store');
    Route::put('{healthRecord}', [HealthRecordController::class, 'update'])->name('health-records.update');
    Route::delete('{healthRecord}', [HealthRecordController::class, 'destroy'])->name('health-records.destroy');
});
// Inventory management
Route::resource('inventory', InventoryController::class)->except(['show']);

// Additional routes for reports and analytics
Route::get('/reports/performance', [ReportController::class, 'performance'])
    ->name('reports.performance');
Route::get('/reports/financial', [ReportController::class, 'financial'])
    ->name('reports.financial');

require __DIR__.'/auth.php';
