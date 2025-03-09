<?php

namespace App\Http\Controllers;

use App\Models\CustomerOpinion;
use Illuminate\Http\Request;

class CustomerOpinionController extends Controller
{
    /**
     * Display a listing of customer opinions.
     */
    public function index()
    {
        $opinions = CustomerOpinion::all();
        CustomerOpinion::where('is_read', false)->update(['is_read' => true]);
        return view('dashboard.customer_opinion.index', compact('opinions'));
    }

    /**
     * Store a new customer opinion.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'job' => 'required|string|max:255',
            'experience' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        CustomerOpinion::create([
            'username' => $request->username,
            'job' => $request->job,
            'experience' => $request->experience,
            'rating' => $request->rating,
            'is_enabled' => false,
        ]);

        return redirect()->back()->with('success', 'شكرا لتعليقاتك');
    }

    /**
     * Update the specified opinion.
     */
    public function update(Request $request, CustomerOpinion $opinion)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'job' => 'required|string|max:255',
            'experience' => 'required|string|max:1000',
            'is_enabled' => 'required|boolean',
        ]);

        $opinion->update($request->all());

        return redirect()->route('customer_opinions.index')->with('success', 'Opinion updated successfully');
    }

    public function toggle($id)
    {
        $opinion = CustomerOpinion::findOrFail($id);
        $opinion->is_enabled = !$opinion->is_enabled; // Toggle the boolean value
        $opinion->save();

        return redirect()->back()->with('success', 'تم تحديث الحالة بنجاح');
    }

    /**
     * Remove the specified opinion.
     */
    public function destroy(CustomerOpinion $opinion)
    {
        $opinion->delete();

        return redirect()->route('customer_opinions.index')->with('success', 'Opinion deleted successfully');
    }
}