@extends('layouts.app')
@section('content')
<h3 class="mb-3">{{ isset($worker) ? 'ویرایش کارگر' : 'ثبت کارگر جدید' }}</h3>

<div class="card">
<div class="card-body">
<form action="{{ isset($worker) ? route('workers.update', $worker) : route('workers.store') }}" method="POST">
    @csrf
    @if(isset($worker)) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">نام کارگر</label>
        <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $worker->full_name ?? '') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">نام پدر</label>
        <input type="text" name="father_name" class="form-control" value="{{ old('father_name', $worker->father_name ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">تخلص</label>
        <input type="text" name="nickname" class="form-control" value="{{ old('nickname', $worker->nickname ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label d-block">نوع حقوق</label>
        <div class="btn-group" role="group">
            <input type="radio" class="btn-check" name="salary_type" id="type_fixed" value="fixed"
                {{ old('salary_type', $worker->salary_type ?? 'fixed') == 'fixed' ? 'checked' : '' }}>
            <label class="btn btn-outline-primary" for="type_fixed">حقوق ثابت ماهانه</label>

            <input type="radio" class="btn-check" name="salary_type" id="type_daily" value="daily"
                {{ old('salary_type', $worker->salary_type ?? '') == 'daily' ? 'checked' : '' }}>
            <label class="btn btn-outline-primary" for="type_daily">روزمزد (بر اساس حاضری)</label>
        </div>
        <div class="form-text">این تنظیم و مبلغ آن هر زمان قابل تغییر است — کافیست دوباره کارگر را ویرایش کنید.</div>
    </div>

    <div class="mb-3" id="fixed_field">
        <label class="form-label">مبلغ حقوق ثابت ماهانه (افغانی)</label>
        <input type="number" step="0.01" name="monthly_salary" class="form-control" value="{{ old('monthly_salary', $worker->monthly_salary ?? 0) }}">
    </div>

    <div class="mb-3" id="daily_field" style="display:none;">
        <label class="form-label">مزد روزانه (افغانی)</label>
        <input type="number" step="0.01" name="daily_wage" class="form-control" value="{{ old('daily_wage', $worker->daily_wage ?? 0) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">شماره تماس</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $worker->phone ?? '') }}">
    </div>

    @if(isset($worker))
    <div class="mb-3 form-check">
        <input type="checkbox" name="is_active" class="form-check-input" id="is_active" {{ $worker->is_active ? 'checked' : '' }}>
        <label class="form-check-label" for="is_active">کارگر فعال است</label>
    </div>
    @endif

    <button class="btn btn-primary">ذخیره</button>
    <a href="{{ route('workers.index') }}" class="btn btn-secondary">انصراف</a>
</form>
</div>
</div>

<script>
function toggleSalaryFields() {
    const isFixed = document.getElementById('type_fixed').checked;
    document.getElementById('fixed_field').style.display = isFixed ? 'block' : 'none';
    document.getElementById('daily_field').style.display = isFixed ? 'none' : 'block';
}
document.getElementById('type_fixed').addEventListener('change', toggleSalaryFields);
document.getElementById('type_daily').addEventListener('change', toggleSalaryFields);
toggleSalaryFields();
</script>
@endsection
