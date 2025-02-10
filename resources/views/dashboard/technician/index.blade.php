@extends('dashboard.layouts.master')

@section('title', 'الموظفين ')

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
            <h2>الموظفين </h2>
            <button type="button" class="btn btn-primary my-3" data-bs-toggle="modal" data-bs-target="#addTechnicianModal">
                إضافة موظف جديد
            </button>

            @include('dashboard.technician.create')
            <div class=" card mg-b-20">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">الموظفين </h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" class="table key-buttons text-md-nowrap">
                            <thead>
                                <tr>
                                    <th class="border-bottom-0">الاسم</th>
                                    <th class="border-bottom-0">المنصب</th>
                                    <th class="border-bottom-0">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($technicians as $technician)
                                    <tr>
                                        <td>{{ $technician->name }}</td>
                                        <td>{{ $technician->role }}</td>
                                        <td>

                                            <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#editTechnicianModal-{{ $technician->id }}">
                                                تعديل بيانات الموظف
                                            </button>
                                            @include('dashboard.technician.edit')
                                            <form action="{{ route('technicians.destroy', $technician->id) }}"
                                                method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger"
                                                    onclick="return confirm('هل أنت متأكد من حذف هذا الموظف؟');">حذف الموظف</button>
                                            </form>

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
