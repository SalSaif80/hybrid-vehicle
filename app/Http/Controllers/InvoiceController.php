<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Car;
use App\Models\GeneralSetting;
use App\Models\Service;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('car')->orderBy('invoice_date', 'desc')->get();
        // return $invoices;
        return view('dashboard.invoices.index', compact('invoices'));
    }

    public function print($id)
    {
        $services = Car::with('services')->findOrFail($id);
        $invoice = Invoice::with('car')->findOrFail($id);

        $settings = GeneralSetting::first(['tax', 'tax_number', 'phone_number', 'email']);
        // return $settings;
        return view('dashboard.invoices.print', compact('invoice', 'services'));
    }

    public function generateInvoice($id)
    {
        $car = Car::findOrFail($id);

        $invoiceNumber = 'INV-' . date('YmdHis');
        $invoiceDate = now()->toDateString();

        $invoice = Invoice::create([
            'car_id' => $car->id,
            'invoice_number' => $invoiceNumber,
            'invoice_date' => $invoiceDate,
        ]);

        return view('dashboard.invoices.print', compact('car', 'invoice_number', 'invoice_date'));
    }

    // public function store(Request $request)
    // {

    //     // Redirect with a success message
    //     return redirect()->route('invoices.index')->with('success', 'تم إنشاء الفاتورة بنجاح');
    // }
}
