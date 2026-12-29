@extends('layouts.app')
@section('content')
<h3 class="mb-3">{{ $user->exists ? 'ویرایش حساب کاربری' : 'ساخت حساب کاربری' }}</h3>

<div class="card">
<div class="card-body">
<form action="{{ $user->exists ? route('user-accounts.update', $user) : route('user-accounts.store') }}" method="POST">
    @csrf
    @if($user->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">نام</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required maxlength="255">
    </div>
    <div class="mb-3">
        <label class="form-label">ایمیل ورود</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required maxlength="255">
    </div>
    <div class="mb-3">
        <label class="form-label">نقش</label>
        @if($user->exists && $user->is(auth()->user()))
            <input type="hidden" name="role" value="{{ $user->role }}">
            <input type="text" class="form-control" value="{{ $user->role === 'admin' ? 'مدیر' : 'مسئول حاضری' }}" disabled>
            <div class="form-text">برای جلوگیری از قفل شدن دسترسی، نقش حساب فعلی قابل تغییر نیست.</div>
        @else
            <select name="role" class="form-select" required>
                <option value="manager" {{ old('role', $user->role ?: 'manager') === 'manager' ? 'selected' : '' }}>مسئول حاضری</option>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>مدیر سیستم</option>
            </select>
        @endif
    </div>
    <div class="mb-3">
        <label class="form-label">{{ $user->exists ? 'رمز جدید (اختیاری)' : 'رمز عبور' }}</label>
        <input type="password" name="password" class="form-control" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}>
        <div class="form-text">{{ $user->exists ? 'برای حفظ رمز فعلی، این بخش را خالی بگذار. رمز جدید حداقل ۱۲ کاراکتر باشد.' : 'رمز باید حداقل ۱۲ کاراکتر باشد.' }}</div>
    </div>
    <div class="mb-3">
        <label class="form-label">تکرار رمز عبور</label>
        <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}>
    </div>

    <button class="btn btn-primary">ذخیره</button>
    <a href="{{ route('user-accounts.index') }}" class="btn btn-secondary">انصراف</a>
</form>
</div>
</div>
@endsection
