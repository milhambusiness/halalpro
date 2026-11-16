export function registerNavigationAndForm(Alpine) {
    Alpine.data('headerNav', () => ({
        isScrolled: false,
        servicesOpen: false,
        mobileOpen: false,
        mobileServicesOpen: false,
        activeSection: '',
        openTimer: null,
        closeTimer: null,

        init() {
            const onScroll = () => {
                this.isScrolled = window.scrollY > 24;
            };
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });

            // Scroll-spy for landing sections
            const trackedIds = ['layanan', 'keunggulan', 'legalitas', 'faq', 'penawaran'];
            const sections = trackedIds
                .map((id) => document.getElementById(id))
                .filter(Boolean);

            if (sections.length > 0 && 'IntersectionObserver' in window) {
                const spyObserver = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                this.activeSection = entry.target.id;
                            }
                        });
                    },
                    {
                        rootMargin: '-28% 0px -55% 0px',
                        threshold: 0,
                    },
                );

                sections.forEach((sec) => spyObserver.observe(sec));
            }
        },

        canHover() {
            return window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        },

        handleMouseEnter() {
            if (!this.canHover()) {
                return;
            }
            clearTimeout(this.closeTimer);
            this.openTimer = setTimeout(() => {
                this.servicesOpen = true;
            }, 120);
        },

        handleMouseLeave() {
            if (!this.canHover()) {
                return;
            }
            clearTimeout(this.openTimer);
            this.closeTimer = setTimeout(() => {
                this.servicesOpen = false;
            }, 150);
        },

        toggleServices() {
            clearTimeout(this.openTimer);
            clearTimeout(this.closeTimer);
            this.servicesOpen = !this.servicesOpen;
        },

        closeServices(restoreFocus = false) {
            clearTimeout(this.openTimer);
            clearTimeout(this.closeTimer);
            if (!this.servicesOpen) {
                return;
            }
            this.servicesOpen = false;
            if (restoreFocus && this.$refs.servicesTrigger) {
                this.$nextTick(() => {
                    this.$refs.servicesTrigger.focus();
                });
            }
        },

        handleFocusOut(event) {
            if (!event.currentTarget.contains(event.relatedTarget)) {
                this.closeServices(false);
            }
        },

        closeMobile() {
            this.mobileOpen = false;
        },
    }));

    Alpine.data('schemeExplorer', () => ({
        activeModal: null,
        openSelf: false,
        openReguler: false,
        pulseSelf: false,
        pulseReguler: false,
        pulseSelfMandiri: false,
        pulseSelfFasilitasi: false,
        timers: [],

        openModal(schemeKey) {
            this.activeModal = schemeKey;
            document.body.classList.add('overflow-hidden');
        },

        closeModal() {
            this.activeModal = null;
            document.body.classList.remove('overflow-hidden');
        },

        clearTimers() {
            this.timers.forEach((id) => clearTimeout(id));
            this.timers = [];
        },

        triggerSpotlight() {
            this.clearTimers();

            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const container = this.$el;
            const rect = container.getBoundingClientRect();
            const headerOffset = window.innerWidth >= 1024 ? 96 : 88;
            const targetScrollY = Math.max(0, Math.round(window.scrollY + rect.top - headerOffset));
            const scrollDelta = Math.abs(window.scrollY - targetScrollY);

            if (scrollDelta > 8) {
                window.scrollTo({
                    top: targetScrollY,
                    behavior: reducedMotion ? 'auto' : 'smooth',
                });
            }

            this.pulseSelf = false;
            this.pulseReguler = false;
            this.pulseSelfMandiri = false;
            this.pulseSelfFasilitasi = false;

            if (reducedMotion) {
                this.timers.push(
                    setTimeout(() => {
                        this.pulseReguler = true;
                        this.pulseSelfMandiri = true;
                        this.pulseSelfFasilitasi = true;
                        this.pulseSelf = true;
                    }, 30),
                );
                this.timers.push(
                    setTimeout(() => {
                        this.pulseReguler = false;
                        this.pulseSelfMandiri = false;
                        this.pulseSelfFasilitasi = false;
                        this.pulseSelf = false;
                    }, 1200),
                );
                return;
            }

            const startDelay =
                scrollDelta > 8 ? Math.min(420, Math.max(220, Math.round(scrollDelta * 0.5))) : 35;

            this.timers.push(
                setTimeout(() => {
                    this.pulseReguler = true;
                }, startDelay),
            );

            this.timers.push(
                setTimeout(() => {
                    this.pulseSelfMandiri = true;
                    this.pulseSelfFasilitasi = true;
                    this.pulseSelf = true;
                }, startDelay + 160),
            );

            this.timers.push(
                setTimeout(() => {
                    this.pulseReguler = false;
                }, startDelay + 2250),
            );

            this.timers.push(
                setTimeout(() => {
                    this.pulseSelfMandiri = false;
                    this.pulseSelfFasilitasi = false;
                    this.pulseSelf = false;
                }, startDelay + 2410),
            );
        },
    }));

    Alpine.data('activityCarousel', () => ({
        activeIndex: null,
        canScrollPrev: false,
        canScrollNext: true,

        init() {
            this.$nextTick(() => this.updateArrows());
        },

        updateArrows() {
            const track = this.$refs.track;
            if (!track) {
                return;
            }
            this.canScrollPrev = track.scrollLeft > 6;
            this.canScrollNext = track.scrollLeft + track.clientWidth < track.scrollWidth - 6;
        },

        scrollTrack(direction) {
            const track = this.$refs.track;
            if (!track) {
                return;
            }
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            track.scrollBy({
                left: 164 * direction,
                behavior: reducedMotion ? 'auto' : 'smooth',
            });
        },

        openPopover(index) {
            this.activeIndex = index;
        },

        closePopover() {
            this.activeIndex = null;
        },
    }));

    Alpine.data('leadFormState', (initialValues = {}) => ({
        name: initialValues.name || '',
        whatsapp: initialValues.whatsapp || '',
        touched: {
            name: false,
            whatsapp: false,
        },

        get nameStatus() {
            if (!this.touched.name && this.name.trim() === '') {
                return 'idle';
            }
            return this.name.trim().length >= 2 ? 'valid' : 'invalid';
        },

        get whatsappStatus() {
            if (!this.touched.whatsapp && this.whatsapp.trim() === '') {
                return 'idle';
            }
            const cleaned = this.whatsapp.replace(/[\s\-().]/g, '');
            return /^(\+?62|0)8[1-9][0-9]{6,12}$/.test(cleaned) ? 'valid' : 'invalid';
        },
    }));

    Alpine.data('leadModal', () => ({
        isOpen: false,

        open() {
            this.isOpen = true;
            document.body.classList.add('overflow-hidden');
        },

        close() {
            this.isOpen = false;
            document.body.classList.remove('overflow-hidden');
        },
    }));

    // Universal delegation to open the lead consultation modal from any button/link
    if (typeof document !== 'undefined') {
        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-open-lead-modal], .trigger-lead-modal');
            if (trigger) {
                event.preventDefault();
                window.dispatchEvent(new CustomEvent('open-lead-modal'));
            }
        });

        window.openLeadModal = () => {
            window.dispatchEvent(new CustomEvent('open-lead-modal'));
        };
    }
}
