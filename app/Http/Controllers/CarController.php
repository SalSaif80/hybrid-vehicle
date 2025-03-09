<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarType;
use App\Models\Service;
use App\Models\Invoice;
use App\Models\GeneralSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
// use App\Jobs\SendCarStatusUpdateEmail;

class CarController extends Controller
{
    // عرض قائمة السيارات
    public function index()
    {
        $cars = Car::with(['carType', 'visits.services'])
            ->orderBy('id', 'desc')
            ->get();
        $services = Service::all();
        $tax_rate = GeneralSetting::first()->tax;

        return view('dashboard.car.index', compact('cars', 'services', 'tax_rate'));
    }

    // عرض صفحة إضافة سيارة جديدة
    public function create()
    {
        $carTypes = CarType::all();
        return view('dashboard.car.create', compact('carTypes'));
    }

    public function store(Request $request)
    {
        // dd($request);
        $request->validate([
            'car_name' => 'required|string',
            'license_plate' => 'nullable|string',
            'model_year' => 'nullable|integer',
            'car_type_id' => 'required|exists:car_types,id',
            'owner_name' => 'required|string',
            'phone_number' => 'required|string',
            'email' => 'nullable|email',
        ]);

        DB::beginTransaction(); // بدء المعاملة

        try {
            $car = Car::create([
                'car_name' => $request->car_name,
                'license_plate' => $request->license_plate,
                'model_year' => $request->model_year,
                'car_type_id' => $request->car_type_id,
                'owner_name' => $request->owner_name,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
            ]);

            DB::commit(); // تأكيد العملية إذا نجحت
            return redirect()->route('cars.index')->with('success', 'تمت إضافة السيارة بنجاح!');
        } catch (\Exception $e) {
            DB::rollBack(); // التراجع عن التغييرات إذا حدث خطأ
            return back()->with('error', 'حدث خطأ أثناء إضافة السيارة: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $car = Car::findOrFail($id); // البحث عن السيارة أو إرجاع خطأ 404
        // return $car;
        $carTypes = CarType::all(); // جلب جميع أنواع السيارات
        return view('dashboard.car.edit', compact('car', 'carTypes'));
    }

    public function update(Request $request, $id)
    {
        // return $request;
        $request->validate([
            'car_name' => 'required|string',
            'license_plate' => 'nullable|string',
            'model_year' => 'nullable|integer',
            'car_type_id' => 'required|exists:car_types,id',
            'owner_name' => 'required|string',
            'phone_number' => 'required|string',
            'email' => 'nullable|email',
        ]);

        DB::beginTransaction();

        try {
            $car = Car::findOrFail($id); // البحث عن السيارة أو إرجاع خطأ 404
            $car->update([
                'car_name' => $request->car_name,
                'license_plate' => $request->license_plate,
                'model_year' => $request->model_year,
                'car_type_id' => $request->car_type_id,
                'owner_name' => $request->owner_name,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
            ]);

            DB::commit();
            return redirect()->route('cars.index')->with('success', 'تم تعديل بيانات السيارة بنجاح!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء تحديث بيانات السيارة: ' . $e->getMessage());
        }
    }

    // New function to send email
    protected function sendEmail($email, $car, $messageContent)
    {
        Mail::send([], [], function ($message) use ($email, $car, $messageContent) {
            $message
                ->to($email)
                ->subject('إشعار بخصوص سيارتك')
                ->html(
                    view('emails.car_status', [
                        'car' => $car,
                        'message_content' => $messageContent,
                    ])->render(),
                );
        });
    }

    // حذف سيارة
    public function destroy($id)
    {
        $car = Car::findOrFail($id);
        $car->delete();

        return redirect()->route('cars.index')->with('success', 'تم حذف السيارة بنجاح');
    }
}