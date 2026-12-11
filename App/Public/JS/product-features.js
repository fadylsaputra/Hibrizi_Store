(() => {
    'use strict';

    // Wishlist disimpan di database (tabel `wishlists`) per akun.
    // Data awal (login/ID produk/token) diberikan server lewat window.HIBRIZI_WISHLIST.
    const config = window.HIBRIZI_WISHLIST || {};
    const toggleUrl = config.toggleUrl || 'index.php?action=wishlist-toggle';
    const loginUrl = config.loginUrl || 'index.php?action=login';

    let wishlist = Array.isArray(config.ids) ? config.ids.map(Number) : [];
    let busy = false;
    let toastTimer = null;

    const getProductId = (element) => {
        const holder = element.closest('[data-product-id], [data-product]');
        if (!holder) return 0;
        if (holder.dataset.productId) return Number(holder.dataset.productId) || 0;
        try {
            return Number(JSON.parse(holder.dataset.product).id) || 0;
        } catch {
            return 0;
        }
    };

    const showToast = (message, type) => {
        let toast = document.getElementById('wishlistToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'wishlistToast';
            toast.className = 'wishlist-toast';
            toast.setAttribute('role', 'status');
            toast.setAttribute('aria-live', 'polite');
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.dataset.type = type || 'info';
        toast.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 2600);
    };

    const refreshWishlist = () => {
        document.querySelectorAll('.js-wishlist').forEach((button) => {
            const active = wishlist.includes(getProductId(button));
            const icon = active ? '♥' : '♡';

            button.classList.toggle('is-active', active);
            button.textContent = button.hasAttribute('data-label')
                ? `${icon} ${active ? 'Tersimpan di Wishlist' : 'Simpan ke Wishlist'}`
                : icon;
            button.setAttribute('aria-label', active ? 'Hapus dari wishlist' : 'Tambah ke wishlist');
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        document.querySelectorAll('[data-count="wishlist"]').forEach((element) => {
            element.textContent = wishlist.length;
        });

        // Halaman Wishlist: sembunyikan kartu yang baru dihapus, tampilkan pesan kosong bila habis.
        if (document.body.dataset.featurePage === 'wishlist') {
            let visibleCount = 0;
            document.querySelectorAll('.feature-page-products [data-product]').forEach((card) => {
                const visible = wishlist.includes(getProductId(card));
                card.hidden = !visible;
                if (visible) visibleCount++;
            });
            const empty = document.querySelector('.feature-empty');
            if (empty) empty.hidden = visibleCount > 0;
        }
    };

    const toggleWishlist = async (button) => {
        const id = getProductId(button);
        if (!id || busy) return;

        busy = true;
        button.disabled = true;

        try {
            const body = new FormData();
            body.append('product_id', String(id));
            body.append('return_to', 'index.php' + window.location.search);

            const response = await fetch(toggleUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-Token': config.csrf || '',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body
            });

            let result = {};
            try {
                result = await response.json();
            } catch {
                result = {};
            }

            if (response.status === 401 || result.login_required) {
                showToast('Silakan login dulu untuk menyimpan wishlist.', 'info');
                setTimeout(() => {
                    window.location.href = result.login_url || loginUrl;
                }, 900);
                return;
            }

            if (!response.ok || !result.success) {
                showToast(result.message || 'Wishlist gagal diperbarui.', 'error');
                return;
            }

            wishlist = Array.isArray(result.ids) ? result.ids.map(Number) : wishlist;
            refreshWishlist();
            showToast(result.message, 'success');
        } catch {
            showToast('Tidak dapat terhubung ke server.', 'error');
        } finally {
            busy = false;
            button.disabled = false;
        }
    };

    document.addEventListener('click', (event) => {
        const button = event.target.closest('.js-wishlist');
        if (!button) return;
        event.preventDefault();
        toggleWishlist(button);
    });

    // Hapus data riwayat lama jika storage browser mengizinkan akses.
    try {
        window.localStorage.removeItem('hibrizi_recent');
    } catch {
        // localStorage tidak tersedia: tidak masalah.
    }

    refreshWishlist();
})();
