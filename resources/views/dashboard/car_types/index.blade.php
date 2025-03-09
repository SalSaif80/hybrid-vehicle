@extends('dashboard.layouts.master')

@section('title', 'قائمة أنواع السيارات')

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
            <h2>قائمة أنواع السيارات</h2>
            <button class="btn btn-outline-primary mb-3" data-target="#carTypeModal" data-toggle="modal"
                id="addCarTypeButton">إضافة نوع جديد</button>
            <!-- Modal لإضافة نوع جديد -->
            <div aria-hidden="true" aria-labelledby="carTypeModalLabel" class="modal fade" id="carTypeModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="carTypeModalLabel">إضافة نوع سيارة جديد</h5>
                            <button aria-label="Close" class="btn-close" data-dismiss="modal" type="button"></button>
                        </div>
                        <form action="{{ route('car-types.store') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label" for="carTypeName">اسم النوع</label>
                                    <input autofocus class="form-control" id="carTypeName" name="name" required
                                        type="text">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-dismiss="modal" type="button">إغلاق</button>
                                <button class="btn btn-primary" type="submit">حفظ</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mg-b-20">
            <div class="card-header pb-0">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title mg-b-0">قائمة أنواع السيارات</h4>
                    <i class="mdi mdi-dots-horizontal text-gray"></i>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table key-buttons text-md-nowrap" id="example1">
                        <thead>
                            <tr>
                                <th class="border-bottom-0">#</th>
                                <th class="border-bottom-0">اسم النوع</th>
                                <th class="border-bottom-0">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($carTypes as $type)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $type->name }}</td>
                                    <td>
                                        <button class="btn btn-warning btn-sm"
                                            data-target="#editCarTypeModal-{{ $type->id }}"
                                            data-toggle="modal">تعديل</button>
                                        @if ($type->cars()->exists())
                                            <button class="btn btn-secondary btn-sm" disabled>لا يمكن الحذف</button>
                                        @else
                                            <button class="btn btn-danger btn-sm"
                                                data-target="#deleteModal-{{ $type->id }}"
                                                data-toggle="modal">حذف</button>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Modal لتعديل نوع موجود -->
                                <div aria-hidden="true" aria-labelledby="editCarTypeModalLabel" class="modal fade"
                                    id="editCarTypeModal-{{ $type->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editCarTypeModalLabel">تعديل نوع السيارة</h5>
                                                <button aria-label="Close" class="btn-close" data-dismiss="modal"
                                                    type="button"></button>
                                            </div>
                                            <form action="{{ route('car-types.update', $type->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <input id="editCarTypeId" name="id" type="hidden">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="editCarTypeName">اسم النوع</label>
                                                        <input autofocus class="form-control" id="editCarTypeName"
                                                            name="name" required type="text"
                                                            value="{{ $type->name }}">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary" data-dismiss="modal"
                                                        type="button">إغلاق</button>
                                                    <button class="btn btn-warning" type="submit">تعديل</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal لتأكيد الحذف -->
                                <div aria-hidden="true" aria-labelledby="deleteModalLabel" class="modal fade"
                                    id="deleteModal-{{ $type->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="deleteModalLabel">تأكيد الحذف</h5>
                                                <button aria-label="Close" class="btn-close" data-dismiss="modal"
                                                    type="button"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>هل أنت متأكد من أنك تريد حذف هذا النوع؟</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-secondary" data-dismiss="modal"
                                                    type="button">إغلاق</button>
                                                <form action="{{ route('car-types.destroy', $type->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger" type="submit">حذف</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
@endsection
