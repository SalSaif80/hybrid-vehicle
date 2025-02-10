@if ($settings->show_about_section)
    <div class="container-xxl py-5" id="about">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 pt-4" style="min-height: 400px;">
                    <div class="position-relative h-100 wow fadeIn" data-wow-delay="0.1s">
                        <img class="position-absolute img-fluid w-100 h-100"
                            src="{{ asset('website/assets/img/logo.jpeg') }}" style="object-fit: cover;" alt="">
                        {{-- <div class="position-absolute top-0 end-0 mt-n4 me-n4 py-4 px-5"
                            style="background: rgba(0, 0, 0, .08);">
                            <h1 class="display-4 text-white mb-0">15 <span class="fs-4">سنة</span></h1>
                            <h4 class="text-white">خبرة</h4>
                        </div> --}}
                    </div>
                </div>
                <div class="col-lg-6">
                    <h6 class="text-primary text-uppercase"> عنا </h6>
                    <h1 class="mb-4 lh-base"><span class="text-primary">شركة المركبة الهجينة</span> هو أفضل مكان
                        لصيانة
                        سيارتك
                    </h1>

                    <div class="row g-4 mb-3 pb-3">
                        @foreach ($aboutUs as $item)
                            <div class="col-12 wow fadeIn" data-wow-delay="0.1s">
                                <div class="d-flex">
                                    <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1"
                                        style="width: 45px; height: 45px;">
                                        <span class="fw-bold text-secondary">{{ $loop->iteration }}</span>
                                    </div>
                                    &nbsp;&nbsp;
                                    <div class="ps-3">
                                        <h6>{{ $item->title }}</h6>
                                        <span>{{ $item->description }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        {{-- <div class="col-12 wow fadeIn" data-wow-delay="0.1s">
                            <div class="d-flex">
                                <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1"
                                    style="width: 45px; height: 45px;">
                                    <span class="fw-bold text-secondary">01</span>
                                </div>
                                &nbsp;&nbsp;
                                <div class="ps-3">
                                    <h6>محترفين وذوي خبرة</h6>
                                    <span>خدمات مهنية وعالية الجودة في صيانة السيارات</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 wow fadeIn" data-wow-delay="0.3s">
                            <div class="d-flex">
                                <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1"
                                    style="width: 45px; height: 45px;">
                                    <span class="fw-bold text-secondary">02</span>
                                </div>
                                &nbsp;&nbsp;
                                <div class="ps-3">
                                    <h6>مركز خدمة عالي الجودة</h6>
                                    <span>نقدم أفضل الخدمات للحفاظ على أداء سيارتك</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 wow fadeIn" data-wow-delay="0.5s">
                            <div class="d-flex">
                                <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1"
                                    style="width: 45px; height: 45px;">
                                    <span class="fw-bold text-secondary">03</span>
                                </div>
                                &nbsp;&nbsp;
                                <div class="ps-3">
                                    <h6>عمال حاصلون على جوائز</h6>
                                    <span>أفضل فريق عمل متخصص حائز على جوائز في صيانة السيارات</span>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                    {{-- <a href="" class="btn btn-primary py-3 px-5 animated slideInDown">أعرف
                        أكثر
                        &nbsp;
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                            <g fill="none">
                                <path
                                    d="M24 0v24H0V0zM12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.019-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z" />
                                <path fill="currentColor"
                                    d="M3.283 10.94a1.5 1.5 0 0 0 0 2.12l5.656 5.658a1.5 1.5 0 1 0 2.122-2.122L7.965 13.5H19.5a1.5 1.5 0 0 0 0-3H7.965l3.096-3.096a1.5 1.5 0 1 0-2.122-2.121z" />
                            </g>
                        </svg>
                    </a> --}}
                </div>
            </div>
        </div>
    </div>
@endif
