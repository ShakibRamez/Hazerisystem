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
    tr:nth-child(even) td { background: #E7F1EE; }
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
        <h1>لیست کارگران</h1>
        <div class="sub">تعداد کل: {{ $workers->count() }} &nbsp;|&nbsp; تاریخ تهیه: {{ $generatedAt }}</div>
    </div>
    <table>
        <thead>
            <tr><th>نام</th><th>نام پدر</th><th>تخلص</th><th>نوع حقوق</th><th>مبلغ</th><th>تماس</th><th>وضعیت</th></tr>
        </thead>
        <tbody>
        @foreach($workers as $w)
            <tr>
                <td>{{ $w->full_name }}</td>
                <td>{{ $w->father_name }}</td>
                <td>{{ $w->nickname }}</td>
                <td>{{ $w->salary_type === 'fixed' ? 'ثابت' : 'روزمزد' }}</td>
                <td>{{ number_format($w->salary_type === 'fixed' ? $w->monthly_salary : $w->daily_wage) }}</td>
                <td>{{ $w->phone }}</td>
                <td>{{ $w->is_active ? 'فعال' : 'غیرفعال' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
<script src="{{ asset('js/translations.js') }}?v={{ filemtime(public_path('js/translations.js')) }}"></script>
<script src="{{ asset('js/custom.js') }}?v={{ filemtime(public_path('js/custom.js')) }}"></script>
</body>
</html>
