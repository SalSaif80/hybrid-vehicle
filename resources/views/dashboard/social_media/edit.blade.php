@extends('dashboard.layouts.master')
@section('title', 'برامج التواصل الاجتماعي')

@section('css')
    <!-- Internal Data table css -->
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/datatable/css/responsive.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('dashboard/assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <style>
        /* Custom styles for select */
        .form-select {
            padding: 0.5rem 1rem;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            width: 100% !important;
        }

        .form-select:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .form-select option {
            background-color: white;
            color: #212529;
        }
    </style>
@endsection

@section('content')
    <h2 class="m-0 my-4">تعديل برامج التواصل الاجتماعي</h2>

    <form action="{{ route('social_media.update', $socialMedia->id) }}" method="POST"
        class="border p-4 rounded shadow-sm bg-white" style="margin-bottom: 20px;">
        @csrf
        @method('PUT')

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="name" class="form-label">اسم المنصة</label>
                <input type="text" id="name" name="name" class="form-control"
                    value="{{ old('name', $socialMedia->name) }}" placeholder="اسم المنصة" required>
            </div>

            <div class="col-md-6">
                <label for="link" class="form-label">الرابط</label>
                <input type="url" id="link" name="link" class="form-control"
                    value="{{ old('link', $socialMedia->link) }}" placeholder="الرابط" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="icon_class" class="form-label">اختر منصة التواصل الاجتماعي</label>
            <select id="icon_class" name="icon_class" class="form-select" required>
                <option value="" disabled>اختر...</option>
                <option value="fab fa-facebook" data-name="فيسبوك"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-facebook' ? 'selected' : '' }}>فيسبوك</option>
                <option value="fab fa-twitter" data-name="تويتر"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-twitter' ? 'selected' : '' }}>تويتر</option>
                <option value="fab fa-instagram" data-name="إنستغرام"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-instagram' ? 'selected' : '' }}>إنستغرام
                </option>
                <option value="fab fa-linkedin" data-name="لينكد إن"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-linkedin' ? 'selected' : '' }}>لينكد إن
                </option>
                <option value="fab fa-snapchat" data-name="سناب شات"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-snapchat' ? 'selected' : '' }}>سناب شات
                </option>
                <option value="fa-brands fa-tiktok" data-name="تيك توك"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fa-brands fa-tiktok' ? 'selected' : '' }}>تيك توك</option>
                <option value="fab fa-youtube" data-name="يوتيوب"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-youtube' ? 'selected' : '' }}>يوتيوب</option>
                <option value="fab fa-pinterest" data-name="بينتيريست"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-pinterest' ? 'selected' : '' }}>بينتيريست
                </option>
                <option value="fab fa-telegram" data-name="تيليجرام"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-telegram' ? 'selected' : '' }}>تيليجرام
                </option>
                <option value="fab fa-whatsapp" data-name="واتساب"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-whatsapp' ? 'selected' : '' }}>واتساب
                </option>
                <option value="fab fa-discord" data-name="ديسكورد"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-discord' ? 'selected' : '' }}>ديسكورد
                </option>
                <option value="fab fa-reddit" data-name="ريديت"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-reddit' ? 'selected' : '' }}>ريديت</option>
                <option value="fab fa-skype" data-name="سكايب"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-skype' ? 'selected' : '' }}>سكايب</option>
                <option value="fab fa-github" data-name="جيت هاب"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-github' ? 'selected' : '' }}>جيت هاب</option>
                <option value="fab fa-dribbble" data-name="دريبل"
                    {{ old('icon_class', $socialMedia->icon_class) == 'fab fa-dribbble' ? 'selected' : '' }}>دريبل</option>
            </select>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="color" class="form-label">اللون</label>
                <input type="color" id="color" name="color" class="form-control"
                    value="{{ old('color', $socialMedia->color) }}" required>
            </div>
            <div class="col-md-6">
                <label for="text_size" class="form-label">حجم النص</label>
                <select id="text_size" name="text_size" class="form-select" required>
                    <option value="12px" {{ old('text_size', $socialMedia->text_size) == '12px' ? 'selected' : '' }}>12px
                    </option>
                    <option value="14px" {{ old('text_size', $socialMedia->text_size) == '14px' ? 'selected' : '' }}>14px
                    </option>
                    <option value="16px" {{ old('text_size', $socialMedia->text_size) == '16px' ? 'selected' : '' }}>16px
                    </option>
                    <option value="18px" {{ old('text_size', $socialMedia->text_size) == '18px' ? 'selected' : '' }}>18px
                    </option>
                    <option value="20px" {{ old('text_size', $socialMedia->text_size) == '20px' ? 'selected' : '' }}>20px
                    </option>
                    <option value="1em" {{ old('text_size', $socialMedia->text_size) == '1em' ? 'selected' : '' }}>1em
                    </option>
                    <option value="1.5em" {{ old('text_size', $socialMedia->text_size) == '1.5em' ? 'selected' : '' }}>
                        1.5em</option>
                    <option value="2em" {{ old('text_size', $socialMedia->text_size) == '2em' ? 'selected' : '' }}>2em
                    </option>
                    <option value="100%" {{ old('text_size', $socialMedia->text_size) == '100%' ? 'selected' : '' }}>100%
                    </option>
                    <option value="150%" {{ old('text_size', $socialMedia->text_size) == '150%' ? 'selected' : '' }}>150%
                    </option>
                    <option value="200%" {{ old('text_size', $socialMedia->text_size) == '200%' ? 'selected' : '' }}>200%
                    </option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-success">تحديث منصة التواصل الاجتماعي</button>
    </form>
@endsection
