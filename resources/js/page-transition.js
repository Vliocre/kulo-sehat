const STORAGE_KEY = 'helavio_nav_transition';
const EXIT_DELAY_MS = 330;
const ENTER_HOLD_MS = 170;

const ROUTE_LABELS = [
    { match: /^\/(dashboard)?$/i, label: 'Membuka Beranda' },
    { match: /^\/artikel/i, label: 'Membuka Artikel Kesehatan' },
    { match: /^\/kalkulator/i, label: 'Membuka Kalkulator BMI' },
    { match: /^\/keluhan/i, label: 'Membuka Keluhan Dokter' },
    { match: /^\/dokter\/|\/daftar-dokter/i, label: 'Membuka Layanan Dokter' },
    { match: /^\/daftar-premium|\/premium/i, label: 'Membuka Helavio Plus' },
    { match: /^\/ai-assistant/i, label: 'Membuka Asisten AI' },
    { match: /^\/kategori|\/panduan-topik/i, label: 'Membuka Panduan Topik' },
    { match: /^\/profile|\/profil/i, label: 'Membuka Profil Akun' },
    { match: /^\/login/i, label: 'Membuka Halaman Masuk' },
    { match: /^\/register/i, label: 'Membuka Pendaftaran' },
    { match: /^\/admin/i, label: 'Membuka Panel Admin' },
];

const resolveDestinationLabel = (anchor, url) => {
    const explicit = anchor.getAttribute('data-transition-label');
    if (explicit && explicit.trim()) {
        return explicit.trim();
    }

    for (const rule of ROUTE_LABELS) {
        if (rule.match.test(url.pathname)) {
            return rule.label;
        }
    }

    const rawText = (anchor.textContent || '').replace(/\s+/g, ' ').trim();
    if (rawText && rawText.length <= 28 && !/^\d+$/.test(rawText)) {
        return `Membuka ${rawText}`;
    }

    return 'Memuat halaman';
};

const shouldInterceptLink = (event, anchor) => {
    if (!anchor || event.defaultPrevented) return false;
    if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return false;
    if (anchor.hasAttribute('download') || anchor.hasAttribute('data-no-transition')) return false;

    const target = (anchor.getAttribute('target') || '').trim().toLowerCase();
    if (target && target !== '_self') return false;

    const rawHref = anchor.getAttribute('href');
    if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('javascript:') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) {
        return false;
    }

    let url;
    try {
        url = new URL(anchor.href, window.location.href);
    } catch (_) {
        return false;
    }

    if (url.origin !== window.location.origin) return false;
    if (!['http:', 'https:'].includes(url.protocol)) return false;

    // Skip same-page anchor jumps or identical URL clicks.
    const sameDocument = url.pathname === window.location.pathname && url.search === window.location.search;
    if (sameDocument && (url.hash || url.href === window.location.href)) {
        return false;
    }

    // Skip logout/download/attachment endpoints that shouldn't show a page curtain.
    if (/\/(lampiran|attachment|download|export)\b/i.test(url.pathname)) {
        return false;
    }

    return url;
};

const initPageTransition = () => {
    const overlay = document.getElementById('helavio-page-transition');
    if (!overlay) return;

    const labelEl = document.getElementById('hpt-label');
    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let isNavigating = false;
    let failsafeTimer = null;

    const resetOverlay = () => {
        isNavigating = false;
        if (failsafeTimer) {
            window.clearTimeout(failsafeTimer);
            failsafeTimer = null;
        }
        overlay.classList.remove('is-active', 'is-instant', 'is-leaving');
        document.documentElement.classList.remove('hpt-exiting', 'hpt-entering');
    };

    const revealCurrentPage = () => {
        try {
            sessionStorage.removeItem(STORAGE_KEY);
        } catch (_) {}

        if (!overlay.classList.contains('is-active')) {
            document.documentElement.classList.remove('hpt-entering');
            return;
        }

        window.setTimeout(() => {
            overlay.classList.remove('is-instant');
            overlay.classList.add('is-leaving');
            document.documentElement.classList.remove('hpt-entering');
            document.documentElement.classList.add('hpt-revealed');

            window.setTimeout(() => {
                overlay.classList.remove('is-active', 'is-leaving');
            }, 380);

            window.setTimeout(() => {
                document.documentElement.classList.remove('hpt-revealed');
            }, 520);
        }, ENTER_HOLD_MS);
    };

    if (reducedMotion) {
        resetOverlay();
        return;
    }

    if (overlay.classList.contains('is-active')) {
        window.requestAnimationFrame(revealCurrentPage);
    }

    document.addEventListener('click', (event) => {
        if (isNavigating) return;

        const targetEl = event.target instanceof Element ? event.target : null;
        const anchor = targetEl?.closest('a[href]');
        const url = shouldInterceptLink(event, anchor);
        if (!url) return;

        event.preventDefault();
        isNavigating = true;

        const label = resolveDestinationLabel(anchor, url);
        if (labelEl) {
            labelEl.textContent = label;
        }

        try {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify({
                ts: Date.now(),
                label,
            }));
        } catch (_) {}

        overlay.classList.remove('is-instant', 'is-leaving');
        document.documentElement.classList.add('hpt-exiting');

        window.requestAnimationFrame(() => {
            overlay.classList.add('is-active');
        });

        failsafeTimer = window.setTimeout(resetOverlay, 6000);

        window.setTimeout(() => {
            window.location.assign(url.href);
        }, EXIT_DELAY_MS);
    });

    window.addEventListener('pageshow', (event) => {
        if (event.persisted || isNavigating) {
            resetOverlay();
        }
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPageTransition, { once: true });
} else {
    initPageTransition();
}
