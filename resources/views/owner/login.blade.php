<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود</title>
    <script>document.documentElement.dataset.theme = localStorage.getItem('hazeri-theme') || 'light';</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ app()->getLocale() === 'en' ? '' : '.rtl' }}.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}?v={{ filemtime(public_path('css/custom.css')) }}" rel="stylesheet">
</head>
<body class="login-page">
    <div class="card login-card shadow">
        <div class="card-body p-4">
            <div class="login-brand-icon"><i class="bi bi-shield-lock"></i></div>
            <h5 class="text-center mb-4">ورود به پنل کنترل</h5>

            @if($errors->any())
                <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('owner.login.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="نام کاربری" required autofocus>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="رمز عبور" required>
                </div>
                <button class="btn btn-dark w-100">ورود</button>
            </form>
        </div>
        @include('components.preferences-controls')
    </div>
    <script src="{{ asset('js/translations.js') }}?v={{ filemtime(public_path('js/translations.js')) }}"></script>
    <script src="{{ asset('js/custom.js') }}?v={{ filemtime(public_path('js/custom.js')) }}"></script>
</body>
</html>
