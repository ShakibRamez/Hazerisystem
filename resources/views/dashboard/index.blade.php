@extends('layouts.app')
@section('content')
<h3 class="mb-3">داشبورد</h3>

<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="card text-white bg-secondary">
            <div class="card-body">
                <h6>کارگران فعال</h6>
                <h4>{{ $totalWorkers }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h6>حاضر امروز</h6>
                <h4>{{ $todayPresent }} <small style="font-size:14px">(نیم‌روز: {{ $todayHalf }})</small></h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h6>غایب امروز</h6>
                <h4>{{ $todayAbsent }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white {{ $balance >= 0 ? 'bg-primary' : 'bg-dark' }}">
            <div class="card-body">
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
const months = @json($months);
const presentSeries = @json($presentSeries);
const incomeSeries = @json($incomeSeries);
const expenseSeries = @json($expenseSeries);

new Chart(document.getElementById('attendanceChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'تعداد روزهای حاضری',
            data: presentSeries,
            borderColor: '#198754',
            backgroundColor: 'rgba(25,135,84,0.15)',
            tension: 0.3,
            fill: true,
        }]
    },
    options: { plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('financeChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [
            { label: 'دخل', data: incomeSeries, backgroundColor: '#198754' },
            { label: 'خرج', data: expenseSeries, backgroundColor: '#dc3545' },
        ]
    },
    options: { responsive: true }
});
</script>
@endsection
