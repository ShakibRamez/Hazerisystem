<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سیستم حاضری و حسابداری کارگران</title>
    <script>
        document.documentElement.dataset.theme = localStorage.getItem('hazeri-theme') || 'light';
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ app()->getLocale() === 'en' ? '' : '.rtl' }}.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="{{ asset('js/translations.js') }}?v={{ filemtime(public_path('js/translations.js')) }}"></script>
    <link href="{{ asset('css/custom.css') }}?v={{ filemtime(public_path('css/custom.css')) }}" rel="stylesheet">
</head>
<body>
<div class="app-wrapper">
    <button class="mobile-menu-toggle" type="button" aria-label="باز کردن منوی سایت" aria-expanded="false">
        <i class="bi bi-list"></i>
    </button>
    <div class="sidebar-backdrop"></div>

    <aside class="sidebar" id="app-sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-buildings"></i>
            <span>{{ \App\Models\Setting::get('company_name', 'سیستم کارگران') }}</span>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> داشبورد
            </a>
            <a href="{{ route('workers.index') }}" class="{{ request()->routeIs('workers.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> کارگران
            </a>
            <a href="{{ route('attendance.calendar') }}" class="{{ request()->routeIs('attendance.calendar') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> تقویم حاضری
            </a>
            <a href="{{ route('attendance.index') }}" class="{{ request()->routeIs('attendance.index') ? 'active' : '' }}">
                <i class="bi bi-check2-square"></i> حاضری روزانه
            </a>
            <a href="{{ route('attendance.report') }}" class="{{ request()->routeIs('attendance.report') ? 'active' : '' }}">
                <i class="bi bi-graph-up"></i> گزارش معاش
            </a>
            <a href="{{ route('advances.index') }}" class="{{ request()->routeIs('advances.*') ? 'active' : '' }}">
                <i class="bi bi-cash-coin"></i> پیش‌پرداخت
            </a>
            <a href="{{ route('accounting.index') }}" class="{{ request()->routeIs('accounting.*') ? 'active' : '' }}">
                <i class="bi bi-wallet2"></i> حسابداری
            </a>
            <a href="{{ route('projects.index') }}" class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">
                <i class="bi bi-kanban"></i> پروژه‌ها
            </a>
            <a href="{{ route('exchange.index') }}" class="{{ request()->routeIs('exchange.*') ? 'active' : '' }}">
                <i class="bi bi-currency-exchange"></i> صرافی
            </a>
            <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i> گزارش‌ها
            </a>
            @auth
                @if(auth()->user()->isAdmin())
                <a href="{{ route('backup.index') }}" class="{{ request()->routeIs('backup.*') ? 'active' : '' }}">
                    <i class="bi bi-cloud-arrow-down"></i> بک‌آپ
                </a>
                <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i> تنظیمات
                </a>
                <a href="{{ route('user-accounts.index') }}" class="{{ request()->routeIs('user-accounts.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> مدیریت حساب‌ها
                </a>
                @endif
            @endauth
        </nav>

        @auth
        <div class="sidebar-user">
            <div class="user-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role === 'admin' ? 'مدیر سیستم' : 'مسئول حاضری' }}</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn-logout"><i class="bi bi-box-arrow-left"></i> خروج</button>
        </form>
        @include('components.preferences-controls')
        @endauth
    </aside>

    <main class="main-content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/custom.js') }}?v={{ filemtime(public_path('js/custom.js')) }}"></script>
</body>
</html>
