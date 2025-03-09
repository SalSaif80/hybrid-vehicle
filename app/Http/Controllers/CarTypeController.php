<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CarType;

class CarTypeController extends Controller
{
    public function index()
    {
        $carTypes = CarType::all();
        return view('dashboard.car_types.index', compact('carTypes'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:car_types,name']);
        CarType::create($request->only('name'));
        return back()->with('success', 'تمت إضافة نوع السيارة بنجاح');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|unique:car_types,name,' . $id]);
        CarType::findOrFail($id)->update($request->only('name'));
        return back()->with('success', 'تم تحديث نوع السيارة بنجاح');
    }

    public function destroy($id)
    {
        CarType::findOrFail($id)->delete();
        return back()->with('success', 'تم حذف نوع السيارة بنجاح');
    }
}
