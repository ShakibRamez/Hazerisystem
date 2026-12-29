// بستن خودکار پیام‌های موفقیت بعد از چند ثانیه
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert-success');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    const toggle = document.querySelector('.mobile-menu-toggle');
    const sidebar = document.querySelector('.sidebar');
    const backdrop = document.querySelector('.sidebar-backdrop');

    if (toggle && sidebar && backdrop) {
        const closeMenu = () => {
            sidebar.classList.remove('sidebar-open');
            backdrop.classList.remove('active');
            toggle.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('menu-open');
        };

        toggle.addEventListener('click', function () {
            const isOpen = sidebar.classList.toggle('sidebar-open');
            backdrop.classList.toggle('active', isOpen);
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            document.body.classList.toggle('menu-open', isOpen);
        });

        backdrop.addEventListener('click', closeMenu);
        sidebar.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
        window.addEventListener('resize', () => {
            if (window.matchMedia('(min-width: 992px)').matches) closeMenu();
        });
    }
});
