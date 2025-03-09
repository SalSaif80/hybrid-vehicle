<!-- Service Start -->
<div class="container-xxl py-5" id="service">
    <div class="container">
        <div class="text-center wow fadeInUp " data-wow-delay="0.1s"></div>
        <h6 class="text-primary text-center text-uppercase"> خدماتنا </h6>
        <h1 class="text-center mb-5">استكشف خدماتنا</h1>
    </div>
    <div class="row g-4">
        <!-- كهرباء وميكانيكا السيارات الهجينة -->
        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
            <div class="d-flex justify-content-center">
                <i class="fa fa-car fa-3x text-primary text-center"></i>
            </div>
            <div class="d-flex py-5 px-4 text-center d-flex justify-content-center">
                <div class="ps-4">
                    <h5 class="mb-3">كهرباء وميكانيكا السيارات الهجينة</h5>
                    <p>خدمات متكاملة لصيانة أنظمة الكهرباء والميكانيكا للسيارات الهجينة</p>
                </div>
            </div>
        </div>

        <!-- بطاريات الهايبرد -->
        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
            <div class="d-flex justify-content-center ">

                <i class="fa fa-car-battery fa-3x text-primary text-center"></i>
            </div>
            <div class="d-flex py-5 px-4 text-center d-flex justify-content-center">
                <div class="ps-4 w-100">
                    <h5 class="mb-3 text-center">بطاريات الهايبرد</h5>
                    <p class="text-center">صيانة وفحص وتبديل بطاريات السيارات الهجينة</p>
                </div>
            </div>
        </div>

        <!-- فحص وبرمجة للسيارات الكهربائية -->
        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
            <div class="d-flex justify-content-center">
                <i class="fa fa-charging-station fa-3x text-primary text-center"></i>
            </div>
            <div class="d-flex py-5 px-4 text-center d-flex justify-content-center">
                <div class="ps-4">
                    <h5 class="mb-3">فحص وبرمجة للسيارات الكهربائية</h5>
                    <p>أحدث تقنيات الفحص والبرمجة لأنظمة السيارات الكهربائية</p>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($settings->show_multi_service_section)

    <div class="container mt-5 wow fadeIn" data-wow-delay="0.3s">
        <h2 class="text-center mb-4">الخدمات المتعددة</h2>

        <div class="row">
            @forelse ($group_services as $group)
                <div class="col-md-6 mb-4">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h4>{{ $group->name }}</h4>
                            <p>{{ $group->description }}</p>
                        </div>
                        <div class="card-body">
                            @if ($group->services->isNotEmpty())
                                <h5>الخدمات المتضمنة</h5>
                                <ul class="list-group mb-3">
                                    @foreach ($group->services as $service)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            {{ $service->service_name }}
                                            @if ($settings->show_price_single_service_section)
                                                <span class="badge badge-pill"
                                                    style="background: rgba(36, 94, 0, 0.615);">
                                                    {{ number_format($service->price, 2) }}
                                                    &nbsp;
                                                    <img src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                                        width="20px" alt="">
                                                </span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            @if ($settings->show_price_multi_service_section)
                                <h5>التفاصيل المالية</h5>
                                <ul class="list-group mb-3">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <strong>المجموع قبل الخصم:</strong>
                                        <span>{{ number_format($group->total_befor_discount, 2) }} &nbsp;
                                            <img src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                                width="20px" alt=""></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <strong>قيمة الخصم:</strong>
                                        <span>{{ $group->discount_value }} &nbsp;
                                            <img src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                                width="20px" alt=""></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <strong>المجموع بعد الخصم:</strong>
                                        <span>{{ number_format($group->total_after_discount, 2) }} &nbsp;
                                            <img src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                                width="20px" alt=""></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <strong>الضريبة:</strong>
                                        <span>{{ $group->tax_rate }}%</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <strong>المجموع النهائي:</strong>
                                        <span>{{ number_format($group->total_with_tax, 2) }} &nbsp;
                                            <img src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                                width="20px" alt=""></span>
                                    </li>
                                </ul>
                            @endif
                            <button class="btn btn-success w-100"
                                onclick='shareWhatsApp(event, 
                                @json($group->name), 
                                @json($group->description), 
                                @json($group->services->pluck('service_name')), 
                                @json($settings->show_price_multi_service_section ? $group->total_with_tax . ' ريال' : null))'>
                                مشاركة عبر واتساب
                            </button>

                        </div>
                    </div>
                </div>
            @empty
                <h1 class="text-center">لا يوجد خدمات متعددة حاليا</h1>
            @endforelse
        </div>

        <script>
            function shareWhatsApp(event, name, description, services, total) {
                event.preventDefault();
                let websiteUrl = window.location.href;

                // توليد قائمة الخدمات المندرجة
                let serviceList = services.map(service => `- ${service}`).join('%0A');

                let message = `الخدمة: ${name}%0Aالوصف: ${description}%0Aالخدمات المندرجة:%0A${serviceList}`;

                if (total !== null) {
                    message += `%0Aالمجموع النهائي: ${total}`;
                }

                message += `%0Aللمزيد من التفاصيل، قم بزيارة: ${websiteUrl}`;

                let url = `https://wa.me/?text=${message}`;
                window.open(url, "_blank");
            }
        </script>

    </div>
@endif


@if ($settings->show_single_service_section)
    <div class="container mt-5 wow fadeIn" data-wow-delay="0.3s">
        <h2 class="text-center mb-4">الخدمات الفردية</h2>

        @if (count($single_services) > 0)
            <!-- Search Input -->
            <div class="text-center mb-4">
                <input type="text" id="service-search" class="form-control w-50 mx-auto"
                    placeholder="ابحث عن خدمة...">
            </div>

            <div class="container mt-5">


                <!-- Sort Options -->
                <div class="mb-3">
                    <label for="sort-options" class="form-label">ترتيب حسب:</label>
                    <select id="sort-options" class="form-control">
                        <option value="name-asc">اسم الخدمة (تصاعدي)</option>
                        <option value="name-desc">اسم الخدمة (تنازلي)</option>
                        <option value="price-asc">السعر (تصاعدي)</option>
                        <option value="price-desc">السعر (تنازلي)</option>
                    </select>
                </div>
        @endif

        <div id="services-list" class="row">
            @forelse ($single_services as $index => $service)
                <div class="col-md-4 col-lg-3 mb-4 service-item" data-service-name="{{ $service->service_name }}"
                    data-price="{{ $service->price }}" style="{{ $index >= 4 ? 'display: none;' : '' }}">
                    <div class="card shadow h-100 text-center">
                        <div class="card-body">
                            <h5 class="card-title my-3">{{ $service->service_name }}</h5>
                            @if ($settings->show_price_single_service_section)
                                <p class="card-text">سعر الخدمة: <strong class="px-1"
                                        style="background: rgba(36, 94, 0, 0.615); color:white;">{{ number_format($service->price, 2) }}
                                        &nbsp;
                                        <img src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                            width="20px" alt="">
                                    </strong>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <h1 class="text-center">لا يوجد خدمات مفردة حاليا</h1>
            @endforelse

        </div>

    </div>
@endif


</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const serviceItems = document.querySelectorAll(".service-item");
        const searchInput = document.getElementById("service-search");
        const sortOptions = document.getElementById("sort-options");

        // Convert NodeList to Array for easier manipulation
        const servicesArray = Array.from(serviceItems);

        // Initial setup to show all items
        showItems(servicesArray.length);

        // Function to display items based on the provided array
        function showItems(count) {
            servicesArray.forEach((item, index) => {
                item.style.display = index < count ? "block" : "none"; // Show based on count
            });
        }

        // Sort items based on selected option
        sortOptions.addEventListener("change", function() {
            const sortValue = this.value;

            servicesArray.sort((a, b) => {
                const serviceAName = a.getAttribute("data-service-name");
                const serviceBName = b.getAttribute("data-service-name");
                const serviceAPrice = parseFloat(a.getAttribute("data-price"));
                const serviceBPrice = parseFloat(b.getAttribute("data-price"));

                if (sortValue === "name-asc") {
                    return serviceAName.localeCompare(serviceBName);
                } else if (sortValue === "name-desc") {
                    return serviceBName.localeCompare(serviceAName);
                } else if (sortValue === "price-asc") {
                    return serviceAPrice - serviceBPrice;
                } else if (sortValue === "price-desc") {
                    return serviceBPrice - serviceAPrice;
                }
            });

            // Clear the existing services from the DOM
            const servicesList = document.getElementById("services-list");
            servicesList.innerHTML = '';

            // Append sorted items back to the DOM
            servicesArray.forEach(service => {
                servicesList.appendChild(service);
            });

            // After sorting, apply the current filter if any
            applyFilter(searchInput.value.toLowerCase());
        });

        // Filter services based on search input
        searchInput.addEventListener("input", function() {
            const filter = searchInput.value.toLowerCase();
            applyFilter(filter);
        });

        // Function to apply filtering based on the search input
        function applyFilter(filter) {
            const filteredItems = servicesArray.filter(item => {
                const serviceName = item.getAttribute("data-service-name").toLowerCase();
                return serviceName.includes(filter);
            });

            // Show matching items
            filteredItems.forEach(item => {
                item.style.display = "block";
            });

            // Hide non-matching items
            servicesArray.forEach(item => {
                if (!filteredItems.includes(item)) {
                    item.style.display = "none";
                }
            });
        }
    });
</script>
