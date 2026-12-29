@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>گزارش ماهانه حاضری و معاش</h3>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex gap-2">
            <select name="jm" class="form-select">
                @foreach(\App\Helpers\JalaliHelper::$monthNames as $num => $name)
                    <option value="{{ $num }}" {{ $num == $jm ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
            <select name="jy" class="form-select">
                @for($y = $jy - 3; $y <= $jy + 1; $y++)
                    <option value="{{ $y }}" {{ $y == $jy ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button class="btn btn-outline-secondary">نمایش</button>
        </form>
        <a href="{{ route('export.salary-excel', ['jy' => $jy, 'jm' => $jm]) }}" class="btn btn-outline-success">📥 Excel</a>
        <a href="{{ route('export.salary-pdf', ['jy' => $jy, 'jm' => $jm]) }}" class="btn btn-outline-danger" target="_blank">📄 PDF</a>
    </div>
</div>

<p class="text-muted">گزارش ماه <strong>{{ $monthName }} {{ $jy }}</strong></p>

<div class="table-responsive">
<table class="table table-bordered bg-white align-middle">
    <thead class="table-dark">
        <tr>
            <th>کارگر</th>
            <th>نوع حقوق</th>
            <th>روز حاضر</th>
            <th>نیم روز</th>
            <th>روز غایب</th>
            <th>معاش ناخالص</th>
            <th>کسر پیش‌پرداخت</th>
            <th>معاش خالص (افغانی)</th>
            <th>عملیات</th>
        </tr>
    </thead>
    <tbody>
    @forelse($report as $row)
        <tr>
            <td>{{ $row['worker']->full_name }} {{ $row['worker']->nickname }}</td>
            <td>{{ $row['worker']->salary_type === 'fixed' ? 'ثابت' : 'روزمزد' }}</td>
            <td>{{ $row['present'] }}</td>
            <td>{{ $row['half'] }}</td>
            <td>{{ $row['absent'] }}</td>
            <td>{{ number_format($row['gross']) }}</td>
            <td class="text-danger">{{ $row['advance'] > 0 ? '-' . number_format($row['advance']) : '-' }}</td>
            <td><strong>{{ number_format($row['net']) }}</strong></td>
            <td>
                @if($row['paid'])
                    <span class="badge bg-success">ثبت‌شده</span>
                @else
                <form action="{{ route('attendance.pay-salary') }}" method="POST" onsubmit="return confirm('ثبت این معاش در حسابداری؟')">
                    @csrf
                    <input type="hidden" name="worker_id" value="{{ $row['worker']->id }}">
                    <input type="hidden" name="jy" value="{{ $jy }}">
                    <input type="hidden" name="jm" value="{{ $jm }}">
                    <button class="btn btn-sm btn-outline-success">ثبت در حسابداری</button>
                </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="9" class="text-center text-muted">کارگری یافت نشد.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
