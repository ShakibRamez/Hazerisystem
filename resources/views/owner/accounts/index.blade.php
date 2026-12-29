<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدیریت حساب‌های مالک</title>
    <script>document.documentElement.dataset.theme = localStorage.getItem('hazeri-theme') || 'light';</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ app()->getLocale() === 'en' ? '' : '.rtl' }}.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}?v={{ filemtime(public_path('css/custom.css')) }}" rel="stylesheet">
</head>
<body class="owner-accounts-page">
<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h4 class="mb-0">مدیریت حساب‌های مالک</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('owner.accounts.create') }}" class="btn btn-primary">ساخت حساب</a>
            <a href="{{ route('owner.dashboard') }}" class="btn btn-outline-secondary">بازگشت به پنل</a>
        </div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <div class="alert alert-info">رمزهای فعلی قابل مشاهده نیستند؛ برای تغییر رمز، حساب را ویرایش کن.</div>

    <div class="card"><div class="card-body table-responsive">
    <table class="table table-bordered align-middle mb-0">
        <thead class="table-dark"><tr><th>نام کاربری</th><th>وضعیت</th><th>عملیات</th></tr></thead>
        <tbody>
        @foreach($owners as $owner)
            <tr>
                <td>{{ $owner->username }}</td>
                <td><span class="badge {{ $owner->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $owner->is_active ? 'فعال' : 'غیرفعال' }}</span></td>
                <td><div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('owner.accounts.edit', $owner) }}" class="btn btn-sm btn-outline-primary">ویرایش / تغییر رمز</a>
                    @if(!$owner->is(auth('owner')->user()))
                    <form action="{{ route('owner.accounts.status', $owner) }}" method="POST">@csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-secondary">{{ $owner->is_active ? 'غیرفعال‌سازی' : 'فعال‌سازی' }}</button>
                    </form>
                    <form action="{{ route('owner.accounts.destroy', $owner) }}" method="POST" onsubmit="return confirm('این حساب حذف شود؟')">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">حذف</button>
                    </form>
                    @else <span class="small text-muted align-self-center">حساب فعلی شما</span> @endif
                </div></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div></div>
</main>
@include('components.preferences-controls')
<script src="{{ asset('js/translations.js') }}?v={{ filemtime(public_path('js/translations.js')) }}"></script>
<script src="{{ asset('js/custom.js') }}?v={{ filemtime(public_path('js/custom.js')) }}"></script>
</body>
</html>
