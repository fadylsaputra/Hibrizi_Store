(() => {
    'use strict';

    // Di HP menu admin berupa baris tab yang bisa digeser: pastikan menu aktif terlihat.
    const active = document.querySelector('.admin-sidebar .sidebar-menu a.active');
    const bar = document.querySelector('.admin-sidebar');

    if (active && bar && bar.scrollWidth > bar.clientWidth) {
        const target = active.offsetLeft - (bar.clientWidth - active.offsetWidth) / 2;
        bar.scrollLeft = Math.max(0, target);
    }
})();
