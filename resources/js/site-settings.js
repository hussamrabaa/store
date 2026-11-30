// Alpine "siteSettings" component for the site-wide settings panel.
export function registerSiteSettings(Alpine) {
    Alpine.data('siteSettings', () => ({
        theme: 'system', // 'light' | 'dark' | 'system'
        tilt: true, // device-tilt effect on phones
        isTouch: false, // phone-like device
        tiltSupported: false,
        tiltPermissionDenied: false,

        init() {
            try {
                this.theme = localStorage.getItem('theme') || 'system';
                this.tilt = localStorage.getItem('tilt') !== 'off';
            } catch (e) {}

            this.refreshDeviceSupport();

            window.addEventListener('theme-changed', (event) => {
                if (event.detail && event.detail.mode) {
                    this.theme = event.detail.mode;
                }
            });

            // Scene may initialize after this component; re-check when ready.
            window.addEventListener('load', () => this.refreshDeviceSupport());
        },

        refreshDeviceSupport() {
            const coarse = window.matchMedia('(pointer: coarse)').matches;
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Phone-like device (loose check so phones aren't misclassified).
            this.isTouch = coarse;
            this.reduceMotion = reduceMotion;
            // Tilt can still be shown everywhere; function requires a phone sensor.
            this.tiltSupported = this.isTouch
                && typeof window.DeviceOrientationEvent !== 'undefined';
        },

        setTheme(mode) {
            // 'light' | 'dark'
            window.setTheme(mode);
            this.theme = mode;
        },

        async toggleTilt() {
            const next = !this.tilt;
            this.tiltPermissionDenied = false;
            this.tilt = next; // optimistic

            try {
                localStorage.setItem('tilt', next ? 'on' : 'off');
            } catch (e) {}

            const controller = window.storefrontTilt;
            if (!controller) {
                return; // scene not on this page; preference is saved for next time
            }

            let ok = true;
            if (typeof controller.setEnabled === 'function') {
                ok = await controller.setEnabled(next); // user-gesture safe for iOS
            }

            if (next && !ok) {
                // Revert: tilt couldn't be enabled (permission denied / unsupported).
                this.tilt = false;
                this.tiltPermissionDenied = true;
                try {
                    localStorage.setItem('tilt', 'off');
                } catch (e) {}
            }
        },
    }));
}
