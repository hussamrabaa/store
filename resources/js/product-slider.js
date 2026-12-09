// Alpine "productSlider" component: a horizontally scrolling product carousel
// that advances one card per arrow press and hides its arrows when every card
// already fits in view.
export function registerProductSlider(Alpine) {
    Alpine.data('productSlider', () => ({
        overflow: false,
        canPrev: false,
        canNext: false,

        init() {
            const viewport = this.$refs.viewport;
            if (!viewport) {
                return;
            }

            this.update();

            viewport.addEventListener('scroll', () => this.update(), { passive: true });
            window.addEventListener('resize', () => this.update());

            if (typeof ResizeObserver !== 'undefined') {
                new ResizeObserver(() => this.update()).observe(viewport);
            }

            this.$nextTick(() => this.update());
        },

        isRtl() {
            return getComputedStyle(this.$refs.viewport).direction === 'rtl';
        },

        step() {
            const slide = this.$refs.viewport.firstElementChild;
            if (!slide) {
                return 0;
            }

            const gap = parseFloat(getComputedStyle(this.$refs.viewport).columnGap) || 0;

            return slide.getBoundingClientRect().width + gap;
        },

        update() {
            const viewport = this.$refs.viewport;
            if (!viewport) {
                return;
            }

            const max = viewport.scrollWidth - viewport.clientWidth;
            const position = this.isRtl() ? Math.abs(viewport.scrollLeft) : viewport.scrollLeft;

            this.overflow = max > 1;
            this.canPrev = position > 1;
            this.canNext = position < max - 1;
        },

        go(direction) {
            const viewport = this.$refs.viewport;
            const step = this.step();
            if (!viewport || !step) {
                return;
            }

            const sign = this.isRtl() ? -1 : 1;

            viewport.scrollBy({ left: sign * step * direction, behavior: 'smooth' });
        },
    }));
}
