@extends('dashboard.layouts.master')

@section('title', 'آراء العملاء')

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
    <div class="container mt-5">
        <h1>
            ضبط أوقات اعمل لدى المؤسسة
        </h1>

        <form action="{{ route('store.working-hour') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="available_days">الأيام </label>
                <input type="text" name="available_days" id="available_days" class="form-control"
                    placeholder="أيام العمل أو الإجازة: من السبت حتى الخميس" required>

            </div>

            <div class="form-group" id="time_section">
                <label for="available_time">الوقت </label>
                <input type="text" name="available_time" id="available_time" class="form-control"
                    placeholder="وقت العمل أو الإجازة مثلا من 8 صباحا حتى 9 ليلا" value="" required>
            </div>

            <button type="submit" class="btn btn-primary">إضافة</button>
        </form>

        <hr>


        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>الأيام </th>
                    <th>الوقت </th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($workingHours as $key => $hour)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $hour->available_days }}</td>
                        <td>{{ $hour->available_time ?? 'مغلق' }}</td>
                        <td>
                            <a href="{{ route('edit.working-hour', $hour->id) }}" class="btn btn-sm btn-warning">تعديل</a>
                            <form action="{{ route('destroy.working-hour', $hour->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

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
