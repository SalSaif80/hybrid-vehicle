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
    <div class="mt-5">
        <div class="col-xl-12">
            <h2>إدارة الصور والفيديوهات</h2>

            <button type="button" class="btn btn-primary my-3" data-bs-toggle="modal" data-bs-target="#addMediaModal">
                إضافة وسائط جديدة
            </button>



            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @include('dashboard.media.create')

                                    <!-- معلومات الرفع -->
            <div class="alert alert-info">
                <strong>معلومات الرفع الحالية:</strong>
                الحد الأقصى للملف الواحد: {{ ini_get('upload_max_filesize') ?: '2M' }} |
                الحد الأقصى لجميع الملفات: {{ ini_get('post_max_size') }} |
                الحد الأقصى لوقت الرفع: {{ ini_get('max_execution_time') }} ثانية
            </div>

            @if((ini_get('upload_max_filesize') ?: '2M') == '2M' || ini_get('post_max_size') == '8M')
            <div class="alert alert-warning">
                <strong>تنبيه:</strong> الحدود الحالية قد تكون صغيرة للفيديوهات.
                لزيادة الحدود، قم بتعديل ملف <code>C:\php-8.3\php.ini</code> وغيّر:
                <br>
                <code>upload_max_filesize = 50M</code><br>
                <code>post_max_size = 100M</code><br>
                <code>max_execution_time = 300</code><br>
                ثم أعد تشغيل الخادم.
            </div>
            @endif

            <div class="card mg-b-20">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">إدارة الصور والفيديوهات</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <h3 class="text-center mb-4">الوسائط:</h3>
                    <div class="row">
                        @forelse ($media as $item)
                            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                <div class="card h-100">
                                    <div class="position-relative">
                                        @if ($item->type == 'image')
                                            <img src="{{ asset($item->file_path) }}" class="card-img-top" alt="{{ $item->title }}"
                                                style="object-fit: cover; height: 200px; width: 100%;">
                                        @elseif ($item->type == 'video')
                                            <video class="card-img-top" controls style="object-fit: cover; height: 200px; width: 100%;">
                                                <source src="{{ asset($item->file_path) }}" type="video/mp4">
                                                متصفحك لا يدعم تشغيل الفيديو.
                                            </video>
                                        @endif
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-{{ $item->type == 'image' ? 'primary' : 'success' }}">
                                                {{ $item->type == 'image' ? 'صورة' : 'فيديو' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="card-body text-center">
                                        @if($item->title)
                                            <h6 class="card-title">{{ $item->title }}</h6>
                                        @endif
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteMediaModal-{{ $item->id }}">
                                            حذف الملف
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @include('dashboard.media.delete')
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <h5 class="text-muted">لا توجد ملفات وسائط</h5>
                                    <p class="text-muted">قم بإضافة صور أو فيديوهات لبدء معرض الوسائط</p>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMediaModal">
                                        إضافة أول ملف
                                    </button>
                                </div>
                            </div>
                        @endforelse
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
