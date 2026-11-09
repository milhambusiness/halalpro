export function initPreloader() {
    const preloader = document.getElementById('site-preloader');
    if (!preloader) return;

    const isHome = preloader.dataset.isHome === '1';
    let hasSeen = false;

    try {
        hasSeen = sessionStorage.getItem('hp_preloader_seen') === '1';
    } catch {
        // Fallback for restricted cookie / storage environments
    }

    if (!isHome && hasSeen) {
        if (preloader.parentNode) {
            preloader.remove();
        }
        return;
    }

    try {
        sessionStorage.setItem('hp_preloader_seen', '1');
    } catch {
        // Ignore storage write errors
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const minDelay = prefersReducedMotion ? 50 : 800;

    const dismiss = () => {
        if (!preloader || !preloader.parentNode) return;
        preloader.classList.add('preloader-exit');
        setTimeout(() => {
            if (preloader && preloader.parentNode) {
                preloader.remove();
            }
        }, 500);
    };

    if (document.readyState === 'complete') {
        setTimeout(dismiss, minDelay);
    } else {
        let dismissed = false;
        const triggerDismiss = () => {
            if (dismissed) return;
            dismissed = true;
            setTimeout(dismiss, minDelay);
        };

        window.addEventListener('load', triggerDismiss, { once: true });
        setTimeout(triggerDismiss, 2400);
    }
}
