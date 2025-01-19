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
    <!-- Form to Add New Social Media -->
    <h2 class="m-0 my-4">برامج التواصل الاجتماعي</h2>
    <!-- Form to Add New Social Media -->
    <form action="{{ route('social_media.store') }}" method="POST" class="border p-4 rounded shadow-sm bg-white"
        style="margin-bottom: 20px;">
        @csrf
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="name" class="form-label">اسم المنصة (مثل: سناب شات)</label>
                <input type="text" name="name" class="form-control" id="name"
                    placeholder="اسم المنصة (مثل: سناب شات)" required>
            </div>
            <div class="col-md-6">
                <label for="icon_class" class="form-label">اختر منصة التواصل الاجتماعي</label>
                <select id="icon_class" name="icon_class" class="form-select" required>
                    <option value="" disabled selected>اختر...</option>
                    <option value="fab fa-facebook" data-name="فيسبوك">فيسبوك</option>
                    <option value="fab fa-twitter" data-name="تويتر">تويتر</option>
                    <option value="fab fa-instagram" data-name="إنستغرام">إنستغرام</option>
                    <option value="fab fa-linkedin" data-name="لينكد إن">لينكد إن</option>
                    <option value="fab fa-snapchat" data-name="سناب شات">سناب شات</option>
                    
                    <option value="fa-brands fa-tiktok" data-name="تيك توك">تيك توك</option>
                    <svg xmlns="http://www.w3.org/2000/svg" width="1.2rem" height="1.2rem" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M18.857 3H5.143A2.145 2.145 0 0 0 3 5.143v13.714C3 20.04 3.961 21 5.143 21h13.714A2.145 2.145 0 0 0 21 18.857V5.143A2.145 2.145 0 0 0 18.857 3m-1.712 7.853a3.17 3.17 0 0 1-1.822-.371a3.2 3.2 0 0 1-1.16-1.066v4.944a3.654 3.654 0 1 1-3.654-3.654c.076 0 .15.007.225.011v1.801c-.075-.009-.148-.023-.225-.023a1.865 1.865 0 1 0 0 3.73c1.03 0 1.94-.811 1.94-1.841l.018-8.398h1.723a3.21 3.21 0 0 0 2.957 2.865v2.002" />
                    </svg>
                    <option value="fab fa-youtube" data-name="يوتيوب">يوتيوب</option>
                    <option value="fab fa-pinterest" data-name="بينتيريست">بينتيريست</option>
                    <option value="fab fa-telegram" data-name="تيليجرام">تيليجرام</option>
                    <option value="fab fa-whatsapp" data-name="واتساب">واتساب</option>
                    <option value="fab fa-discord" data-name="ديسكورد">ديسكورد</option>
                    <option value="fab fa-reddit" data-name="ريديت">ريديت</option>
                    <option value="fab fa-skype" data-name="سكايب">سكايب</option>
                    <option value="fab fa-github" data-name="جيت هاب">جيت هاب</option>
                    <option value="fab fa-dribbble" data-name="دريبل">دريبل</option>
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="text_size" class="form-label">حجم الأيقونات</label>
                <select id="text_size" name="text_size" class="form-select" required>
                    <option value="" disabled selected>اختر...</option>
                    <option value="12px">12px</option>
                    <option value="14px">14px</option>
                    <option value="16px">16px</option>
                    <option value="18px">18px</option>
                    <option value="20px">20px</option>
                    <option value="2em">2em</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="link" class="form-label">الرابط (مثل: https://snapchat.com/username)</label>
                <input type="url" name="link" class="form-control" id="link"
                    placeholder="الرابط (مثل: https://snapchat.com/username)" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="color" class="form-label">لون الأيقونة</label>
                <input type="color" name="color" class="form-control" id="color" required>
            </div>
            <div class="col-md-6">
                <button type="submit" class="btn btn-primary w-100 mt-4">إضافة منصة التواصل الاجتماعي</button>
            </div>
        </div>
    </form>


    <!-- Table of Social Media Links -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">الأيقونة</th>
                <th scope="col">اسم الأيقونة</th>
                <th scope="col">رابط الايقونة</th>
                <th scope="col">لون الأيقونة</th>
                <th scope="col">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($socialMediaLinks as $social)
                <tr>
                    <td><i class="{{ $social->icon_class }}" style="color: {{ $social->color }};"></i></td>
                    <td>{{ $social->name }}</td>
                    <td><a href="{{ $social->link }}" target="_blank">{{ $social->link }}</a></td>
                    <td>
                        <span class="color-sample"
                            style="display:inline-block; width: 20px; height: 20px; background-color: {{ $social->color }};"></span>
                        {{ $social->color }}
                    </td>
                    <td>
                        <a href="{{ route('social_media.edit', $social->id) }}" class="btn btn-warning">تعديل</a>
                        <form action="{{ route('social_media.destroy', $social->id) }}" method="POST"
                            style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('هل أنت متأكد من أنك تريد حذف هذه المنصة؟')">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection
