<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Service;
use App\Models\CarVisit;

use App\Models\GeneralSetting;

class CarVisitController extends Controller
{
    public function create($car_id)
    {
        $car = Car::findOrFail($car_id); // Find the car by ID
        $services = Service::all(); // Get all services (or filter based on your needs)
        $tax_rate = GeneralSetting::first()->tax;

        return view('dashboard.visits.create', compact('car', 'services', 'tax_rate'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'mileage' => 'nullable|integer',
            'notes' => 'nullable|string',
            'total_price' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'tax' => 'required|numeric',
            'services' => 'array',
            'services.*' => 'exists:services,id',
        ]);

        // إنشاء سجل جديد في car_visits
        $visit = CarVisit::create([
            'car_id' => $validatedData['car_id'],
            'mileage' => $validatedData['mileage'] ?? null,
            'notes' => $validatedData['notes'] ?? null,
            'total_price' => $validatedData['total_price'],
            'discount' => $validatedData['discount'] ?? 0,
            'tax' => $validatedData['tax'],
            'status' => 0, // حالة الزيارة الافتراضية
            'visit_date' => now(),
        ]);

        // ربط الخدمات المحددة بالزيارة
        if (!empty($validatedData['services'])) {
            foreach ($validatedData['services'] as $service_id) {
                $visit->services()->attach($service_id, ['price' => 0]); // يجب تعديل السعر حسب الحاجة
            }
        }

        return redirect()->route('cars.index')->with('success', 'تمت إضافة الزيارة بنجاح.');
    }

    public function edit($id)
    {
        $visit = CarVisit::findOrFail($id);
        $car = $visit->car;
        $services = Service::all();
        $tax_rate = GeneralSetting::first()->tax;

        return view('dashboard.visits.edit', compact('visit', 'car', 'services', 'tax_rate'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'mileage' => 'nullable|integer',
            'notes' => 'nullable|string',
            'total_price' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'tax' => 'required|numeric',
            'services' => 'array',
            'services.*' => 'exists:services,id',
        ]);

        $visit = CarVisit::findOrFail($id);

        // تحديث البيانات الأساسية
        $visit->update([
            'mileage' => $validatedData['mileage'] ?? null,
            'notes' => $validatedData['notes'] ?? null,
            'total_price' => $validatedData['total_price'],
            'discount' => $validatedData['discount'] ?? 0,
            'tax' => $validatedData['tax'],
        ]);

        // تحديث الخدمات المرتبطة بالزيارة
        $visit->services()->sync($validatedData['services'] ?? []);

        return redirect()->route('cars.index')->with('success', 'تم تحديث بيانات الزيارة بنجاح.');
    }

    public function destroy($id)
    {
        $visit = CarVisit::findOrFail($id);

        // حذف الزيارة مع الخدمات المرتبطة بها
        $visit->services()->detach();
        $visit->delete();

        return redirect()->route('cars.index')->with('success', 'تم حذف الزيارة بنجاح.');
    }

    public function printVisit($id)
    {
        // الحصول على الزيارة باستخدام ID
        $visit = CarVisit::with(['car', 'services'])
            ->where('id', $id)
            ->first();

        // الحصول على السيارة باستخدام ID
        $car = Car::with('visits')->findOrFail($visit->car->id);

        // ترتيب الزيارات حسب التاريخ
        $visits = $car->visits->sortBy('visit_date');

        // تحديد ترتيب الزيارة
        $visitIndex = $visits->search(function ($v) use ($visit) {
            return $v->id === $visit->id;
        });

        // إضافة رقم الزيارة إلى البيانات
        $visitNumber = $visitIndex + 1; // إضافة 1 لأن ترتيب الـ array يبدأ من 0
        return view('dashboard.visits.printVisit', compact('visit', 'visitNumber'));
    }

    public function printAllVisits($id)
    {
        $car = Car::with(['carType', 'visits.services'])->find($id);
        // return $car->visits;
        return view('dashboard.visits.printAllVisits', compact('car'));
    }
}