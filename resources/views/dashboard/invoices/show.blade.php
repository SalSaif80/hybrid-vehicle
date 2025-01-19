@extends('dashboard.layouts.master')
@section('title', 'الفاتورة ')

@section('css')
    <!-- Internal Data table css -->
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/responsive.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')

    <div class="container my-5">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white text-center">
                <h2>الفاتورة لـ {{ $car->car_name }}</h2>
                <p class="mb-0">المركبة الهجيمة</p>
                <p class="mb-0">العنوان: المملكة العربية السعودية- الرياض- مخرج 10</p>
                <p class="mb-0">الهاتف: (123) 456-7890 | البريد الإلكتروني: info@autorepairco.com</p>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('invoices.store') }}" class="needs-validation" novalidate>
                    @csrf
                    <input type="hidden" name="car_id" value="{{ $car->id }}">

                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label for="invoice_number">رقم الفاتورة:</label>
                            <input type="text" id="invoice_number" name="invoice_number" class="form-control"
                                value="{{ $invoiceNumber }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="invoice_date">تاريخ الفاتورة:</label>
                            <input type="text" id="invoice_date" name="invoice_date" class="form-control"
                                value="{{ $invoiceDate }}" readonly>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="total_before_discount">الإجمالي قبل الخصم:</label>
                        <input type="number" id="total_before_discount" name="total_before_discount" class="form-control"
                            value="{{ $totalBeforeDiscount }}" readonly>
                    </div>

                    <div class="form-group">
                        <label for="discount">قيمة الخصم:</label>
                        <input type="number" id="discount" name="discount" class="form-control"
                            value="{{ $discount }}" step="0.01" oninput="calculateTotals()" autofocus>
                    </div>

                    <div class="form-group">
                        <label for="total_after_discount">الإجمالي بعد الخصم:</label>
                        <input type="number" id="total_after_discount" name="total_after_discount" class="form-control"
                            value="{{ $totalAfterDiscount }}" readonly>
                    </div>

                    <div class="form-group">
                        <label for="tax">نسبة القيمة المضافة (%):</label>
                        <input type="number" id="tax" name="tax" class="form-control"
                            value="{{ $taxRate }}" step="0.01" oninput="calculateTotals()">
                    </div>

                    <div class="form-group">
                        <label for="total_after_tax">الإجمالي بعد القيمة المضافة</label>
                        <input type="number" id="total_after_tax" name="total_after_tax" class="form-control"
                            value="{{ $totalAfterTax }}" readonly>
                    </div>

                    <button type="submit" class="btn btn-success btn-block">إنشاء فاتورة</button>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('js')
    <script>
        function calculateTotals() {
            let totalBeforeDiscount = parseFloat(document.getElementById('total_before_discount').value) || 0;
            let discount = parseFloat(document.getElementById('discount').value) || 0;
            let taxRate = parseFloat(document.getElementById('tax').value) / 100 || 0;

            let totalAfterDiscount = totalBeforeDiscount - discount;
            let totalAfterTax = totalAfterDiscount + (totalAfterDiscount * taxRate);

            document.getElementById('total_after_discount').value = totalAfterDiscount.toFixed(2);
            document.getElementById('total_after_tax').value = totalAfterTax.toFixed(2);
        }
    </script>
@endsection
