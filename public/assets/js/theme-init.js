(function () {
    try {
        var root = document.documentElement;
        var saved = localStorage.getItem('pka_theme');
        var fallback = root.getAttribute('data-default-theme') || 'dark';
        var theme = (saved === 'light' || saved === 'dark') ? saved : fallback;
        root.setAttribute('data-theme', theme);
        root.setAttribute('data-bs-theme', theme);
    } catch (e) {
        document.documentElement.setAttribute('data-theme', 'dark');
        document.documentElement.setAttribute('data-bs-theme', 'dark');
    }
})();
