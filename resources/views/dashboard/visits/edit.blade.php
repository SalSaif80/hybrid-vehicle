@extends('dashboard.layouts.master')

@section('title', 'تعديل زيارة')
@section('css')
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
    <div class="container mt-5">
        <div class="text-start">
            <a class="btn btn-primary" href="{{ route('cars.index') }}">الرجوع إلى قائمة السيارات</a>
        </div>

        <h2 class="text-center">تعديل زيارة للسيارة</h2>

        <div class="card mb-4">
            <div class="card-body text-center">
                <h4 class="card-title">معلومات السيارة</h4>
                <p class="card-text"><strong>اسم السيارة:</strong> {{ $car->car_name }}</p>
                <p class="card-text"><strong>نوع السيارة:</strong> {{ $car->carType->name }}</p>
                <p class="card-text"><strong>لوحة السيارة:</strong> {{ $car->license_plate }}</p>
                <p class="card-text"><strong>رقم جوال صاحب السيارة:</strong> {{ $car->phone_number }}</p>
                <p class="card-text"><strong>عدد الزيارات:</strong> {{ $car->visits->count() }}</p>
                {{-- <p class="card-text"><strong>الماركة:</strong> {{ $car->make }}</p> --}}
            </div>
        </div>

        <form action="{{ route('visits.update', $visit->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="mileage">ممشى السيارة</label>
                <input class="form-control" id="mileage" name="mileage" placeholder="بالكيلومتر" style="font-size: 24px;"
                    type="number" value="{{ $visit->mileage }}">
            </div>

            <div class="form-group">
                <label for="notes">ملاحظات</label>
                <textarea class="form-control" id="notes" name="notes" placeholder="أدخل ملاحظاتك هنا..." rows="4"
                    style="font-size: 24px; font-weight: bold;">{{ old('notes', $visit->notes) }}</textarea>
            </div>

            <h4 class="mt-4 text-center text-primary">الخدمات المتاحة</h4>
            <div class="row g-4">
                @forelse ($services as $service)
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 rounded shadow">
                            <div class="card-body text-center">
                                <h5 class="card-title text-dark fw-bold">{{ $service->service_name }}</h5>
                                @if (!empty($service->price))
                                    <p class="card-text"><strong>السعر:</strong> {{ $service->price }}
                                        <img alt=""
                                            src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                            width="20px">
                                    </p>
                                @endif
                                <input {{ $visit->services->contains($service->id) ? 'checked' : '' }}
                                    class="form-check-input service-checkbox" data-price="{{ $service->price }}"
                                    id="service-{{ $service->id }}" name="services[]" type="checkbox"
                                    value="{{ $service->id }}">
                                &nbsp;
                                &nbsp;
                                &nbsp;
                                &nbsp;
                                <label class="form-check-label" for="service-{{ $service->id }}">اختر هذه الخدمة</label>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">لا توجد خدمات متاحة في الوقت الحالي.</p>
                    </div>
                @endforelse
            </div>

            <!-- Total Price Calculation Fields -->
            <div class="form-group">
                <label for="total_price">السعر الإجمالي</label>
                <input class="form-control " id="total_price{{ $car->id }}" name="total_price"
                    style="font-size: 24px; font-weight: bold;" type="number"
                    value="{{ old('total_price', $visit->total_price ?? 0) }}">
            </div>

            <div class="form-group">
                <label for="discount">قيمة الخصم</label>
                <input class="form-control " id="discount{{ $car->id }}" name="discount"
                    style="font-size: 24px; font-weight: bold;" type="number"
                    value="{{ old('discount', $visit->discount ?? 0) }}">
            </div>

            <div class="form-group">
                <label for="tax">القيمة المضافة</label>
                <input class="form-control " id="tax{{ $car->id }}" name="tax" readonly
                    style="font-size: 24px; font-weight: bold;" type="number"
                    value="{{ old('tax', $visit->tax ?? $tax_rate) }}">
            </div>

            <div class="form-group">
                <label for="total_after_discount">الإجمالي بعد الخصم</label>
                <input class="form-control " id="total_after_discount{{ $car->id }}" readonly
                    style="font-size: 24px; font-weight: bold;" type="number"
                    value="{{ old('total_after_discount', $visit->total_price - ($visit->discount ?? 0)) }}">
            </div>

            <div class="form-group">
                <label for="total_after_tax">الإجمالي بعد القيمة المضافة</label>
                <input class="form-control " id="total_after_tax{{ $car->id }}" readonly
                    style="font-size: 24px; font-weight: bold;" type="number"
                    value="{{ old('total_after_tax', $visit->total_price - ($visit->discount ?? 0) + $visit->tax) }}">
            </div>

            <button class="btn btn-success w-100 mt-3" type="submit">تحديث الزيارة</button>
        </form>
    </div>
@endsection
@section('js')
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
            if (!totalPriceModified && totalPriceInput.value == 0) {
                totalPriceInput.value = totalPrice.toFixed(2);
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
