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
            'location_link' => 'https://maps.app.goo.gl/rX2xBzGBWf9KnzDt9',
            'location_text' => 'طريق الملك عبد الله, الرياض, المملكة العربية السعودية',
            'tax_number' => '',
            'phone_number' => '966582000406',
            'email' => '',
            'whatsapp_link' => 'https://api.whatsapp.com/message/KIWGYXDIHMMLE1?autoload=1&app_absent=0',
            'snapchat_link' => 'https://www.snapchat.com/add/hybrid.vehicle?share_id=cP9EVa55Yes&locale=ar-AA',
            'tiktok_link' => 'https://www.tiktok.com/@hybrid.vehicle?lang=ar',
            'instagram_link' => 'https://www.instagram.com/hybrid.vehicle/',
            'youtube_link' => 'https://www.youtube.com/@ev_carhybird9545',
            'facebook_link' => 'https://www.facebook.com/profile.php?id=61550248868491',
            'show_price_multi_service_section' => true,
            'show_price_single_service_section' => true,
            'show_multi_service_section' => true,
            'show_single_service_section' => true,
            'show_media_section' => true,
            'show_statistics_section' => true,
            'show_about_section' => true,
            'show_client_testimonials_section' => true,
            'show_review_form_section' => true,
            'show_team_section' => true,
        ]);
    }
}
