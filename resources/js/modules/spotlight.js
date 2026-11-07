export function initSpotlight() {
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!finePointer || reducedMotion) {
        return;
    }

    const surfaces = document.querySelectorAll('.spotlight-surface');

    surfaces.forEach((surface) => {
        let frameId = null;

        surface.addEventListener(
            'pointermove',
            (event) => {
                if (frameId !== null) {
                    return;
                }

                frameId = window.requestAnimationFrame(() => {
                    const rect = surface.getBoundingClientRect();
                    const x = Math.round(event.clientX - rect.left);
                    const y = Math.round(event.clientY - rect.top);
                    surface.style.setProperty('--mx', `${x}px`);
                    surface.style.setProperty('--my', `${y}px`);
                    frameId = null;
                });
            },
            { passive: true },
        );
    });
}
