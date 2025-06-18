@extends('dashboard.layouts.master')

@section('css')
    <!--  Owl-carousel css-->
    <link href="{{ URL::asset('dashboard/assets/plugins/owl-carousel/owl.carousel.css') }}" rel="stylesheet" />
    <!-- Maps css -->
    <link href="{{ URL::asset('dashboard/assets/plugins/jqvmap/jqvmap.min.css') }}" rel="stylesheet">
    <!-- Internal DataTables css -->
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <!-- Chart.js -->
    <link href="{{ URL::asset('dashboard/assets/plugins/chart.js/Chart.min.css') }}" rel="stylesheet">

    <style>
        .dashboard-card {
            transition: transform 0.3s ease;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            font-size: 3rem;
            opacity: 0.3;
        }
        .chart-container {
            position: relative;
            height: 400px;
        }
        .report-section {
            margin-bottom: 2rem;
        }
        .section-title {
            color: #495057;
            font-weight: 600;
            margin-bottom: 1.5rem;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
        }
    </style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="px-4 breadcrumb-header justify-content-between">
        <div class="left-content">
            <div>
                <h2 class="main-content-title tx-24 mg-b-1 mg-b-lg-1">مرحبا {{ Auth::user()->name }}</h2>
                <p class="mg-b-0">لوحة التحكم والتقارير الشاملة</p>
            </div>
        </div>
        <div class="main-dashboard-header-left">
            <div>
                <label class="tx-13">متوسط تقييم العملاء</label>
                <div class="main-star">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="typcn typcn-star {{ $i <= round($averageRating) ? 'active' : '' }}"></i>
                    @endfor
                    <span>({{ number_format($totalRatings) }})</span>
                </div>
            </div>
        </div>
    </div>
    <!-- /breadcrumb -->
@endsection

@section('content')
    <div class="px-4">

        <!-- إحصائيات سريعة -->
        <div class="report-section">
            <h3 class="section-title">
                <i class="fas fa-chart-bar"></i> إحصائيات سريعة
            </h3>
            <div class="row row-sm">
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                    <div class="card dashboard-card overflow-hidden sales-card bg-primary-gradient">
                        <div class="pl-3 pt-3 pr-3 pb-2">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="mb-3 tx-12 text-white">إجمالي الزيارات</h6>
                                    <h4 class="tx-20 font-weight-bold mb-1 text-white">{{ App\Models\CarVisit::count() }}</h4>
                                    <p class="text-white tx-11 mb-0">
                                        <span class="text-success">+{{ App\Models\CarVisit::whereDate('created_at', today())->count() }}</span> اليوم
                                    </p>
                                </div>
                                <div class="stat-icon text-white">
                                    <i class="fas fa-car"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                    <div class="card dashboard-card overflow-hidden sales-card bg-success-gradient">
                        <div class="pl-3 pt-3 pr-3 pb-2">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="mb-3 tx-12 text-white">الزيارات المكتملة</h6>
                                    <h4 class="tx-20 font-weight-bold mb-1 text-white">{{ App\Models\CarVisit::where('status', 1)->count() }}</h4>
                                    <p class="text-white tx-11 mb-0">
                                        {{ App\Models\CarVisit::count() > 0 ? round((App\Models\CarVisit::where('status', 1)->count() / App\Models\CarVisit::count()) * 100, 1) : 0 }}% من الإجمالي
                                    </p>
                                </div>
                                <div class="stat-icon text-white">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                    <div class="card dashboard-card overflow-hidden sales-card bg-warning-gradient">
                        <div class="pl-3 pt-3 pr-3 pb-2">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="mb-3 tx-12 text-white">قيد الإصلاح</h6>
                                    <h4 class="tx-20 font-weight-bold mb-1 text-white">{{ App\Models\CarVisit::where('status', 0)->count() }}</h4>
                                    <p class="text-white tx-11 mb-0">
                                        يحتاج متابعة
                                    </p>
                                </div>
                                <div class="stat-icon text-white">
                                    <i class="fas fa-tools"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                    <div class="card dashboard-card overflow-hidden sales-card bg-danger-gradient">
                        <div class="pl-3 pt-3 pr-3 pb-2">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="mb-3 tx-12 text-white">إجمالي السيارات</h6>
                                    <h4 class="tx-20 font-weight-bold mb-1 text-white">{{ App\Models\Car::count() }}</h4>
                                    <p class="text-white tx-11 mb-0">
                                        مسجلة في النظام
                                    </p>
                                </div>
                                <div class="stat-icon text-white">
                                    <i class="fas fa-car-side"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- إحصائيات الخدمات والموارد -->
        <div class="report-section">
            <h3 class="section-title">
                <i class="fas fa-cogs"></i> إحصائيات الخدمات والموارد
            </h3>
            <div class="row row-sm">
                <div class="col-xl-2 col-lg-4 col-md-6 col-sm-12">
                    <div class="card dashboard-card overflow-hidden sales-card bg-info-gradient">
                        <div class="pl-3 pt-3 pr-3 pb-2">
                            <div class="text-center">
                                <h6 class="mb-2 tx-11 text-white">الخدمات المفردة</h6>
                                <h4 class="tx-18 font-weight-bold mb-1 text-white">{{ App\Models\Service::count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-4 col-md-6 col-sm-12">
                    <div class="card dashboard-card overflow-hidden sales-card bg-success-gradient">
                        <div class="pl-3 pt-3 pr-3 pb-2">
                            <div class="text-center">
                                <h6 class="mb-2 tx-11 text-white">الخدمات المتعددة</h6>
                                <h4 class="tx-18 font-weight-bold mb-1 text-white">{{ App\Models\Group::where('is_active', 1)->count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-4 col-md-6 col-sm-12">
                    <div class="card dashboard-card overflow-hidden sales-card bg-purple-gradient">
                        <div class="pl-3 pt-3 pr-3 pb-2">
                            <div class="text-center">
                                <h6 class="mb-2 tx-11 text-white">أنواع السيارات</h6>
                                <h4 class="tx-18 font-weight-bold mb-1 text-white">{{ App\Models\CarType::count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-4 col-md-6 col-sm-12">
                    <div class="card dashboard-card overflow-hidden sales-card bg-teal-gradient">
                        <div class="pl-3 pt-3 pr-3 pb-2">
                            <div class="text-center">
                                <h6 class="mb-2 tx-11 text-white">الموظفين</h6>
                                <h4 class="tx-18 font-weight-bold mb-1 text-white">{{ App\Models\Technician::count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-4 col-md-6 col-sm-12">
                    <div class="card dashboard-card overflow-hidden sales-card bg-orange-gradient">
                        <div class="pl-3 pt-3 pr-3 pb-2">
                            <div class="text-center">
                                <h6 class="mb-2 tx-11 text-white">الملفات المرفقة</h6>
                                <h4 class="tx-18 font-weight-bold mb-1 text-white">{{ App\Models\Media::count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-4 col-md-6 col-sm-12">
                    <div class="card dashboard-card overflow-hidden sales-card bg-pink-gradient">
                        <div class="pl-3 pt-3 pr-3 pb-2">
                            <div class="text-center">
                                <h6 class="mb-2 tx-11 text-white">زوار الموقع</h6>
                                <h4 class="tx-18 font-weight-bold mb-1 text-white">{{ \App\Models\SiteVisitor::count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- الرسوم البيانية -->
        <div class="report-section">
            <h3 class="section-title">
                <i class="fas fa-chart-pie"></i> الرسوم البيانية والتحليلات
            </h3>
            <div class="row">
                <!-- رسم بياني للزيارات الشهرية -->
                <div class="col-xl-8 col-lg-12">
                    <div class="card dashboard-card">
                        <div class="card-header">
                            <h4 class="card-title">الزيارات خلال آخر 12 شهر</h4>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="visitsChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- رسم دائري لحالة الزيارات -->
                <div class="col-xl-4 col-lg-12">
                    <div class="card dashboard-card">
                        <div class="card-header">
                            <h4 class="card-title">حالة الزيارات</h4>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="statusChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <!-- رسم بياني لأنواع السيارات -->
                <div class="col-xl-6 col-lg-12">
                    <div class="card dashboard-card">
                        <div class="card-header">
                            <h4 class="card-title">توزيع أنواع السيارات</h4>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="carTypesChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- رسم بياني للخدمات الأكثر طلباً -->
                <div class="col-xl-6 col-lg-12">
                    <div class="card dashboard-card">
                        <div class="card-header">
                            <h4 class="card-title">الخدمات الأكثر طلباً</h4>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="servicesChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- جداول التقارير -->
        <div class="report-section">
            <h3 class="section-title">
                <i class="fas fa-table"></i> تقارير مفصلة
            </h3>
            <div class="row">
                <!-- أحدث الزيارات -->
                <div class="col-xl-8 col-lg-12">
                    <div class="card dashboard-card">
                        <div class="card-header">
                            <h4 class="card-title">أحدث الزيارات</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>السيارة</th>
                                            <th>نوع السيارة</th>
                                            <th>التاريخ</th>
                                            <th>الحالة</th>
                                            <th>المبلغ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(App\Models\CarVisit::with(['car', 'car.carType'])->latest()->take(10)->get() as $visit)
                                        <tr>
                                            <td>{{ $visit->car->car_name ?? 'غير محدد' }}</td>
                                            <td>{{ $visit->car->carType->name ?? 'غير محدد' }}</td>
                                            <td>{{ $visit->created_at->format('Y-m-d') }}</td>
                                            <td>
                                                @if($visit->status == 1)
                                                    <span class="badge badge-success">مكتملة</span>
                                                @else
                                                    <span class="badge badge-warning">قيد الإصلاح</span>
                                                @endif
                                            </td>
                                            <td>{{ number_format($visit->total_after_tax ?? 0, 2) }} ر.س</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- إحصائيات مالية -->
                <div class="col-xl-4 col-lg-12">
                    <div class="card dashboard-card">
                        <div class="card-header">
                            <h4 class="card-title">الإحصائيات المالية</h4>
                        </div>
                        <div class="card-body">
                            {{-- @php
                                // $totalRevenue = App\Models\CarVisit::sum('total_after_tax') ?? 0;
                                // $monthlyRevenue = App\Models\CarVisit::whereMonth('created_at', now()->month)->sum('total_after_tax') ?? 0;
                                $avgVisitValue = App\Models\CarVisit::count() > 0 ? $totalRevenue / App\Models\CarVisit::count() : 0;
                            @endphp --}}
                            <div class="list-group list-group-flush">
                                {{-- <div class="list-group-item d-flex justify-content-between">
                                    <span>إجمالي الإيرادات</span>
                                    <strong>{{ number_format($totalRevenue, 2) }} ر.س</strong>
                                </div> --}}
                                {{-- <div class="list-group-item d-flex justify-content-between">
                                    <span>إيرادات هذا الشهر</span>
                                    <strong>{{ number_format($monthlyRevenue, 2) }} ر.س</strong>
                                </div> --}}
                                {{-- <div class="list-group-item d-flex justify-content-between">
                                    <span>متوسط قيمة الزيارة</span>
                                    <strong>{{ number_format($avgVisitValue, 2) }} ر.س</strong>
                                </div> --}}
                                <div class="list-group-item d-flex justify-content-between">
                                    <span>عدد البنوك</span>
                                    <strong>{{ App\Models\Bank::count() }}</strong>
                                </div>
                                <div class="list-group-item d-flex justify-content-between">
                                    <span>الحسابات البنكية</span>
                                    <strong>{{ App\Models\Account::count() }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- إحصائيات أداء -->
        <div class="report-section">
            <h3 class="section-title">
                <i class="fas fa-chart-line"></i> إحصائيات الأداء
            </h3>
            <div class="row">
                <div class="col-xl-3 col-lg-6">
                    <div class="card dashboard-card text-center">
                        <div class="card-body">
                            <div class="counter-status">
                                <div class="counter-icon bg-primary">
                                    <i class="fas fa-calendar-day text-white"></i>
                                </div>
                                <h5 class="mb-0">{{ App\Models\CarVisit::whereDate('created_at', today())->count() }}</h5>
                                <p class="counter-stat">زيارات اليوم</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6">
                    <div class="card dashboard-card text-center">
                        <div class="card-body">
                            <div class="counter-status">
                                <div class="counter-icon bg-success">
                                    <i class="fas fa-calendar-week text-white"></i>
                                </div>
                                <h5 class="mb-0">{{ App\Models\CarVisit::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count() }}</h5>
                                <p class="counter-stat">زيارات هذا الأسبوع</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6">
                    <div class="card dashboard-card text-center">
                        <div class="card-body">
                            <div class="counter-status">
                                <div class="counter-icon bg-warning">
                                    <i class="fas fa-calendar-alt text-white"></i>
                                </div>
                                <h5 class="mb-0">{{ App\Models\CarVisit::whereMonth('created_at', now()->month)->count() }}</h5>
                                <p class="counter-stat">زيارات هذا الشهر</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6">
                    <div class="card dashboard-card text-center">
                        <div class="card-body">
                            <div class="counter-status">
                                <div class="counter-icon bg-info">
                                    <i class="fas fa-percentage text-white"></i>
                                </div>
                                <h5 class="mb-0">{{ App\Models\CarVisit::count() > 0 ? round((App\Models\CarVisit::where('status', 1)->count() / App\Models\CarVisit::count()) * 100, 1) : 0 }}%</h5>
                                <p class="counter-stat">معدل الإنجاز</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('js')
    <!--Internal  Chart.bundle js -->
    <script src="{{ URL::asset('dashboard/assets/plugins/chart.js/Chart.bundle.min.js') }}"></script>
    <!-- Moment js -->
    <script src="{{ URL::asset('dashboard/assets/plugins/raphael/raphael.min.js') }}"></script>
    <!--Internal  Flot js-->
    <script src="{{ URL::asset('dashboard/assets/plugins/jquery.flot/jquery.flot.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/jquery.flot/jquery.flot.pie.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/jquery.flot/jquery.flot.resize.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/jquery.flot/jquery.flot.categories.js') }}"></script>
    <!-- Internal Data tables -->
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>

    <script>
        // رسم بياني للزيارات الشهرية
        const visitsCtx = document.getElementById('visitsChart').getContext('2d');
        const visitsChart = new Chart(visitsCtx, {
            type: 'line',
            data: {
                labels: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'],
                datasets: [{
                    label: 'عدد الزيارات',
                    data: [
                        @for($i = 1; $i <= 12; $i++)
                            {{ App\Models\CarVisit::whereMonth('created_at', $i)->whereYear('created_at', now()->year)->count() }}{{ $i < 12 ? ',' : '' }}
                        @endfor
                    ],
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // رسم دائري لحالة الزيارات
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['مكتملة', 'قيد الإصلاح'],
                datasets: [{
                    data: [
                        {{ App\Models\CarVisit::where('status', 1)->count() }},
                        {{ App\Models\CarVisit::where('status', 0)->count() }}
                    ],
                    backgroundColor: [
                        '#28a745',
                        '#ffc107'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // رسم بياني لأنواع السيارات
        const carTypesCtx = document.getElementById('carTypesChart').getContext('2d');
        @php
            $carTypes = App\Models\CarType::withCount('cars')->get();
        @endphp
        const carTypesChart = new Chart(carTypesCtx, {
            type: 'bar',
            data: {
                labels: [
                    @foreach($carTypes as $type)
                        '{{ $type->name }}'{{ !$loop->last ? ',' : '' }}
                    @endforeach
                ],
                datasets: [{
                    label: 'عدد السيارات',
                    data: [
                        @foreach($carTypes as $type)
                            {{ $type->cars_count }}{{ !$loop->last ? ',' : '' }}
                        @endforeach
                    ],
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // رسم بياني للخدمات الأكثر طلباً
        const servicesCtx = document.getElementById('servicesChart').getContext('2d');
        @php
            $topServices = App\Models\Service::withCount(['visits' => function($query) {
                $query->whereHas('services');
            }])->orderBy('visits_count', 'desc')->take(6)->get();
        @endphp
        const servicesChart = new Chart(servicesCtx, {
            type: 'horizontalBar',
            data: {
                labels: [
                    @foreach($topServices as $service)
                        '{{ $service->service_name }}'{{ !$loop->last ? ',' : '' }}
                    @endforeach
                ],
                datasets: [{
                    label: 'عدد المرات',
                    data: [
                        @foreach($topServices as $service)
                            {{ $service->car_visits_count }}{{ !$loop->last ? ',' : '' }}
                        @endforeach
                    ],
                    backgroundColor: [
                        '#FF6384',
                        '#36A2EB',
                        '#FFCE56',
                        '#4BC0C0',
                        '#9966FF',
                        '#FF9F40'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection
