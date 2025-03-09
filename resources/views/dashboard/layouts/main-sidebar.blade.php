<!-- main-sidebar -->
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar sidebar-scroll">
    <div class="main-sidebar-header active">
        <a class="desktop-logo logo-light active" href="{{ route('dashboard') }}"><img alt="logo" class="main-logo"
                src="{{ URL::asset('dashboard/assets/img/brand/logo.jpeg') }}"></a>
        <a class="desktop-logo logo-dark active" href="{{ route('dashboard') }}"><img alt="logo"
                class="main-logo dark-theme" src="{{ URL::asset('dashboard/assets/img/brand/logo.jpeg') }}"></a>
        <a class="logo-icon mobile-logo icon-light active" href="{{ route('dashboard') }}"><img alt="logo"
                class="logo-icon" src="{{ URL::asset('dashboard/assets/img/brand/logo.jpeg') }}"></a>
        <a class="logo-icon mobile-logo icon-dark active" href="{{ route('dashboard') }}"><img alt="logo"
                class="logo-icon dark-theme" src="{{ URL::asset('dashboard/assets/img/brand/logo.jpeg') }}"></a>
    </div>
    <div class="main-sidemenu">
        <div class="app-sidebar__user clearfix">
            <div class="dropdown user-pro-body">
                <div class="">
                    <img alt="user-img" class="avatar avatar-xl brround"
                        src="{{ URL::asset('dashboard/assets/img/faces/6.jpeg') }}"><span
                        class="avatar-status profile-status bg-green"></span>
                </div>
                <div class="user-info">
                    <h4 class="font-weight-semibold mt-3 mb-0">{{ Auth::user()->name }}</h4>
                </div>
            </div>
        </div>
        <ul class="side-menu">
            <li class="side-item side-item-category">الصفحة الرئيسية</li>
            <li class="slide">
                <a class="side-menu__item" href="{{ route('dashboard') }}">
                    <svg fill="#5f6368" height="24px" viewBox="0 -960 960 960" width="24px"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M240-200h120v-240h240v240h120v-360L480-740 240-560v360Zm-80 80v-480l320-240 320 240v480H520v-240h-80v240H160Zm320-350Z" />
                    </svg>
                    &nbsp;
                    <span class="side-menu__label"> &nbsp; الصفحة الرئيسية</span></a>
            </li>

            <li class="side-item side-item-category">الخدمات</li>
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="{{ url('/' . ($page = '#')) }}">
                    <svg fill="#5f6368" height="24px" viewBox="0 -960 960 960" width="24px"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M856-390 570-104q-12 12-27 18t-30 6q-15 0-30-6t-27-18L103-457q-11-11-17-25.5T80-513v-287q0-33 23.5-56.5T160-880h287q16 0 31 6.5t26 17.5l352 353q12 12 17.5 27t5.5 30q0 15-5.5 29.5T856-390ZM513-160l286-286-353-354H160v286l353 354ZM260-640q25 0 42.5-17.5T320-700q0-25-17.5-42.5T260-760q-25 0-42.5 17.5T200-700q0 25 17.5 42.5T260-640Zm220 160Z" />
                    </svg>
                    &nbsp;
                    <span class="side-menu__label"> &nbsp; الخدمات</span><i class="angle fe fe-chevron-down"></i></a>
                <ul class="slide-menu">
                    <li><a class="slide-item" href="{{ route('services.index') }}">الخدمات المفردة</a></li>
                    <li><a class="slide-item" href="{{ route('group.services') }}">الخدمات المتعددة</a></li>
                </ul>
            </li>

            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="{{ url('/' . ($page = '#')) }}">
                    <svg fill="#5f6368" height="24px" viewBox="0 -960 960 960" width="24px"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M240-360v40q0 17-11.5 28.5T200-280h-40q-17 0-28.5-11.5T120-320v-320l84-240q6-18 21.5-29t34.5-11h440q19 0 34.5 11t21.5 29l84 240v320q0 17-11.5 28.5T800-280h-40q-17 0-28.5-11.5T720-320v-40H240Zm-8-360h496l-42-120H274l-42 120Zm-32 80v200-200Zm100 160q25 0 42.5-17.5T360-540q0-25-17.5-42.5T300-600q-25 0-42.5 17.5T240-540q0 25 17.5 42.5T300-480Zm360 0q25 0 42.5-17.5T720-540q0-25-17.5-42.5T660-600q-25 0-42.5 17.5T600-540q0 25 17.5 42.5T660-480ZM520-40 280-160h160v-80l240 120H520v80ZM200-440h560v-200H200v200Z" />
                    </svg>
                    &nbsp;
                    <span class="side-menu__label"> &nbsp; السيارات</span><i class="angle fe fe-chevron-down"></i></a>
                <ul class="slide-menu">
                    <li><a class="slide-item" href={{ route('cars.index') }}>استعراض السيارات</a></li>
                    <li><a class="slide-item" href="{{ route('car-types.index') }}">ضبط أنواع السيارات</a></li>
                </ul>
            </li>

            <li class="slide">
                <a class="side-menu__item" href={{ route('customer_opinions.index') }}>

                    <svg fill="#5f6368" height="24px" viewBox="0 -960 960 960" width="24px"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M440-120v-80h320v-284q0-117-81.5-198.5T480-764q-117 0-198.5 81.5T200-484v244h-40q-33 0-56.5-23.5T80-320v-80q0-21 10.5-39.5T120-469l3-53q8-68 39.5-126t79-101q47.5-43 109-67T480-840q68 0 129 24t109 66.5Q766-707 797-649t40 126l3 52q19 9 29.5 27t10.5 38v92q0 20-10.5 38T840-249v49q0 33-23.5 56.5T760-120H440Zm-80-280q-17 0-28.5-11.5T320-440q0-17 11.5-28.5T360-480q17 0 28.5 11.5T400-440q0 17-11.5 28.5T360-400Zm240 0q-17 0-28.5-11.5T560-440q0-17 11.5-28.5T600-480q17 0 28.5 11.5T640-440q0 17-11.5 28.5T600-400Zm-359-62q-7-106 64-182t177-76q89 0 156.5 56.5T720-519q-91-1-167.5-49T435-698q-16 80-67.5 142.5T241-462Z" />
                    </svg>
                    &nbsp;
                    <div class="d-flex justify-content-end align-items-center">

                    </div>
                    <span class="side-menu__label"> &nbsp; <b>آراء العملاء</b></span>
                    @if ($unreadOpinionsCount > 0)
                        <span class="badge bg-danger text-light">{{ $unreadOpinionsCount }}</span>
                    @endif

                </a>
            </li>

            <li class="slide">
                <a class="side-menu__item" href={{ route('technicians.index') }}>

                    <svg fill="#5f6368" height="24px" viewBox="0 -960 960 960" width="24px"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-160v-112q0-34 17-62.5t47-43.5q60-30 124.5-46T480-440q67 0 131.5 16T736-378q30 15 47 43.5t17 62.5v112H160Zm320-400q33 0 56.5-23.5T560-640q0-33-23.5-56.5T480-720q-33 0-56.5 23.5T400-640q0 33 23.5 56.5T480-560Zm160 228v92h80v-32q0-11-5-20t-15-14q-14-8-29.5-14.5T640-332Zm-240-21v53h160v-53q-20-4-40-5.5t-40-1.5q-20 0-40 1.5t-40 5.5ZM240-240h80v-92q-15 5-30.5 11.5T260-306q-10 5-15 14t-5 20v32Zm400 0H320h320ZM480-640Z" />
                    </svg>
                    &nbsp;

                    <span class="side-menu__label"> &nbsp; <b>الموظفين</b></span></a>
            </li>

            <li class="slide">
                <a class="side-menu__item" href={{ route('dashboard.media') }}>
                    <svg fill="#5f6368" height="24px" viewBox="0 -960 960 960" width="24px"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M360-440h400L622-620l-92 120-62-80-108 140ZM120-120q-33 0-56.5-23.5T40-200v-520h80v520h680v80H120Zm160-160q-33 0-56.5-23.5T200-360v-440q0-33 23.5-56.5T280-880h200l80 80h280q33 0 56.5 23.5T920-720v360q0 33-23.5 56.5T840-280H280Zm0-80h560v-360H527l-80-80H280v440Zm0 0v-440 440Z" />
                    </svg>
                    &nbsp;

                    <span class="side-menu__label"> &nbsp; <b>الصور والفيديوهات</b></span></a>
            </li>

            <li class="slide">
                <a class="side-menu__item" href={{ route('facts.index') }}>

                    <svg fill="#5f6368" height="24px" viewBox="0 -960 960 960" width="24px"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M280-280h80v-200h-80v200Zm320 0h80v-400h-80v400Zm-160 0h80v-120h-80v120Zm0-200h80v-80h-80v80ZM200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h560q33 0 56.5 23.5T840-760v560q0 33-23.5 56.5T760-120H200Zm0-80h560v-560H200v560Zm0-560v560-560Z" />
                    </svg>
                    &nbsp;

                    <span class="side-menu__label"> &nbsp; <b>أرقام وإحصائات</b></span></a>
            </li>

            <li class="slide">
                <a class="side-menu__item" href={{ route('dashboard.about-us.create') }}>

                    <svg fill="#5f6368" height="24px" viewBox="0 -960 960 960" width="24px"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M440-560q33 0 56.5-23.5T520-640q0-33-23.5-56.5T440-720q-33 0-56.5 23.5T360-640q0 33 23.5 56.5T440-560Zm0 160q45 0 84.5-19t68.5-54q-35-23-73.5-35T440-520q-41 0-79.5 12T287-473q29 35 68.5 54t84.5 19Zm384 280L636-308q-41 32-90.5 50T440-240q-134 0-227-93t-93-227q0-134 93-227t227-93q134 0 227 93t93 227q0 56-18 105.5T692-364l188 188-56 56ZM440-320q100 0 170-70t70-170q0-100-70-170t-170-70q-100 0-170 70t-70 170q0 100 70 170t170 70Zm0-240Z" />
                    </svg>
                    &nbsp;

                    <span class="side-menu__label"> &nbsp; <b>اعرف عنا</b></span></a>
            </li>

            <li class="slide">
                <a class="side-menu__item" href={{ route('dashboard.account_bank') }}>

                    <svg fill="#5f6368" height="24px" viewBox="0 -960 960 960" width="24px"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M200-280v-280h80v280h-80Zm240 0v-280h80v280h-80ZM80-120v-80h800v80H80Zm600-160v-280h80v280h-80ZM80-640v-80l400-200 400 200v80H80Zm178-80h444-444Zm0 0h444L480-830 258-720Z" />
                    </svg>
                    &nbsp;

                    <span class="side-menu__label"> &nbsp; <b>البنوك والحسابات</b></span></a>
            </li>

            <li class="slide">
                <a class="side-menu__item" href={{ route('dashboard.working-hour') }}>

                    <svg fill="#5f6368" height="24px" viewBox="0 -960 960 960" width="24px"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M160-200v-440 440-15 15Zm0 80q-33 0-56.5-23.5T80-200v-440q0-33 23.5-56.5T160-720h160v-80q0-33 23.5-56.5T400-880h160q33 0 56.5 23.5T640-800v80h160q33 0 56.5 23.5T880-640v171q-18-13-38-22.5T800-508v-132H160v440h283q3 21 9 41t15 39H160Zm240-600h160v-80H400v80ZM720-40q-83 0-141.5-58.5T520-240q0-83 58.5-141.5T720-440q83 0 141.5 58.5T920-240q0 83-58.5 141.5T720-40Zm20-208v-112h-40v128l86 86 28-28-74-74Z" />
                    </svg>
                    &nbsp;
                    <span class="side-menu__label"> &nbsp; <b>ضبط دوامات العمل</b></span></a>
            </li>

            <li class="side-item side-item-category">الإعدادات العامة </li>
            <li class="slide">
                <a class="side-menu__item" href="{{ route('general-settings.index') }}">
                    <svg fill="#5f6368" height="24px" viewBox="0 -960 960 960" width="24px"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="m370-80-16-128q-13-5-24.5-12T307-235l-119 50L78-375l103-78q-1-7-1-13.5v-27q0-6.5 1-13.5L78-585l110-190 119 50q11-8 23-15t24-12l16-128h220l16 128q13 5 24.5 12t22.5 15l119-50 110 190-103 78q1 7 1 13.5v27q0 6.5-2 13.5l103 78-110 190-118-50q-11 8-23 15t-24 12L590-80H370Zm70-80h79l14-106q31-8 57.5-23.5T639-327l99 41 39-68-86-65q5-14 7-29.5t2-31.5q0-16-2-31.5t-7-29.5l86-65-39-68-99 42q-22-23-48.5-38.5T533-694l-13-106h-79l-14 106q-31 8-57.5 23.5T321-633l-99-41-39 68 86 64q-5 15-7 30t-2 32q0 16 2 31t7 30l-86 65 39 68 99-42q22 23 48.5 38.5T427-266l13 106Zm42-180q58 0 99-41t41-99q0-58-41-99t-99-41q-59 0-99.5 41T342-480q0 58 40.5 99t99.5 41Zm-2-140Z" />
                    </svg>
                    &nbsp;
                    <span class="side-menu__label"> &nbsp; الإعدادات العامة </span></a>
            </li>

        </ul>
    </div>
</aside>
<!-- main-sidebar -->
