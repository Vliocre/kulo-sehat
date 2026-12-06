<a href="{{ route('ai-assistant.index') }}"
   class="alice-fab"
   data-ai-orb
   title="Tanya Alice AI"
   aria-label="Buka Alice AI Assistant">
    <img src="{{ asset('images/figma/alice-face.svg') }}"
         alt="Alice AI"
         class="alice-fab__icon">
</a>

<style>
    .alice-fab {
        position: fixed;
        right: 28px;
        bottom: 28px;
        width: 56px;
        height: 56px;
        border-radius: 9999px;
        background-color: #0B6357;
        color: #FFFFFF;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        cursor: grab;
        touch-action: none;
        user-select: none;
        -webkit-user-select: none;
        box-shadow: 0 8px 22px rgba(9, 84, 74, 0.30);
        transition: transform 160ms ease, background-color 160ms ease;
    }

    .alice-fab:hover {
        background-color: #09544A;
        transform: translateY(-2px);
    }

    .alice-fab:active {
        cursor: grabbing;
    }

    .alice-fab__icon {
        width: 28px;
        height: 28px;
        object-fit: contain;
        pointer-events: none;
    }

    @media (max-width: 768px) {
        .alice-fab {
            right: 18px;
            bottom: 18px;
            width: 52px;
            height: 52px;
        }
        .alice-fab__icon {
            width: 26px;
            height: 26px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const orb = document.querySelector('[data-ai-orb]');
    if (!orb) return;

    const storageKey = 'helavio-alice-fab-pos';
    let dragging = false;
    let moved = false;
    let startX = 0;
    let startY = 0;
    let offsetX = 0;
    let offsetY = 0;

    try {
        const saved = localStorage.getItem(storageKey);
        if (saved) {
            const pos = JSON.parse(saved);
            const maxX = window.innerWidth - orb.offsetWidth - 8;
            const maxY = window.innerHeight - orb.offsetHeight - 8;
            const x = Math.max(8, Math.min(Number(pos.x) || 0, maxX));
            const y = Math.max(8, Math.min(Number(pos.y) || 0, maxY));
            orb.style.left = x + 'px';
            orb.style.top = y + 'px';
            orb.style.right = 'auto';
            orb.style.bottom = 'auto';
        }
    } catch (_) {}

    orb.addEventListener('pointerdown', function (e) {
        if (e.button !== 0 && e.pointerType === 'mouse') return;
        dragging = true;
        moved = false;
        const rect = orb.getBoundingClientRect();
        offsetX = e.clientX - rect.left;
        offsetY = e.clientY - rect.top;
        startX = e.clientX;
        startY = e.clientY;
        orb.style.transition = 'none';
        orb.setPointerCapture(e.pointerId);
        e.preventDefault();
    });

    orb.addEventListener('pointermove', function (e) {
        if (!dragging) return;
        if (Math.hypot(e.clientX - startX, e.clientY - startY) > 6) {
            moved = true;
        }
        const maxX = window.innerWidth - orb.offsetWidth - 8;
        const maxY = window.innerHeight - orb.offsetHeight - 8;
        const x = Math.max(8, Math.min(e.clientX - offsetX, maxX));
        const y = Math.max(8, Math.min(e.clientY - offsetY, maxY));
        orb.style.left = x + 'px';
        orb.style.top = y + 'px';
        orb.style.right = 'auto';
        orb.style.bottom = 'auto';
    });

    function finishDrag(e) {
        if (!dragging) return;
        dragging = false;
        try { orb.releasePointerCapture(e.pointerId); } catch (_) {}
        orb.style.transition = 'transform 160ms ease, background-color 160ms ease';
        const rect = orb.getBoundingClientRect();
        try {
            localStorage.setItem(storageKey, JSON.stringify({ x: rect.left, y: rect.top }));
        } catch (_) {}
        if (!moved) {
            window.location.href = orb.getAttribute('href');
        }
    }

    orb.addEventListener('pointerup', finishDrag);
    orb.addEventListener('pointercancel', finishDrag);
    orb.addEventListener('click', function (e) {
        if (moved) e.preventDefault();
    });
});
</script>
