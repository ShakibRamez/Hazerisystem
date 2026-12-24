<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل کنترل</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>body { font-family: Tahoma, sans-serif; background: #f2f2f2; }</style>
</head>
<body>
<div class="container py-4" style="max-width:600px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>پنل کنترل سیستم</h4>
        <form action="{{ route('owner.logout') }}" method="POST">
            @csrf
            <button class="btn btn-sm btn-outline-secondary">خروج</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <h6>وضعیت فعلی سیستم</h6>
            @if($enabled)
                <span class="badge bg-success fs-6">فعال — کاربران دسترسی دارند</span>
            @else
                <span class="badge bg-danger fs-6">غیرفعال — هیچ‌کس دسترسی ندارد</span>
            @endif
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h6>تغییر وضعیت</h6>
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
</div>
</body>
</html>
