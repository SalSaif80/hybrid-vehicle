<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Service;
use App\Models\Invoice;
use App\Models\GeneralSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
// use App\Jobs\SendCarStatusUpdateEmail;

class CarController extends Controller
{
    // عرض كل السيارات
    public function index()
    {
        $cars = Car::all();
        return view('dashboard.car.index', compact('cars'));
    }

    // عرض صفحة إضافة سيارة جديدة
    public function create()
    {
        $services = Service::all();
        $tax_rate = GeneralSetting::first()->tax;

        return view('dashboard.car.create', compact('services', 'tax_rate'));
    }

    public function store(Request $request)
    {
        // dd($request);
        // Validate the data
        $request->validate([
            'car_name' => 'required|string',
            'license_plate' => 'nullable|string',
            'model_year' => 'nullable|integer',
            'car_type' => 'nullable|string',
            'owner_name' => 'required|string',
            'phone_number' => 'required|string',
            'email' => 'nullable|email',
            'total_price' => 'required|string',
            'discount' => 'nullable|string',
            'tax' => 'required|string',
            'services' => 'nullable|array',
            'services.*' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $car = Car::create($request->only(['car_name', 'license_plate', 'model_year', 'car_type', 'owner_name', 'phone_number', 'email', 'total_price', 'discount', 'tax']));

            $invoiceNumber = 'INV-' . date('YmdHis');
            $invoiceDate = now()->toDateString();

            $invoice = Invoice::create([
                'car_id' => $car->id,
                'invoice_number' => $invoiceNumber,
                'invoice_date' => $invoiceDate,
            ]);

            if (!empty($request->services)) {
                $serviceIds = array_keys($request->services);
                $car->services()->attach($serviceIds);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => 'Failed to create car and invoice: ' . $e->getMessage()], 500);
        }

        return redirect()->route('cars.index')->with('success', 'تم إضافة السيارة بنجاح');
    }

    public function edit(Car $car)
    {
        $allServices = Service::all();
        $selectedServices = $car->services()->pluck('services.id')->toArray();
        return view('dashboard.car.edit', compact('car', 'allServices', 'selectedServices'));
    }

    public function update(Request $request, $id)
    {
        $car = Car::findOrFail($id);

        $previousStatus = $car->status;

        $validatedData = $request->validate([
            'car_name' => 'required|string|max:255',
            'license_plate' => 'nullable|string|max:255',
            'model_year' => 'nullable|integer|between:1980,' . date('Y'),
            'car_type' => 'nullable|string|in:ديزل,بنزين,هايبرد',
            'owner_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'email' => 'nullable|email',
            'status' => 'required|integer|in:0,1,2',
            'total_price' => 'required|string',
            'discount' => 'nullable|string',
            'tax' => 'required|string',
            'services' => 'nullable|array',
        ]);

        $car->update($validatedData);

        if (!empty($validatedData['services'])) {
            $car->services()->sync($validatedData['services']);
        } else {
            $car->services()->detach();
        }

        // Dispatch the job if the status has changed
        if (!empty($validatedData['email']) && $validatedData['status'] !== $previousStatus) {
            $messageContent = '';
            if ($validatedData['status'] == 1) {
                $messageContent = 'سيارتك جاهزة للاستلام';
            } elseif ($validatedData['status'] == 2) {
                $ratingLink = 'https://your-rating-link.com';
                $messageContent = "تم استلام السيارة ونتمنى تقييم الورشة عبر هذا الرابط شاكرين: $ratingLink";
            }

            // SendCarStatusUpdateEmail::dispatch($validatedData['email'], $car, $messageContent);
        }

        return redirect()->route('cars.index')->with('success', 'تم تحديث السيارة بنجاح!');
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
    public function destroy(Car $car)
    {
        $car->delete();
        return redirect()->route('cars.index')->with('success', 'تم حذف السيارة');
    }
}
