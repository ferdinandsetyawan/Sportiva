<script>
(function () {
    try {
        var saved = localStorage.getItem('sportiva-theme');
        if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    } catch (e) {
        // Ignore storage errors in restricted environments.
    }
})();
</script>
