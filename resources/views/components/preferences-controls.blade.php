<div class="preferences-controls">
    <form action="{{ route('locale.update') }}" method="POST" class="language-form">
        @csrf
        <label class="visually-hidden" for="language-select">{{ app()->getLocale() === 'en' ? 'Language' : (app()->getLocale() === 'ps' ? 'ژبه' : 'زبان') }}</label>
        <select id="language-select" name="locale" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="fa" {{ app()->getLocale() === 'fa' ? 'selected' : '' }}>فارسی</option>
            <option value="ps" {{ app()->getLocale() === 'ps' ? 'selected' : '' }}>پښتو</option>
            <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>English</option>
        </select>
    </form>
    <button class="theme-toggle" type="button" aria-label="{{ app()->getLocale() === 'en' ? 'Switch color theme' : (app()->getLocale() === 'ps' ? 'د رنګ بڼه بدله کړئ' : 'تغییر حالت رنگ') }}">
        <i class="bi bi-moon-stars" aria-hidden="true"></i>
        <span>{{ app()->getLocale() === 'en' ? 'Theme' : (app()->getLocale() === 'ps' ? 'بڼه' : 'پوسته') }}</span>
    </button>
</div>
