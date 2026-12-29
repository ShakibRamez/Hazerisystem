// بستن خودکار پیام‌های موفقیت بعد از چند ثانیه
document.addEventListener('DOMContentLoaded', function () {
    const locale = document.documentElement.lang;
    const dictionary = window.hazeriTranslations && window.hazeriTranslations[locale];

    if (dictionary) {
        const translate = value => {
            if (dictionary[value]) return dictionary[value];

            const dynamicPrefix = Object.keys(dictionary)
                .filter(key => key.endsWith(' ') && value.startsWith(key.trimEnd() + ' '))
                .sort((left, right) => right.length - left.length)[0];
            if (dynamicPrefix) {
                return dictionary[dynamicPrefix].trimEnd() + value.slice(dynamicPrefix.trimEnd().length);
            }

            const monthAndYear = value.match(/^(.+?)\s+(\d{3,4})$/);
            if (monthAndYear && dictionary[monthAndYear[1]]) {
                return `${dictionary[monthAndYear[1]]} ${monthAndYear[2]}`;
            }

            return value;
        };
        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
        let textNode;

        while ((textNode = walker.nextNode())) {
            if (textNode.parentElement.closest('script, style, noscript')) continue;

            const original = textNode.nodeValue;
            const trimmed = original.trim();
            const translated = translate(trimmed);
            if (translated !== trimmed) {
                textNode.nodeValue = original.replace(trimmed, translated);
            }
        }

        document.querySelectorAll('[placeholder], [title], [aria-label], [data-label]').forEach(element => {
            ['placeholder', 'title', 'aria-label', 'data-label'].forEach(attribute => {
                const value = element.getAttribute(attribute);
                if (value) element.setAttribute(attribute, translate(value));
            });
        });

        if (document.title && dictionary[document.title]) {
            document.title = dictionary[document.title];
        }

        const nativeConfirm = window.confirm.bind(window);
        window.confirm = message => nativeConfirm(translate(message));
        const nativeAlert = window.alert.bind(window);
        window.alert = message => nativeAlert(translate(message));
    }

    const themeToggle = document.querySelector('.theme-toggle');
    const setTheme = theme => {
        document.documentElement.dataset.theme = theme;
        localStorage.setItem('hazeri-theme', theme);
        if (themeToggle) {
            const dark = theme === 'dark';
            themeToggle.querySelector('i').className = dark ? 'bi bi-sun' : 'bi bi-moon-stars';
            themeToggle.setAttribute('aria-pressed', dark ? 'true' : 'false');
        }
    };
    setTheme(document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light');
    themeToggle?.addEventListener('click', () => {
        setTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark');
    });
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
