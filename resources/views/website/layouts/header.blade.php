   <!-- Spinner Start -->
   <div id="spinner"
       class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
       <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
           <span class="sr-only">Loading...</span>
       </div>
   </div>
   <!-- Spinner End -->

   <div class="hidden-element" id="nav-bar-div"
       style="position: fixed; z-index: 9999; background: rgb(247, 247, 247); width:100%">

       <!-- Topbar Start -->
       <div class="container-fluid bg-light p-0">
           <div class="row gx-0 d-none d-lg-flex">
               <div class="col-5 px-5 text-start">
                   <div class="h-100 d-inline-flex align-items-center py-3 me-4">
                       <a href="https://maps.app.goo.gl/KhTy8rzjv3DFsLAaA" target="_blank">
                           <i class="fa fa-map-marker-alt me-3"></i>
                           &nbsp;
                           <small>طريق الملك عبد الله, الرياض, المملكة العربية السعودية</small>
                       </a>
                   </div>
               </div>
               <div class="col-7 px-5 text-end">
                   <div class="h-100 d-inline-flex align-items-center py-3 me-4">
                       <a href="https://wa.me/{{ $settings->phone_number }}" target="_blank">
                           <small dir="ltr">{{ $settings->phone_number }}</small>
                           &nbsp;
                           <i class="fa fa-phone-alt me-3"></i>
                       </a>
                   </div>

                   &nbsp;
                   <div class="d-none d-lg-inline-flex">
                       @if ($settings->whatsapp_link)
                           <a class="btn btn-sm-square" style="background-color: #25D366; color: white;"
                               href="{{ $settings->whatsapp_link }}" target="_blank">
                               <i class="fab fa-whatsapp"></i>
                           </a>&nbsp;
                       @endif

                       @if ($settings->snapchat_link)
                           <a class="btn btn-sm-square" style="background-color: #FFFC00; color: black;"
                               href="{{ $settings->snapchat_link }}" target="_blank">
                               <i class="fab fa-snapchat-ghost"></i>
                           </a>&nbsp;
                       @endif

                       @if ($settings->tiktok_link)
                           <a class="btn btn-sm-square" style="background-color: #000000; color: white;"
                               href="{{ $settings->tiktok_link }}" target="_blank">
                               <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em"
                                   viewBox="0 0 24 24">
                                   <g fill="none" fill-rule="evenodd">
                                       <path
                                           d="M14 3a1 1 0 0 1 1 1a4.004 4.004 0 0 0 3.2 3.92a1 1 0 1 1-.4 1.96A6 6 0 0 1 15 8.47V17a5 5 0 1 1-5-5a1 1 0 1 1 0 2a3 3 0 1 0 3 3V4a1 1 0 0 1 1-1"
                                           fill="currentColor" />
                                   </g>
                               </svg>
                           </a>&nbsp;
                       @endif

                       @if ($settings->instagram_link)
                           <a class="btn btn-sm-square"
                               style="background: linear-gradient(45deg, #F58529, #DD2A7B, #8134AF, #515BD4); color: white;"
                               href="{{ $settings->instagram_link }}" target="_blank">
                               <i class="fab fa-instagram"></i>
                           </a>&nbsp;
                       @endif

                       @if ($settings->youtube_link)
                           <a class="btn btn-sm-square" style="background-color: #FF0000; color: white;"
                               href="{{ $settings->youtube_link }}" target="_blank">
                               <i class="fab fa-youtube"></i>
                           </a>&nbsp;
                       @endif

                       @if ($settings->facebook_link)
                           <a class="btn btn-sm-square" style="background-color: #1877F2; color: white;"
                               href="{{ $settings->facebook_link }}" target="_blank">
                               <i class="fab fa-facebook-f"></i>
                           </a>&nbsp;
                       @endif
                   </div>



               </div>
           </div>
       </div>
       <!-- Topbar End -->


       <!-- Navbar Start -->
       <nav class="container navbar navbar-expand-lg navbar-light p-0 "
           style="border-bottom:1px solid rgba(0, 0, 0, 0.141); ">
           <a href="{{ route('home.page') }}" class="navbar-brand d-flex align-items-center">
               <h2 class="m-0 text-primary">
                   &nbsp; المركبة الهجينة
               </h2>
           </a>

           <button type="button" class="navbar-toggler mx-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
               onclick="toggleMenuIcon(this)">
               <span class="navbar-toggler-icon"></span>
           </button>

           <div class="collapse navbar-collapse" id="navbarCollapse">
               <div class="navbar-nav ms-auto p-4 p-lg-0">
                   <a href="{{ route('home.page') }}"
                       class="nav-item nav-link {{ Route::currentRouteName() == 'home.page' ? 'active' : '' }}">الصفحة
                       الرئيسية</a>
                   <a href="{{ route('our.services') }}"
                       class="nav-item nav-link {{ Route::currentRouteName() == 'our.services' ? 'active' : '' }}">خدماتنا</a>
                   <a href="{{ route('about.us') }}"
                       class="nav-item nav-link {{ Route::currentRouteName() == 'about.us' ? 'active' : '' }}">تعرف
                       علينا</a>
                   <a href="{{ route('what.our.customers.say') }}"
                       class="nav-item nav-link {{ Route::currentRouteName() == 'what.our.customers.say' ? 'active' : '' }}">التقييمات</a>
                   <a href="{{ route('our.team') }}"
                       class="nav-item nav-link {{ Route::currentRouteName() == 'our.team' ? 'active' : '' }}">فريقنا</a>
                   <a href="{{ route('contact') }}"
                       class="nav-item nav-link {{ Route::currentRouteName() == 'contact' ? 'active' : '' }}">تواصل
                       معنا</a>

               </div>

           </div>
       </nav>
       <!-- Navbar End -->

   </div>
