@extends('layouts.app')
@section('content')
<h3 class="mb-3">مدیریت بک‌آپ</h3>

<div class="alert alert-info">
    بک‌آپ خودکار هر شب ساعت ۱۱ به صورت خودکار گرفته می‌شود (نیاز به فعال بودن Scheduler دارد — به فایل راهنما مراجعه کنید).
    همچنین در هر زمان می‌توانید بک‌آپ دستی بگیرید.
</div>

<form action="{{ route('backup.manual') }}" method="POST" class="mb-4">
    @csrf
    <button class="btn btn-primary">📥 گرفتن بک‌آپ دستی همین الان</button>
</form>

<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>نام فایل</th>
            <th>حجم</th>
            <th>تاریخ ایجاد</th>
            <th>عملیات</th>
        </tr>
    </thead>
    <tbody>
    @forelse($files as $f)
        <tr>
            <td>{{ $f['name'] }}</td>
            <td>{{ $f['size'] }}</td>
            <td>{{ $f['date'] }}</td>
            <td><a href="{{ route('backup.download', $f['name']) }}" class="btn btn-sm btn-outline-primary">دانلود</a></td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">هنوز بک‌آپی گرفته نشده است.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
