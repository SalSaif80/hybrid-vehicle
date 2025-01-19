<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Car;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('dashboard.service.index', compact('services'));
    }

    public function show($id)
    {
        // Retrieve the service by ID
        $service = Service::find($id);

        // Check if the service exists
        if (!$service) {
            return redirect()->route('services.index')->with('error', 'لم يتم العثور على الخدمة');
        }

        // Retrieve cars associated with the service
        $cars_with_service = Car::whereHas('services', function ($query) use ($id) {
            $query->where('service_id', $id);
        })
            ->with('services')
            ->get();

        // Return the view with the cars and service data
        return view('dashboard.service.show', compact('cars_with_service', 'service'));
    }

    public function create()
    {
        return view('dashboard.service.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        Service::create($request->all());
        return redirect()->route('services.index')->with('success', 'تم إنشاء الخدمة بنجاح.');
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        // Update the service
        $service->update([
            'service_name' => $request->service_name,
            'price' => $request->price,
        ]);

        return redirect()->back()->with('success', 'تم تعديل الخدمة بنجاح');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('services.index')->with('success', 'تم حذف الخدمة بنجاح.');
    }
}
