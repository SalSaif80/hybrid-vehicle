<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GeneralSetting;

class GeneralSettingController extends Controller
{
    public function index()
    {
        $settings = GeneralSetting::first();

        return view('dashboard.settings.general_settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = GeneralSetting::first();

        $settings->update([
            'tax' => $request->input('tax', 15), // Default to 15 if not provided
            'tax_number' => $request->input('tax_number'), // الرقم الضريبي
            'location_text' => $request->input('location_text'),
            'location_link' => $request->input('location_link'),
            'phone_number' => $request->input('phone_number'),
            'email' => $request->input('email'),
            'show_price_single_service_section' => $request->has('show_price_single_service_section'),
            'show_price_multi_service_section' => $request->has('show_price_multi_service_section'),
            'show_multi_service_section' => $request->has('show_multi_service_section'),
            'show_single_service_section' => $request->has('show_single_service_section'),
            'show_media_section' => $request->has('show_media_section'),
            'show_statistics_section' => $request->has('show_statistics_section'),
            'show_about_section' => $request->has('show_about_section'),
            'show_client_testimonials_section' => $request->has('show_client_testimonials_section'),
            'show_review_form_section' => $request->has('show_review_form_section'),
            'show_team_section' => $request->has('show_team_section'),
            // Social media links
            'whatsapp_link' => $request->input('whatsapp_link'),
            'snapchat_link' => $request->input('snapchat_link'),
            'tiktok_link' => $request->input('tiktok_link'),
            'instagram_link' => $request->input('instagram_link'),
            'youtube_link' => $request->input('youtube_link'),
            'facebook_link' => $request->input('facebook_link'),
        ]);

        return redirect()->back()->with('success', 'تم تحديث الإعدادات بنجاح');
    }
}
