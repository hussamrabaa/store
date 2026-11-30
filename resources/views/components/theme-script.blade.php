<script>
    (function () {
        try {
            var stored = localStorage.getItem('theme');
            var dark = stored ? stored === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', dark);
        } catch (e) {}
    })();

    function applyThemeClass(dark) {
        document.documentElement.classList.toggle('dark', dark);
    }

    function getTheme() {
        try {
            return localStorage.getItem('theme') || 'system';
        } catch (e) {
            return 'system';
        }
    }

    // mode: 'light' | 'dark' | 'system'
    function setTheme(mode) {
        var dark;
        if (mode === 'dark') {
            dark = true;
        } else if (mode === 'light') {
            dark = false;
        } else {
            mode = 'system';
            dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        }

        applyThemeClass(dark);

        try {
            if (mode === 'system') {
                localStorage.removeItem('theme');
            } else {
                localStorage.setItem('theme', mode);
            }
        } catch (e) {}

        window.dispatchEvent(new CustomEvent('theme-changed', { detail: { mode: mode, dark: dark } }));
    }

    function toggleTheme() {
        setTheme(document.documentElement.classList.contains('dark') ? 'light' : 'dark');
    }
</script>
