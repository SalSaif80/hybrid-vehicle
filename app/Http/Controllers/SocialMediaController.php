<?php

namespace App\Http\Controllers;

use App\Models\SocialMedia;
use Illuminate\Http\Request;

class SocialMediaController extends Controller
{
    public function index()
    {
        $socialMediaLinks = SocialMedia::all();
        // return $socialMediaLinks;
        return view('dashboard.social_media.index', compact('socialMediaLinks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.social_media.create');
    }

    public function store(Request $request)
    {
        // return $request;
        $request->validate([
            'name' => 'required|string|max:255',
            'icon_class' => 'required|string|max:255',
            'link' => 'required|url',
            'color' => 'required|string|size:7',
            'text_size' => 'required|string|max:10',
        ]);

        SocialMedia::create([
            'name' => $request->name,
            'icon_class' => $request->icon_class,
            'link' => $request->link,
            'color' => $request->color,
            'text_size' => $request->text_size,
        ]);

        return redirect()->back()->with('success', 'Social media added successfully!');
    }

    public function edit(SocialMedia $socialMedia)
    {
        return view('dashboard.social_media.edit', compact('socialMedia'));
    }

    public function update(Request $request, SocialMedia $socialMedia)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon_class' => 'required|string|max:255',
            'link' => 'required|url',
            'color' => 'required|string|size:7',
            'text_size' => 'required|string|max:10',
        ]);

        $socialMedia->update([
            'name' => $request->name,
            'icon_class' => $request->icon_class,
            'link' => $request->link,
            'color' => $request->color,
            'text_size' => $request->text_size,
        ]);

        return redirect()->route('social_media.index')->with('success', 'Social media updated successfully!');
    }

    public function destroy(SocialMedia $socialMedia)
    {
        $socialMedia->delete();
        return redirect()->route('social_media.index')->with('success', 'تم حذف المنصة بنجاح!');
    }
}
