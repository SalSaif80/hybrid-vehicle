<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarTypeController;
use App\Http\Controllers\CarVisitController;
use App\Http\Controllers\CustomerOpinionController;
use App\Http\Controllers\FactController;
use App\Http\Controllers\GeneralSettingController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SocialMediaController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\WorkingHourController;
use App\Models\CustomerOpinion;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
|
| Here are the routes for the admin dashboard that require authentication.
| All routes are prefixed with 'h-v-dashboard' and require auth middleware.
|
*/

Route::middleware('auth')
    ->prefix('h-v-dashboard')
    ->group(function () {

        // Dashboard home
        Route::get('/', function () {
            $averageRating = CustomerOpinion::where('is_enabled', true)->avg('rating');
            $totalRatings = CustomerOpinion::where('is_enabled', true)->count();
            return view('dashboard.index', compact('averageRating', 'totalRatings'));
        })
            ->middleware(['verified'])
            ->name('dashboard');

        // Car Management Routes
        Route::resource('cars', CarController::class);
        Route::get('laravel/{id}', [CarController::class, 'laravel']);
        Route::resource('car-types', CarTypeController::class);

        // Car Visit Routes
        Route::prefix('visits')->group(function () {
            Route::get('/car/{car_id}/add-visit', [CarVisitController::class, 'create'])->name('visits.create');
            Route::post('/store', [CarVisitController::class, 'store'])->name('visits.store');
            Route::get('/{id}/edit', [CarVisitController::class, 'edit'])->name('visits.edit');
            Route::put('/{id}', [CarVisitController::class, 'update'])->name('visits.update');
            Route::get('/{id}/print', [CarVisitController::class, 'printVisit'])->name('visit.print');
            Route::get('/{id}/print/all', [CarVisitController::class, 'printAllVisits'])->name('visit.all.print');
        });
        Route::delete('/car-visits/{id}', [CarVisitController::class, 'destroy'])->name('car_visits.destroy');

        // Service Management
        Route::resource('services', ServiceController::class);
        Route::view('group-services', 'dashboard.group_service.index')->name('group.services');

        // Invoice Management
        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::get('/invoices/{id}', [InvoiceController::class, 'print'])->name('invoices.print');

        // Customer Opinion Management
        Route::get('opinions', [CustomerOpinionController::class, 'index'])->name('customer_opinions.index');
        Route::patch('opinions/{opinion}', [CustomerOpinionController::class, 'update'])->name('customer_opinions.update');
        Route::patch('/customer_opinions/{id}/toggle', [CustomerOpinionController::class, 'toggle'])->name('customer_opinions.toggle');
        Route::delete('opinions/{opinion}', [CustomerOpinionController::class, 'destroy'])->name('customer_opinions.destroy');

        // Content Management
        Route::resource('social_media', SocialMediaController::class);
        Route::resource('technicians', TechnicianController::class);
        Route::resource('facts', FactController::class);

        // About Us Management
        Route::get('/about-us', [AboutUsController::class, 'dashboardIndex'])->name('dashboard.about-us.create');
        Route::get('/about-us/create', [AboutUsController::class, 'create'])->name('about-us.create');
        Route::post('/about-us', [AboutUsController::class, 'store'])->name('about-us.store');
        Route::get('/about-us/{id}/edit', [AboutUsController::class, 'edit'])->name('about-us.edit');
        Route::put('/about-us/{id}', [AboutUsController::class, 'update'])->name('about-us.update');
        Route::delete('/about-us/{id}', [AboutUsController::class, 'destroy'])->name('about-us.destroy');

        // Working Hours Management
        Route::get('/working-hour', [WorkingHourController::class, 'dashboardIndex'])->name('dashboard.working-hour');
        Route::post('/working-hour', [WorkingHourController::class, 'store'])->name('store.working-hour');
        Route::get('/working-hour/{id}/edit', [WorkingHourController::class, 'edit'])->name('edit.working-hour');
        Route::put('/working-hour/{id}', [WorkingHourController::class, 'update'])->name('update.working-hour');
        Route::delete('/working-hour/{id}', [WorkingHourController::class, 'destroy'])->name('destroy.working-hour');

        // Media Management
        Route::get('/media', [MediaController::class, 'dashboardIndex'])->name('dashboard.media');
        Route::post('/media', [MediaController::class, 'store'])->name('media.store');
        Route::delete('/media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

        // Settings Management
        Route::resource('general-settings', GeneralSettingController::class);
        Route::get('/settings', [GeneralSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [GeneralSettingController::class, 'update'])->name('settings.update');

        // Bank Account Management
        Route::get('banks_accounts', function () {
            return view('dashboard.bank_account.index');
        })->name('dashboard.account_bank');

        // Profile Management
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
