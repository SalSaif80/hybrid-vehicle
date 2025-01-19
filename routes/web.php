<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CustomerOpinionController;
use App\Http\Controllers\SocialMediaController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\FactController;
use App\Http\Controllers\GeneralSettingController;
// use App\Models\SocialMedia;
use App\Models\CustomerOpinion;

Route::get('/', function () {
    return view('website.index');
})->name('home.page');

// website pages

Route::get('our-services', function () {
    return view('website.pages.services');
})->name('our.services');

Route::get('about-us', function () {
    return view('website.pages.about');
})->name('about.us');

Route::get('what-our-customers-say', function () {
    return view('website.pages.customer-opinions');
})->name('what.our.customers.say');

Route::get('our-team', function () {
    return view('website.pages.team');
})->name('our.team');

Route::get('contact-us', function () {
    return view('website.pages.contact');
})->name('contact');

Route::get('/t', function () {
    return view('dashboard.table-data');
});

Route::post('opinions', [CustomerOpinionController::class, 'store'])->name('customer_opinions.store');

Route::middleware('auth')
    ->prefix('h-v-dashboard')
    ->group(function () {
        Route::get('/', function () {
            $averageRating = CustomerOpinion::where('is_enabled', true)->avg('rating');
            $totalRatings = CustomerOpinion::where('is_enabled', true)->count();

            return view('dashboard.index', compact('averageRating', 'totalRatings'));
        })
            ->middleware(['verified'])
            ->name('dashboard');

        Route::resource('cars', CarController::class);
        Route::resource('services', ServiceController::class);

        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');

        Route::get('/invoices/{id}', [InvoiceController::class, 'print'])->name('invoices.print');

        Route::get('opinions', [CustomerOpinionController::class, 'index'])->name('customer_opinions.index');
        Route::patch('opinions/{opinion}', [CustomerOpinionController::class, 'update'])->name('customer_opinions.update');
        Route::patch('/customer_opinions/{id}/toggle', [CustomerOpinionController::class, 'toggle'])->name('customer_opinions.toggle');
        Route::delete('opinions/{opinion}', [CustomerOpinionController::class, 'destroy'])->name('customer_opinions.destroy');

        Route::view('group-services', 'dashboard.group_service.index')->name('group.services');

        Route::resource('social_media', SocialMediaController::class);

        Route::resource('technicians', TechnicianController::class);
        Route::resource('facts', FactController::class);
        Route::resource('general-settings', GeneralSettingController::class);

        Route::get('/settings', [GeneralSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [GeneralSettingController::class, 'update'])->name('settings.update');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

require __DIR__ . '/auth.php';
