<!-- Title -->
<title> المركبة الهجينة | @yield('title') </title>

{{-- font --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap"
    rel="stylesheet">

<!-- Favicon -->
<link rel="icon" href="{{ URL::asset('dashboard/assets/img/brand/logo.jpeg') }}" type="image/x-icon" />
<!-- Icons css -->
<link href="{{ URL::asset('dashboard/assets/css/icons.css') }}" rel="stylesheet">
<!--  Custom Scroll bar-->
<link href="{{ URL::asset('dashboard/assets/plugins/mscrollbar/jquery.mCustomScrollbar.css') }}" rel="stylesheet" />
<!--  Sidebar css -->
<link href="{{ URL::asset('dashboard/assets/plugins/sidebar/sidebar.css') }}" rel="stylesheet">
<!-- Sidemenu css -->
<link rel="stylesheet" href="{{ URL::asset('dashboard/assets/css-rtl/sidemenu.css') }}">
@yield('css')
<!--- Style css -->
<link href="{{ URL::asset('dashboard/assets/css-rtl/style.css') }}" rel="stylesheet">

@livewireStyles
