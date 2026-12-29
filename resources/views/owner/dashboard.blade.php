<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل کنترل</title>
    <script>document.documentElement.dataset.theme = localStorage.getItem('hazeri-theme') || 'light';</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ app()->getLocale() === 'en' ? '' : '.rtl' }}.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}?v={{ filemtime(public_path('css/custom.css')) }}" rel="stylesheet">
</head>
<body class="owner-page">
<div class="owner-shell">
    <div class="owner-header">
        <h4><i class="bi bi-shield-lock me-2"></i>پنل کنترل سیستم</h4>
        <form action="{{ route('owner.logout') }}" method="POST">
            @csrf
            <button class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-left me-1"></i>خروج</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card owner-card">
        <div class="card-body">
            <h6><i class="bi bi-activity me-2"></i>وضعیت فعلی سیستم</h6>
            @if($enabled)
                <span class="badge bg-success fs-6 owner-status"><i class="bi bi-check-circle"></i>فعال — کاربران دسترسی دارند</span>
            @else
                <span class="badge bg-danger fs-6 owner-status"><i class="bi bi-slash-circle"></i>غیرفعال — هیچ‌کس دسترسی ندارد</span>
            @endif
        </div>
    </div>

    <div class="card owner-card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h6><i class="bi bi-person-gear me-2"></i>حساب‌های مالک</h6>
                <p class="text-muted small mb-0">ساخت حساب، تغییر رمز و فعال یا غیرفعال کردن دسترسی مالک‌ها.</p>
            </div>
            <a href="{{ route('owner.accounts.index') }}" class="btn btn-outline-primary">مدیریت حساب‌های مالک</a>
        </div>
    </div>

    <div class="card owner-card">
        <div class="card-body">
            <h6><i class="bi bi-toggles me-2"></i>تغییر وضعیت</h6>
            <form action="{{ route('owner.toggle') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="form-label small">پیامی که هنگام غیرفعال بودن به کاربر نشان داده می‌شود</label>
                    <textarea name="message" class="form-control" rows="2">{{ $message }}</textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" name="action" value="enable" class="btn btn-success flex-fill" {{ $enabled ? 'disabled' : '' }}>فعال‌سازی سیستم</button>
                    <button type="submit" name="action" value="disable" class="btn btn-danger flex-fill" {{ !$enabled ? 'disabled' : '' }}>غیرفعال‌سازی سیستم</button>
                </div>
            </form>
        </div>
    </div>

    <p class="text-muted small">
        این پنل کاملاً جدا از حساب مدیر/مسئول سیستم اصلی است. وقتی سیستم را غیرفعال کنی، هیچ‌کدام از کاربران (حتی مدیر) نمی‌توانند وارد شوند یا زمان آن را تغییر دهند — فقط از همین‌جا قابل کنترل است.
    </p>
    @include('components.preferences-controls')
</div>
<script src="{{ asset('js/translations.js') }}?v={{ filemtime(public_path('js/translations.js')) }}"></script>
<script src="{{ asset('js/custom.js') }}?v={{ filemtime(public_path('js/custom.js')) }}"></script>
</body>
</html>
