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
                                                            <p class="whitespace-nowrap text-slate-400 text-center">
                                                                تاريخ
                                                                الزيارة</p>
                                                            <p
                                                                class="whitespace-nowrap font-bold text-main text-center">
                                                                {{ $visit->created_at }}</p>

                                                        </div>
                                                    </td>
                                                    <td class="border-r pr-4 pl-4">
                                                        <div>
                                                            <p class="whitespace-nowrap text-slate-400 text-center">رقم
                                                                الزيارة</p>
                                                            <p
                                                                class="whitespace-nowrap font-bold text-main text-center">
                                                                {{ $visitNumber }}

                                                        </div>
                                                    </td>
                                                    <td class="pl-4">
                                                        <div>
                                                            <p class="whitespace-nowrap text-slate-400 text-center">رقم
                                                                الفاتورة
                                                            </p>
                                                            <p
                                                                class="whitespace-nowrap font-bold text-main text-center">
                                                                VISIT-{{ $visit->id }}</p>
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
                                                class="font-bold">{{ $visit->car->car_name ?? 'لا يوجد' }}</span></p>
                                        <p>رقم اللوحة: <span
                                                class="font-bold">{{ $visit->car->license_plate ?? 'لا يوجد' }}</span>
                                        </p>
                                        <p>الموديل: <span
                                                class="font-bold">{{ $visit->car->model_year ?? 'لا يوجد' }}</span></p>
                                        <p>نوع الوقود: <span
                                                class="font-bold">{{ $visit->car->carType->name ?? 'لا يوجد' }}</span>
                                        </p>
                                        <p>ممشى السيارة: <span class="font-bold">{{ $visit->mileage ?? 'لا يوجد' }}
                                                كم</span>
                                        </p>
                                        <p>الملاحظات: <span class="font-bold">{{ $visit->notes ?? 'لا يوجد' }}</span></p>
                                    </div>
                                </td>
                                <td class="w-1/2 align-top text-right">
                                    <div class="text-sm text-neutral-600">
                                        <p class="font-bold">بيانات العميل</p>
                                        <p>اسم المالك: <span
                                                class="font-bold">{{ $visit->car->owner_name ?? 'لا يوجد' }}</span></p>
                                        <p>رقم الهاتف: <span
                                                class="font-bold">{{ $visit->car->phone_number ?? 'لا يوجد' }}</span>
                                        </p>
                                        <p>البريد الإلكتروني: <span
                                                class="font-bold">{{ $visit->car->email ?? 'لا يوجد' }}</span></p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="px-14 py-10 text-sm text-neutral-700">
                    <table class="w-full border-collapse border-spacing-0" dir="rtl">
                        <thead>
                            <tr>
                                <td class="border-b-2 border-main pb-3 pl-3 font-bold text-main">#</td>
                                <td class="border-b-2 border-main pb-3 pl-2 font-bold text-main">اسم الخدمة</td>
                                <td class="border-b-2 border-main pb-3 pl-2 text-center font-bold text-main">سعر الخدمة
                                </td>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $sum = 0; // Initialize the sum variable
                                $totalAfterDiscount = $visit->total_price - $visit->discount; // Calculate total after discount once
                            @endphp

                            @forelse ($visit->services as $service)
                                <tr>
                                    <td class="border-b py-3 pl-3">{{ $loop->iteration }}</td>
                                    <td class="border-b py-3 pl-2">{{ $service->service_name }}</td>
                                    <td class="border-b py-3 pl-2 text-center">
                                        {{ number_format($service->price ?? 0, 2) }} <!-- Show 0.00 if null -->
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="border-b py-3 text-center text-muted" colspan="3">لا توجد خدمات متاحة.
                                    </td>
                                </tr>
                            @endforelse

                            @php
                                $sum = $visit->total_price;
                            @endphp

                            <tr>
                                <td colspan="7">
                                    <table class="w-full border-collapse border-spacing-0">
                                        <tbody>
                                            <tr>
                                                <td class="w-full"></td>
                                                <td>
                                                    <table class="w-full border-collapse border-spacing-0">
                                                        <tbody>
                                                            <tr>
                                                                <td class="border-b p-3">
                                                                    <div class="whitespace-nowrap text-slate-400">
                                                                        الإجمالي
                                                                        قبل الخصم:</div>
                                                                </td>
                                                                <td class="border-b p-3 text-right">
                                                                    <div class="whitespace-nowrap font-bold text-main">
                                                                        {{ number_format($sum, 2, '.', ',') }}
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="p-3">
                                                                    <div class="whitespace-nowrap text-slate-400">قيمة
                                                                        الخصم:</div>
                                                                </td>
                                                                <td class="p-3 text-right">
                                                                    <div class="whitespace-nowrap font-bold text-main">
                                                                        {{ number_format($visit->discount, 2, '.', ',') }}
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="p-3">
                                                                    <div class="whitespace-nowrap text-slate-400">نسبة
                                                                        القيمة المضافة:</div>
                                                                </td>
                                                                <td class="p-3 text-right">
                                                                    <div class="whitespace-nowrap font-bold text-main">
                                                                        %
                                                                        {{ number_format($visit->tax, 2, '.', ',') }}
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="bg-main p-3">
                                                                    <div class="whitespace-nowrap font-bold text-white">
                                                                        الصافي:</div>
                                                                </td>
                                                                <td class="bg-main p-3 text-right">
                                                                    <div class="whitespace-nowrap font-bold text-white">
                                                                        @php
                                                                            $discountedAmount = $sum - $visit->discount; // Calculate the amount after discount
                                                                            $taxAmount =
                                                                                ($discountedAmount * $visit->tax) / 100; // Calculate tax on the discounted amount
                                                                            $netTotal = $discountedAmount + $taxAmount; // Final net total
                                                                        @endphp
                                                                        {{ number_format($netTotal, 2, '.', ',') }}
                                                                    </div>
                                                                </td>
                                                            </tr>

                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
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
