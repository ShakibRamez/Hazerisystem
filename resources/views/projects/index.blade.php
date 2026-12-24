@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>پروژه‌ها</h3>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">+ پروژه جدید</a>
</div>

<div class="row g-3">
@forelse($projects as $project)
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <h5>{{ $project->name }}</h5>
                    <span class="badge {{ $project->status === 'active' ? 'bg-success' : ($project->status === 'completed' ? 'bg-secondary' : 'bg-warning text-dark') }}">
                        {{ $project->status_label }}
                    </span>
                </div>
                <p class="text-muted small mb-2">{{ $project->description }}</p>

                <div class="row text-center g-2 mb-2">
                    <div class="col-4">
                        <div class="small text-muted">دخل</div>
                        <div class="text-success fw-bold">{{ number_format($project->total_income) }}</div>
                    </div>
                    <div class="col-4">
                        <div class="small text-muted">خرج</div>
                        <div class="text-danger fw-bold">{{ number_format($project->total_expense) }}</div>
                    </div>
                    <div class="col-4">
                        <div class="small text-muted">سود/زیان</div>
                        <div class="fw-bold {{ $project->profit >= 0 ? 'text-primary' : 'text-danger' }}">{{ number_format($project->profit) }}</div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-primary">جزئیات و تراکنش‌ها</a>
                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-secondary">ویرایش</a>
                    <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('حذف شود؟ (تراکنش‌های ثبت‌شده حذف نمی‌شوند)')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">حذف</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@empty
    <p class="text-muted">هنوز پروژه‌ای ثبت نشده است.</p>
@endforelse
</div>
@endsection
