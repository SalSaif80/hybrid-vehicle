@extends('dashboard.layouts.master')

@section('title', 'قائمة الخدمات المفردة')

@section('css')
    <!-- Internal Data table css -->
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/responsive.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="mt-3">

        <div class="col-xl-12">
            <h2>قائمة الخدمات المفردة</h2>

            <!-- Button to open the modal -->
            <button class="btn btn-outline-primary mb-3" data-target="#addServiceModal" data-toggle="modal" type="button">
                إضافة خدمة جديدة
            </button>
            @include('dashboard.service.create')

            <div class="card mg-b-20">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">قائمة الخدمات المفردة</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table key-buttons text-md-nowrap" id="example1">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم الخدمة</th>
                                    <th>السعر</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($services as $service)
                                    <tr>
                                        <td>{{ $service->id }}</td>
                                        <td>
                                            {{-- <a href="{{ route('services.show', $service->id) }}"> --}}
                                            {{ $service->service_name }}
                                            {{-- </a> --}}
                                        </td>
                                        <td>
                                            @if (!empty($service->price))
                                                {{ $service->price }}
                                                &nbsp;
                                                <img alt=""
                                                    src="{{ asset('dashboard/assets/img/Currancy/Saudi_Riyal_Symbol-1.png') }}"
                                                    width="15px">
                                            @else
                                                لا يوجد سعر
                                            @endif
                                        </td>
                                        <td>
                                            {{-- <a href="{{ route('services.edit', $service->id) }}"
                                                class="btn btn-warning">تعديل</a> --}}
                                            <button class="btn btn-warning"
                                                data-target="#editServiceModal-{{ $service->id }}" data-toggle="modal"
                                                type="button">
                                                تعديل
                                            </button>
                                            @include('dashboard.service.edit')

                                            @if ($service->groups->isNotEmpty() || $service->visits->isNotEmpty())
                                                @include('dashboard.service.canNotDelete')
                                                <button class="btn btn-info"
                                                    data-bs-target="#infoModal-{{ $service->id }}" data-bs-toggle="modal"
                                                    type="button">
                                                    <svg height="24" viewBox="0 0 24 24" width="24"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M11 17h2v-6h-2zm1-8q.425 0 .713-.288T13 8t-.288-.712T12 7t-.712.288T11 8t.288.713T12 9m0 13q-2.075 0-3.9-.788t-3.175-2.137T2.788 15.9T2 12t.788-3.9t2.137-3.175T8.1 2.788T12 2t3.9.788t3.175 2.137T21.213 8.1T22 12t-.788 3.9t-2.137 3.175t-3.175 2.138T12 22"
                                                            fill="#e1fc00" />
                                                    </svg>
                                                </button>
                                            @else
                                                <button class="btn btn-danger"
                                                    data-target="#deleteServiceModal-{{ $service->id }}"
                                                    data-toggle="modal" type="button">
                                                    حذف
                                                </button>
                                                @include('dashboard.service.delete')
                                            @endif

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
@endsection
