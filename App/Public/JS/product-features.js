(() => {
    'use strict';

    const WISHLIST_KEY = 'hibrizi_wishlist';

    const getStorage = () => {
        try {
            return window.localStorage;
        } catch {
            return null;
        }
    };

    const readWishlist = () => {
        try {
            const storage = getStorage();
            if (!storage) return [];
            const value = JSON.parse(storage.getItem(WISHLIST_KEY) || '[]');
            return Array.isArray(value)
                ? [...new Set(value.map(Number).filter(Number.isFinite))]
                : [];
        } catch {
            return [];
        }
    };

    const saveWishlist = (ids) => {
        try {
            const storage = getStorage();
            if (!storage) return false;
            storage.setItem(WISHLIST_KEY, JSON.stringify([...new Set(ids)]));
            return true;
        } catch {
            return false;
        }
    };

    const getProductId = (card) => {
        try {
            return Number(JSON.parse(card.dataset.product).id);
        } catch {
            return 0;
        }
    };

    const refreshWishlist = () => {
        const wishlist = readWishlist();

        document.querySelectorAll('.js-wishlist').forEach((button) => {
            const card = button.closest('[data-product]');
            const active = card && wishlist.includes(getProductId(card));
            button.classList.toggle('is-active', Boolean(active));
            button.textContent = active ? '♥' : '♡';
            button.setAttribute('aria-label', active ? 'Hapus dari wishlist' : 'Tambah ke wishlist');
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        document.querySelectorAll('[data-count="wishlist"]').forEach((element) => {
            element.textContent = wishlist.length;
        });



        // Pada halaman Wishlist, tampilkan hanya produk yang disimpan.
        if (document.body.dataset.featurePage === 'wishlist') {
            const cards = document.querySelectorAll('.feature-page-products [data-product]');
            let visibleCount = 0;
            cards.forEach((card) => {
                const visible = wishlist.includes(getProductId(card));
                card.hidden = !visible;
                if (visible) visibleCount++;
            });
            const empty = document.querySelector('.feature-empty');
            if (empty) empty.hidden = visibleCount > 0;
        }
    };

    document.addEventListener('click', (event) => {
        const button = event.target.closest('.js-wishlist');
        if (!button) return;

        const card = button.closest('[data-product]');
        if (!card) return;

        const id = getProductId(card);
        if (!id) return;

        const wishlist = readWishlist();
        const updated = wishlist.includes(id)
            ? wishlist.filter((item) => item !== id)
            : [...wishlist, id];

        saveWishlist(updated);
        refreshWishlist();
    });

    // Hapus data riwayat lama jika storage browser mengizinkan akses.
    try {
        const storage = getStorage();
        if (storage) storage.removeItem('hibrizi_recent');
    } catch {
        // Wishlist tetap dapat ditampilkan tanpa localStorage.
    }

    refreshWishlist();
})();
