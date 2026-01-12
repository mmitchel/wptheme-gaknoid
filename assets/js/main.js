// Theme JS: mirror OS settings (prefers-color-scheme, reduced-motion) and respond to changes
(function(){
    function applyThemeFromMedia() {
        try {
            const dark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
        } catch (e) {}
    }

    function applyReducedMotion() {
        try {
            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduced) document.documentElement.classList.add('reduced-motion');
            else document.documentElement.classList.remove('reduced-motion');
        } catch (e) {}
    }

    document.addEventListener('DOMContentLoaded', function(){
        applyThemeFromMedia();
        applyReducedMotion();

        if (window.matchMedia) {
            const mqDark = window.matchMedia('(prefers-color-scheme: dark)');
            mqDark.addEventListener ? mqDark.addEventListener('change', applyThemeFromMedia) : mqDark.addListener(applyThemeFromMedia);

            const mqMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
            mqMotion.addEventListener ? mqMotion.addEventListener('change', applyReducedMotion) : mqMotion.addListener(applyReducedMotion);
        }
    });
})();
