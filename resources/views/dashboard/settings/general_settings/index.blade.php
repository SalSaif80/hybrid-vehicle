@extends('dashboard.layouts.master')

@section('title', 'الإعدادات العامة ')

@section('css')
    <style>
        /* General Form Styling */
        .form-container {
            background-color: #f7f9fc;
            border: 1px solid #e1e4e8;
            border-radius: 8px;
            padding: 20px;
            max-width: 800px;
            margin: auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .form-container label {
            font-size: 1.1rem;
            color: #333;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 5px;
        }

        /* Tax Input Styling */
        .form-control {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 10px;
            width: 100%;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #4CAF50;
            outline: none;
        }

        /* Checkbox Container */
        .checkbox-group {
            display: flex;
            align-items: center;
            background: #ffffff;
            border-radius: 6px;
            padding: 10px 15px;
            margin: 10px 0;
            border: 1px solid #ddd;
            transition: background-color 0.3s;
        }

        .checkbox-group:hover {
            background-color: #f2f7fc;
        }

        /* Custom Checkbox */
        .checkbox-group input[type="checkbox"] {
            /* display: none; */
            opacity: 0;
        }

        .checkbox-group label {
            margin-left: 10px;
            font-size: 1rem;
            color: #555;
            cursor: pointer;
            font-weight: 500;
        }

        /* Custom Checkbox Appearance */
        .custom-checkbox {
            width: 20px;
            height: 20px;
            border: 2px solid #4CAF50;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s;
        }

        .checkbox-group input[type="checkbox"]:checked+.custom-checkbox {
            background-color: #4CAF50;
            color: #fff;
        }

        .checkbox-group input[type="checkbox"]:checked+.custom-checkbox::before {
            content: "✔";
            font-size: 0.9rem;
            color: #fff;
        }
    </style>

@endsection

@section('content')
    <div class="py-12 my-5">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 ">
            <h1>
                الإعدادات العامة
            </h1>
            <hr>
            <div class="form-container">
                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Tax Input -->
                    <div class="mb-3">
                        <label for="tax" class="form-label">نسبة القيمة المضافة</label>
                        <input type="number" class="form-control" min="0" max="100" name="tax"
                            style="font-size: 20px;" id="tax" value="{{ $settings->tax }}">
                    </div>


                    <!-- Tax Number Input -->
                    <div class="mb-3">
                        <label for="tax_number" class="form-label">الرقم الضريبي</label>
                        <input type="text" class="form-control" name="tax_number" id="tax_number"
                            value="{{ $settings->tax_number }}" placeholder="مثال: 1234567890">
                    </div>

                    <div class="mb-3">
                        <label for="location_text" class="form-label">الموقع الجغرافي نصا</label>
                        <input type="text" class="form-control" name="location_text" id="location_text"
                            value="{{ $settings->location_text }}"
                            placeholder="طريق الملك عبد الله, الرياض, المملكة العربية السعودية">
                    </div>

                    <div class="mb-3">
                        <label for="location_link" class="form-label">الموقع الجغرافي كرابط</label>
                        <input type="text" class="form-control" name="location_link" id="location_link"
                            value="{{ $settings->location_link }}" placeholder="https://maps.app.goo.gl/rX2xBzGBWf9KnzDt9">
                    </div>

                    <div class="mb-3">
                        <label for="phone_number" class="form-label">رقم الهاتف</label>
                        <input type="text" class="form-control" name="phone_number" id="phone_number"
                            value="{{ $settings->phone_number }}" placeholder="مثال: 966500000000">
                    </div>

                    <!-- Email Input -->
                    <div class="mb-3">
                        <label for="email" class="form-label">البريد الإلكتروني</label>
                        <input type="email" class="form-control" name="email" id="email"
                            value="{{ $settings->email }}" placeholder="example@email.com">
                    </div>

                    <div class="form-group">
                        <label for="whatsapp_link">رابط الواتساب</label>
                        <input type="text" name="whatsapp_link" id="whatsapp_link" class="form-control"
                            value="{{ $settings->whatsapp_link }}">
                    </div>

                    <div class="form-group">
                        <label for="snapchat_link">رابط سناب شات</label>
                        <input type="text" name="snapchat_link" id="snapchat_link" class="form-control"
                            value="{{ $settings->snapchat_link }}">
                    </div>

                    <div class="form-group">
                        <label for="tiktok_link">رابط تيك توك</label>
                        <input type="text" name="tiktok_link" id="tiktok_link" class="form-control"
                            value="{{ $settings->tiktok_link }}">
                    </div>

                    <div class="form-group">
                        <label for="instagram_link">رابط إنستجرام</label>
                        <input type="text" name="instagram_link" id="instagram_link" class="form-control"
                            value="{{ $settings->instagram_link }}">
                    </div>

                    <div class="form-group">
                        <label for="youtube_link">رابط يوتيوب</label>
                        <input type="text" name="youtube_link" id="youtube_link" class="form-control"
                            value="{{ $settings->youtube_link }}">
                    </div>

                    <div class="form-group">
                        <label for="facebook_link">رابط فيسبوك</label>
                        <input type="text" name="facebook_link" id="facebook_link" class="form-control"
                            value="{{ $settings->facebook_link }}">
                    </div>


                    <label for="tax" class="form-label">إظهار الأسعار في:</label>
                    <!-- Checkbox Sections -->
                    <div class="checkbox-group">
                        <input type="checkbox" id="single-service-show" name="show_price_single_service_section"
                            {{ $settings->show_price_single_service_section ? 'checked' : '' }} />
                        <span class="custom-checkbox"></span>
                        <label for="single-service-show">الخدمات المفردة</label>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" id="multi-service-show" name="show_price_multi_service_section"
                            {{ $settings->show_price_multi_service_section ? 'checked' : '' }} />
                        <span class="custom-checkbox"></span>
                        <label for="multi-service-show">الخدمات المتعددة</label>
                    </div>


                    <label for="tax" class="form-label">إظهار أو إخفاء أقسام:</label>
                    <!-- Checkbox Sections -->
                    <div class="checkbox-group">
                        <input type="checkbox" id="multi-service-section" name="show_multi_service_section"
                            {{ $settings->show_multi_service_section ? 'checked' : '' }} />
                        <span class="custom-checkbox"></span>
                        <label for="multi-service-section">إظهار قسم الخدمات المتعددة</label>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="single-service-section" name="show_single_service_section"
                            {{ $settings->show_single_service_section ? 'checked' : '' }} />
                        <span class="custom-checkbox"></span>
                        <label for="single-service-section">إظهار قسم الخدمات المفردة</label>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="media-section" name="show_media_section"
                            {{ $settings->show_media_section ? 'checked' : '' }} />
                        <span class="custom-checkbox"></span>
                        <label for="media-section">إظهار قسم أعمالنا (الصور والفيديوهات)</label>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="statistics-section" name="show_statistics_section"
                            {{ $settings->show_statistics_section ? 'checked' : '' }} />
                        <span class="custom-checkbox"></span>
                        <label for="statistics-section">إظهار قسم الإحصائيات</label>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="about-section" name="show_about_section"
                            {{ $settings->show_about_section ? 'checked' : '' }} />
                        <span class="custom-checkbox"></span>
                        <label for="about-section">إظهار قسم عنا</label>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="client-testimonials-section" name="show_client_testimonials_section"
                            {{ $settings->show_client_testimonials_section ? 'checked' : '' }} />
                        <span class="custom-checkbox"></span>
                        <label for="client-testimonials-section">إظهار قسم ماذا يقول عملاؤنا</label>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="review-form-section" name="show_review_form_section"
                            {{ $settings->show_review_form_section ? 'checked' : '' }} />
                        <span class="custom-checkbox"></span>
                        <label for="review-form-section">إظهار قسم نموذج تعبئة التقييم</label>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="team-section" name="show_team_section"
                            {{ $settings->show_team_section ? 'checked' : '' }} />
                        <span class="custom-checkbox"></span>
                        <label for="team-section">إظهار قسم طاقم العمل</label>
                    </div>

                    <!-- Submit Button -->
                    {{-- <button type="submit" class="btn btn-outline-indigo btn-rounded ">تحديث الإعدادات</button> --}}
                    <button class="btn btn-primary btn-with-icon btn-block">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1.2rem" height="1.2rem" viewBox="0 0 15 15">
                            <path fill="currentColor" fill-rule="evenodd"
                                d="M1.903 7.297c0 3.044 2.207 5.118 4.686 5.547a.521.521 0 1 1-.178 1.027C3.5 13.367.861 10.913.861 7.297c0-1.537.699-2.745 1.515-3.663c.585-.658 1.254-1.193 1.792-1.602H2.532a.5.5 0 0 1 0-1h3a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-1 0V2.686l-.001.002c-.572.43-1.27.957-1.875 1.638c-.715.804-1.253 1.776-1.253 2.97m11.108.406c0-3.012-2.16-5.073-4.607-5.533a.521.521 0 1 1 .192-1.024c2.874.54 5.457 2.98 5.457 6.557c0 1.537-.699 2.744-1.515 3.663c-.585.658-1.254 1.193-1.792 1.602h1.636a.5.5 0 1 1 0 1h-3a.5.5 0 0 1-.5-.5v-3a.5.5 0 1 1 1 0v1.845h.002c.571-.432 1.27-.958 1.874-1.64c.715-.803 1.253-1.775 1.253-2.97"
                                clip-rule="evenodd" />
                        </svg>
                        &nbsp;
                        تحديث
                    </button>
                </form>
            </div>

        </div>
    </div>
    </div>
@endsection
