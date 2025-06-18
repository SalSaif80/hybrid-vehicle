<?php

use App\Models\Car;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Development Routes
|--------------------------------------------------------------------------
|
| These routes are for development and testing purposes only.
| They should be removed or disabled in production environment.
|
*/

// Test route for table data
Route::get('/t', function () {
    return view('dashboard.table-data');
});

// Test route for car data with relationships
Route::get('/test', function () {
    $cars = Car::with(['carType', 'visits.services'])->get();
    return response()->json($cars);
});
