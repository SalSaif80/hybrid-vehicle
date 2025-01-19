@if ($settings->show_team_section)
    <div class="container-xxl py-5" id="team">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                {{-- <h6 class="text-primary text-uppercase">فنيو الخدمة لدينا</h6> --}}
                <h1 class="mb-5">طاقم العمل</h1>
            </div>
            <div class="row g-4">
                @foreach ($employees as $technician)
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.{{ $loop->iteration * 2 - 1 }}s">
                        <div class="team-item">
                            <div class="position-relative overflow-hidden">
                                <!-- Image or additional content can go here -->
                            </div>
                            <div class="bg-light text-center p-4">
                                <h5 class="fw-bold mb-0">{{ $technician->name }}</h5>
                                <small>{{ $technician->role }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
