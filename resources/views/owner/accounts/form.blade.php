<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $owner->exists ? 'ویرایش حساب مالک' : 'ساخت حساب مالک' }}</title>
    <script>document.documentElement.dataset.theme = localStorage.getItem('hazeri-theme') || 'light';</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ app()->getLocale() === 'en' ? '' : '.rtl' }}.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}?v={{ filemtime(public_path('css/custom.css')) }}" rel="stylesheet">
</head>
<body class="owner-accounts-page">
<main class="container py-4" style="max-width: 640px;">
    <h4 class="mb-4">{{ $owner->exists ? 'ویرایش حساب مالک' : 'ساخت حساب مالک' }}</h4>
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <div class="card"><div class="card-body">
    <form action="{{ $owner->exists ? route('owner.accounts.update', $owner) : route('owner.accounts.store') }}" method="POST">
        @csrf
        @if($owner->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label">نام کاربری</label>
            <input name="username" class="form-control" value="{{ old('username', $owner->username) }}" required maxlength="255">
        </div>
        <div class="mb-3">
            <label class="form-label">{{ $owner->exists ? 'رمز جدید (اختیاری)' : 'رمز عبور' }}</label>
            <input type="password" name="password" class="form-control" autocomplete="new-password" {{ $owner->exists ? '' : 'required' }}>
            <div class="form-text">{{ $owner->exists ? 'برای حفظ رمز فعلی خالی بگذار.' : 'حداقل ۱۲ کاراکتر.' }}</div>
        </div>
        <div class="mb-3">
            <label class="form-label">تکرار رمز عبور</label>
            <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password" {{ $owner->exists ? '' : 'required' }}>
        </div>
        <button class="btn btn-primary">ذخیره</button>
        <a href="{{ route('owner.accounts.index') }}" class="btn btn-outline-secondary">انصراف</a>
    </form>
    </div></div>
</main>
@include('components.preferences-controls')
<script src="{{ asset('js/translations.js') }}?v={{ filemtime(public_path('js/translations.js')) }}"></script>
<script src="{{ asset('js/custom.js') }}?v={{ filemtime(public_path('js/custom.js')) }}"></script>
</body>
</html>
