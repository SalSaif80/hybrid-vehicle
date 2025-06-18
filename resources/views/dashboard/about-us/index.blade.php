@extends('dashboard.layouts.master')

@section('title', 'معلومات عن اعرف عنا')

@section('content')
    <div class="container-fluid mt-5">
        <h2>معلومات عن اعرف عنا</h2>
        <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createAboutUsModal">
            إضافة معلومات جديدة
        </button>

        @include('dashboard.about-us.create')



        <div class="card">
            <div class="card-header">
                <h4 class="card-title">المعلومات المسجلة</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>العنوان</th>
                                <th>الوصف</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($aboutUs as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->description }}</td>
                                    <td>
                                        <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#editAboutUsModal{{ $item->id }}">
                                            تعديل
                                        </button>
                                        @include('dashboard.about-us.edit')

                                        <form action="{{ route('about-us.destroy', $item->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"
                                                onclick="return confirm('هل أنت متأكد من حذف هذه المعلومات؟')">
                                                حذف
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
@endsection
