@extends('layouts.app')
@section('content')
<h3 class="mb-3">صرافی — تبدیل افغانی و دالر</h3>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="mb-3"><i class="bi bi-calculator"></i> ماشین‌حساب تبدیل</h5>

                <div class="mb-3">
                    <label class="form-label">نرخ صرافی امروز (۱ دالر = چند افغانی)</label>
                    <input type="number" id="rateInput" class="form-control" value="{{ $currentRate }}" step="0.01">
                    <div class="form-text">این نرخ رو خودت دستی وارد/تغییر بده — بر اساس آخرین نرخ ثبت‌شده پر شده.</div>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label">دالر به افغانی</label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" id="usdInput" class="form-control" placeholder="مبلغ به دالر">
                        <span class="input-group-text">➡</span>
                        <input type="text" id="afnResult" class="form-control bg-light" readonly placeholder="نتیجه به افغانی">
                        <span class="input-group-text">؋</span>
                    </div>
                </div>

                <div class="mb-1">
                    <label class="form-label">افغانی به دالر</label>
                    <div class="input-group">
                        <span class="input-group-text">؋</span>
                        <input type="number" id="afnInput" class="form-control" placeholder="مبلغ به افغانی">
                        <span class="input-group-text">➡</span>
                        <input type="text" id="usdResult" class="form-control bg-light" readonly placeholder="نتیجه به دالر">
                        <span class="input-group-text">$</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="mb-3"><i class="bi bi-clock-history"></i> ثبت نرخ روز</h5>
                <form action="{{ route('exchange.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">نرخ (۱ دالر = ؟ افغانی)</label>
                        <input type="number" step="0.01" name="rate" class="form-control" value="{{ $currentRate }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">تاریخ</label>
                        <input type="text" name="jalali_date" class="form-control" value="{{ \App\Helpers\JalaliHelper::toJalali(now()) }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">یادداشت (اختیاری)</label>
                        <input type="text" name="note" class="form-control" placeholder="مثلاً: نرخ بازار سرای شهزاده">
                    </div>
                    <button class="btn btn-primary w-100">ثبت نرخ امروز</button>
                </form>
                <div class="form-text mt-2">با ثبت نرخ جدید، این مبلغ به‌عنوان نرخ پیش‌فرض در فرم ثبت تراکنش دالری در بخش حسابداری هم استفاده می‌شود.</div>
            </div>
        </div>
    </div>
</div>

<h5 class="mb-2">تاریخچه نرخ‌های ثبت‌شده</h5>
<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr><th>تاریخ (شمسی)</th><th>نرخ (۱ دالر)</th><th>یادداشت</th></tr>
    </thead>
    <tbody>
    @forelse($history as $h)
        <tr>
            <td>{{ \App\Helpers\JalaliHelper::toJalali($h->date) }}</td>
            <td>{{ number_format($h->rate, 2) }} افغانی</td>
            <td>{{ $h->note }}</td>
        </tr>
    @empty
        <tr><td colspan="3" class="text-center text-muted">هنوز نرخی ثبت نشده است.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $history->links() }}

<script>
const rateInput = document.getElementById('rateInput');
const usdInput = document.getElementById('usdInput');
const afnResult = document.getElementById('afnResult');
const afnInput = document.getElementById('afnInput');
const usdResult = document.getElementById('usdResult');

function fmt(n) {
    return new Intl.NumberFormat('en-US', { maximumFractionDigits: 2 }).format(n);
}

usdInput.addEventListener('input', () => {
    const rate = parseFloat(rateInput.value) || 0;
    const usd = parseFloat(usdInput.value) || 0;
    afnResult.value = fmt(usd * rate);
});

afnInput.addEventListener('input', () => {
    const rate = parseFloat(rateInput.value) || 0;
    const afn = parseFloat(afnInput.value) || 0;
    usdResult.value = rate > 0 ? fmt(afn / rate) : '0';
});

rateInput.addEventListener('input', () => {
    usdInput.dispatchEvent(new Event('input'));
    afnInput.dispatchEvent(new Event('input'));
});
</script>
@endsection
