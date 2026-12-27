<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <title>طباعة فاتورة</title>
        <link href="{{ asset('dashboard/assets/css/invoice.css') }}" rel="stylesheet">
        <link href="https://fonts.googleapis.com" rel="preconnect">
        <link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    </head>

    <style>
        * {
            font-family: "Cairo", sans-serif !important;
        }

        .invoice-container {
            /* max-width: 900px; */
            margin: 20px auto;
            padding: 20px;
            direction: rtl;
            color: #333;
        }

        .section-title {
            font-size: 24px;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }

        .visit-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }

        .visit-title {
            font-size: 20px;
            color: #2980b9;
            margin-bottom: 15px;
        }

        .visit-details p {
            margin: 8px 0;
            font-size: 16px;
        }

        .visit-details .label {
            font-weight: bold;
            color: #7f8c8d;
            margin-left: 10px;
        }

        .services-title {
            font-size: 18px;
            color: #2c3e50;
            margin: 20px 0 10px;
        }

        .services-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .services-table th,
        .services-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        .services-table th {
            background: #3498db;
            color: #fff;
            font-weight: bold;
        }

        .services-table td {
            background: #f9f9f9;
        }

        .no-data {
            color: #7f8c8d;
            font-style: italic;
        }

        .summary {
            background: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 16px;
        }

        .summary-row span:first-child {
            color: #7f8c8d;
        }

        .summary-row.total {
            background: #2c3e50;
            color: #fff;
            font-weight: bold;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }

        @media print {
            #print-btn {
                display: none !important;
            }
        }
    </style>

    <body>
        <div>
            <div class="py-4">
                <div class="px-14 py-6">
                    <table class="w-full border-collapse border-spacing-0">
                        <tbody>
                            <tr style="display: flex; justify-content: space-between; align-items: center">
                                <td class="w-full align-top">
                                    <div>
                                        <img src="{{ asset('dashboard/assets/img/brand/logo.jpeg') }}" width="80" />
                                    </div>
                                </td>

                                <td class="align-top">
                                    <div class="text-sm">
                                        <table class="border-collapse border-spacing-0">
                                            <tbody>
                                                <tr>
                                                    <td class="border-r pr-4">
                                                        <div>
                                                            <p class=" whitespace-nowrap text-slate-400 text-center">
                                                                تاريخ
                                                                تسجيل السيارة</p>
                                                            <p
                                                                class="whitespace-nowrap font-bold text-main text-center">
                                                                {{ $car->created_at }}
                                                            </p>

                                                        </div>
                                                    </td>
                                                    <td class="border-r pr-4 pl-4">
                                                        <div>
                                                            <p class=" whitespace-nowrap text-slate-400 text-center">
                                                                عدد
                                                                زيارات السيارة</p>
                                                            <p
                                                                class="whitespace-nowrap font-bold text-main text-center">
                                                                {{ $car->visits->count() }}
                                                            </p>

                                                        </div>
                                                    </td>
                                                    <td class="pl-4">
                                                        <div>
                                                            <p class=" whitespace-nowrap text-slate-400 text-center">
                                                                رقم
                                                                الفاتورة
                                                            </p>
                                                            <p
                                                                class="whitespace-nowrap font-bold text-main text-center">
                                                                CAR-{{ $car->id }}</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="bg-slate-100 px-14 py-6 text-sm">
                    <button id="print-btn" onclick="printPage()"
                        style="background: orange; padding:10px; border-radius: 10px; border:1px solid rgb(212, 138, 0);">طباعة
                        الصفحة</button>
                    <table class="w-full border-collapse border-spacing-0">
                        <tbody>
                            <tr>
                                <td class="w-1/2 align-top">
                                    <div class="text-sm text-neutral-600">

                                    </div>
                                </td>
                                <td class="w-1/2 align-top text-right">
                                    <div class="text-sm text-neutral-600">
                                        <p class="font-bold">{{ $settings->location_text ?? 'لا يوجد' }}</p>
                                        <p style="margin: 5px 0px">الرقم الضريبي:
                                            {{ $settings->tax_number ?? 'لا يوجد' }}
                                        </p>
                                        <p style="margin: 5px 0px">البائع: {{ Auth::user()->name ?? 'لا يوجد' }}</p>
                                        <p style="margin: 5px 0px">
                                            للتواصل: {{ $settings->phone_number ?? 'لا يوجد' }} -
                                            {{ $settings->email ?? 'لا يوجد' }}
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- <div class="px-14 py-6 text-sm">
                <table class="w-full border-collapse border-spacing-0">
                    <tbody>
                        <tr>
                            <td class="w-1/2 align-top">
                                <div class="text-sm text-neutral-600">

                                </div>
                            </td>
                            <td class="w-1/2 align-top text-right">
                                <div class="text-sm text-neutral-600">
                                    <p class="font-bold">العميل: {{ $invoice->car->phone_number }}</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div> --}}

                <div class="px-14 py-6 text-sm">
                    <table class="w-full border-collapse border-spacing-0">
                        <tbody>
                            <tr>
                                <td class="w-1/2 align-top">
                                    <div class="text-sm text-neutral-600">
                                        <p class="font-bold">معلومات السيارة</p>
                                        <p>اسم السيارة: <span
                                                class="font-bold">{{ $car->car_name ?? 'لا يوجد' }}</span>
                                        </p>
                                        <p>رقم اللوحة: <span
                                                class="font-bold">{{ $car->license_plate ?? 'لا يوجد' }}</span>
                                        </p>
                                        <p>الموديل: <span class="font-bold">{{ $car->model_year ?? 'لا يوجد' }}</span>
                                        </p>
                                        <p>نوع الوقود: <span
                                                class="font-bold">{{ $car->carType->name ?? 'لا يوجد' }}</span>
                                        </p>

                                    </div>
                                </td>
                                <td class="w-1/2 align-top text-right">
                                    <div class="text-sm text-neutral-600">
                                        <p class="font-bold">بيانات العميل</p>
                                        <p>اسم المالك: <span
                                                class="font-bold">{{ $car->owner_name ?? 'لا يوجد' }}</span>
                                        </p>
                                        <p>رقم الهاتف: <span
                                                class="font-bold">{{ $car->phone_number ?? 'لا يوجد' }}</span>
                                        </p>
                                        <p>البريد الإلكتروني: <span
                                                class="font-bold">{{ $car->email ?? 'لا يوجد' }}</span>
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="invoice-container">
                    <h2 class="section-title">تفاصيل زيارات السيارة</h2>
                    @foreach ($car->visits as $visit)
                        <div class="visit-card">
                            <h3 class="visit-title">الزيارة رقم {{ $visit->id }}</h3>
                            <div class="visit-details">
                                <p><span class="label">التاريخ:</span> {{ $visit->visit_date }}</p>
                                <p><span class="label">الممشى:</span> {{ number_format($visit->mileage) }} كم</p>
                                <p><span class="label">الملاحظات:</span> {{ $visit->notes ?? 'لا يوجد' }}</p>
                                <p><span class="label">الإجمالي قبل الخصم:</span>
                                    {{ number_format($visit->total_price, 2) }} ريال</p>
                                <p><span class="label">الخصم:</span> {{ number_format($visit->discount, 2) }} ريال</p>
                                <p><span class="label">الضريبة:</span> {{ number_format($visit->tax, 2) }}%</p>
                            </div>

                            <h4 class="services-title">الخدمات المقدمة</h4>
                            <table class="services-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>اسم الخدمة</th>
                                        <th>السعر</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($visit->services as $service)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $service->service_name }}</td>
                                            <td>{{ number_format($service->price ?? 0, 2) }} ريال</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="no-data" colspan="3">لا توجد خدمات لهذه الزيارة</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <div class="summary">
                                <div class="summary-row">
                                    <span>الإجمالي قبل الخصم:</span>
                                    <span>{{ number_format($visit->total_price, 2) }} ريال</span>
                                </div>
                                <div class="summary-row">
                                    <span>قيمة الخصم:</span>
                                    <span>{{ number_format($visit->discount, 2) }} ريال</span>
                                </div>
                                <div class="summary-row">
                                    <span>نسبة القيمة المضافة:</span>
                                    <span>{{ number_format($visit->tax, 2) }}%</span>
                                </div>
                                <div class="summary-row total">
                                    <span>الصافي:</span>
                                    <span>
                                        @php
                                            $discountedAmount = $visit->total_price - $visit->discount;
                                            $taxAmount = ($discountedAmount * $visit->tax) / 100;
                                            $netTotal = $discountedAmount + $taxAmount;
                                        @endphp
                                        {{ number_format($netTotal, 2) }} ريال
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($banks->isNotEmpty() && $banks->pluck('accounts')->flatten()->isNotEmpty())
                    <div class="px-14 text-sm text-neutral-700">
                        <p class="text-main font-bold">تفاصيل الدفع</p>

                        @forelse ($banks as $bank)
                            <!-- التحقق إذا كان البنك يحتوي على حسابات -->
                            @if ($bank->accounts->isNotEmpty())
                                <div class="mb-4">
                                    <p class="font-medium">{{ $bank->name }}</p>

                                    @foreach ($bank->accounts as $account)
                                        <div style="margin: 5px 0px;">
                                            <p>رقم الحساب: <span
                                                    class="font-bold">{{ $account->account_number }}</span>
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @empty
                            <!-- في حالة عدم وجود أي بنوك -->
                            <p class="text-neutral-500">لا توجد بنوك مسجلة.</p>
                        @endforelse
                    </div>
                @endif

                <div class="px-14 py-10 text-sm text-neutral-700">
                    <footer class="fixed bottom-0 left-0 bg-slate-100 w-full text-neutral-600 text-center text-xs py-3">
                        شركة المركبة الهجينة
                        <span class="text-slate-300 px-2">|</span>
                        {{ $settings->email }}
                        <span class="text-slate-300 px-2">|</span>
                        {{ $settings->phone_number }}
                    </footer>
                </div>

            </div>
    </body>
    <script>
        function printPage() {
            window.print();
        }
    </script>

</html>
