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
            const trackedIds = ['layanan', 'alur', 'keunggulan', 'legalitas', 'faq', 'penawaran'];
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
}
