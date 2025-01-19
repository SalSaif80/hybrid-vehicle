@extends('dashboard.layouts.master')

@section('title', 'قائمة السيارات')

@section('css')
    <!-- Internal Data table css -->
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/responsive.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">

    <style>
        li.hidden {
            display: none;
        }
    </style>
@endsection

@section('content')
    <div class=" mt-5">

        <div class="col-xl-12">
            <h2>قائمة السيارات</h2>
            <a href="{{ route('cars.create') }}" class="btn btn-outline-primary mb-3">إضافة سيارة جديدة</a>
            <div class="card mg-b-20">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">قائمة السيارات</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" class="table key-buttons text-md-nowrap">
                            <thead>
                                <tr>
                                    <th class="border-bottom-0">اسم السيارة</th>
                                    <th class="border-bottom-0">لوحة السيارة</th>
                                    <th class="border-bottom-0">موديل السيارة</th>
                                    <th class="border-bottom-0">صاحب السيارة</th>
                                    <th class="border-bottom-0">رقم الهاتف</th>
                                    <th class="border-bottom-0">الإيميل</th>
                                    <th class="border-bottom-0">الحالة</th>
                                    <th class="border-bottom-0">الإجمالي</th>
                                    <th class="border-bottom-0">قيمة الخصم</th>
                                    <th class="border-bottom-0">الإجمالي بعد الخصم</th>
                                    <th class="border-bottom-0">القيمة المضافة</th>
                                    <th class="border-bottom-0">الإجمالي بعد القيمة المضافة</th>
                                    <th class="border-bottom-0">الخدمات</th>
                                    <th class="border-bottom-0">أُضيف في</th>
                                    <th class="border-bottom-0">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cars as $car)
                                    <tr>
                                        <td><a href={{ route("invoices.print", $car->id) }}>{{ $car->car_name }}</a></td>
                                        <td>{{ $car->license_plate }}</td>
                                        <td>{{ $car->model_year }}</td>
                                        <td>{{ $car->owner_name }}</td>
                                        <td>
                                            <a href="https://wa.me/{{ $car->phone_number }}"
                                                target="_blank">{{ $car->phone_number }}</a>
                                        </td>
                                        <td>{{ $car->email }}</td>
                                        <td>
                                            @switch($car->status)
                                                @case(0)
                                                    <span class="badge bg-warning">قيد الإصلاح</span>
                                                @break

                                                @case(1)
                                                    <span class="badge bg-info">جاهزة للاستلام</span>
                                                @break

                                                @case(2)
                                                    <span class="badge bg-success">تم الاستلام</span>
                                                @break

                                                @default
                                                    <span class="badge bg-secondary">غير معروف</span>
                                            @endswitch
                                        </td>
                                        <td>{{ $car->total_price }}</td>
                                        <td>{{ $car->discount }}</td>
                                        @php
                                            $totalAfterDiscount = $car->total_price - $car->discount;
                                        @endphp
                                        <td>{{ $totalAfterDiscount }}</td>
                                        <td>{{ $car->tax }}</td>
                                        <td>{{ ($car->tax * $totalAfterDiscount) / 100 + $totalAfterDiscount }}</td>

                                        <td>
                                            <ul id="serviceList_{{ $car->id }}">
                                                @foreach ($car->services as $index => $service)
                                                    <li class="{{ $index > 1 ? 'd-none' : '' }}">
                                                        {{ Str::limit($service->service_name, 25) }}
                                                    </li>
                                                @endforeach
                                            </ul>

                                            @if ($car->services->count() > 2)
                                                <button class="badge btn-info-gradient toggleButton"
                                                    data-car-id="{{ $car->id }}">عرض المزيد</button>
                                            @endif

                                        </td>

                                        <td dir="ltr">{{ $car->created_at->format('Y-m-d H:i a') }}</td>
                                        <td>
                                            <a href="{{ route('cars.edit', $car->id) }}" class="btn btn-warning">تعديل</a>
                                            
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <!-- Internal Data tables -->
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/dataTables.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/responsive.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/jquery.dataTables.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('dashboard/assets/plugins/datatable/js/responsive.bootstrap4.min.js') }}"></script>
    <!--Internal  Datatable js -->
    <script src="{{ URL::asset('dashboard/assets/js/table-data.js') }}"></script>
    <script>
        const toggleButtons = document.querySelectorAll('.toggleButton');

        toggleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const carId = this.getAttribute('data-car-id');
                const serviceList = document.getElementById(`serviceList_${carId}`);
                const services = serviceList.getElementsByTagName('li');

                const isExpanded = this.textContent === 'عرض أقل';

                // Toggle visibility of services
                for (let i = 2; i < services.length; i++) {
                    services[i].classList.toggle('d-none', isExpanded);
                }

                // Change button text
                this.textContent = isExpanded ? 'عرض المزيد' : 'عرض أقل';
            });
        });
    </script>


@endsection
