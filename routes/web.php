<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Include website routes (public pages)
require __DIR__ . '/website.php';

// Include dashboard routes (admin panel)
require __DIR__ . '/dashboard.php';

// Include development routes (only for development)
if (app()->environment('local', 'testing')) {
    require __DIR__ . '/dev.php';
}

// Include authentication routes
require __DIR__ . '/auth.php';