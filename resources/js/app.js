import Alpine from 'alpinejs';
import './cart';
import { registerSiteSettings } from './site-settings';

window.Alpine = Alpine;

registerSiteSettings(Alpine);

Alpine.start();

const boot = () => {
    if (!document.getElementById('bg-scene')) return;

    import('./scene').then(({ initBackgroundScene }) => initBackgroundScene());
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
