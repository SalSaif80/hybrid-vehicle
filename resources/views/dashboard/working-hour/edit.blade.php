@extends('dashboard.layouts.master')

@section('title', 'تعديل ساعات العمل')

@section('content')
    <div class="container mt-5">
        <h2>تعديل ساعات العمل</h2>
        <form action="{{ route('update.working-hour', $workingHour->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="available_days">الأيام المتاحة</label>
                <input type="text" name="available_days" id="available_days" class="form-control"
                    value="{{ old('available_days', $workingHour->available_days) }}" required>
            </div>

            <div class="form-group">
                <label for="available_time">الوقت المتاح</label>
                <input type="text" name="available_time" id="available_time" class="form-control"
                    value="{{ old('available_time', $workingHour->available_time) }}">
            </div>

            <button type="submit" class="btn btn-success mt-3">تحديث</button>
        </form>
    </div>


@endsection
