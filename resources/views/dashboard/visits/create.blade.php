@extends('dashboard.layouts.master')

@section('title', 'إضافة زيارة')

@section('css')
    <!-- Internal Data table css -->
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/responsive.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">

    <style>
        .card {
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .card-title {
            font-size: 1.3rem;
        }

        .card-text {
            font-size: 1rem;
        }

        .service-checkbox {
            width: 20px;
            height: 20px;
        }

        .label {
            margin-left: 10px;
        }

        .card-footer {
            background-color: #f8f9fa;
            border-top: 1px solid #eaeaea;
        }

        /* لإزالة الأسهم في متصفحات WebKit مثل Chrome وSafari */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* لإزالة الأسهم في Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
@endsection

@section('content')
    <div class="mt-5">
        <div class="col-xl-12">
            <div class="text-start mb-3">
                <a class="btn btn-primary" href="{{ route('cars.index') }}">الرجوع إلى قائمة السيارات</a>
            </div>

            <h2>إضافة زيارة للسيارة</h2>

            <!-- معلومات السيارة -->
            <div class="card mg-b-20">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">معلومات السيارة</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="card-text"><strong>اسم السيارة:</strong> {{ $car->car_name }}</p>
                            <p class="card-text"><strong>نوع السيارة:</strong> {{ $car->carType->name }}</p>
                            <p class="card-text"><strong>لوحة السيارة:</strong> {{ $car->license_plate }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="card-text"><strong>رقم جوال صاحب السيارة:</strong> {{ $car->phone_number }}</p>
                            <p class="card-text"><strong>عدد الزيارات:</strong> {{ $car->visits->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- نموذج إضافة الزيارة -->
            <div class="card mg-b-20">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">تفاصيل الزيارة</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('visits.store') }}" method="POST">
                        @csrf
                        <input name="car_id" type="hidden" value="{{ $car->id }}">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="mileage" class="form-label">ممشى السيارة</label>
                                    <input class="form-control" id="mileage" name="mileage" placeholder="بالكيلومتر"
                                        style="font-size: 24px;" type="number" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="notes" class="form-label">ملاحظات</label>
                                    <textarea class="form-control" id="notes" name="notes" placeholder="أدخل ملاحظاتك هنا..."
                                        rows="4" style="font-size: 16px;"></textarea>
                                </div>
                            </div>
                        </div>
                </div>
            </div>

            <!-- الخدمات المتاحة -->
            <div class="card mg-b-20">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">الخدمات المتاحة</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4" id="available-services{{ $car->id }}">
                        @forelse  ($services as $service)
                            <div class="col-lg-4 col-md-6">
                                <div class="card border-0 rounded shadow" data-id="{{ $service->id }}">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-dark fw-bold">{{ $service->service_name }}</h5>
                                        @if (!empty($service->price))
                                            <p class="card-text text-dark mb-3 d-flex justify-content-center align-items-center">
                                                <strong>السعر:</strong> {{ $service->price }}
                                                <img alt=""
                                                    src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                                    width="20px">
                                            </p>
                                        @endif
                                        <input class="form-check-input service-checkbox" data-price="{{ $service->price }}"
                                            id="service-{{ $service->id }}" name="services[{{ $service->id }}]" type="checkbox"
                                            value="{{ $service->id }}">
                                        &nbsp;
                                        &nbsp;
                                        &nbsp;
                                        &nbsp;
                                        <label class="form-check-label" for="service-{{ $service->id }}">
                                            <span class="ms-2">اختر هذه الخدمة</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center">
                                <p class="text-muted">لا توجد خدمات متاحة في الوقت الحالي.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- حساب التكلفة -->
            <div class="card mg-b-20">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">حساب التكلفة الإجمالية</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="total_price" class="form-label">السعر الإجمالي</label>
                                <input class="form-control" id="total_price{{ $car->id }}" name="total_price"
                                    style="font-size: 24px; font-weight: bold;" type="number" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="discount" class="form-label">قيمة الخصم</label>
                                <input class="form-control" id="discount{{ $car->id }}" name="discount"
                                    style="font-size: 24px; font-weight: bold;" type="number" value="0">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="tax" class="form-label">القيمة المضافة</label>
                                <input class="form-control" id="tax{{ $car->id }}" name="tax" readonly
                                    style="font-size: 24px; font-weight: bold;" type="number" value="{{ $tax_rate }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="total_after_discount" class="form-label">الإجمالي بعد الخصم</label>
                                <input class="form-control" id="total_after_discount{{ $car->id }}" readonly
                                    style="font-size: 24px; font-weight: bold;" type="number" value="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="total_after_tax" class="form-label">الإجمالي بعد القيمة المضافة</label>
                                <input class="form-control" id="total_after_tax{{ $car->id }}" readonly
                                    style="font-size: 24px; font-weight: bold;" type="number" value="0">
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button class="btn btn-primary w-100" type="submit">إضافة الزيارة</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <!-- Internal Data tables -->
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/dataTables.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/responsive.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/jquery.dataTables.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/responsive.bootstrap4.min.js') }}"></script>
    <!--Internal  Datatable js -->
    <script src="{{ URL::asset('dashboard/assets/js/table-data.js') }}"></script>

    <script>
        document.querySelector('form').addEventListener('submit', function(event) {
            const selectedCheckboxes = document.querySelectorAll('.service-checkbox:checked');
            if (selectedCheckboxes.length === 0) {
                event.preventDefault(); // منع إرسال النموذج
                alert('يرجى اختيار خدمة واحدة على الأقل.');
            }
        });

        let totalPriceModified = false; // متغير لتتبع ما إذا تم تعديل السعر الإجمالي يدويًا

        function calculateTotal() {
            let totalPrice = 0;
            const selectedCheckboxes = document.querySelectorAll('.service-checkbox:checked');

            selectedCheckboxes.forEach(function(checkbox) {
                const priceAttr = checkbox.getAttribute('data-price');
                const price = parseFloat(priceAttr);
                if (!isNaN(price)) {
                    totalPrice += price;
                }
            });

            let totalPriceInput = document.getElementById('total_price{{ $car->id }}');
            if (!totalPriceModified) {
                totalPriceInput.value = totalPrice.toFixed(2); // تحديث السعر الإجمالي فقط إذا لم يتم تغييره يدويًا
            }

            const discount = parseFloat(document.getElementById('discount{{ $car->id }}').value) || 0;
            const totalAfterDiscount = (parseFloat(totalPriceInput.value) - discount);
            document.getElementById('total_after_discount{{ $car->id }}').value = totalAfterDiscount.toFixed(2);

            const tax = parseFloat(document.getElementById('tax{{ $car->id }}').value) || 0;
            const totalAfterTax = totalAfterDiscount + (totalAfterDiscount * (tax / 100));
            document.getElementById('total_after_tax{{ $car->id }}').value = totalAfterTax.toFixed(2);
        }

        // تحديث الحساب عند تغيير الخدمات المختارة
        document.querySelectorAll('.service-checkbox').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                totalPriceModified = false; // إعادة تعيين حالة التعديل اليدوي
                calculateTotal();
            });
        });

        // تحديث الحساب عند تعديل الخصم
        document.getElementById('discount{{ $car->id }}').addEventListener('input', calculateTotal);

        // تحديث الحساب عند تغيير السعر الإجمالي يدويًا
        document.getElementById('total_price{{ $car->id }}').addEventListener('input', function() {
            totalPriceModified = true; // وضع التعديل اليدوي
            calculateTotal();
        });

        // تشغيل الحساب أول مرة
        document.addEventListener('DOMContentLoaded', function() {
            calculateTotal();
        });
    </script>
@endsection
