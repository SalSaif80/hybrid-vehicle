<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\CustomerOpinion;
use App\Models\Technician;
use App\Models\Service;
use App\Models\Group;
use App\Models\Fact;
use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (Schema::hasTable('customer_opinions')) {
            view()->share('opinions', CustomerOpinion::where('is_enabled', true)->get());
        } else {
            view()->share('opinions', collect()); // Provide an empty collection as a fallback
        }

        if (Schema::hasTable('technicians')) {
            view()->share('employees', Technician::all());
        } else {
            view()->share('employees', collect());
        }

        if (Schema::hasTable('services')) {
            view()->share('single_services', Service::select('service_name', 'price')->get());
        } else {
            view()->share('single_services', collect());
        }

        if (Schema::hasTable('groups')) {
            view()->share('group_services', Group::with('services')->get());
        } else {
            view()->share('group_services', collect());
        }

        if (Schema::hasTable('facts')) {
            view()->share('facts', Fact::all());
        } else {
            view()->share('facts', collect());
        }

        if (Schema::hasTable('general_settings')) {
            view()->share('settings', GeneralSetting::first());
        } else {
            view()->share('settings', null); // Provide null as a fallback for settings
        }
    }
}