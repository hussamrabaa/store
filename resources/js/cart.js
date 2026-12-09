import Alpine from 'alpinejs';

const STORAGE_KEY = 'store.cart.v1';

function normalizeSize(size) {
    return size ? String(size).toUpperCase() : null;
}

function itemKey(id, size) {
    return `${id}:${normalizeSize(size) || ''}`;
}

function readCart() {
    try {
        const raw = localStorage.getItem(STORAGE_KEY);
        const parsed = raw ? JSON.parse(raw) : [];

        if (! Array.isArray(parsed)) {
            return [];
        }

        return parsed.map((item) => {
            const size = normalizeSize(item.size);

            return {
                ...item,
                size,
                key: itemKey(item.id, size),
            };
        });
    } catch (error) {
        return [];
    }
}

function persist(items) {
    try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
    } catch (error) {
        // Storage may be unavailable (private mode); keep in-memory state working.
    }
    window.dispatchEvent(new CustomEvent('cart:updated'));
}

function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

document.addEventListener('alpine:init', () => {
    Alpine.store('cart', {
        items: readCart(),

        init() {
            window.addEventListener('cart:updated', () => {
                this.items = readCart();
            });
        },

        get count() {
            return this.items.reduce((total, item) => total + Number(item.qty || 0), 0);
        },

        get subtotal() {
            return this.items.reduce((total, item) => total + Number(item.price || 0) * Number(item.qty || 0), 0);
        },

        get shipping() {
            return this.subtotal === 0 || this.subtotal >= 50 ? 0 : 4.99;
        },

        get total() {
            return this.subtotal + this.shipping;
        },

        money(value) {
            return '$' + Number(value || 0).toFixed(2);
        },

        add(product, qty = 1) {
            const items = readCart();
            const size = normalizeSize(product.size);
            const key = itemKey(product.id, size);
            const existing = items.find((item) => item.key === key);

            if (existing) {
                existing.qty = Number(existing.qty) + Number(qty);
            } else {
                items.push({
                    id: product.id,
                    key,
                    size,
                    name: product.name,
                    price: Number(product.price),
                    image: product.image || null,
                    qty: Number(qty),
                });
            }

            persist(items);
        },

        update(key, qty) {
            let items = readCart();
            const quantity = Math.max(0, Number(qty));
            const item = items.find((entry) => entry.key === key);

            if (quantity === 0) {
                items = items.filter((entry) => entry.key !== key);
            } else if (item) {
                item.qty = quantity;
            }

            persist(items);
        },

        remove(key) {
            persist(readCart().filter((entry) => entry.key !== key));
        },

        removeAnimated(key, element) {
            if (!element || prefersReducedMotion()) {
                this.remove(key);

                return;
            }

            if (element.classList.contains('cart-item-leaving')) {
                return;
            }

            element.style.setProperty('--cart-item-height', `${element.offsetHeight}px`);
            element.classList.add('cart-item-leaving');

            window.setTimeout(() => this.remove(key), 300);
        },

        clear() {
            persist([]);
        },

        clearAnimated(element) {
            if (!element || prefersReducedMotion()) {
                this.clear();

                return;
            }

            if (element.classList.contains('cart-list-leaving')) {
                return;
            }

            element.classList.add('cart-list-leaving');

            window.setTimeout(() => this.clear(), 300);
        },
    });
});
