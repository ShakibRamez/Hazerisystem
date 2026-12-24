@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>حاضری روزانه</h3>
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="date" value="{{ $jalaliDate }}" class="form-control" placeholder="۱۴۰۵/۰۴/۱۵" style="width:140px;">
        <button class="btn btn-outline-secondary">نمایش</button>
    </form>
</div>

<form action="{{ route('attendance.store') }}" method="POST">
    @csrf
    <input type="hidden" name="jalali_date" value="{{ $jalaliDate }}">

    <div class="table-responsive">
    <table class="table table-bordered bg-white align-middle">
        <thead class="table-dark">
            <tr>
                <th>آیدی</th>
                <th>نام کارگر</th>
                <th>تخلص</th>
                <th class="text-center">حاضر ✓</th>
                <th class="text-center">غایب ✗</th>
                <th class="text-center">نیم روز ◐</th>
                <th class="text-center">پاک / ثبت‌نشده</th>
            </tr>
        </thead>
        <tbody>
        @forelse($workers as $worker)
            @php $current = $existing[$worker->id] ?? null; @endphp
            <tr>
                <td>{{ $worker->id }}</td>
                <td>{{ $worker->full_name }}</td>
                <td>{{ $worker->nickname }}</td>
                <td class="text-center">
                    <input type="radio" name="status[{{ $worker->id }}]" value="present" class="form-check-input" {{ $current === 'present' ? 'checked' : '' }}>
                </td>
                <td class="text-center">
                    <input type="radio" name="status[{{ $worker->id }}]" value="absent" class="form-check-input" {{ $current === 'absent' ? 'checked' : '' }}>
                </td>
                <td class="text-center">
                    <input type="radio" name="status[{{ $worker->id }}]" value="half" class="form-check-input" {{ $current === 'half' ? 'checked' : '' }}>
                </td>
                <td class="text-center">
                    <input type="radio" name="status[{{ $worker->id }}]" value="clear" class="form-check-input" {{ $current === null ? 'checked' : '' }}>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">هیچ کارگر فعالی یافت نشد.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>

    <button class="btn btn-success">ذخیره حاضری روز {{ $jalaliDate }}</button>
</form>
@endsection
