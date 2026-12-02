document.addEventListener('DOMContentLoaded', function () {
    // Theme toggle
    const root = document.documentElement;
    document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const current = root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
            const next = current === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            root.setAttribute('data-bs-theme', next);
            try {
                localStorage.setItem('pka_theme', next);
            } catch (e) {}
        });
    });

    // Mobile sidebar drawer
    const sidebar = document.getElementById('adminSidebar');
    const toggleBtn = document.getElementById('sidebarToggleBtn');
    const closeBtn = document.getElementById('sidebarCloseBtn');
    if (sidebar && toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }
    if (sidebar && closeBtn) {
        closeBtn.addEventListener('click', function () {
            sidebar.classList.remove('open');
        });
    }

    // Delete confirmation dialogs
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const msg = form.getAttribute('data-confirm') || 'Are you sure you want to delete this item?';
            if (!window.confirm(msg)) {
                event.preventDefault();
            }
        });
    });

    // Certification "Does not expire" toggle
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
