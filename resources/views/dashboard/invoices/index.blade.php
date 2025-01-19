@extends('dashboard.layouts.master')
@section('title', 'الفواتير ')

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

    <div class="container my-5">

        <div class="col-xl-12">
            <div class="card mg-b-20">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">قائمة الفواتير</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">


                        <table id="example" class="table ">
                            <thead>
                                <tr>
                                    <th>رقم الفاتورة</th>
                                    <th>تاريخ الفاتورة</th>
                                    <th>السيارة</th>
                                    <th>صاحب السيارة</th>
                                    <th>الإجمالي قبل الخصم</th>
                                    <th>قيمة الخصم</th>
                                    <th>الإجمالي بعد الخصم</th>
                                    <th> القيمة المضافة</th>
                                    <th>الإجمالي بعد القيمة المضافة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($invoices as $invoice)
                                    <tr>
                                        <td>{{ $invoice->invoice_number }}</td>
                                        <td>{{ $invoice->invoice_date }}</td>
                                        <td>{{ $invoice->car->car_name }}</td>
                                        <td>{{ $invoice->car->owner_name }}</td>
                                        <td>{{ number_format($invoice->total_before_discount, 2) }}</td>
                                        <td>{{ number_format($invoice->discount, 2) }}</td>
                                        <td>{{ number_format($invoice->total_after_discount, 2) }}</td>
                                        <td>{{ number_format($invoice->tax, 2) }}</td>
                                        <td>{{ number_format($invoice->total_after_tax, 2) }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-primary btn-sm dropdown-toggle" type="button"
                                                    id="dropdownMenuButton{{ $invoice->id }}" data-toggle="dropdown"
                                                    aria-haspopup="true" aria-expanded="false">
                                                    الإجراءات
                                                </button>
                                                <div class="dropdown-menu"
                                                    aria-labelledby="dropdownMenuButton{{ $invoice->id }}">
                                                    <a class="dropdown-item"
                                                        href="{{ route('invoices.show', $invoice->id) }}"> <svg
                                                            xmlns="http://www.w3.org/2000/svg" width="1.2rem"
                                                            height="1.2rem" viewBox="0 0 16 16">
                                                            <path fill="#3cc86d" fill-rule="evenodd"
                                                                d="m14.5 8l.415-.208V7.79l-.003-.003l-.006-.012l-.021-.04l-.08-.144a8 8 0 0 0-.311-.494a9.4 9.4 0 0 0-1.255-1.485C12.113 4.532 10.38 3.43 8 3.43c-2.378 0-4.112 1.101-5.238 2.182a9.4 9.4 0 0 0-1.255 1.485a8 8 0 0 0-.412.678l-.006.012l-.002.003v.001s-.001.001.414.209l-.415-.209a.47.47 0 0 0 0 .417L1.5 8l-.415.208v.002l.003.003l.006.012a3 3 0 0 0 .1.184a9.4 9.4 0 0 0 1.566 1.98c1.127 1.08 2.86 2.18 5.24 2.18c2.379 0 4.113-1.1 5.24-2.181a9.5 9.5 0 0 0 1.254-1.485a8 8 0 0 0 .391-.638l.021-.04l.006-.012l.002-.003v-.001s.001-.001-.414-.209m0 0l.415.209a.47.47 0 0 0 0-.417zM7.94 6.464a1.536 1.536 0 1 0 0 3.072a1.536 1.536 0 0 0 0-3.072M5.478 8a2.464 2.464 0 1 1 4.928 0a2.464 2.464 0 0 1-4.928 0"
                                                                clip-rule="evenodd" />
                                                        </svg> <b>عرض</b> </a>

                                                    <a href="{{ route('invoices.print', $invoice->id) }}"
                                                        class="dropdown-item">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="1.2rem"
                                                            height="1.2rem" viewBox="0 0 128 128">
                                                            <path fill="#40c0e7"
                                                                d="M63.59 81.38h45.03c21.47 0 21.21-14.37 14.06-29.35c-9.75-19.45-12.23-19.45-27.25-19.45H32.62c-15.02 0-17.5 0-27.25 19.45c-7.14 14.98-7.41 29.35 14.06 29.35h45.03" />
                                                            <path fill="#196ca2"
                                                                d="M28.56 38.02V25.73c0-2.43 1.8-4.4 4.02-4.4h62.9c2.22 0 4.01 1.97 4.01 4.4v12.28H28.56zm86.52 74.81H12.74C6.26 112.83 1 107.58 1 101.09V66.58c0-6.49 5.26-11.74 11.74-11.74h102.33c6.49 0 11.74 5.26 11.74 11.74v34.51c.01 6.49-5.25 11.74-11.73 11.74" />
                                                            <path fill="#2f2f2f"
                                                                d="M98.91 119.83H29.09V96.11c0-3.24 1.39-5.86 3.1-5.86H95.8c1.71 0 3.1 2.63 3.1 5.86v23.72z" />
                                                            <path fill="#006ca0"
                                                                d="M99.42 37.92c0-3.78-9.39-6.85-20.98-6.85H49.58c-11.59 0-20.98 3.07-20.98 6.85v.33c0 3.79 9.4 3.25 20.98 3.25h28.86c11.59 0 20.98.54 20.98-3.25z" />
                                                            <path fill="#fff" stroke="#78a3ad" stroke-miterlimit="10"
                                                                stroke-width="5"
                                                                d="M92.5 35H36.25V11c0-1.24 1.03-2.24 2.31-2.24H90.2c1.27 0 2.31 1 2.31 2.24v24z" />
                                                            <path fill="#2f2f2f"
                                                                d="M97.45 73.37H30.8c-1 0-1.8-.89-1.8-1.99v-7.02c0-1.1.81-1.99 1.8-1.99h66.64c1 0 1.8.89 1.8 1.99v7.02c.01 1.1-.8 1.99-1.79 1.99" />
                                                            <path fill="#78a3ad"
                                                                d="M99.24 123.53v-20.6H87.68l.05 12.85c.42 1.63-1.13 3.16-3.19 3.16H43.73c-2.07 0-3.61-1.53-3.19-3.16l.05-12.85H29.03v20.6c-.8 2.1 1.15 4.22 3.87 4.22h62.46c2.73 0 4.68-2.12 3.88-4.22" />
                                                            <circle cx="111.5" cy="63.38" r="2.69" fill="#f79329" />
                                                            <circle cx="111.5" cy="71" r="2.69" fill="#bdcf46" />
                                                            <circle cx="64.17" cy="73.35" r="5.73" fill="#2f2f2f" />
                                                        </svg>
                                                        <b>طباعة</b>
                                                    </a>


                                                    <form action="{{ route('invoices.destroy', $invoice->id) }}"
                                                        method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger"
                                                            onclick="return confirm('هل أنت متأكد من حذف هذه الفاتورة؟')">

                                                            <svg xmlns="http://www.w3.org/2000/svg" width="1.2rem"
                                                                height="1.2rem" viewBox="0 0 24 24">
                                                                <path fill="#eb0000"
                                                                    d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2H8c-1.1 0-2 .9-2 2zM18 4h-2.5l-.71-.71c-.18-.18-.44-.29-.7-.29H9.91c-.26 0-.52.11-.7.29L8.5 4H6c-.55 0-1 .45-1 1s.45 1 1 1h12c.55 0 1-.45 1-1s-.45-1-1-1" />
                                                            </svg>

                                                            <b>حذف</b>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>

                                    </tr>


                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">لا يوجد فواتير</td>
                                    </tr>
                                @endforelse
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
