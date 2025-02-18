@extends('dashboard.layouts.master')

@section('title', 'إدارة الوسائط')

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
            <h2>إدارة الصور والفيديوهات</h2>

            <!-- Button to open the modal -->
            <button type="button" class="btn btn-outline-primary mb-3" data-toggle="modal" data-target="#addMediaModal">
                إضافة وسائط
            </button>
            @include('dashboard.media.create')

            <div class="card mg-b-20">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">إدارة الصور والفيديوهات</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <h3>الوسائط:</h3>
                    <div class="row">
                        @foreach ($media as $item)
                            <div class="col-md-3 col-sm-6 mb-3">
                                <!-- أربعة أعمدة في الشاشات المتوسطة وعمودين في الشاشات الصغيرة -->
                                <div class="card">
                                    @if (Str::endsWith($item->file_path, ['jpg', 'jpeg', 'png']))
                                        <img src="{{ asset('storage/' . str_replace('public/', '', $item->file_path)) }}"
                                            class="card-img-top" alt="Media Image">
                                    @elseif (Str::endsWith($item->file_path, ['mp4', 'mov', 'avi']))
                                        <video class="card-img-top" controls>
                                            <source
                                                src="{{ asset('storage/' . str_replace('public/', '', $item->file_path)) }}"
                                                type="video/mp4">
                                            متصفحك لا يدعم تشغيل الفيديو.
                                        </video>
                                    @endif
                                    <div class="card-body text-center">
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#deleteMediaModal-{{ $item->id }}">
                                            حذف
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @include('dashboard.media.delete')
                        @endforeach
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
