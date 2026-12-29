<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود به سیستم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Vazirmatn', Tahoma, sans-serif; background: #1f2937; min-height: 100vh; margin: 0; padding: 16px; display: flex; align-items: center; justify-content: center; }
        .login-card { max-width: 380px; width: 100%; }
        @media (max-width: 575.98px) {
            .login-card .card-body { padding: 24px 18px !important; }
            .login-card h4 { font-size: 20px; }
        }
    </style>
</head>
<body>
    <div class="card login-card shadow">
        <div class="card-body p-4">
            <h4 class="text-center mb-4">🧱 ورود به {{ \App\Models\Setting::get('company_name', 'سیستم کارگران') }}</h4>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">ایمیل</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">رمز عبور</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">مرا به خاطر بسپار</label>
                </div>
                <button class="btn btn-primary w-100">ورود</button>
            </form>
        </div>
    </div>
</body>
</html>
