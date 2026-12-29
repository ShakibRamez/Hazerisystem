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
    .total-row td { background: #FFF3CD !important; font-weight: bold; }
    .summary-box { background: #F5F7F6; border: 0.5px solid #ccc; border-radius: 4px; padding: 8px 12px; margin-bottom: 10px; font-size: 11px; }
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
        <h1>گزارش معاش کارگران</h1>
        <div class="sub">ماه {{ $monthLabel }} &nbsp;|&nbsp; تاریخ تهیه: {{ $generatedAt }}</div>
    </div>

    <div class="summary-box">
        تعداد کارگران: {{ count($report) }} &nbsp;|&nbsp;
        جمع کل معاش خالص قابل پرداخت: <strong>{{ number_format($totalNet) }} افغانی</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th>کارگر</th><th>نام پدر</th><th>نوع حقوق</th><th>حاضر</th><th>نیم‌روز</th><th>غایب</th>
                <th>معاش ناخالص</th><th>کسر پیش‌پرداخت</th><th>معاش خالص</th>
            </tr>
        </thead>
        <tbody>
        @foreach($report as $row)
            <tr>
                <td>{{ $row['worker']->full_name }} {{ $row['worker']->nickname }}</td>
                <td>{{ $row['worker']->father_name }}</td>
                <td>{{ $row['worker']->salary_type === 'fixed' ? 'ثابت' : 'روزمزد' }}</td>
                <td>{{ $row['present'] }}</td>
                <td>{{ $row['half'] }}</td>
                <td>{{ $row['absent'] }}</td>
                <td>{{ number_format($row['gross']) }}</td>
                <td>{{ number_format($row['advance']) }}</td>
                <td>{{ number_format($row['net']) }}</td>
            </tr>
        @endforeach
            <tr class="total-row">
                <td colspan="8">جمع کل معاش خالص پرداختی</td>
                <td>{{ number_format($totalNet) }}</td>
            </tr>
        </tbody>
    </table>
<script src="{{ asset('js/translations.js') }}?v={{ filemtime(public_path('js/translations.js')) }}"></script>
<script src="{{ asset('js/custom.js') }}?v={{ filemtime(public_path('js/custom.js')) }}"></script>
</body>
</html>
