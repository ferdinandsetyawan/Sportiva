<script>
(function () {
    try {
        // Default to Light Mode (Red & White brand identity) unless user explicitly enabled dark mode.
        var saved = localStorage.getItem('sportiva-theme');
        if (saved === 'dark') {
            document.documentElement.classList.add('dark');
        }
    } catch (e) {
        // Ignore storage errors in restricted environments.
    }
})();
</script>
