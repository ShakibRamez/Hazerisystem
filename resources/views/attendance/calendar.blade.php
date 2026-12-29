@extends('layouts.app')
@section('content')
@php $canCorrectAttendance = auth()->user()->isAdmin(); @endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>تقویم ماهانه حاضری</h3>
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
</div>

<div class="alert alert-info py-2">
    <i class="bi bi-info-circle"></i>
    برای ثبت وضعیت روزهای خالی، روی خانه کلیک کنید. اصلاح یا پاک کردن وضعیت ثبت‌شده فقط برای مدیر سیستم مجاز است.
    تغییر بلافاصله ذخیره می‌شود. ماه <strong>{{ $monthName }} {{ $jy }}</strong>
</div>

<div class="table-responsive">
<table class="table table-bordered bg-white text-center" style="font-size: 12px;">
    <thead class="table-dark">
        <tr>
            <th style="min-width:150px; text-align:right;">کارگر</th>
            @for($d = 1; $d <= $daysInMonth; $d++)
                <th style="min-width:46px; padding:4px;">{{ $d }}</th>
            @endfor
        </tr>
    </thead>
    <tbody>
    @forelse($workers as $worker)
        <tr>
            <td style="text-align:right; font-weight:600;">{{ $worker->full_name }} {{ $worker->nickname }}</td>
            @for($d = 1; $d <= $daysInMonth; $d++)
                @php
                    $status = $matrix[$worker->id][$d] ?? '';
                    $gregorianDate = $startGregorian->copy()->addDays($d - 1)->format('Y-m-d');
                    $bg = match($status) {
                        'present' => '#198754', 'half' => '#ffc107', 'absent' => '#dc3545', default => '#f1f1f1'
                    };
                    $fg = in_array($status, ['present','absent']) ? 'white' : 'black';
                @endphp
                <td style="padding:2px; width:46px;">
                    <select class="att-select" data-worker="{{ $worker->id }}" data-gdate="{{ $gregorianDate }}"
                        data-saved-status="{{ $status === '' ? 'clear' : $status }}"
                        {{ $status !== '' && ! $canCorrectAttendance ? 'disabled' : '' }}
                        style="width:100%; border:none; text-align:center; font-size:12px; font-weight:600; border-radius:4px; padding:4px 2px;
                        background-color: {{ $bg }}; color: {{ $fg }};">
                        <option value="clear" {{ $status === '' ? 'selected' : '' }}>—</option>
                        <option value="present" {{ $status === 'present' ? 'selected' : '' }}>✓ حاضر</option>
                        <option value="half" {{ $status === 'half' ? 'selected' : '' }}>½ نیم‌روز</option>
                        <option value="absent" {{ $status === 'absent' ? 'selected' : '' }}>✗ غایب</option>
                    </select>
                </td>
            @endfor
        </tr>
    @empty
        <tr><td colspan="{{ $daysInMonth + 1 }}" class="text-muted">کارگری یافت نشد.</td></tr>
    @endforelse
    </tbody>
</table>
</div>

<div class="d-flex gap-3 small text-muted">
    <span><span style="display:inline-block;width:12px;height:12px;background:#198754;"></span> حاضر</span>
    <span><span style="display:inline-block;width:12px;height:12px;background:#ffc107;"></span> نیم‌روز</span>
    <span><span style="display:inline-block;width:12px;height:12px;background:#dc3545;"></span> غایب</span>
    <span><span style="display:inline-block;width:12px;height:12px;background:#f1f1f1;border:1px solid #ccc;"></span> پاک/ثبت‌نشده</span>
</div>

<script>
const colors = { present: '#198754', half: '#ffc107', absent: '#dc3545', clear: '#f1f1f1' };
const textColor = { present: 'white', half: 'black', absent: 'white', clear: 'black' };

document.querySelectorAll('.att-select').forEach(sel => {
    sel.addEventListener('change', function () {
        const status = this.value;
        const previousStatus = this.dataset.savedStatus;
        const applyStatus = value => {
            this.style.backgroundColor = colors[value];
            this.style.color = textColor[value];
        };
        applyStatus(status);

        fetch('{{ route("attendance.toggle") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                worker_id: this.dataset.worker,
                gregorian_date: this.dataset.gdate,
                status: status
            })
        })
        .then(r => {
            if (!r.ok) throw new Error('save failed');
            this.dataset.savedStatus = status;
        })
        .catch(() => {
            this.value = previousStatus;
            applyStatus(previousStatus);
            alert('ذخیره نشد — لطفاً دوباره تلاش کنید (ممکن است نشست شما منقضی شده باشد).');
        });
    });
});
</script>
@endsection
