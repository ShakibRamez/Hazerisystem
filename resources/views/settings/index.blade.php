@extends('layouts.app')
@section('content')
<h3 class="mb-3">تنظیمات سیستم</h3>

<div class="card">
<div class="card-body">
<h5 class="mb-3">اطلاعات کسب‌وکار</h5>
<p class="text-muted small">این اطلاعات در نام سیستم (سایدبار، صفحه ورود) و سربرگ گزارش‌های PDF استفاده می‌شود.</p>

<form action="{{ route('settings.update') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">نام سیستم / کسب‌وکار</label>
        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $companyName) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">شماره تماس (اختیاری)</label>
        <input type="text" name="company_phone" class="form-control" value="{{ old('company_phone', $companyPhone) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">آدرس (اختیاری)</label>
        <input type="text" name="company_address" class="form-control" value="{{ old('company_address', $companyAddress) }}">
    </div>
    <button class="btn btn-primary">ذخیره تنظیمات</button>
</form>
</div>
</div>
@endsection
