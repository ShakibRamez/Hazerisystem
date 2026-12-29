@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">{{ $project->name }}</h3>
        <span class="badge {{ $project->status === 'active' ? 'bg-success' : ($project->status === 'completed' ? 'bg-secondary' : 'bg-warning text-dark') }}">
            {{ $project->status_label }}
        </span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('export.project-excel', $project) }}" class="btn btn-outline-success btn-sm">📥 Excel</a>
        <a href="{{ route('export.project-pdf', $project) }}" target="_blank" class="btn btn-outline-danger btn-sm">📄 PDF / چاپ</a>
    </div>
</div>

@if($project->description)
    <p class="text-muted">{{ $project->description }}</p>
@endif

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-success"><div class="card-body"><h6>مجموع دخل</h6><h4>{{ number_format($project->total_income) }} ؋</h4></div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger"><div class="card-body"><h6>مجموع خرج</h6><h4>{{ number_format($project->total_expense) }} ؋</h4></div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-white {{ $project->profit >= 0 ? 'bg-primary' : 'bg-dark' }}"><div class="card-body"><h6>سود/زیان خالص</h6><h4>{{ number_format($project->profit) }} ؋</h4></div></div>
    </div>
    @if($project->budget)
    <div class="col-md-3">
        <div class="card"><div class="card-body"><h6 class="text-muted">بودجه تخمینی</h6><h4>{{ number_format($project->budget) }} ؋</h4></div></div>
    </div>
    @endif
</div>

<div class="card mb-4">
<div class="card-body">
<h5>ثبت تراکنش جدید برای این پروژه</h5>
<form action="{{ route('accounting.store') }}" method="POST" class="row g-2">
    @csrf
    <input type="hidden" name="project_id" value="{{ $project->id }}">
    <div class="col-md-2">
        <select name="type" class="form-select" required>
            <option value="">نوعیت</option>
            <option value="income">دخل</option>
            <option value="expense">خرج</option>
        </select>
    </div>
    <div class="col-md-2">
        <input type="text" name="category" class="form-control" placeholder="کتگوری">
    </div>
    <div class="col-md-2">
        <select name="currency" class="form-select">
            <option value="AFN" selected>افغانی</option>
            <option value="USD">دالر</option>
        </select>
    </div>
    <div class="col-md-2" id="exchange_rate_field" style="display:none;">
        <input type="number" step="0.01" name="exchange_rate" class="form-control" placeholder="نرخ تبدیل" value="{{ $currentRate }}">
    </div>
    <div class="col-md-2">
        <input type="number" step="0.01" name="amount" class="form-control" placeholder="مبلغ" required>
    </div>
    <div class="col-md-2">
        <input type="text" name="jalali_date" class="form-control" placeholder="۱۴۰۵/۰۴/۱۵" value="{{ \App\Helpers\JalaliHelper::toJalali(now()) }}" required>
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">ثبت</button>
    </div>
    <div class="col-md-12">
        <input type="text" name="description" class="form-control" placeholder="توضیحات">
    </div>
</form>
<div class="form-text mt-1">برای ثبت تراکنش دالری، نرخ تبدیل لازم است و همراه همان تراکنش ذخیره می‌شود.</div>
</div>
</div>

<h5 class="mb-2">تراکنش‌های این پروژه</h5>
<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr><th>تاریخ</th><th>نوع</th><th>کتگوری</th><th>مبلغ</th><th>معادل افغانی</th><th>توضیحات</th></tr>
    </thead>
    <tbody>
    @forelse($transactions as $t)
        <tr>
            <td>{{ \App\Helpers\JalaliHelper::toJalali($t->date) }}</td>
            <td>
                @if($t->type === 'income')
                    <span class="badge bg-success">دخل</span>
                @else
                    <span class="badge bg-danger">خرج</span>
                @endif
            </td>
            <td>{{ $t->category }}</td>
            <td>{{ number_format($t->amount, $t->currency === 'USD' ? 2 : 0) }} {{ $t->currency }}</td>
            <td>{{ number_format($t->afn_equivalent) }}</td>
            <td>{{ $t->description }}</td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">هنوز تراکنشی برای این پروژه ثبت نشده.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $transactions->links() }}
<script>
const currencySelect = document.querySelector('select[name="currency"]');
const rateField = document.getElementById('exchange_rate_field');
function toggleRateField() {
    const isUsd = currencySelect.value === 'USD';
    rateField.style.display = isUsd ? 'block' : 'none';
    rateField.querySelector('input').required = isUsd;
}
currencySelect.addEventListener('change', toggleRateField);
toggleRateField();
</script>
@endsection
