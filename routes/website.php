<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\CustomerOpinionController;
use App\Models\Media;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Website Routes
|--------------------------------------------------------------------------
|
| Here are the routes for the public website pages that don't require
| authentication. These routes are accessible to all visitors.
|
*/

// Home page
Route::get('/', function () {
    $media = Media::latest()->get();
    return view('website.index', compact('media'));
})->name('home.page');

// Public pages
Route::get('our-services', function () {
    return view('website.pages.services');
})->name('our.services');

Route::get('what-our-customers-say', function () {
    return view('website.pages.customer-opinions');
})->name('what.our.customers.say');

Route::get('our-team', function () {
    return view('website.pages.team');
})->name('our.team');

Route::get('contact-us', function () {
    return view('website.pages.contact');
})->name('contact');

Route::get('/about-us', [AboutUsController::class, 'index'])->name('about.us');
