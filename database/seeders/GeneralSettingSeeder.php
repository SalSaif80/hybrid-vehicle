<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\GeneralSetting;

class GeneralSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        GeneralSetting::create([
            'tax' => 15,
            'show_multi_service_section' => true,
            'show_single_service_section' => true,
            'show_statistics_section' => true,
            'show_about_section' => true,
            'show_client_testimonials_section' => true,
            'show_review_form_section' => true,
            'show_team_section' => true,
        ]);
    }
}
