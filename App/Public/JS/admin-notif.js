(() => {
    'use strict';

    // Badge pesanan menunggu pada menu admin + toast saat ada pesanan baru.
    const ENDPOINT = 'index.php?action=order-notif';
    const INTERVAL = 30000;
    const baseTitle = document.title.replace(/^\(\d+\)\s*/, '');

    const links = Array.from(document.querySelectorAll(
        '.sidebar-menu a[href*="action=orders-admin"], .nav-account a[href*="action=dashboard"]'
    ));
    if (!links.length) return;

    const badges = links.map((link) => {
        const badge = document.createElement('span');
        badge.className = 'notif-badge';
        badge.hidden = true;
        badge.setAttribute('aria-label', 'pesanan menunggu');
        link.appendChild(badge);
        return badge;
    });

    let lastSeenId = null;

    function showToast(text) {
        const old = document.querySelector('.notif-toast');
        if (old) old.remove();

        const toast = document.createElement('a');
        toast.className = 'notif-toast';
        toast.href = 'index.php?action=orders-admin&status=menunggu';
        toast.textContent = text;
        document.body.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 20);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 8000);
    }

    async function refresh() {
        try {
            const response = await fetch(ENDPOINT, { credentials: 'same-origin', cache: 'no-store' });
            if (!response.ok) return;
            const data = await response.json();
            const waiting = Number(data.waiting) || 0;

            badges.forEach((badge) => {
                badge.hidden = waiting === 0;
                badge.textContent = waiting > 99 ? '99+' : String(waiting);
            });
            document.title = waiting > 0 ? '(' + waiting + ') ' + baseTitle : baseTitle;

            if (lastSeenId !== null && data.latest_id > lastSeenId) {
                showToast('Ada pesanan baru menunggu konfirmasi (' + waiting + ' total)');
            }
            lastSeenId = data.latest_id;
        } catch (error) {
            // Gagal sesaat (koneksi putus) diabaikan; dicoba lagi pada siklus berikutnya.
        }
    }

    refresh();
    setInterval(() => { if (!document.hidden) refresh(); }, INTERVAL);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) refresh(); });
})();
