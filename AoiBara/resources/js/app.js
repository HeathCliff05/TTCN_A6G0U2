const menuButton = document.querySelector('[data-menu-toggle]');
const mainNav = document.querySelector('[data-main-nav]');

if (menuButton && mainNav) {
    menuButton.addEventListener('click', () => {
        const isOpen = menuButton.getAttribute('aria-expanded') === 'true';

        menuButton.setAttribute('aria-expanded', String(!isOpen));
        menuButton.setAttribute('aria-label', isOpen ? 'Mở menu điều hướng' : 'Đóng menu điều hướng');
        mainNav.classList.toggle('open', !isOpen);
    });

    mainNav.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            mainNav.classList.remove('open');
            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', 'Mở menu điều hướng');
        }
    });
}

const filterToggle = document.querySelector('[data-filter-toggle]');
const filterPanel = document.querySelector('[data-filter-panel]');

if (filterToggle && filterPanel) {
    filterToggle.addEventListener('click', () => {
        const isOpen = filterToggle.getAttribute('aria-expanded') === 'true';

        filterToggle.setAttribute('aria-expanded', String(!isOpen));
        filterPanel.classList.toggle('is-open', !isOpen);
    });
}

document.querySelectorAll('[data-auto-submit]').forEach((control) => {
    control.addEventListener('change', () => control.form?.requestSubmit());
});

document.querySelectorAll('[data-filter-form]').forEach((form) => {
    form.addEventListener('change', (event) => {
        if (event.target.matches('input[type="radio"], input[type="checkbox"]')) {
            form.requestSubmit();
        }
    });
});

const demoToast = document.querySelector('[data-demo-toast]');
let toastTimer;

function showDemoToast(message) {
    if (!demoToast) return;
    demoToast.textContent = message;
    demoToast.hidden = false;
    demoToast.classList.add('is-visible');
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => {
        demoToast.classList.remove('is-visible');
        window.setTimeout(() => { demoToast.hidden = true; }, 200);
    }, 3000);
}

const savedStoriesKey = 'aoibara-demo-saved-stories';

function readSavedStories() {
    try {
        const value = JSON.parse(window.localStorage.getItem(savedStoriesKey) || '[]');
        return Array.isArray(value) ? value.filter((slug) => typeof slug === 'string') : [];
    } catch {
        return [];
    }
}

function writeSavedStories(slugs) {
    try {
        window.localStorage.setItem(savedStoriesKey, JSON.stringify([...new Set(slugs)]));
    } catch {
        showDemoToast('Không thể lưu trạng thái mẫu trên trình duyệt này.');
    }
}

function updateLibraryList() {
    const list = document.querySelector('[data-library-list]');
    if (!list) return;
    const saved = new Set(readSavedStories());
    let visible = 0;
    list.querySelectorAll('[data-library-story]').forEach((row) => {
        const isSaved = saved.has(row.dataset.libraryStory);
        row.hidden = !isSaved;
        if (isSaved) visible += 1;
    });
    const emptyState = document.querySelector('[data-library-empty-state]');
    if (emptyState) emptyState.hidden = visible !== 0;
}

document.querySelectorAll('[data-library-toggle]').forEach((button) => {
    const slug = button.dataset.storySlug;
    const saved = readSavedStories();
    const isSaved = saved.includes(slug);
    button.setAttribute('aria-pressed', String(isSaved));
    button.textContent = isSaved ? '✓ Đã lưu · Đang theo dõi' : '＋ Lưu vào thư viện';
    button.addEventListener('click', () => {
        const current = readSavedStories();
        const next = current.includes(slug) ? current.filter((item) => item !== slug) : [...current, slug];
        writeSavedStories(next);
        const active = next.includes(slug);
        button.setAttribute('aria-pressed', String(active));
        button.textContent = active ? '✓ Đã lưu · Đang theo dõi' : '＋ Lưu vào thư viện';
        showDemoToast(active ? 'Đã lưu truyện mẫu vào thư viện trên trình duyệt này.' : 'Đã bỏ truyện mẫu khỏi thư viện.');
    });
});

document.querySelectorAll('[data-library-remove]').forEach((button) => {
    button.addEventListener('click', () => {
        writeSavedStories(readSavedStories().filter((slug) => slug !== button.dataset.libraryRemove));
        updateLibraryList();
        showDemoToast('Đã bỏ truyện mẫu khỏi thư viện trên trình duyệt này.');
    });
});
updateLibraryList();

document.querySelectorAll('[data-demo-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const kind = form.dataset.demoForm;
        const message = kind === 'comment'
            ? 'Bình luận minh họa chưa được gửi hoặc lưu.'
            : kind === 'profile'
                ? 'Thông tin minh họa chưa được lưu.'
                : 'Đây là biểu mẫu demo; thông tin không được gửi hoặc lưu.';
        form.reset();
        showDemoToast(message);
    });
});

const readerPage = document.querySelector('[data-reader-page]');
const readerArticle = document.querySelector('[data-reader-article]');
const readerCopy = document.querySelector('[data-reader-copy]');

if (readerPage && readerArticle) {
    const fontKey = 'aoibara-demo-reader-font-size';
    const themeKey = 'aoibara-demo-reader-light-theme';
    let fontSize = 20;
    let lightTheme = false;
    try {
        fontSize = Math.min(28, Math.max(16, Number(window.localStorage.getItem(fontKey)) || 20));
        lightTheme = window.localStorage.getItem(themeKey) === 'true';
    } catch { /* Browser storage is optional for this demo. */ }

    const themeButton = document.querySelector('[data-reader-theme]');
    const applyReaderPreferences = () => {
        if (readerCopy) readerCopy.style.fontSize = `${fontSize}px`;
        readerArticle.classList.toggle('is-light', lightTheme);
        if (themeButton) {
            themeButton.textContent = lightTheme ? 'Nền tối' : 'Nền sáng';
            themeButton.setAttribute('aria-pressed', String(lightTheme));
        }
    };

    document.querySelectorAll('[data-reader-font]').forEach((button) => {
        button.addEventListener('click', () => {
            fontSize = Math.min(28, Math.max(16, fontSize + (button.dataset.readerFont === 'up' ? 1 : -1)));
            try { window.localStorage.setItem(fontKey, String(fontSize)); } catch { /* Optional demo preference. */ }
            applyReaderPreferences();
        });
    });
    themeButton?.addEventListener('click', () => {
        lightTheme = !lightTheme;
        try { window.localStorage.setItem(themeKey, String(lightTheme)); } catch { /* Optional demo preference. */ }
        applyReaderPreferences();
    });
    applyReaderPreferences();
}

const adminMenuToggle = document.querySelector('[data-admin-menu-toggle]');
const adminSidebar = document.querySelector('[data-admin-sidebar]');

if (adminMenuToggle && adminSidebar) {
    adminMenuToggle.addEventListener('click', () => {
        const isOpen = adminSidebar.classList.toggle('is-open');
        adminMenuToggle.setAttribute('aria-expanded', String(isOpen));
        adminMenuToggle.setAttribute('aria-label', isOpen ? 'Đóng menu quản trị' : 'Mở menu quản trị');
    });

    adminSidebar.addEventListener('click', (event) => {
        if (event.target.closest('a') && window.matchMedia('(max-width: 920px)').matches) {
            adminSidebar.classList.remove('is-open');
            adminMenuToggle.setAttribute('aria-expanded', 'false');
            adminMenuToggle.setAttribute('aria-label', 'Mở menu quản trị');
        }
    });
}

document.querySelectorAll('[data-admin-demo-action]').forEach((button) => {
    button.addEventListener('click', () => showDemoToast('Thao tác này chỉ minh họa; chưa có dữ liệu nào được cập nhật.'));
});
const coverInput = document.querySelector('#story-cover-input');
const coverPreview = document.querySelector('#story-cover-preview');
const coverPlaceholder = document.querySelector('#story-cover-placeholder');

if (coverInput && coverPreview) {
    let previewUrl = null;

    coverInput.addEventListener('change', () => {
        const file = coverInput.files?.[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('Vui lòng chọn một tệp hình ảnh.');
            coverInput.value = '';
            return;
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);

        coverPreview.src = previewUrl;
        coverPreview.hidden = false;

        if (coverPlaceholder) {
            coverPlaceholder.hidden = true;
        }
    });
    document.querySelectorAll('[data-confirm-delete]').forEach((button) => {
        button.addEventListener('click', () => {
            const itemName = button.dataset.itemName || 'mục này';

            const confirmed = window.confirm(
                `Bạn có chắc chắn muốn xóa "${itemName}" không?\n\nĐây chỉ là thao tác minh họa, chưa xóa dữ liệu.`
            );

            if (confirmed) {
                showDemoToast('Đây là bản demo. Không có dữ liệu nào bị xóa.');
            }
        });
    });
}
