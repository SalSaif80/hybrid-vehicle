@if ($settings->show_statistics_section)
    <div class="container-fluid fact bg-dark my-5 py-5" id="fact">
        <div class="container">
            <div class="row g-4">
                @foreach ($facts as $fact)
                    <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.{{ $loop->iteration }}s">
                        <i class="{{ $fact->icon }} fa-2x text-white mb-3"></i>
                        <h2 class="text-white mb-2" data-toggle="counter-up">{{ $fact->count }}</h2>
                        <p class="text-white mb-0">{{ $fact->title }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
