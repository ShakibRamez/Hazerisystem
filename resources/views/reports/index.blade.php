@extends('layouts.app')
@section('content')
<h3 class="mb-3">مرکز گزارش‌ها</h3>
<p class="text-muted">از هر بخش سیستم می‌توانید خروجی Excel یا PDF بگیرید و مستقیم چاپ کنید — چه برای بررسی دستی، چه در پایان هر ماه.</p>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5><i class="bi bi-people"></i> کارگران</h5>
                <p class="text-muted small">لیست کامل کارگران با نوع حقوق و وضعیت فعلی.</p>
                <a href="{{ route('export.workers-excel') }}" class="btn btn-outline-success btn-sm">📥 Excel</a>
                <a href="{{ route('export.workers-pdf') }}" target="_blank" class="btn btn-outline-danger btn-sm">📄 PDF / چاپ</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5><i class="bi bi-graph-up"></i> حاضری و معاش</h5>
                <p class="text-muted small">گزارش معاش هر ماه (ثابت/روزمزد) — از صفحه «گزارش معاش» ماه موردنظر را انتخاب و خروجی بگیرید.</p>
                <a href="{{ route('attendance.report') }}" class="btn btn-outline-primary btn-sm">رفتن به گزارش معاش</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5><i class="bi bi-wallet2"></i> حسابداری</h5>
                <p class="text-muted small">صورت‌حساب کامل دخل و خرج (افغانی و دالر).</p>
                <a href="{{ route('export.transactions-excel') }}" class="btn btn-outline-success btn-sm">📥 Excel</a>
                <a href="{{ route('export.transactions-pdf') }}" target="_blank" class="btn btn-outline-danger btn-sm">📄 PDF / چاپ</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5><i class="bi bi-cash-coin"></i> پیش‌پرداخت / قرض</h5>
                <p class="text-muted small">همه‌ی پیش‌پرداخت‌ها با وضعیت تسویه.</p>
                <a href="{{ route('export.advances-excel') }}" class="btn btn-outline-success btn-sm">📥 Excel</a>
                <a href="{{ route('export.advances-pdf') }}" target="_blank" class="btn btn-outline-danger btn-sm">📄 PDF / چاپ</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5><i class="bi bi-kanban"></i> پروژه‌ها</h5>
                <p class="text-muted small">صورت‌حساب سود/زیان هر پروژه به‌طور جداگانه — از صفحه‌ی هر پروژه Excel/PDF بگیرید.</p>
                <a href="{{ route('projects.index') }}" class="btn btn-outline-primary btn-sm">رفتن به پروژه‌ها</a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0"><i class="bi bi-archive"></i> آرشیو گزارش‌های ماهانه</h5>
            <form action="{{ route('reports.generate-now') }}" method="POST">
                @csrf
                <button class="btn btn-primary btn-sm">تولید فوری آرشیو ماه جاری</button>
            </form>
        </div>
        <p class="text-muted small">
            هر ماه به‌صورت خودکار، گزارش معاش و صورت‌حساب حسابداری همان ماه ذخیره می‌شود تا نیازی به تولید دوباره نباشد.
            اگر همین الان می‌خواهید ماه جاری را هم آرشیو کنید، از دکمه‌ی بالا استفاده کنید.
        </p>

        <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead class="table-dark"><tr><th>نام فایل</th><th>حجم</th><th>تاریخ تولید</th><th>عملیات</th></tr></thead>
            <tbody>
            @forelse($archive as $f)
                <tr>
                    <td>{{ $f['name'] }}</td>
                    <td>{{ $f['size'] }}</td>
                    <td>{{ $f['date'] }}</td>
                    <td><a href="{{ route('reports.download-archive', $f['name']) }}" target="_blank" class="btn btn-sm btn-outline-primary">مشاهده / چاپ</a></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">هنوز هیچ آرشیوی تولید نشده است.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
