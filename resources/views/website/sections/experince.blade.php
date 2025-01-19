@if ($settings->show_review_form_section)
    <style>
        .star-rating {
            white-space: nowrap;
        }

        .star-rating [type="radio"] {
            appearance: none;
        }

        .star-rating i {
            font-size: 1.2em;
            transition: 0.3s;
        }

        .star-rating label:is(:hover, :has(~ :hover)) i {
            transform: scale(1.35);
            color: #faec1b;
            animation: jump 0.5s calc(0.3s + (var(--i) - 1) * 0.15s) alternate infinite;
        }

        .star-rating label:has(~ :checked) i {
            color: #faec1b;
            text-shadow: 0 0 2px #ffffff, 0 0 10px #ffee58;
        }

        @keyframes jump {

            0%,
            50% {
                transform: translatey(0) scale(1.35);
            }

            100% {
                transform: translatey(-15%) scale(1.35);
            }
        }
    </style>

    <div class="container-fluid bg-secondary booking my-5 wow fadeInUp" data-wow-delay="0.1s" id="booking">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-6 py-5">
                    <div class="">
                        <h1 class="text-white mb-4 lh-base">تقييمك لورشة المركبة الهجينة مهم لنا</h1>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bg-primary h-100 d-flex flex-column justify-content-center text-center p-5 wow zoomIn"
                        data-wow-delay="0.6s">
                        <h1 class="text-white mb-4">قدم تقييمك</h1>
                        <form action="{{ route('customer_opinions.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12 ">
                                    <input type="text" name="username" class="form-control border-0"
                                        placeholder="الاسم" required style="height: 55px;">
                                </div>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="col-12 ">
                                    <input type="text" name="job" class="form-control border-0"
                                        placeholder="وظيفتك" required style="height: 55px;">
                                </div>
                                @error('job')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <div class="col-12">
                                    <textarea class="form-control border-0" name="experience" placeholder="تجربتك معنا" required></textarea>
                                </div>
                                @error('experience')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="col-12">
                                    <label for="rating" class="form-label">التقييم:</label>
                                    <span class="star-rating">
                                        <label for="rate-1" style="--i:1"><i class="fa-solid fa-star"></i></label>
                                        <input type="radio" name="rating" id="rate-1" value="1"
                                            {{ old('rating') == '1' ? 'checked' : '' }}>
                                        <label for="rate-2" style="--i:2"><i class="fa-solid fa-star"></i></label>
                                        <input type="radio" name="rating" id="rate-2" value="2"
                                            {{ old('rating') == '2' ? 'checked' : '' }}>
                                        <label for="rate-3" style="--i:3"><i class="fa-solid fa-star"></i></label>
                                        <input type="radio" name="rating" id="rate-3" value="3"
                                            {{ old('rating') == '3' ? 'checked' : '' }}>
                                        <label for="rate-4" style="--i:4"><i class="fa-solid fa-star"></i></label>
                                        <input type="radio" name="rating" id="rate-4" value="4"
                                            {{ old('rating') == '4' ? 'checked' : '' }}>
                                        <label for="rate-5" style="--i:5"><i class="fa-solid fa-star"></i></label>
                                        <input type="radio" name="rating" id="rate-5" value="5"
                                            {{ old('rating') == '5' ? 'checked' : '' }}>
                                    </span>
                                    @error('rating')
                                        <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-secondary w-100 py-3" type="submit">إرسال التقييم</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
