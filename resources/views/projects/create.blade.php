@extends('layouts.app')
@section('content')
<h3 class="mb-3">{{ isset($project) ? 'ویرایش پروژه' : 'ثبت پروژه جدید' }}</h3>

<div class="card">
<div class="card-body">
<form action="{{ isset($project) ? route('projects.update', $project) : route('projects.store') }}" method="POST">
    @csrf
    @if(isset($project)) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">نام پروژه</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $project->name ?? '') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">توضیحات (اختیاری)</label>
        <textarea name="description" class="form-control" rows="2">{{ old('description', $project->description ?? '') }}</textarea>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">تاریخ شروع (شمسی، اختیاری)</label>
            <input type="text" name="jalali_start" class="form-control" placeholder="۱۴۰۵/۰۴/۰۱"
                value="{{ old('jalali_start', isset($project) && $project->start_date ? \App\Helpers\JalaliHelper::toJalali($project->start_date) : '') }}">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">تاریخ پایان (شمسی، اختیاری)</label>
            <input type="text" name="jalali_end" class="form-control" placeholder="۱۴۰۵/۰۶/۳۰"
                value="{{ old('jalali_end', isset($project) && $project->end_date ? \App\Helpers\JalaliHelper::toJalali($project->end_date) : '') }}">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">بودجه تخمینی (اختیاری، افغانی)</label>
        <input type="number" step="0.01" name="budget" class="form-control" value="{{ old('budget', $project->budget ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">وضعیت</label>
        <select name="status" class="form-select">
            <option value="active" {{ old('status', $project->status ?? 'active') == 'active' ? 'selected' : '' }}>در حال اجرا</option>
            <option value="paused" {{ old('status', $project->status ?? '') == 'paused' ? 'selected' : '' }}>متوقف‌شده</option>
            <option value="completed" {{ old('status', $project->status ?? '') == 'completed' ? 'selected' : '' }}>تکمیل‌شده</option>
        </select>
    </div>

    <button class="btn btn-primary">ذخیره</button>
    <a href="{{ route('projects.index') }}" class="btn btn-secondary">انصراف</a>
</form>
</div>
</div>
@endsection
