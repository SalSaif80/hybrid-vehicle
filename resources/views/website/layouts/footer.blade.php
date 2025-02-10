<div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-4 col-md-6">
                <h4 class="text-light mb-4">نحن متواجدون في </h4>
                <p class="my-4">
                    <a href="{{ $settings->location_link }}" target="_blank" class="text-light">
                        <i class="fa fa-map-marker-alt me-3"></i> &nbsp; {{ $settings->location_text }}
                    </a>
                </p>
                <p class="my-4">
                    <a href="https://wa.me/{{ $settings->phone_number }}" target="_blank" class="text-light"
                        dir="ltr">
                        {{ $settings->phone_number }} &nbsp;&nbsp;<i class="fa fa-phone-alt me-3"></i>
                    </a>
                </p>
                <div class="d-flex pt-2">
                    <a class="btn btn-sm-square" style="background-color: #25D366; color: white;"
                        href="https://api.whatsapp.com/message/KIWGYXDIHMMLE1?autoload=1&app_absent=0" target="_blank">
                        <i class="fab fa-whatsapp"></i>
                    </a>&nbsp;
                    <a class="btn btn-sm-square" style="background-color: #FFFC00; color: black;"
                        href="https://www.snapchat.com/add/hybrid.vehicle?share_id=cP9EVa55Yes&locale=ar-AA"
                        target="_blank">
                        <i class="fab fa-snapchat-ghost"></i>
                    </a>&nbsp;
                    <a class="btn btn-sm-square" style="background-color: #000000; color: white;"
                        href="https://www.tiktok.com/@hybrid.vehicle?lang=ar" target="_blank">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 24 24">
                            <g fill="none" fill-rule="evenodd">
                                <path
                                    d="M14 3a1 1 0 0 1 1 1a4.004 4.004 0 0 0 3.2 3.92a1 1 0 1 1-.4 1.96A6 6 0 0 1 15 8.47V17a5 5 0 1 1-5-5a1 1 0 1 1 0 2a3 3 0 1 0 3 3V4a1 1 0 0 1 1-1"
                                    fill="currentColor" />
                            </g>
                        </svg>
                    </a>&nbsp;
                    <a class="btn btn-sm-square"
                        style="background: linear-gradient(45deg, #F58529, #DD2A7B, #8134AF, #515BD4); color: white;"
                        href="https://www.instagram.com/hybrid.vehicle/" target="_blank">
                        <i class="fab fa-instagram"></i>
                    </a>&nbsp;
                    <a class="btn btn-sm-square" style="background-color: #FF0000; color: white;"
                        href="https://www.youtube.com/@ev_carhybird9545" target="_blank">
                        <i class="fab fa-youtube"></i>
                    </a>&nbsp;
                    <a class="btn btn-sm-square" style="background-color: #1877F2; color: white;"
                        href="https://www.facebook.com/profile.php?id=61550248868491" target="_blank">
                        <i class="fab fa-facebook-f"></i>
                    </a>&nbsp;
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <h4 class="text-light mb-4">ساعات العمل</h4>

                @foreach ($working_hours as $hour)
                    <h6 class="text-light">{{ $hour->available_days }}:</h6>
                    <p class="mb-4">
                        {{ $hour->available_time }}
                    </p>
                @endforeach
            </div>


            <div class="col-lg-4 col-md-6 container">
                <h4 class="text-light mb-4">الخدمات المفردة والمتعددة</h4>
                <select class="form-control service-select container" name="service">
                    <option value="" selected disabled>الخدمات المفردة والمتعددة</option>

                    <!-- Display Single Services -->
                    <optgroup label="الخدمات الفردية">
                        @foreach ($single_services as $service)
                            <option value="{{ $service->service_name }}">{{ $service->service_name }}</option>
                        @endforeach
                    </optgroup>

                    <!-- Display Group Services -->
                    <optgroup label="الخدمات المتعددة">
                        @foreach ($group_services as $group)
                            <option value="{{ $group->name }}">{{ $group->name }}</option>
                        @endforeach
                    </optgroup>
                </select>

                @if ($banks->isNotEmpty() && $banks->pluck('accounts')->flatten()->isNotEmpty())

                    <h4 class="text-light my-5">الحسابات البنكية</h4>
                    @foreach ($banks as $bank)
                        @if ($bank->accounts->isNotEmpty())
                            <h6 class="text-light">{{ $bank->name }}</h6>
                            <ul class="list-unstyled">
                                @foreach ($bank->accounts as $account)
                                    <li class="text-light">رقم الحساب: {{ $account->account_number }}</li>
                                @endforeach
                            </ul>
                        @endif
                    @endforeach
                @endif

            </div>


        </div>
    </div>
    <div class="container">
        <div class="copyright">
            <div class="row">
                <div class="col-md-12 text-center mb-3 mb-md-0 fw-bold">
                    <span>جميع الحقوق محفوظة</span> &copy; <a class="text-decoration-none"
                        href="{{ url('/') }}">شركة
                        المركبة الهجينة</a>.
                </div>
                <br>
                <br>
                <p class="text-center">
                    تصميم وبرمجة
                    <a class="border-bottom" href="https://salsaif.netlify.app/" target="_blank"> سلمان عبد الكريم
                        السيف</a>


                </p>


            </div>
        </div>
    </div>
</div>
