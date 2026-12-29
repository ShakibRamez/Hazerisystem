<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سیستم موقتاً در دسترس نیست</title>
    <script>document.documentElement.dataset.theme = localStorage.getItem('hazeri-theme') || 'light';</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ app()->getLocale() === 'en' ? '' : '.rtl' }}.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;600&display=swap" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}?v={{ filemtime(public_path('css/custom.css')) }}" rel="stylesheet">
    <style>
        body { height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; }
        .box { max-width:420px; text-align:center; padding:2rem; }
    </style>
</head>
<body>
    <div class="box">
        <div style="font-size:48px;">🔒</div>
        <h4 class="mt-3 mb-2">سیستم موقتاً در دسترس نیست</h4>
        <p class="text-muted">{{ $message }}</p>
    </div>
    @include('components.preferences-controls')
    <script src="{{ asset('js/translations.js') }}?v={{ filemtime(public_path('js/translations.js')) }}"></script>
    <script src="{{ asset('js/custom.js') }}?v={{ filemtime(public_path('js/custom.js')) }}"></script>
</body>
</html>
