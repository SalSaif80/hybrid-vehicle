<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WorkingHour;

class WorkingHourController extends Controller
{
    public function dashboardIndex()
    {
        $workingHours = WorkingHour::all();

        return view('dashboard.working-hour.index', compact('workingHours'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'available_days' => 'required|string',
            'available_time' => 'nullable|string',
        ]);

        WorkingHour::create([
            'available_days' => $request->available_days,
            'available_time' => $request->available_time,
        ]);

        return redirect()->back()->with('success', 'تم حفظ البيانات بنجاح!');
    }

    public function edit($id)
    {
        $workingHour = WorkingHour::findOrFail($id);
        return view('dashboard.working-hour.edit', compact('workingHour'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'available_days' => 'required|string',
            'available_time' => 'nullable|string',
        ]);

        $workingHour = WorkingHour::findOrFail($id);
        $workingHour->update([
            'available_days' => $request->available_days,
            'available_time' => $request->available_days === 'مغلق' ? null : $request->available_time,
        ]);

        return redirect()->route('dashboard.working-hour')->with('success', 'تم تحديث البيانات بنجاح!');
    }

    public function destroy($id)
    {
        $workingHour = WorkingHour::findOrFail($id);
        $workingHour->delete();

        return redirect()->route('dashboard.working-hour')->with('success', 'تم حذف البيانات بنجاح!');
    }
}
