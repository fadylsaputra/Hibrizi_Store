(() => {
    'use strict';

    // Keranjang disimpan di database (tabel `keranjang`) per akun.
    // Data awal (login/ID produk/token) diberikan server lewat window.HIBRIZI_KERANJANG.
    const config = window.HIBRIZI_KERANJANG || {};
    const toggleUrl = config.toggleUrl || 'index.php?action=keranjang-toggle';
    const loginUrl = config.loginUrl || 'index.php?action=login';

    let keranjang = Array.isArray(config.ids) ? config.ids.map(Number) : [];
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
        let toast = document.getElementById('keranjangToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'keranjangToast';
            toast.className = 'keranjang-toast';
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

    const refreshKeranjang = () => {
        document.querySelectorAll('.js-keranjang').forEach((button) => {
            const active = keranjang.includes(getProductId(button));
            const icon = `<i class="bi ${active ? 'bi-cart-check-fill' : 'bi-cart-plus'}" aria-hidden="true"></i>`;

            button.classList.toggle('is-active', active);
            button.innerHTML = button.hasAttribute('data-label')
                ? `${icon} ${active ? 'Ada di Keranjang' : 'Tambah ke Keranjang'}`
                : icon;
            button.setAttribute('aria-label', active ? 'Hapus dari keranjang' : 'Tambah ke keranjang');
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        document.querySelectorAll('[data-count="keranjang"]').forEach((element) => {
            element.textContent = keranjang.length;
        });

        // Halaman Keranjang: sembunyikan kartu yang baru dihapus, tampilkan pesan kosong bila habis.
        if (document.body.dataset.featurePage === 'keranjang') {
            let visibleCount = 0;
            document.querySelectorAll('.feature-page-products [data-product]').forEach((card) => {
                const visible = keranjang.includes(getProductId(card));
                card.hidden = !visible;
                if (visible) visibleCount++;
            });
            const empty = document.querySelector('.feature-empty');
            if (empty) empty.hidden = visibleCount > 0;
        }
    };

    const toggleKeranjang = async (button) => {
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
                showToast('Silakan login dulu untuk menyimpan ke keranjang.', 'info');
                setTimeout(() => {
                    window.location.href = result.login_url || loginUrl;
                }, 900);
                return;
            }

            if (!response.ok || !result.success) {
                showToast(result.message || 'Keranjang gagal diperbarui.', 'error');
                return;
            }

            keranjang = Array.isArray(result.ids) ? result.ids.map(Number) : keranjang;
            refreshKeranjang();
            showToast(result.message, 'success');
        } catch {
            showToast('Tidak dapat terhubung ke server.', 'error');
        } finally {
            busy = false;
            button.disabled = false;
        }
    };

    document.addEventListener('click', (event) => {
        const button = event.target.closest('.js-keranjang');
        if (!button) return;
        event.preventDefault();
        toggleKeranjang(button);
    });

    // Hapus data riwayat lama jika storage browser mengizinkan akses.
    try {
        window.localStorage.removeItem('hibrizi_recent');
    } catch {
        // localStorage tidak tersedia: tidak masalah.
    }

    refreshKeranjang();
})();
