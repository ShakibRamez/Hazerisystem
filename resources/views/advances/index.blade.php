@extends('layouts.app')
@section('content')
<h3 class="mb-3">پیش‌پرداخت / قرض کارگران</h3>

<div class="card mb-4">
<div class="card-body">
<h5>ثبت پیش‌پرداخت جدید</h5>
<form action="{{ route('advances.store') }}" method="POST" class="row g-2">
    @csrf
    <div class="col-md-3">
        <select name="worker_id" class="form-select" required>
            <option value="">انتخاب کارگر</option>
            @foreach($workers as $w)
                <option value="{{ $w->id }}">{{ $w->full_name }} {{ $w->nickname }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <input type="number" step="0.01" name="amount" class="form-control" placeholder="مبلغ" required>
    </div>
    <div class="col-md-2">
        <input type="text" name="jalali_date" class="form-control" placeholder="۱۴۰۵/۰۴/۱۵" value="{{ \App\Helpers\JalaliHelper::toJalali(now()) }}" required>
    </div>
    <div class="col-md-3">
        <input type="text" name="note" class="form-control" placeholder="توضیحات (اختیاری)">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">ثبت</button>
    </div>
</form>
</div>
</div>

<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>کارگر</th>
            <th>مبلغ اصلی</th>
            <th>مانده</th>
            <th>تاریخ (شمسی)</th>
            <th>توضیحات</th>
            <th>وضعیت</th>
            <th>عملیات</th>
        </tr>
    </thead>
    <tbody>
    @forelse($advances as $a)
        <tr>
            <td>{{ $a->worker->full_name ?? '-' }} {{ $a->worker->nickname ?? '' }}</td>
            <td>{{ number_format($a->amount) }}</td>
            <td>{{ number_format($a->remaining_amount) }}</td>
            <td>{{ \App\Helpers\JalaliHelper::toJalali($a->date) }}</td>
            <td>{{ $a->note }}</td>
            <td>
                @if($a->is_settled)
                    <span class="badge bg-success">تسویه‌شده</span>
                @else
                    <span class="badge bg-warning text-dark">در انتظار کسر از معاش</span>
                @endif
            </td>
            <td>
                @if(!$a->is_settled)
                <form action="{{ route('advances.settle', $a) }}" method="POST" class="d-inline">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm btn-outline-success">علامت تسویه</button>
                </form>
                @endif
                <form action="{{ route('advances.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('حذف شود؟')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">حذف</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">پیش‌پرداختی ثبت نشده است.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $advances->links() }}
@endsection
