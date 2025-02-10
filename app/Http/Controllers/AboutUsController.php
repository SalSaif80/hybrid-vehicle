<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AboutUs;

class AboutUsController extends Controller
{
    public function index()
    {
        
        
        return view('website.pages.about');
    }

    public function dashboardIndex()
    {
        $aboutUs = AboutUs::all();
        
        return view('dashboard.about-us.index', compact('aboutUs'));
    }

    public function create()
    {
        return view('dashboard.about-us.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        AboutUs::create($request->all());

        return redirect()->route('dashboard.about-us.create')->with('success', 'تم تحديث قسم "حولنا" بنجاح.');
    }

    public function edit($id)
    {
        $aboutUs = AboutUs::findOrFail($id);
        return view('dashboard.about-us.edit', compact('aboutUs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $aboutUs = AboutUs::findOrFail($id);
        $aboutUs->update($request->all());

        return redirect()->route('dashboard.about-us.create')->with('success', 'تم تحديث قسم "حولنا" بنجاح.');
    }

    public function destroy($id)
    {
        $aboutUs = AboutUs::findOrFail($id);
        $aboutUs->delete();

        return redirect()->route('dashboard.about-us.create')->with('success', 'تم حذف قسم "حولنا" بنجاح.');
    }
}