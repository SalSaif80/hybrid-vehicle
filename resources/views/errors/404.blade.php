@extends('website.layouts.master2')

@section('title', 'الصفحة غير موجودة')
@section('content')
    <!-- بداية رأس الصفحة -->
    <div class="container-fluid page-header mb-5 p-0" style="background-image: url({{ asset("website/assets/img/logo-sm.jpeg") }});">
        <div class="container-fluid page-header-inner py-5">
            <div class="container text-center">

            </div>
        </div>
    </div>
    <!-- نهاية رأس الصفحة -->

    <!-- بداية صفحة ٤٠٤ -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <i class="bi bi-exclamation-triangle display-1 text-primary"></i>
                    <h1 class="display-1">404</h1>
                    <h1 class="mb-4">الصفحة غير موجودة</h1>
                    <p class="mb-4">نأسف، الصفحة التي تبحث عنها غير موجودة في موقعنا! يمكنك العودة إلى الصفحة الرئيسية أو
                        محاولة البحث.</p>
                    <a class="btn btn-primary rounded-pill py-3 px-5" href="{{ url('/') }}">العودة إلى الصفحة
                        الرئيسية</a>
                </div>
            </div>
        </div>
    </div>
    <!-- نهاية صفحة ٤٠٤ -->
@endsection
