<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طباعة فاتورة</title>
    <link rel="stylesheet" href="{{ asset('dashboard/assets/css/invoice.css') }}">
</head>

<style>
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
                                                        <p class="whitespace-nowrap text-slate-400 text-right">تاريخ
                                                            الفاتورة</p>
                                                        <p class="whitespace-nowrap font-bold text-main text-right">
                                                            {{ $invoice->invoice_date }}</p>

                                                    </div>
                                                </td>
                                                <td class="pl-4">
                                                    <div>
                                                        <p class="whitespace-nowrap text-slate-400 text-right">رقم
                                                            الفاتورة
                                                        </p>
                                                        <p class="whitespace-nowrap font-bold text-main text-right">
                                                            {{ $invoice->invoice_number }}</p>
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
                                    <p class="font-bold">{{ $settings->location_text }}</p>
                                    <p style="margin: 5px 0px ">الرقم الضريبي: {{ $settings->tax_number }}</p>
                                    <p style="margin: 5px 0px ">البائع: {{ Auth::user()->name }}</p>
                                    <p style="margin: 5px 0px ">للتواصل: {{ $settings->phone_number }} -
                                        {{ $settings->email }}</p>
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
                                    <p>اسم السيارة: <span class="font-bold">{{ $invoice->car->car_name }}</span></p>
                                    <p>رقم اللوحة: <span class="font-bold">{{ $invoice->car->license_plate }}</span>
                                    </p>
                                    <p>الموديل: <span class="font-bold">{{ $invoice->car->model_year }}</span></p>
                                    <p>نوع الوقود: <span class="font-bold">{{ $invoice->car->car_type }}</span></p>
                                </div>
                            </td>
                            <td class="w-1/2 align-top text-right">
                                <div class="text-sm text-neutral-600">
                                    <p class="font-bold">بيانات العميل</p>
                                    <p>اسم المالك: <span class="font-bold">{{ $invoice->car->owner_name }}</span></p>
                                    <p>رقم الهاتف: <span class="font-bold">{{ $invoice->car->phone_number }}</span></p>
                                    <p>البريد الإلكتروني: <span class="font-bold">{{ $invoice->car->email }}</span></p>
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
                            <td class="border-b-2 border-main pb-3 pl-2 text-center font-bold text-main">سعر الخدمة</td>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $sum = 0; // Initialize the sum variable
                        @endphp
                        @foreach ($services->services as $service)
                            <tr>
                                <td class="border-b py-3 pl-3">{{ $loop->iteration }}</td>
                                <td class="border-b py-3 pl-2">{{ $service->service_name }}</td>
                                <td class="border-b py-3 pl-2 text-center">{{ $service->price }}</td>
                                @php
                                    $totalAfterDiscount = $invoice->car->total_price - $invoice->car->discount;
                                @endphp
                            </tr>

                            @php

                                $sum += $service->price;

                            @endphp
                        @endforeach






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
                                                                <div class="whitespace-nowrap text-slate-400">الإجمالي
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
                                                                    {{ number_format($services->discount, 2, '.', ',') }}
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
                                                                    % {{ number_format($services->tax, 2, '.', ',') }}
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
                                                                        $discountedAmount = $sum - $services->discount; // Calculate the amount after discount
                                                                        $taxAmount =
                                                                            ($discountedAmount * $services->tax) / 100; // Calculate tax on the discounted amount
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
                                        <p>رقم الحساب: <span class="font-bold">{{ $account->account_number }}</span>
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
