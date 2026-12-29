@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>حسابداری - دخل و خرج</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('export.transactions-excel') }}" class="btn btn-outline-success">📥 Excel</a>
        <a href="{{ route('export.transactions-pdf') }}" class="btn btn-outline-danger" target="_blank">📄 PDF</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h6>مجموع دخل (معادل افغانی)</h6>
                <h4>{{ number_format($totalIncome) }} افغانی</h4>
                @if($totalIncomeUsd > 0)
                    <small>شامل {{ number_format($totalIncomeUsd, 2) }} $ دالری</small>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h6>مجموع خرج (معادل افغانی)</h6>
                <h4>{{ number_format($totalExpense) }} افغانی</h4>
                @if($totalExpenseUsd > 0)
                    <small>شامل {{ number_format($totalExpenseUsd, 2) }} $ دالری</small>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white {{ $balance >= 0 ? 'bg-primary' : 'bg-dark' }}">
            <div class="card-body">
                <h6>باقی‌مانده (بیلانس افغانی)</h6>
                <h4>{{ number_format($balance) }} افغانی</h4>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
<div class="card-body">
<h5>ثبت تراکنش جدید</h5>
<form action="{{ route('accounting.store') }}" method="POST" class="row g-2">
    @csrf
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
        <select name="currency" id="currency_select" class="form-select">
            <option value="AFN" selected>افغانی (AFN)</option>
            <option value="USD">دالر (USD)</option>
        </select>
    </div>
    <div class="col-md-2">
        <input type="number" step="0.01" name="amount" class="form-control" placeholder="مبلغ" required>
    </div>
    <div class="col-md-2" id="exchange_rate_field" style="display:none;">
        <input type="number" step="0.01" name="exchange_rate" class="form-control" placeholder="نرخ تبدیل به افغانی" value="{{ $currentRate }}">
    </div>
    <div class="col-md-3">
        <input type="text" name="description" class="form-control" placeholder="توضیحات">
    </div>
    <div class="col-md-2">
        <select name="project_id" class="form-select">
            <option value="">بدون پروژه</option>
            @foreach($projects as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <input type="text" name="jalali_date" class="form-control" placeholder="۱۴۰۵/۰۴/۱۵" value="{{ \App\Helpers\JalaliHelper::toJalali(now()) }}" required>
    </div>
    <div class="col-md-1">
        <button class="btn btn-primary w-100">ثبت</button>
    </div>
</form>
<div class="form-text mt-1">اگر ارز دالر انتخاب شود، وارد کردن نرخ تبدیل به افغانی الزامی است تا معادل آن در گزارش‌ها محاسبه شود.</div>
</div>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="type" class="form-select">
            <option value="">همه انواع</option>
            <option value="income" {{ request('type')=='income'?'selected':'' }}>دخل</option>
            <option value="expense" {{ request('type')=='expense'?'selected':'' }}>خرج</option>
        </select>
    </div>
    <div class="col-md-3">
        <select name="project_id" class="form-select">
            <option value="">همه پروژه‌ها</option>
            @foreach($projects as $p)
                <option value="{{ $p->id }}" {{ request('project_id')==$p->id?'selected':'' }}>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-outline-secondary w-100">فیلتر</button>
    </div>
</form>

<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>تاریخ (شمسی)</th>
            <th>نوع</th>
            <th>کتگوری</th>
            <th>مبلغ</th>
            <th>معادل افغانی</th>
            <th>توضیحات</th>
            <th>کارگر مرتبط</th>
            <th>پروژه</th>
            <th>عملیات</th>
        </tr>
    </thead>
    <tbody>
    @forelse($transactions as $t)
        <tr>
            <td>{{ \App\Helpers\JalaliHelper::toJalali($t->date) }}</td>
            <td>
                @if($t->type == 'income')
                    <span class="badge bg-success">دخل</span>
                @else
                    <span class="badge bg-danger">خرج</span>
                @endif
            </td>
            <td>{{ $t->category }}</td>
            <td>
                {{ number_format($t->amount, $t->currency === 'USD' ? 2 : 0) }}
                <span class="badge bg-secondary">{{ $t->currency ?? 'AFN' }}</span>
            </td>
            <td>{{ number_format($t->afn_equivalent) }}</td>
            <td>{{ $t->description }}</td>
            <td>{{ $t->worker->full_name ?? '-' }}</td>
            <td>
                @if($t->project)
                    <a href="{{ route('projects.show', $t->project) }}">{{ $t->project->name }}</a>
                @else
                    -
                @endif
            </td>
            <td>
                @if($t->payroll_period)
                    <span class="text-muted">ثبت معاش؛ حذف مستقیم بسته است</span>
                @else
                <form action="{{ route('accounting.destroy', $t) }}" method="POST" onsubmit="return confirm('حذف شود؟')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">حذف</button>
                </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="9" class="text-center text-muted">تراکنشی ثبت نشده است.</td></tr>
    @endforelse
    </tbody>
</table>
</div>

{{ $transactions->links() }}

<script>
const currencySelect = document.getElementById('currency_select');
const rateField = document.getElementById('exchange_rate_field');
function toggleRateField() {
    rateField.style.display = currencySelect.value === 'USD' ? 'block' : 'none';
}
currencySelect.addEventListener('change', toggleRateField);
toggleRateField();
</script>
@endsection
