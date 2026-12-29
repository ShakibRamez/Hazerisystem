<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; direction: inherit; text-align: start; color: #222; }
    .letterhead { border-bottom: 3px solid #234D41; padding-bottom: 10px; margin-bottom: 14px; text-align: center; }
    .letterhead h1 { font-size: 18px; margin: 0 0 4px; color: #234D41; }
    .letterhead .sub { font-size: 11px; color: #666; }
    .letterhead .company { font-size: 12px; color: #234D41; font-weight: bold; margin-bottom: 4px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background: #234D41; color: #fff; padding: 8px 6px; font-size: 11px; }
    td { border: 0.5px solid #ccc; padding: 7px 6px; text-align: center; font-size: 11px; }
    .row-income td { background: #E9F7EF; }
    .row-expense td { background: #FDECEA; }
    .summary-cards { width: 100%; margin-bottom: 10px; }
    .summary-cards td { border: none; padding: 4px; }
    .card { border-radius: 4px; padding: 10px; text-align: center; color: #fff; }
    .card .label { font-size: 10px; opacity: 0.9; }
    .card .value { font-size: 15px; font-weight: bold; margin-top: 3px; }
    .card-income { background: #1D9E75; }
    .card-expense { background: #E24B4A; }
    .card-balance { background: #234D41; }
.print-btn { background:#234D41; color:#fff; border:none; padding:10px 22px; border-radius:8px; font-size:14px; cursor:pointer; margin-bottom:14px; font-family: inherit; }
    .print-btn:hover { background:#2f6f5e; }
    @media print { .no-print { display:none !important; } body { padding:0; } }
</style>
</head>
<body>
    <div class="no-print" style="text-align:center;">
        <button class="print-btn" onclick="window.print()">🖨️ چاپ / ذخیره PDF</button>
        <p style="font-size:11px;color:#888;">برای ذخیره به‌صورت PDF: در پنجره‌ی چاپ، «مقصد» را روی Save as PDF بگذارید.</p>
    </div>
    <div class="letterhead">
        <div class="company">{{ \App\Models\Setting::get('company_name', 'سیستم حاضری و حسابداری کارگران') }}</div>
        <h1>صورت‌حساب کلی حسابداری</h1>
        <div class="sub">تاریخ تهیه: {{ $generatedAt }}</div>
    </div>

    <table class="summary-cards">
        <tr>
            <td width="33%"><div class="card card-income"><div class="label">مجموع دخل</div><div class="value">{{ number_format($totalIncomeAfn) }} افغانی</div></div></td>
            <td width="33%"><div class="card card-expense"><div class="label">مجموع خرج</div><div class="value">{{ number_format($totalExpenseAfn) }} افغانی</div></div></td>
            <td width="33%"><div class="card card-balance"><div class="label">باقی‌مانده</div><div class="value">{{ number_format($totalIncomeAfn - $totalExpenseAfn) }} افغانی</div></div></td>
        </tr>
    </table>

    <table>
        <thead>
            <tr><th>تاریخ (شمسی)</th><th>نوع</th><th>کتگوری</th><th>ارز</th><th>مبلغ</th><th>معادل افغانی</th><th>توضیحات</th><th>کارگر</th></tr>
        </thead>
        <tbody>
        @foreach($transactions as $t)
            <tr class="{{ $t->type === 'income' ? 'row-income' : 'row-expense' }}">
                <td>{{ \App\Helpers\JalaliHelper::toJalali($t->date) }}</td>
                <td>{{ $t->type === 'income' ? 'دخل' : 'خرج' }}</td>
                <td>{{ $t->category }}</td>
                <td>{{ $t->currency ?? 'AFN' }}</td>
                <td>{{ number_format($t->amount, $t->currency === 'USD' ? 2 : 0) }}</td>
                <td>{{ number_format($t->afn_equivalent) }}</td>
                <td>{{ $t->description }}</td>
                <td>{{ $t->worker->full_name ?? '-' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
<script src="{{ asset('js/translations.js') }}?v={{ filemtime(public_path('js/translations.js')) }}"></script>
<script src="{{ asset('js/custom.js') }}?v={{ filemtime(public_path('js/custom.js')) }}"></script>
</body>
</html>
