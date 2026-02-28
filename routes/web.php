<?php

use App\Filament\Resources\AttractionsResource;
use App\Http\Controllers\AttractionController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\FavouritesController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\PlannerController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TripPlannerController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [HotelController::class, 'home'])->name('home');

Route::get('/about', function () { return view('about'); })->name('about');

Route::get('/hoteldetail', function () { return view('hoteldetail'); })->name('hoteldetail');
Route::get('/attractiondetail', function () { return view('attractiondetail'); })->name('hoteldetail');

Route::middleware(['auth'])->group(function () {
    Route::get('/tripplanner', [TripPlannerController::class, 'index'])->name('tripplanner');
    Route::delete('/tripplanner/{id}', [TripPlannerController::class, 'destroy'])->name('tripplanner.delete');
});



Route::get('/hotels', [HotelController::class, 'hotels'])->name('hotels');
Route::get('/hotel/{id}', [HotelController::class, 'show'])->name('hotel.show');

Route::get('/attractions', [AttractionController::class, 'index'])->name('attractions');
Route::get('/attraction/{id}', [AttractionController::class, 'show'])->name('attraction.show');
Route::post('/savedattractions/store', [AttractionController::class, 'store'])->name('savedattractions.store');


Route::post('/planner/add', [PlannerController::class, 'add'])->name('planner.add');
Route::post('/review/add', [ReviewController::class, 'store'])->name('review.add');

Route::get('/favourites', [FavouritesController::class, 'index'])->name('favourites')->middleware('auth');


Route::post('/save-hotel', [HotelController::class, 'saveHotel'])->name('hotel.save');

Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard',[HotelController::class, 'home'])->name('dashboard');
});
