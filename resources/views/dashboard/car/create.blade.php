@extends('dashboard.layouts.master')

@section('title', 'إضافة سيارة')

@section('css')

    <style>
        input {
            padding: 5px !important;
        }

        .license-plate-input {
            display: flex;
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 6px;
            padding: 5px;
            background: #fff;
            /* max-width: 250px; */
        }

        .plate-input {
            /* width: 45%; */
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            border: none;
            outline: none;
            background: transparent;
        }

        .separator {
            font-size: 18px;
            font-weight: bold;
            padding: 0 5px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid mt-5">
        <div class="card p-4" id="create-car-form">
            <h2>إضافة سيارة</h2>
            <form action="{{ route('cars.store') }}" class="row" method="POST">
                @csrf

                <div class="form-group col-12 col-lg-4">
                    <label for="car_name">اسم السيارة*</label>
                    <input autofocus class="form-control" id="car_name" name="car_name" required type="text"
                        value="{{ old('car_name') }}">
                </div>

                <div class="form-group col-12 col-lg-4">
                    <label for="license_plate">لوحة السيارة</label>
                    <div class="license-plate-input">
                        @php
                            // تقسيم لوحة السيارة إلى حروف وأرقام
                            $plate_parts = explode(' ', old('license_plate', $car->license_plate ?? ''));
                            $plate_letters = $plate_parts[0] ?? '';
                            $plate_numbers = $plate_parts[1] ?? '';
                        @endphp

                        <input class="form-control plate-input" id="plate_letters" maxlength="3" placeholder="حنط" required
                            type="text" value="{{ $plate_letters }}">
                        <span class="separator">-</span>
                        <input class="form-control plate-input" id="plate_numbers" maxlength="4" placeholder="1111"
                            required type="text" value="{{ $plate_numbers }}">
                        <input id="license_plate" name="license_plate" type="hidden">

                    </div>
                </div>

                <div class="form-group col-12 col-lg-4">
                    <label for="model_year">موديل السيارة</label>
                    <select class="form-control" id="model_year" name="model_year" required>
                        @php
                            $currentYear = date('Y'); // Get the current year
                            $startYear = 1980; // Define the start year
                        @endphp

                        @for ($year = $currentYear; $year >= $startYear; $year--)
                            <option {{ old('model_year') == $year ? 'selected' : '' }} value="{{ $year }}">
                                {{ $year }}</option>
                        @endfor
                    </select>
                </div>

                <div class="form-group col-12 col-lg-4">
                    <label for="car_type_id">نوع السيارة</label>
                    <select class="form-control" id="car_type_id" name="car_type_id" required>
                        <option disabled selected value="">اختر نوع السيارة</option>
                        @foreach ($carTypes as $type)
                            <option {{ old('car_type_id', $car->car_type_id ?? '') == $type->id ? 'selected' : '' }}
                                value="{{ $type->id }}">
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-12 col-lg-4">
                    <label for="owner_name">اسم صاحب السيارة*</label>
                    <input class="form-control" id="owner_name" name="owner_name" required type="text"
                        value="{{ old('owner_name') }}">
                </div>

                <div class="form-group col-12 col-lg-4">
                    <label for="phone_number">رقم الهاتف*</label>
                    <input class="form-control" dir="ltr" id="phone_number" name="phone_number"
                        placeholder="966 5********" required type="text" value="{{ old('phone_number') }}">
                </div>

                <div class="form-group col-12 col-lg-4">
                    <label for="email">البريد الإلكتروني</label>
                    <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}">
                </div>

                <div class="col-12">
                    <button class="btn btn-primary w-100" type="submit">إضافة السيارة</button>
                </div>

            </form>
        </div>
    </div>

@endsection

@section('js')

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



        document.addEventListener('DOMContentLoaded', function() {
            let plateLettersInput = document.getElementById('plate_letters');
            let plateNumbersInput = document.getElementById('plate_numbers');
            let licensePlateHidden = document.getElementById('license_plate');

            function updateLicensePlate() {
                licensePlateHidden.value = plateLettersInput.value + ' ' + plateNumbersInput.value;
            }

            plateLettersInput.addEventListener('input', updateLicensePlate);
            plateNumbersInput.addEventListener('input', updateLicensePlate);
        });
    </script>

@endsection
