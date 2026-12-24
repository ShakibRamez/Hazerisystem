@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>لیست کارگران</h3>
    <a href="{{ route('workers.create') }}" class="btn btn-primary">+ ثبت کارگر جدید</a>
</div>

<div class="table-responsive">
<table class="table table-bordered table-hover bg-white">
    <thead class="table-dark">
        <tr>
            <th>آیدی</th>
            <th>نام</th>
            <th>نام پدر</th>
            <th>تخلص</th>
            <th>نوع حقوق</th>
            <th>مبلغ (افغانی)</th>
            <th>تلفن</th>
            <th>وضعیت</th>
            <th>عملیات</th>
        </tr>
    </thead>
    <tbody>
        @forelse($workers as $worker)
        <tr>
            <td>{{ $worker->id }}</td>
            <td>{{ $worker->full_name }}</td>
            <td>{{ $worker->father_name }}</td>
            <td>{{ $worker->nickname }}</td>
            <td>
                @if($worker->salary_type === 'fixed')
                    <span class="badge bg-info text-dark">ثابت</span>
                @else
                    <span class="badge bg-secondary">روزمزد</span>
                @endif
            </td>
            <td>{{ number_format($worker->salary_type === 'fixed' ? $worker->monthly_salary : $worker->daily_wage) }}</td>
            <td>{{ $worker->phone }}</td>
            <td>
                @if($worker->is_active)
                    <span class="badge bg-success">فعال</span>
                @else
                    <span class="badge bg-secondary">غیرفعال</span>
                @endif
            </td>
            <td>
                <a href="{{ route('workers.edit', $worker) }}" class="btn btn-sm btn-outline-primary">ویرایش</a>
                <form action="{{ route('workers.destroy', $worker) }}" method="POST" class="d-inline" onsubmit="return confirm('آیا مطمئن هستید؟')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">حذف</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="9" class="text-center text-muted">هیچ کارگری ثبت نشده است.</td></tr>
        @endforelse
    </tbody>
</table>
</div>

{{ $workers->links() }}
@endsection
