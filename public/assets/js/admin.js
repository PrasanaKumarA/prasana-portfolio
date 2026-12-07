document.addEventListener('DOMContentLoaded', function () {
    const root = document.documentElement;
    const body = document.body;

    // 1. Theme toggle & button sync
    const themeBtns = document.querySelectorAll('[data-theme-toggle]');
    function syncThemeUI(theme) {
        themeBtns.forEach(function (btn) {
            const icon = btn.querySelector('[data-theme-icon]');
            const label = btn.querySelector('[data-theme-label]');
            if (icon) {
                icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
            }
            if (label) {
                label.textContent = theme === 'dark' ? 'Light' : 'Dark';
            }
            btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
        });
    }

    syncThemeUI(root.getAttribute('data-theme') || 'dark');

    themeBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const current = root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
            const next = current === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            root.setAttribute('data-bs-theme', next);
            try {
                localStorage.setItem('pka_theme', next);
            } catch (e) {}
            syncThemeUI(next);
        });
    });

    // 2. Desktop collapsible sidebar rail
    const collapseBtn = document.getElementById('sidebarCollapseBtn');
    try {
        if (localStorage.getItem('pka_admin_sidebar') === 'collapsed') {
            body.classList.add('admin-sidebar-collapsed');
        }
    } catch (e) {}

    if (collapseBtn) {
        collapseBtn.addEventListener('click', function () {
            body.classList.toggle('admin-sidebar-collapsed');
            try {
                localStorage.setItem(
                    'pka_admin_sidebar',
                    body.classList.contains('admin-sidebar-collapsed') ? 'collapsed' : 'expanded'
                );
            } catch (e) {}
        });
    }

    // 3. Mobile sidebar drawer + backdrop
    const sidebar = document.getElementById('adminSidebar');
    const toggleBtn = document.getElementById('sidebarToggleBtn');
    const closeBtn = document.getElementById('sidebarCloseBtn');
    const backdrop = document.getElementById('adminBackdrop');

    function setMobileDrawer(open) {
        if (sidebar) sidebar.classList.toggle('open', open);
        if (backdrop) backdrop.classList.toggle('open', open);
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            setMobileDrawer(!(sidebar && sidebar.classList.contains('open')));
        });
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            setMobileDrawer(false);
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', function () {
            setMobileDrawer(false);
        });
    }

    // 4. Delete confirmation dialogs
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const msg = form.getAttribute('data-confirm') || 'Are you sure you want to delete this item?';
            if (!window.confirm(msg)) {
                event.preventDefault();
            }
        });
    });

    // 5. Subtle submit loading guard on admin forms
    document.querySelectorAll('form[method="POST"]:not([data-confirm])').forEach(function (form) {
        form.addEventListener('submit', function () {
            const btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.disabled) {
                btn.dataset.originalHtml = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Saving...';
            }
        });
    });

    // 6. Live image upload preview
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach(function (input) {
        input.addEventListener('change', function () {
            const targetId = input.getAttribute('data-preview-target');
            const img = targetId ? document.getElementById(targetId) : null;
            if (!img || !input.files || !input.files[0]) return;
            const file = input.files[0];
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                if (ev.target && typeof ev.target.result === 'string') {
                    img.src = ev.target.result;
                }
            };
            reader.readAsDataURL(file);
        });
    });

    // 7. Certification "Does not expire" toggle
    const noExpireCheckbox = document.getElementById('doesNotExpireCheck');
    const expiryInput = document.getElementById('expiryDateInput');
    if (noExpireCheckbox && expiryInput) {
        const syncExpiry = function () {
            expiryInput.disabled = noExpireCheckbox.checked;
            if (noExpireCheckbox.checked) {
                expiryInput.value = '';
            }
        };
        syncExpiry();
        noExpireCheckbox.addEventListener('change', syncExpiry);
    }
});
