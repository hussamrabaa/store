const FLY_DURATION = 950;
const SPARK_COUNT = 8;

function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function findCartTarget() {
    const targets = Array.from(document.querySelectorAll('[data-cart-target]'));

    return targets.find((element) => {
        const rect = element.getBoundingClientRect();

        return rect.width > 0 && rect.height > 0;
    }) || null;
}

function sameImage(image, url) {
    if (!url || image.classList.contains('cart-fly-clone')) {
        return false;
    }

    if (image.src === url) {
        return true;
    }

    try {
        return new URL(image.src).pathname === new URL(url, window.location.href).pathname;
    } catch (error) {
        return false;
    }
}

function isOnScreen(rect) {
    return rect.width > 0
        && rect.height > 0
        && rect.bottom > 0
        && rect.top < window.innerHeight
        && rect.right > 0
        && rect.left < window.innerWidth;
}

function findProductImage(button) {
    const url = button.dataset.cartImage || null;
    const scope = button.closest('[data-product-card]') || button.closest('article');
    const scoped = scope?.querySelector('img:not([aria-hidden="true"])');

    if (url && scoped && sameImage(scoped, url)) {
        return { url, rect: scoped.getBoundingClientRect() };
    }

    if (url) {
        const match = Array.from(document.images).find((image) => (
            image.getAttribute('aria-hidden') !== 'true' && sameImage(image, url)
        ));

        return { url, rect: match ? match.getBoundingClientRect() : null };
    }

    if (scoped?.src) {
        return { url: scoped.src, rect: scoped.getBoundingClientRect() };
    }

    return { url: null, rect: null };
}

function restartAnimation(element, className) {
    if (!element) {
        return;
    }

    element.classList.remove(className);
    // Force a reflow so the animation restarts on rapid repeat clicks.
    void element.offsetWidth;
    element.classList.add(className);
    element.addEventListener('animationend', () => element.classList.remove(className), { once: true });
}

function createAt(className, x, y) {
    const element = document.createElement('span');
    element.className = className;
    element.style.left = `${x}px`;
    element.style.top = `${y}px`;
    document.body.appendChild(element);
    element.addEventListener('animationend', () => element.remove(), { once: true });
    // Safety net in case animationend never fires.
    window.setTimeout(() => element.remove(), 1400);

    return element;
}

function celebrate(target) {
    restartAnimation(target, 'cart-bump');
    restartAnimation(target.querySelector('[data-cart-badge]'), 'cart-badge-pop');

    if (prefersReducedMotion()) {
        return;
    }

    const rect = target.getBoundingClientRect();
    const centerX = rect.left + rect.width / 2;
    const centerY = rect.top + rect.height / 2;

    createAt('cart-burst', centerX, centerY);

    for (let index = 0; index < SPARK_COUNT; index++) {
        const angle = ((Math.PI * 2) / SPARK_COUNT) * index + Math.random() * 0.5;
        const distance = 48 + Math.random() * 36;
        const spark = createAt('cart-spark', centerX, centerY);
        spark.style.setProperty('--tx', `${Math.cos(angle) * distance}px`);
        spark.style.setProperty('--ty', `${Math.sin(angle) * distance}px`);
        spark.style.animationDelay = `${Math.random() * 60}ms`;
    }
}

function flyToCart(fromRect, toRect, imageUrl, onLand) {
    const imageSize = Math.min(fromRect.width, fromRect.height);
    const fallbackSize = Math.min(window.innerWidth, window.innerHeight) * 0.16;
    const size = Math.round(Math.min(170, Math.max(88, imageSize > 0 ? imageSize * 0.45 : fallbackSize)));

    const startX = fromRect.left + fromRect.width / 2;
    const startY = fromRect.top + fromRect.height / 2;
    const endX = toRect.left + toRect.width / 2;
    const endY = toRect.top + toRect.height / 2;
    const deltaX = endX - startX;
    const deltaY = endY - startY;
    const arc = Math.max(120, Math.abs(deltaY) * 0.45);

    const clone = document.createElement('img');
    clone.src = imageUrl;
    clone.alt = '';
    clone.className = 'cart-fly-clone';
    clone.style.width = `${size}px`;
    clone.style.height = `${size}px`;
    clone.style.left = `${startX}px`;
    clone.style.top = `${startY}px`;
    document.body.appendChild(clone);

    const animation = clone.animate(
        [
            {
                transform: 'translate(-50%, -50%) rotate(0deg) scale(1)',
                opacity: 1,
                offset: 0,
            },
            {
                transform: `translate(calc(-50% + ${deltaX * 0.35}px), calc(-50% + ${deltaY * 0.35 - arc}px)) rotate(-12deg) scale(1.08)`,
                opacity: 1,
                offset: 0.45,
            },
            {
                transform: `translate(calc(-50% + ${deltaX * 0.72}px), calc(-50% + ${deltaY * 0.72 - arc * 0.55}px)) rotate(-4deg) scale(0.8)`,
                opacity: 0.95,
                offset: 0.78,
            },
            {
                transform: `translate(calc(-50% + ${deltaX}px), calc(-50% + ${deltaY}px)) rotate(8deg) scale(0.2)`,
                opacity: 0.35,
                offset: 1,
            },
        ],
        {
            duration: FLY_DURATION,
            easing: 'cubic-bezier(0.2, 0.7, 0.25, 1)',
            fill: 'forwards',
        },
    );

    animation.onfinish = () => {
        clone.remove();
        onLand();
    };
    animation.oncancel = () => clone.remove();
}

function handleAddToCart(event) {
    if (!(event.target instanceof Element)) {
        return;
    }

    const button = event.target.closest('[data-cart-add]');

    if (!button) {
        return;
    }

    const target = findCartTarget();

    if (!target) {
        return;
    }

    restartAnimation(button, 'added-pop');

    const source = findProductImage(button);
    const canAnimate = Boolean(source.url)
        && !prefersReducedMotion()
        && typeof Element.prototype.animate === 'function';

    if (!canAnimate) {
        celebrate(target);

        return;
    }

    const fromRect = source.rect && isOnScreen(source.rect)
        ? source.rect
        : button.getBoundingClientRect();

    flyToCart(fromRect, target.getBoundingClientRect(), source.url, () => celebrate(target));
}

document.addEventListener('click', handleAddToCart);
