import Alpine from 'alpinejs';
import './cart';
import './cart-animation';
import { registerProductImage } from './product-image';
import { registerProductSlider } from './product-slider';
import { registerSiteSettings } from './site-settings';

window.Alpine = Alpine;

registerSiteSettings(Alpine);
registerProductImage(Alpine);
registerProductSlider(Alpine);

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
