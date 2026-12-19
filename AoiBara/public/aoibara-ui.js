(() => {
    const menu = document.querySelector('[data-menu-toggle]');
    const nav = document.querySelector('[data-main-nav]');
    if (menu && nav) {
        menu.addEventListener('click', () => {
            const open = nav.classList.toggle('open');
            menu.setAttribute('aria-expanded', String(open));
        });
        nav.addEventListener('click', (event) => {
            if (event.target.closest('a')) {
                nav.classList.remove('open');
                menu.setAttribute('aria-expanded', 'false');
            }
        });
    }
    const filter = document.querySelector('[data-filter-toggle]');
    const panel = document.querySelector('[data-filter-panel]');
    if (filter && panel) filter.addEventListener('click', () => {
        const open = panel.classList.toggle('is-open');
        filter.setAttribute('aria-expanded', String(open));
    });
    const admin = document.querySelector('[data-admin-menu-toggle]');
    const sidebar = document.querySelector('[data-admin-sidebar]');
    if (admin && sidebar) admin.addEventListener('click', () => {
        const open = sidebar.classList.toggle('is-open');
        admin.setAttribute('aria-expanded', String(open));
    });
    const article = document.querySelector('[data-reader-article]');
    const copy = document.querySelector('[data-reader-copy]');
    const theme = document.querySelector('[data-reader-theme]');
    if (article && copy) {
        let size = 20;
        let light = false;
        const apply = () => {
            copy.style.fontSize = size + 'px';
            article.classList.toggle('is-light', light);
            if (theme) {
                theme.textContent = light ? 'Nền tối' : 'Nền sáng';
                theme.setAttribute('aria-pressed', String(light));
            }
        };
        document.querySelectorAll('[data-reader-font]').forEach((button) => button.addEventListener('click', () => {
            size = Math.min(28, Math.max(16, size + (button.dataset.readerFont === 'up' ? 1 : -1)));
            apply();
        }));
        theme?.addEventListener('click', () => { light = !light; apply(); });
        apply();
    }
})();

(() => {
    const sidebar = document.querySelector('[data-admin-sidebar]');
    const toggle = document.querySelector('[data-admin-menu-toggle]');
    if (!sidebar || !toggle) return;
    function closeMenu() {
        if (!sidebar.classList.contains('is-open')) return;
        sidebar.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
    }
    sidebar.querySelector('[data-admin-menu-close]')?.addEventListener('click', closeMenu);
    document.addEventListener('keydown', event => { if (event.key === 'Escape') closeMenu(); });
})();
