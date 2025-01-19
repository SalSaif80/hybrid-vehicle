<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $technicians = Technician::all();
        return view('dashboard.technician.index', compact('technicians'));
    }

    // Show the form for creating a new resource
    public function create()
    {
        return view('dashboard.technician.create');
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
        ]);

        Technician::create($request->all());
        return redirect()->route('technicians.index')->with('success', 'تم إنشاء الموظف بنجاح.');
    }

    // Display the specified resource
    public function show(Technician $technician)
    {
        return view('dashboard.technician.show', compact('technician'));
    }

    // Show the form for editing the specified resource
    public function edit(Technician $technician)
    {
        return view('dashboard.technician.edit', compact('technician'));
    }

    // Update the specified resource in storage
    public function update(Request $request, Technician $technician)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
        ]);

        $technician->update($request->all());
        return redirect()->route('technicians.index')->with('success', 'تم تحديث الموظف بنجاح.');
    }

    // Remove the specified resource from storage
    public function destroy(Technician $technician)
    {
        $technician->delete();
        return redirect()->route('technicians.index')->with('success', 'تم حذف الموظف بنجاح.');
    }
}
