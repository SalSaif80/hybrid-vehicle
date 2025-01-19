@if ($settings->show_client_testimonials_section)
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s" dir="ltr" id="testimonial">
        <div class="container">
            <div class="text-center">
                <h1 class="mb-5">ماذا يقول عملاؤنا</h1>
            </div>
            <div class="owl-carousel testimonial-carousel position-relative">
                @forelse ($opinions as $opinion)
                    <div class="testimonial-item text-center">
                        <h5 class="mb-0">{{ $opinion->username }}</h5>
                        <p>{{ $opinion->job }}</p>
                        <div class="testimonial-text bg-light text-end lh-base p-4">
                            <p class="mb-0">{{ Str::limit($opinion->experience, 100, '...') }}</p>
                            <div class="my-4" dir="rtl">
                                <strong>التقييم:</strong>
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $opinion->rating)
                                        <span class="text-warning">&#9733;</span> <!-- Filled star -->
                                    @else
                                        <span class="text-muted">&#9734;</span> <!-- Empty star -->
                                    @endif
                                @endfor
                            </div>
                            <p>
                                <small class="text-muted ">تاريخ التقييم:
                                    {{ $opinion->created_at->format('d/m/Y') }}</small>
                            </p>
                        </div>
                    </div>
                @empty
                    <h1>لا يوجد تقييمات حاليا</h1>
                @endforelse


            </div>
        </div>
    </div>
@endif
