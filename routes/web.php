<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PlantEntryController;
use App\Http\Controllers\SpeciesController;
use App\Http\Controllers\PlantController;


// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
/// admin controller
Route::middleware(['auth'])->group(function () {
    Route::resource('agents', AgentController::class); 
});
Route::resource('properties', PropertyController::class);
// Listing + filters
Route::get('/plants/entries', [PlantEntryController::class, 'index'])->name('plant-entries.index');
Route::get('/plants/entries/create', [PlantEntryController::class, 'create'])->name('plant-entries.create');
Route::post('/plants/entries', [PlantEntryController::class, 'store'])->name('plant-entries.store');
Route::get('/plants/{plant}/species', [SpeciesController::class, 'byPlant'])->name('species.byPlant');
Route::resource('plants', PlantController::class);

Route::post('/plants/quick-store', [PlantController::class, 'quickStore'])
    ->name('plants.quick-store');
    
Route::resource('species', SpeciesController::class);



require __DIR__.'/auth.php';
