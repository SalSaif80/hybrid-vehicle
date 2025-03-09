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
            <a class="btn btn-outline-primary mb-3" href="{{ route('cars.create') }}">إضافة سيارة جديدة</a>
            <div class="card mg-b-20">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">قائمة السيارات</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table key-buttons text-md-nowrap" id="example1">
                            <thead>
                                <tr>
                                    <th class="border-bottom-0">رقم</th>
                                    <th class="border-bottom-0">اسم السيارة</th>
                                    <th class="border-bottom-0">نوع السيارة</th>
                                    <th class="border-bottom-0">لوحة السيارة</th>
                                    <th class="border-bottom-0">رقم جوال صاحب السيارة</th>
                                    <th class="border-bottom-0">عدد الزيارات</th>
                                    <th class="border-bottom-0">أُضيف في</th>
                                    <th class="border-bottom-0">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cars as $car)
                                    <tr>

                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $car->car_name }}</td>
                                        <td>{{ $car->carType->name }}</td>
                                        <td>{{ $car->license_plate }}</td>
                                        <td>
                                            <a class="text-success" href="https://wa.me/{{ $car->phone_number }}"
                                                target="_blank">
                                                {{ $car->phone_number }}
                                            </a>
                                        </td>

                                        <td>
                                            <button class="btn btn-primary btn-sm"
                                                data-target="#visitsModal{{ $car->id }}" data-toggle="modal">
                                                {{ $car->visits->count() }}
                                            </button>

                                            <!-- Modal -->
                                            @include('dashboard.car.visitsModal')
                                        </td>

                                        <td dir="ltr">{{ $car->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button aria-expanded="false" class="btn btn-secondary dropdown-toggle"
                                                    data-toggle="dropdown" id="actionsDropdown{{ $car->id }}"
                                                    type="button">
                                                    الإجراءات
                                                </button>
                                                <ul aria-labelledby="actionsDropdown{{ $car->id }}"
                                                    class="dropdown-menu">

                                                    <li>
                                                        <a class="dropdown-item text-primary"
                                                            href="{{ route('visits.create', ['car_id' => $car->id]) }}">
                                                            <i class="fas fa-plus"></i> إضافة زيارة
                                                        </a>

                                                    </li>

                                                    <li>
                                                        <a class="dropdown-item text-success"
                                                            href="{{ route('visit.all.print', $car->id) }}" target="blank">
                                                            <i class="fas fa-print"></i> طباعة تقرير السيارة الكامل
                                                        </a>

                                                    </li>

                                                    <li>
                                                        <a class="dropdown-item text-warning"
                                                            href="{{ route('cars.edit', $car->id) }}">
                                                            <i class="fas fa-edit"></i> تعديل
                                                        </a>
                                                    </li>
                                                    <li>
                                                        @if (!$car->visits->isNotEmpty())
                                                            <!-- زر فتح المودال -->
                                                            <button class="dropdown-item text-danger"
                                                                data-bs-target="#confirmDeleteModal{{ $car->id }}"
                                                                data-bs-toggle="modal" type="button">
                                                                <i class="fas fa-trash-alt"></i> حذف
                                                            </button>
                                                        @else
                                                            <!-- زر فتح مودال التنبيه -->
                                                            <button class="dropdown-item bg-info text-dark fw-bold"
                                                                data-bs-target="#alertModal{{ $car->id }}"
                                                                data-bs-toggle="modal" type="button">
                                                                <i class="fas fa-exclamation-triangle"></i> لا يمكن حذفه
                                                            </button>
                                                        @endif

                                                    </li>

                                                </ul>
                                            </div>
                                        </td>

                                    </tr>
                                    @include('dashboard.car.confirmDeleteModal')
                                    @include('dashboard.car.canNotDeleteCarModal')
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

@endsection
