<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <title>المركبة الهجينة | تسجيل الدخول</title>
    <style>
        body {
            font-family: "Tajawal", sans-serif;

            background-color: #f8f9fa; /* لون الخلفية */
        }
        .login-container {
            margin-top: 100px;
            background-color: #ffffff; /* لون الخلفية للنموذج */
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-11 col-lg-4 login-container">
            <h2 class="text-center mb-4">تسجيل الدخول</h2>

            <!-- حالة الجلسة -->
            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif
            @error('email')
                <div class="text-danger text-center mb-4" dir="rtl"><b>{{ $message }}</b></div>
            @enderror

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- عنوان البريد الإلكتروني -->
                <div class="mb-3">
                    <label for="email" class="form-label">البريد الإلكتروني</label>
                    <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>

                <!-- كلمة المرور -->
                <div class="mb-3">
                    <label for="password" class="form-label">كلمة المرور</label>
                    <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
                    @error('password')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- تذكرني -->
                {{-- <div class="form-check mb-3">
                    <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
                    <label class="form-check-label" for="remember_me">تذكرني</label>
                </div> --}}

                <div class="d-flex justify-content-between align-items-center mb-3">
                    {{-- @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-muted">نسيت كلمة المرور؟</a>
                    @endif --}}
                    <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
