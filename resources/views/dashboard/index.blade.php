@extends('layouts.app')
@section('content')
<h3 class="mb-3">داشبورد</h3>

<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="card metric-card">
            <div class="card-body">
                <span class="metric-icon"><i class="bi bi-people"></i></span>
                <h6>کارگران فعال</h6>
                <h4>{{ $totalWorkers }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card">
            <div class="card-body">
                <span class="metric-icon"><i class="bi bi-person-check"></i></span>
                <h6>حاضر امروز</h6>
                <h4>{{ $todayPresent }} <small style="font-size:14px">(نیم‌روز: {{ $todayHalf }})</small></h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card">
            <div class="card-body">
                <span class="metric-icon"><i class="bi bi-person-x"></i></span>
                <h6>غایب امروز</h6>
                <h4>{{ $todayAbsent }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card metric-card">
            <div class="card-body">
                <span class="metric-icon"><i class="bi bi-wallet2"></i></span>
                <h6>باقی‌مانده حساب</h6>
                <h4>{{ number_format($balance) }}</h4>
            </div>
        </div>
    </div>
</div>

@if($unsettledAdvances > 0)
<div class="alert alert-warning">
    ⚠️ مجموع <strong>{{ number_format($unsettledAdvances) }} افغانی</strong> پیش‌پرداخت/قرض کارگران هنوز از معاش کسر نشده است.
    <a href="{{ route('advances.index') }}">مشاهده</a>
</div>
@endif

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6>روند حاضری (۶ ماه اخیر)</h6>
                <canvas id="attendanceChart" height="220"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h6>دخل و خرج ماهانه (۶ ماه اخیر)</h6>
                <canvas id="financeChart" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const chartTranslations = window.hazeriTranslations[document.documentElement.lang] || {};
const months = @json($months).map(month => chartTranslations[month] || month);
const presentSeries = @json($presentSeries);
const incomeSeries = @json($incomeSeries);
const expenseSeries = @json($expenseSeries);
const darkCharts = document.documentElement.dataset.theme === 'dark';
const chartTextColor = darkCharts ? '#d4e1da' : '#666';
const chartGridColor = darkCharts ? 'rgba(212,225,218,0.12)' : 'rgba(0,0,0,0.1)';

new Chart(document.getElementById('attendanceChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: chartTranslations['روز حاضر'] || 'تعداد روزهای حاضری',
            data: presentSeries,
            borderColor: '#198754',
            backgroundColor: 'rgba(25,135,84,0.15)',
            tension: 0.3,
            fill: true,
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            x: { ticks: { color: chartTextColor }, grid: { color: chartGridColor } },
            y: { ticks: { color: chartTextColor }, grid: { color: chartGridColor } }
        }
    }
});

new Chart(document.getElementById('financeChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [
            { label: chartTranslations['دخل'] || 'دخل', data: incomeSeries, backgroundColor: '#198754' },
            { label: chartTranslations['خرج'] || 'خرج', data: expenseSeries, backgroundColor: '#dc3545' },
        ]
    },
    options: {
        responsive: true,
        locale: document.documentElement.lang === 'en' ? 'en-US' : document.documentElement.lang,
        plugins: {
            legend: {
                rtl: document.documentElement.dir === 'rtl',
                labels: { color: chartTextColor }
            }
        },
        scales: {
            x: { ticks: { color: chartTextColor }, grid: { color: chartGridColor } },
            y: { ticks: { color: chartTextColor }, grid: { color: chartGridColor } }
        }
    }
});
</script>
@endsection
