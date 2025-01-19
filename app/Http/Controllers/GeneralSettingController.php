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
            'show_multi_service_section' => $request->has('show_multi_service_section'),
            'show_single_service_section' => $request->has('show_single_service_section'),
            'show_statistics_section' => $request->has('show_statistics_section'),
            'show_about_section' => $request->has('show_about_section'),
            'show_client_testimonials_section' => $request->has('show_client_testimonials_section'),
            'show_review_form_section' => $request->has('show_review_form_section'),
            'show_team_section' => $request->has('show_team_section'),
        ]);

        return redirect()->back()->with('success', 'تم تحديث الإعدادات بنجاح');
    }
}
