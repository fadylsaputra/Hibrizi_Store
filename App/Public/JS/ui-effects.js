(function () {
    'use strict';
    function initImageSkeletons() {
        document.querySelectorAll('.product-card picture, .banner-image picture, .testimonial-public-card picture, .detail-photo').forEach(function (box) {
            var img = box.querySelector('img');
            if (!img) return;
            box.classList.add('skeleton-media');
            function markLoaded() { box.classList.add('is-loaded'); }
            if (img.complete && img.naturalWidth > 0) { markLoaded(); }
            else {
                img.addEventListener('load', markLoaded, { once: true });
                img.addEventListener('error', markLoaded, { once: true });
                setTimeout(markLoaded, 2500);
            }
        });
    }
    function initStaggerAnimations() {
        document.querySelectorAll('.product-card, .dash-card, .summary-card, .rpt-card, .trust-card, .testimonial-public-card').forEach(function (el, idx) {
            el.style.animationDelay = Math.min(idx * 45, 360) + 'ms';
            el.classList.add('anim-reveal');
        });
    }
    function createSkeletonOverlay() {
        var overlay = document.createElement('div');
        overlay.className = 'page-skeleton-overlay';
        overlay.setAttribute('aria-hidden', 'true');
        overlay.innerHTML =
            '<div class="skel-shell"><div class="skel-block skel-bar"></div><div class="skel-block skel-hero"></div><div class="skel-grid">' +
            '<div class="skel-card"><div class="skel-block skel-thumb"></div><div class="skel-block skel-line w70"></div><div class="skel-block skel-line w45"></div><div class="skel-block skel-btn"></div></div>' +
            '<div class="skel-card"><div class="skel-block skel-thumb"></div><div class="skel-block skel-line w70"></div><div class="skel-block skel-line w45"></div><div class="skel-block skel-btn"></div></div>' +
            '<div class="skel-card"><div class="skel-block skel-thumb"></div><div class="skel-block skel-line w70"></div><div class="skel-block skel-line w45"></div><div class="skel-block skel-btn"></div></div>' +
            '<div class="skel-card"><div class="skel-block skel-thumb"></div><div class="skel-block skel-line w70"></div><div class="skel-block skel-line w45"></div><div class="skel-block skel-btn"></div></div>' +
            '</div></div>';
        document.body.appendChild(overlay);
        return overlay;
    }
    function initNavigationSkeleton() {
        var overlay = createSkeletonOverlay();
        function showSkeleton() { overlay.classList.add('is-active'); }
        document.querySelectorAll('form.nav-search, form#filterPanel, form.rpt-picker').forEach(function (form) {
            form.addEventListener('submit', showSkeleton);
        });
        document.querySelectorAll('.nav-menu a, .sidebar-menu a, .rpt-tabs a, .rpt-filters a, .order-filters a, .detail-link').forEach(function (link) {
            link.addEventListener('click', function (e) {
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || link.target === '_blank') return;
                showSkeleton();
            });
        });
        window.addEventListener('pageshow', function () { overlay.classList.remove('is-active'); });
    }
    document.addEventListener('DOMContentLoaded', function () {
        initImageSkeletons();
        initStaggerAnimations();
        initNavigationSkeleton();
    });
})();