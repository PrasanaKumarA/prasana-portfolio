document.addEventListener('DOMContentLoaded', function () {
    // 1. Theme toggle persistence
    const root = document.documentElement;
    const toggleButtons = document.querySelectorAll('[data-theme-toggle]');

    function syncThemeButtons(theme) {
        toggleButtons.forEach(function (btn) {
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

    syncThemeButtons(root.getAttribute('data-theme') || 'dark');

    toggleButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const current = root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
            const next = current === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            root.setAttribute('data-bs-theme', next);
            try {
                localStorage.setItem('pka_theme', next);
            } catch (e) {
                // Ignore storage errors
            }
            syncThemeButtons(next);
        });
    });

    // 2. Close mobile navbar when anchor clicked
    const navCollapse = document.getElementById('portfolioNav');
    if (navCollapse && window.bootstrap) {
        navCollapse.querySelectorAll('a.nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (navCollapse.classList.contains('show')) {
                    const instance = window.bootstrap.Collapse.getOrCreateInstance(navCollapse);
                    instance.hide();
                }
            });
        });
    }

    // 3. Project category filtering
    const filterButtons = document.querySelectorAll('[data-project-filter]');
    const projectCards = document.querySelectorAll('[data-project-card]');
    if (filterButtons.length > 0 && projectCards.length > 0) {
        filterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = btn.getAttribute('data-project-filter');
                filterButtons.forEach(function (b) {
                    b.classList.remove('active');
                    b.setAttribute('aria-pressed', 'false');
                });
                btn.classList.add('active');
                btn.setAttribute('aria-pressed', 'true');

                projectCards.forEach(function (card) {
                    const cat = card.getAttribute('data-category-slug');
                    const visible = target === 'all' || cat === target;
                    card.classList.toggle('d-none', !visible);
                });
            });
        });
    }

    // 4. Contact form AJAX enhancement with validation & loading state
    const contactForm = document.getElementById('portfolioContactForm');
    if (contactForm) {
        const feedbackBox = document.getElementById('contactFormFeedback');
        const submitBtn = document.getElementById('contactSubmitBtn');
        const submitSpinner = document.getElementById('contactSubmitSpinner');
        const submitText = document.getElementById('contactSubmitText');

        contactForm.addEventListener('submit', async function (event) {
            if (!contactForm.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                contactForm.classList.add('was-validated');
                return;
            }

            event.preventDefault();
            contactForm.classList.add('was-validated');

            if (submitBtn) submitBtn.disabled = true;
            if (submitSpinner) submitSpinner.classList.remove('d-none');
            if (submitText) submitText.textContent = 'Sending...';
            if (feedbackBox) {
                feedbackBox.className = 'd-none';
                feedbackBox.textContent = '';
            }

            try {
                const formData = new FormData(contactForm);
                const resp = await fetch(contactForm.getAttribute('action') || '/contact', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const data = await resp.json();
                if (feedbackBox) {
                    feedbackBox.className = resp.ok && data.ok
                        ? 'alert alert-success mb-3'
                        : 'alert alert-danger mb-3';
                    feedbackBox.textContent = data.message || (resp.ok ? 'Message sent.' : 'Could not send message.');
                }

                if (resp.ok && data.ok) {
                    contactForm.reset();
                    contactForm.classList.remove('was-validated');
                }
            } catch (err) {
                if (feedbackBox) {
                    feedbackBox.className = 'alert alert-danger mb-3';
                    feedbackBox.textContent = 'Network error while sending message. Please try again.';
                }
            } finally {
                if (submitBtn) submitBtn.disabled = false;
                if (submitSpinner) submitSpinner.classList.add('d-none');
                if (submitText) submitText.textContent = 'Send Message';
            }
        });
    }
});
