<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="ورشة سيارات متخصصة في صيانة وإصلاح السيارات الهجينة.">
    <meta name="author" content="اسم ورشة السيارات">
    <meta name="keywords"
        content="
    ورشة سيارات, 
    صيانة سيارات هجينة, 
    إصلاح سيارات هجينة, 
    بطاريات هجينة, 
    خدمة سيارات هجينة, 
    أفضل ورشة سيارات, 
    قطع غيار سيارات هجينة, 
    صيانة دورية سيارات, 
    فحص سيارات هجينة, 
    خدمات ميكانيكية, 
    ورشة صيانة, 
    خبراء سيارات هجينة, 
    خدمات تنظيف سيارات, 
    خدمات تصليح سيارات, 
    ورشة إصلاح سيارات, 
    صيانة سيارات كهربائية, 
    حلول بطاريات هجينة, 
    إصلاح أعطال السيارات, 
    ورشة صيانة سيارات كهربائية,
    ورشة سيارات متخصصة, 
    صيانة بطاريات هجينة, 
    تقنيات صيانة سيارات, 
    صيانة سيارات بيئية, 
    ورشة سيارات صديقة للبيئة,
    ورشة صيانة محترفة, 
    تشخيص أعطال السيارات, 
    فني سيارات محترف, 
    قطع غيار سيارات كهربائية, 
    سيارة هجينة للبيع,
    hybrid vehicle workshop, 
    hybrid car maintenance, 
    hybrid car repair, 
    hybrid battery services, 
    best hybrid vehicle service, 
    auto repair shop, 
    periodic car maintenance, 
    hybrid vehicle inspection, 
    mechanical services, 
    car battery replacement, 
    electric car repair, 
    automotive repair services, 
    vehicle servicing, 
    experienced hybrid technicians, 
    car cleaning services, 
    vehicle diagnostics, 
    automotive solutions, 
    eco-friendly vehicle repair,
    certified hybrid vehicle repair, 
    specialized hybrid car services, 
    battery replacement for hybrids, 
    efficient hybrid maintenance, 
    best hybrid car service near me, 
    green vehicle repair shop, 
    trusted auto repair for hybrids,
    hybrid vehicle troubleshooting,
    comprehensive car care services,
    reliable auto maintenance,
    expert mechanics for hybrids,
    preventative maintenance for hybrid cars
">
    <link rel="shortcut icon" href="{{ asset('website/assets/img/logo.jpeg') }}" type="image/x-icon">

    <!-- Open Graph for Social Media -->
    <meta property="og:title" content="أفضل ورشة للسيارات الهجينة  ">
    <meta property="og:description" content="احصل على خدمات صيانة وإصلاح سيارات هجينة مع أفضل خبراء  .">
    <meta property="og:image" content="{{ asset('dashboard/assets/img/brand/logo.jpeg') }}">
    {{-- <meta property="og:url" content="[رابط الموقع]"> --}}

    @include('website.layouts.head')
</head>

<body>
    @include('website.layouts.header')

    @yield('content')

    @include('website.layouts.footer')
    @include('website.layouts.footer-script')
</body>

</html>
