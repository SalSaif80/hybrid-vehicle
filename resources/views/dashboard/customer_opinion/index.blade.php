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
    <div class="mt-5">

        <div class="container-fluid">
            <div class="card ">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title ">آراء العملاء</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الاسم</th>
                                    <th>المنصب</th>
                                    <th>التجربة</th>
                                    <th>التقييم</th>
                                    <th>تاريخ التقييم</th>
                                    <th>الإجراء</th> <!-- New column for actions -->
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($opinions as $opinion)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $opinion->username }}</td>
                                        <td>{{ $opinion->job }}</td>
                                        <td>{{ Str::limit($opinion->experience, 30, '...') }}</td>
                                        <td>
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $opinion->rating)
                                                    ⭐
                                                @else
                                                    ✩
                                                @endif
                                            @endfor
                                        </td>
                                        <td>{{ $opinion->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <form action="{{ route('customer_opinions.toggle', $opinion->id) }}"
                                                method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH') <!-- Use PATCH for updating -->
                                                <button type="submit"
                                                    class="btn btn-sm {{ $opinion->is_enabled ? 'btn-success' : 'btn-danger' }}">
                                                    {{ $opinion->is_enabled ? ' ظاهرة' : 'غير ظاهرة' }}
                                                </button>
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
@endsection
