@extends('dashboard.layouts.master')

@section('title', 'تعديل سيارة')

@section('css')
    <style>
        .card {
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            /* Slight lift on hover */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            /* Soft shadow for depth */
        }

        .card-title {
            font-size: 1.3rem;
            /* Slightly larger title for better visibility */
        }

        .card-text {
            font-size: 1rem;
            /* Consistent size for pricing */
        }

        .service-checkbox {
            width: 20px;
            /* Increase checkbox size */
            height: 20px;
            /* Increase checkbox size */
        }

        .label {
            margin-left: 10px;
            /* Spacing between checkbox and label */
        }

        .card-footer {
            background-color: #f8f9fa;
            /* Light background for the footer */
            border-top: 1px solid #eaeaea;
            /* Subtle border on top */
        }
    </style>
@endsection

@section('content')
    <div class="container mt-5">
        <h2>تعديل سيارة</h2>
        <form action="{{ route('cars.update', $car->id) }}" method="POST" class="row">
            @csrf
            @method('PUT')

            <div class="form-group col-12 col-lg-4">
                <label for="car_name">اسم السيارة</label>
                <input type="text" name="car_name" id="car_name" class="form-control"
                    value="{{ old('car_name', $car->car_name) }}" required autofocus>
            </div>

            <div class="form-group col-12 col-lg-4">
                <label for="license_plate">لوحة السيارة</label>
                <input type="text" name="license_plate" id="license_plate" class="form-control"
                    value="{{ old('license_plate', $car->license_plate) }}" placeholder="مثلا: ب ح ل 1111" required>
            </div>

            <div class="form-group col-12 col-lg-4">
                <label for="model_year">موديل السيارة</label>
                <select name="model_year" id="model_year" class="form-control" required>
                    @php
                        $currentYear = date('Y'); // Get the current year
                        $startYear = 1980; // Define the start year
                    @endphp

                    @for ($year = $currentYear; $year >= $startYear; $year--)
                        <option value="{{ $year }}"
                            {{ old('model_year', $car->model_year) == $year ? 'selected' : '' }}>
                            {{ $year }}</option>
                    @endfor
                </select>
            </div>

            <div class="form-group col-12 col-lg-4">
                <label for="car_type">نوع السيارة</label>
                <select name="car_type" id="car_type" class="form-control" required>
                    <option value="">اختر نوع السيارة</option>
                    <option value="ديزل" {{ old('car_type', $car->car_type) == 'ديزل' ? 'selected' : '' }}>ديزل</option>
                    <option value="بنزين" {{ old('car_type', $car->car_type) == 'بنزين' ? 'selected' : '' }}>بنزين</option>
                    <option value="هايبرد" {{ old('car_type', $car->car_type) == 'هايبرد' ? 'selected' : '' }}>هايبرد
                    </option>
                </select>
            </div>

            <div class="form-group col-12 col-lg-4">
                <label for="owner_name">اسم صاحب السيارة</label>
                <input type="text" name="owner_name" id="owner_name" class="form-control"
                    value="{{ old('owner_name', $car->owner_name) }}" required>
            </div>

            <div class="form-group col-12 col-lg-4">
                <label for="phone_number">رقم الهاتف</label>
                <input type="text" name="phone_number" id="phone_number" class="form-control" placeholder="966 5********"
                    dir="ltr" value="{{ old('phone_number', $car->phone_number) }}" required>
            </div>

            <div class="form-group col-12 col-lg-4">
                <label for="email">البريد الإلكتروني</label>
                <input type="email" name="email" id="email" class="form-control"
                    value="{{ old('email', $car->email) }}">
            </div>

            <div class="form-group col-12 col-lg-4">
                <label for="status">الحالة</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="0" {{ $car->status == 0 ? 'selected' : '' }}>قيد الإصلاح</option>
                    <option value="1" {{ $car->status == 1 ? 'selected' : '' }}>جاهزة للاستلام</option>
                    <option value="2" {{ $car->status == 2 ? 'selected' : '' }}>تم الاستلام</option>
                </select>
            </div>



            <div class="col-12"></div>

            <div class="form-group col-12">
                <h4 class="mb-4 text-center text-primary">الخدمات المتاحة</h4>
                <div id="available-services" class="row g-4">
                    @foreach ($allServices as $service)
                        <div class="col-lg-4 col-md-6">
                            <div class="card border-0 rounded shadow" data-id="{{ $service->id }}">
                                <div class="card-body text-center">
                                    <h5 class="card-title text-dark fw-bold">{{ $service->service_name }}</h5>
                                    <p class="card-text text-muted mb-3">
                                        <strong>السعر:</strong> {{ $service->price }} ريال
                                    </p>
                                    <input class="form-check-input service-checkbox" type="checkbox"
                                        name="services[{{ $service->id }}]" id="service-{{ $service->id }}"
                                        value="{{ $service->id }}" data-price="{{ $service->price }}"
                                        {{ in_array($service->id, old('services', $car->services->pluck('id')->toArray())) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="service-{{ $service->id }}">
                                        <span class="ms-2">اختر هذه الخدمة</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Car Information Fields -->
            <div class="form-group col-4">
                <label for="total_price">السعر الإجمالي</label>
                <input type="text" name="total_price" id="total_price" class="form-control"
                    value="{{ old('total_price', $car->total_price) }}" readonly>
            </div>

            <div class="form-group col-4">
                <label for="discount">قيمة الخصم</label>
                <input type="text" name="discount" id="discount" class="form-control"
                    value="{{ old('discount', $car->discount) }}">
            </div>

            <div class="form-group col-4">
                <label for="tax">القيمة المضافة</label>
                <input type="text" name="tax" id="tax" class="form-control" value={{ $car->tax }}
                    readonly>
            </div>

            <!-- Total Calculation Fields -->
            <div class="form-group col-4">
                <label for="total_before_discount">الإجمالي قبل الخصم</label>
                <input type="text" id="total_before_discount" class="form-control"
                    value="{{ old('total_before_discount', $car->total_before_discount) }}" readonly>
            </div>

            <div class="form-group col-4">
                <label for="total_after_discount">الإجمالي بعد الخصم</label>
                <input type="text" id="total_after_discount" class="form-control"
                    value="{{ old('total_after_discount', $car->total_after_discount) }}" readonly>
            </div>

            <div class="form-group col-4">
                <label for="total_after_tax">الإجمالي بعد القيمة المضافة</label>
                <input type="text" id="total_after_tax" class="form-control"
                    value="{{ old('total_after_tax', $car->total_after_tax) }}" readonly>
            </div>

            <br><br>
            <hr>
            <div class="col-12"></div>
            <button type="submit" class="btn btn-primary col-5">تحديث السيارة</button>
        </form>
    </div>
@endsection

@section('js')
    <script>
        document.querySelector('form').addEventListener('submit', function(event) {
            const selectedCheckboxes = document.querySelectorAll('.service-checkbox:checked');
            if (selectedCheckboxes.length === 0) {
                event.preventDefault(); // Prevent form submission
                alert('يرجى اختيار خدمة واحدة على الأقل.');
            }
        });
    </script>
    <script>
        // Event listener for card clicks
        document.querySelectorAll('.card').forEach(function(card) {
            card.addEventListener('click', function() {
                const checkbox = this.querySelector('.service-checkbox');
                checkbox.checked = !checkbox.checked; // Toggle the checkbox state
                // Optionally trigger the change event to recalculate totals if needed
                calculateTotal();
            });
        });
    </script>

    <script>
        // Initialize total price
        let totalPrice = 0;

        // Function to calculate total price based on selected services
        function calculateTotal() {
            totalPrice = 0;
            const selectedCheckboxes = document.querySelectorAll('.service-checkbox:checked');
            selectedCheckboxes.forEach(function(checkbox) {
                const price = parseFloat(checkbox.getAttribute('data-price'));
                totalPrice += price;
            });

            // Calculate total before discount
            document.getElementById('total_before_discount').value = totalPrice.toFixed(2);

            // Update total price field
            document.getElementById('total_price').value = totalPrice.toFixed(2);

            // Calculate total after discount
            const discount = parseFloat(document.getElementById('discount').value) || 0;
            const totalAfterDiscount = totalPrice - discount;
            document.getElementById('total_after_discount').value = totalAfterDiscount.toFixed(2);

            // Calculate total after tax
            const tax = parseFloat(document.getElementById('tax').value) || 0;
            const totalAfterTax = totalAfterDiscount + (totalAfterDiscount * (tax / 100));
            document.getElementById('total_after_tax').value = totalAfterTax.toFixed(2);
        }

        // Event listener for checkboxes
        document.querySelectorAll('.service-checkbox').forEach(function(checkbox) {
            checkbox.addEventListener('change', calculateTotal);
        });

        // Calculate total price on page load
        document.addEventListener('DOMContentLoaded', function() {
            calculateTotal(); // Calculate total when the page loads
        });

        // Event listener for discount and tax fields
        document.getElementById('discount').addEventListener('input', calculateTotal);
        document.getElementById('tax').addEventListener('input', calculateTotal);
    </script>
@endsection
