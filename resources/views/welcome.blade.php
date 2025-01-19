<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

</head>


<body>

    <!-- Authentication Links -->
    @if (Route::has('login'))
        <div class="text-end mb-4 p-5">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary me-2">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Log in</a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-outline-success">Register</a>
                @endif
            @endauth
        </div>
    @endif



    <div class="col-5 card bg-primary-subtle shadow-sm p-4 mx-auto">
        <div class="d-flex justify-content-center align-items-center">

            @foreach ($socialMediaLinks as $social)
                <a href="{{ $social->link }}" target="_blank"
                    style="color: {{ $social->color }}; font-size:{{ $social->text_size }};">
                    <i class="{{ $social->icon_class }}"></i>
                </a>
                &nbsp;
                &nbsp;
                &nbsp;
            @endforeach
        </div>
        <h4 class="card-title mb-4">Submit Your Experience</h4>

        <form action="{{ route('customer_opinions.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label for="username" class="form-label">Your Name</label>
                <input type="text" name="username" id="username"
                    class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" required>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="job" class="form-label">Your Job</label>
                <input type="text" name="job" id="job"
                    class="form-control @error('job') is-invalid @enderror" value="{{ old('job') }}" required>
                @error('job')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="experience" class="form-label">Your Experience</label>
                <textarea name="experience" id="experience" rows="4"
                    class="form-control @error('experience') is-invalid @enderror" required>{{ old('experience') }}</textarea>
                @error('experience')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="rating" class="form-label">Rating:</label>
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

            <div class="col-12 text-center">
                <button type="submit" class="btn btn-primary btn-lg mt-3">Submit</button>
            </div>

            @if (session('success'))
                <div class="col-12">
                    <p class="alert alert-success mt-3">{{ session('success') }}</p>
                </div>
            @endif
        </form>


    </div>

    @php
        $opinions = App\Models\CustomerOpinion::where('is_enabled', true)->get();
    @endphp

    <div class="container mt-4">
        <div class="row">
            @foreach ($opinions as $opinion)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 dir="rtl" class="card-title text-center">{{ $opinion->username }}</h5>
                            <h6 dir="rtl" class="card-subtitle text-center  mb-2 text-muted">{{ $opinion->job }}
                            </h6>
                            <p dir="rtl" class="card-text text-center">
                                {{ Str::limit($opinion->experience, 100, '...') }}</p>
                            <p dir="rtl" class="card-text text-center">
                                <strong>التقييم:</strong>
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $opinion->rating)
                                        <span class="text-warning">&#9733;</span> <!-- Filled star -->
                                    @else
                                        <span class="text-muted">&#9734;</span> <!-- Empty star -->
                                    @endif
                                @endfor
                            </p>
                            <p class="card-text" dir="rtl">
                                <small class="text-muted">تاريخ التقييم:
                                    {{ $opinion->created_at->format('d/m/Y') }}</small>
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>





</body>
<script>
    document.querySelectorAll('.star-rating input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const rating = this.value;
            console.log('Selected rating:', rating); // For debugging
        });
    });
</script>

</html>
