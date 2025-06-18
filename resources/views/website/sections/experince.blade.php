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
                        @livewire('customer-opinion-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
