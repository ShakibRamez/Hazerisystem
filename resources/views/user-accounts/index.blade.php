@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>مدیریت حساب‌های سیستم</h3>
    <a href="{{ route('user-accounts.create') }}" class="btn btn-primary">ساخت حساب جدید</a>
</div>

<div class="alert alert-info">رمز فعلی هیچ حسابی نمایش داده نمی‌شود. برای تغییر رمز، حساب را ویرایش کن و رمز جدید وارد کن.</div>

<div class="table-responsive">
<table class="table table-bordered table-hover align-middle account-table">
    <thead class="table-dark">
        <tr><th>نام</th><th>ایمیل</th><th>نقش</th><th>وضعیت</th><th>عملیات</th></tr>
    </thead>
    <tbody>
    @forelse($users as $user)
        <tr>
            <td data-label="نام">{{ $user->name }}</td>
            <td data-label="ایمیل">{{ $user->email }}</td>
            <td data-label="نقش">{{ $user->role === 'admin' ? 'مدیر' : 'مسئول حاضری' }}</td>
            <td data-label="وضعیت">
                <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-secondary' }}">
                    {{ $user->is_active ? 'فعال' : 'غیرفعال' }}
                </span>
            </td>
            <td data-label="عملیات">
                <div class="account-actions">
                    <a href="{{ route('user-accounts.edit', $user) }}" class="btn btn-sm btn-outline-primary">ویرایش / تغییر رمز</a>
                    @if(!$user->is(auth()->user()))
                    <form action="{{ route('user-accounts.status', $user) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-secondary">{{ $user->is_active ? 'غیرفعال‌سازی' : 'فعال‌سازی' }}</button>
                    </form>
                    <form action="{{ route('user-accounts.destroy', $user) }}" method="POST" onsubmit="return confirm('این حساب حذف شود؟')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">حذف</button>
                    </form>
                    @else
                        <span class="small text-muted align-self-center">حساب فعلی شما</span>
                    @endif
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">حسابی ثبت نشده است.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
