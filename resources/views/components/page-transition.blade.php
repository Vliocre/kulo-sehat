<div
    id="helavio-page-transition"
    data-aos-disabled
    class="hpt-overlay"
    aria-hidden="true"
>
    <div class="hpt-bar"><span></span></div>

    <div class="hpt-center">
        <div class="hpt-emblem">
            <span class="hpt-halo"></span>
            <span class="hpt-halo hpt-halo--delay"></span>
            <div class="hpt-medallion">
                <svg class="hpt-ecg" viewBox="0 0 64 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path
                        class="hpt-ecg-guide"
                        d="M3 21 H16 L20 15.5 L24 25.5 L29.5 7 L34.5 33 L39 17.5 L43 21 H61"
                        stroke="#0B6357"
                        stroke-opacity="0.16"
                        stroke-width="2.4"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                    <path
                        class="hpt-ecg-pulse"
                        d="M3 21 H16 L20 15.5 L24 25.5 L29.5 7 L34.5 33 L39 17.5 L43 21 H61"
                        stroke="url(#hpt-ecg-grad)"
                        stroke-width="2.6"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                    <defs>
                        <linearGradient id="hpt-ecg-grad" x1="3" y1="20" x2="61" y2="20" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#0B6357" />
                            <stop offset="65%" stop-color="#10B981" />
                            <stop offset="100%" stop-color="#2EC4B6" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>
        </div>
        <span class="hpt-brand font-brand">Helavio</span>
        <span id="hpt-label" class="hpt-label">Memuat halaman</span>
    </div>
</div>
<script>
(function () {
    try {
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            sessionStorage.removeItem('helavio_nav_transition');
            return;
        }
        var raw = sessionStorage.getItem('helavio_nav_transition');
        if (!raw) return;
        var payload = JSON.parse(raw);
        if (!payload || typeof payload.ts !== 'number' || (Date.now() - payload.ts) > 5000) {
            sessionStorage.removeItem('helavio_nav_transition');
            return;
        }
        var overlay = document.getElementById('helavio-page-transition');
        var labelEl = document.getElementById('hpt-label');
        if (overlay) {
            if (labelEl && payload.label) {
                labelEl.textContent = payload.label;
            }
            overlay.classList.add('is-active', 'is-instant');
            document.documentElement.classList.add('hpt-entering');
        }
    } catch (_) {}
})();
</script>
