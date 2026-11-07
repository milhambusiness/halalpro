export function initRevealAndWorkflow() {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealItems = document.querySelectorAll('.reveal-item');

    if (reducedMotion || !('IntersectionObserver' in window)) {
        revealItems.forEach((el) => el.classList.add('is-revealed'));
    } else {
        document.documentElement.classList.add('js-ready');

        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.12,
                rootMargin: '0px 0px -32px 0px',
            },
        );

        revealItems.forEach((el) => revealObserver.observe(el));
    }

    // 5-Step Workflow Progress Bar & Active Step Highlight
    const workflowSection = document.getElementById('alur');
    const progressFill = document.querySelector('.workflow-progress-fill');
    const stepCards = document.querySelectorAll('.workflow-step-card');

    if (workflowSection && stepCards.length > 0 && 'IntersectionObserver' in window) {
        const stepObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const stepIndex = Number(entry.target.dataset.stepIndex || 0);
                        stepCards.forEach((card, idx) => {
                            card.classList.toggle('is-step-active', idx <= stepIndex);
                        });
                        if (progressFill) {
                            const ratio = Math.min(1, Math.max(0.2, (stepIndex + 1) / stepCards.length));
                            progressFill.style.setProperty('--wf-progress', String(ratio));
                        }
                    }
                });
            },
            {
                threshold: 0.45,
            },
        );

        stepCards.forEach((card) => stepObserver.observe(card));
    }

    // Gentle desktop-only blob parallax (transform only, disabled on reduced-motion & mobile)
    const isDesktop = window.matchMedia('(min-width: 1024px)').matches;
    const blob1 = document.querySelector('.ambient-blob-1');
    const blob2 = document.querySelector('.ambient-blob-2');

    if (isDesktop && !reducedMotion && (blob1 || blob2)) {
        let ticking = false;
        window.addEventListener(
            'scroll',
            () => {
                if (ticking) {
                    return;
                }
                ticking = true;
                window.requestAnimationFrame(() => {
                    const y = window.scrollY;
                    if (blob1) {
                        blob1.style.transform = `translate3d(0, ${Math.min(60, y * 0.04)}px, 0)`;
                    }
                    if (blob2) {
                        blob2.style.transform = `translate3d(0, ${Math.max(-60, -y * 0.03)}px, 0)`;
                    }
                    ticking = false;
                });
            },
            { passive: true },
        );
    }
}
