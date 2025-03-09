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
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\WorkingHourController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\CarTypeController;
use App\Http\Controllers\CarVisitController;
use App\Models\Car;
use App\Models\CustomerOpinion;
use App\Models\Media;

Route::get('/', function () {
    $media = Media::latest()->get();
    return view('website.index', compact('media'));
})->name('home.page');

// website pages

Route::get('our-services', function () {
    return view('website.pages.services');
})->name('our.services');

// Route::get('about-us', function () {

// })->name('about.us');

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

Route::get('/t', function () {
    return view('dashboard.table-data');
});

Route::post('opinions', [CustomerOpinionController::class, 'store'])->name('customer_opinions.store');

Route::get('/test', function () {
    $cars = Car::with(['carType', 'visits.services'])->get();
    return response()->json($cars);
});

Route::middleware('auth')
    ->prefix('h-v-dashboard')
    ->group(function () {
        Route::get('/', function () {
            $averageRating = CustomerOpinion::where('is_enabled', true)->avg('rating');
            $totalRatings = CustomerOpinion::where('is_enabled', true)->count();
            // $unreadOpinions = CustomerOpinion::where('is_read', false)->get();
            // return $unreadOpinions;
            return view('dashboard.index', compact('averageRating', 'totalRatings'));
        })
            ->middleware(['verified'])
            ->name('dashboard');

        Route::resource('cars', CarController::class);

        Route::get('/car/{car_id}/add-visit', [CarVisitController::class, 'create'])->name('visits.create');
        Route::post('/visits/store', [CarVisitController::class, 'store'])->name('visits.store');
        Route::get('/visits/{id}/edit', [CarVisitController::class, 'edit'])->name('visits.edit');
        Route::put('/visits/{id}', [CarVisitController::class, 'update'])->name('visits.update');
        Route::delete('/car-visits/{id}', [CarVisitController::class, 'destroy'])->name('car_visits.destroy');
        Route::get('/visits/{id}/print', [CarVisitController::class, 'printVisit'])->name('visit.print');
        Route::get('/visits/{id}/print/all', [CarVisitController::class, 'printAllVisits'])->name('visit.all.print');

        Route::get('laravel/{id}', [CarController::class, 'laravel']);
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

        Route::get('banks_accounts', function () {
            return view('dashboard.bank_account.index');
        })->name('dashboard.account_bank');

        Route::get('/about-us', [AboutUsController::class, 'dashboardIndex'])->name('dashboard.about-us.create');
        Route::get('/about-us/create', [AboutUsController::class, 'create'])->name('about-us.create');
        Route::post('/about-us', [AboutUsController::class, 'store'])->name('about-us.store');
        Route::get('/about-us/{id}/edit', [AboutUsController::class, 'edit'])->name('about-us.edit');
        Route::put('/about-us/{id}', [AboutUsController::class, 'update'])->name('about-us.update');
        Route::delete('/about-us/{id}', [AboutUsController::class, 'destroy'])->name('about-us.destroy');

        Route::get('/working-hour', [WorkingHourController::class, 'dashboardIndex'])->name('dashboard.working-hour');
        Route::post('/working-hour', [WorkingHourController::class, 'store'])->name('store.working-hour');
        Route::get('/working-hour/{id}/edit', [WorkingHourController::class, 'edit'])->name('edit.working-hour');
        Route::put('/working-hour/{id}', [WorkingHourController::class, 'update'])->name('update.working-hour');
        Route::delete('/working-hour/{id}', [WorkingHourController::class, 'destroy'])->name('destroy.working-hour');

        Route::get('/media', [MediaController::class, 'dashboardIndex'])->name('dashboard.media');
        Route::post('/media', [MediaController::class, 'store'])->name('media.store');
        Route::delete('/media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

        Route::resource('car-types', CarTypeController::class);
    });

require __DIR__ . '/auth.php';