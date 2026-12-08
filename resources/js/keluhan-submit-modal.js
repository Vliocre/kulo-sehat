const MIN_LOADING_MS = 1500;

const escapeHtml = (value) => String(value ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');

const sleep = (ms) => new Promise((resolve) => window.setTimeout(resolve, ms));

let assetsPromise = null;
const loadLottieAssets = () => {
    if (!assetsPromise) {
        assetsPromise = Promise.all([
            import('lottie-web/build/player/lottie_light'),
            import('./animations/keluhan-loading.json'),
            import('./animations/keluhan-success.json'),
        ]).then(([lottieMod, loadingMod, successMod]) => ({
            lottie: lottieMod.default ?? lottieMod,
            loadingData: loadingMod.default ?? loadingMod,
            successData: successMod.default ?? successMod,
        }));
    }

    return assetsPromise;
};

const createModalMarkup = () => {
    const overlay = document.createElement('div');
    overlay.id = 'helavio-keluhan-modal';
    overlay.className = 'fixed inset-0 z-[120] hidden items-center justify-center bg-[#0F2623]/45 p-4 backdrop-blur-[3px]';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-labelledby', 'hkm-title');

    overlay.innerHTML = `
        <div id="hkm-card" class="w-full max-w-[410px] rounded-[24px] bg-white p-6 sm:p-7 text-center shadow-[0_24px_60px_rgba(15,38,35,0.22)] transition-all duration-200 scale-95 opacity-0">
            <div data-hkm-view="confirm" class="hidden">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#EDF5F3] text-[#0B6357]">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 2 11 13" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m22 2-7 20-4-9-9-4 20-7Z" />
                    </svg>
                </div>
                <h3 id="hkm-title" class="mt-4 text-[19px] font-bold tracking-tight text-[#0F2623]">Yakin ingin mengirim keluhan?</h3>
                <p id="hkm-confirm-desc" class="mt-1.5 text-[13.5px] leading-relaxed text-[#425C57]">
                    Pastikan judul, detail gejala, dan foto pendukung sudah sesuai sebelum diteruskan ke dokter.
                </p>
                <div id="hkm-preview" class="mt-4 hidden rounded-[14px] bg-[#F4F8F7] px-4 py-3 text-left">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#6E8580]">Ringkasan keluhan</p>
                    <p id="hkm-preview-title" class="mt-1 truncate text-[13.5px] font-semibold text-[#0F2623]"></p>
                    <p id="hkm-preview-file" class="mt-0.5 hidden truncate text-[12px] text-[#0B6357]"></p>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-2.5">
                    <button type="button" data-hkm-cancel class="rounded-[12px] bg-[#EDF5F3] px-4 py-2.5 text-[13.5px] font-semibold text-[#0B6357] transition hover:bg-[#DCECE8]">
                        Periksa Lagi
                    </button>
                    <button type="button" data-hkm-submit class="rounded-[12px] bg-[#0B6357] px-4 py-2.5 text-[13.5px] font-semibold text-white transition hover:bg-[#09544A]">
                        Ya, Kirim
                    </button>
                </div>
            </div>

            <div data-hkm-view="loading" class="hidden py-2">
                <div id="hkm-lottie-loading" class="mx-auto h-[165px] w-[220px]" aria-hidden="true"></div>
                <h3 id="hkm-loading-title" class="mt-2 text-[18px] font-bold tracking-tight text-[#0F2623]">Sedang mengirim keluhan...</h3>
                <p id="hkm-loading-desc" class="mt-1.5 text-[13.5px] leading-relaxed text-[#425C57]">
                    Mohon tunggu sebentar, keluhan Anda sedang diteruskan ke dokter Helavio.
                </p>
            </div>

            <div data-hkm-view="success" class="hidden py-1">
                <div id="hkm-lottie-success" class="mx-auto h-[132px] w-[132px]" aria-hidden="true"></div>
                <h3 id="hkm-success-title" class="mt-2 text-[20px] font-bold tracking-tight text-[#0F2623]">Keluhan Berhasil Dikirim</h3>
                <p id="hkm-success-desc" class="mt-1.5 text-[13.5px] leading-relaxed text-[#425C57]">
                    Keluhan Anda sudah masuk ke antrean dokter Helavio. Jawaban dokter dapat dipantau di riwayat keluhan.
                </p>
                <button type="button" data-hkm-done class="mt-6 w-full rounded-[12px] bg-[#0B6357] px-5 py-3 text-[14px] font-semibold text-white transition hover:bg-[#09544A]">
                    Selesai
                </button>
            </div>

            <div data-hkm-view="error" class="hidden py-1">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#FEF2F2] text-[#DC2626]">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4.5m0 3.5h.01" />
                    </svg>
                </div>
                <h3 class="mt-4 text-[18px] font-bold tracking-tight text-[#0F2623]">Keluhan Gagal Dikirim</h3>
                <p id="hkm-error-message" class="mt-1.5 text-[13.5px] leading-relaxed text-[#DC2626]"></p>
                <button type="button" data-hkm-close-error class="mt-6 w-full rounded-[12px] bg-[#EDF5F3] px-5 py-2.5 text-[13.5px] font-semibold text-[#0B6357] transition hover:bg-[#DCECE8]">
                    Kembali ke Formulir
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(overlay);
    return overlay;
};

const initKeluhanSubmitModal = () => {
    const forms = Array.from(document.querySelectorAll('form[data-keluhan-confirm-form]'));
    if (forms.length === 0) return;

    // Preload Lottie SVG player & JSON animations right away on pages with keluhan forms.
    loadLottieAssets().catch(() => {});

    const overlay = createModalMarkup();
    const card = overlay.querySelector('#hkm-card');
    const views = {
        confirm: overlay.querySelector('[data-hkm-view="confirm"]'),
        loading: overlay.querySelector('[data-hkm-view="loading"]'),
        success: overlay.querySelector('[data-hkm-view="success"]'),
        error: overlay.querySelector('[data-hkm-view="error"]'),
    };

    const confirmTitleEl = overlay.querySelector('#hkm-title');
    const confirmDescEl = overlay.querySelector('#hkm-confirm-desc');
    const previewWrap = overlay.querySelector('#hkm-preview');
    const previewTitleEl = overlay.querySelector('#hkm-preview-title');
    const previewFileEl = overlay.querySelector('#hkm-preview-file');
    const loadingTitleEl = overlay.querySelector('#hkm-loading-title');
    const loadingDescEl = overlay.querySelector('#hkm-loading-desc');
    const successTitleEl = overlay.querySelector('#hkm-success-title');
    const successDescEl = overlay.querySelector('#hkm-success-desc');
    const errorMessageEl = overlay.querySelector('#hkm-error-message');

    const loadingContainer = overlay.querySelector('#hkm-lottie-loading');
    const successContainer = overlay.querySelector('#hkm-lottie-success');

    const cancelBtn = overlay.querySelector('[data-hkm-cancel]');
    const confirmSubmitBtn = overlay.querySelector('[data-hkm-submit]');
    const doneBtn = overlay.querySelector('[data-hkm-done]');
    const closeErrorBtn = overlay.querySelector('[data-hkm-close-error]');

    let activeForm = null;
    let currentState = null;
    let successRedirectUrl = null;
    let activeLottie = null;

    const destroyLottie = () => {
        if (activeLottie) {
            try {
                activeLottie.destroy();
            } catch (_) {
                // Ignore cleanup errors.
            }
            activeLottie = null;
        }
        loadingContainer.innerHTML = '';
        successContainer.innerHTML = '';
    };

    const showView = (state) => {
        currentState = state;
        Object.entries(views).forEach(([key, el]) => {
            el.classList.toggle('hidden', key !== state);
        });
    };

    const openModal = () => {
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        document.body.style.overflow = 'hidden';
        window.requestAnimationFrame(() => {
            card.classList.remove('scale-95', 'opacity-0');
            card.classList.add('scale-100', 'opacity-100');
        });
    };

    const closeModal = () => {
        if (currentState === 'loading') return;

        if (currentState === 'success') {
            completeAfterSuccess();
            return;
        }

        destroyLottie();
        card.classList.remove('scale-100', 'opacity-100');
        card.classList.add('scale-95', 'opacity-0');
        document.body.style.overflow = '';
        window.setTimeout(() => {
            overlay.classList.add('hidden');
            overlay.classList.remove('flex');
            currentState = null;
        }, 160);
    };

    const completeAfterSuccess = () => {
        destroyLottie();
        document.body.style.overflow = '';
        if (successRedirectUrl) {
            window.location.assign(successRedirectUrl);
        } else {
            window.location.reload();
        }
    };

    const playLottie = async (container, key, loop) => {
        destroyLottie();
        try {
            const assets = await loadLottieAssets();
            const animationData = JSON.parse(
                JSON.stringify(key === 'loading' ? assets.loadingData : assets.successData)
            );
            activeLottie = assets.lottie.loadAnimation({
                container,
                renderer: 'svg',
                loop,
                autoplay: true,
                animationData,
                rendererSettings: {
                    preserveAspectRatio: 'xMidYMid meet',
                },
            });
        } catch (_) {
            container.innerHTML = key === 'loading'
                ? '<div class="mx-auto mt-10 h-10 w-10 animate-spin rounded-full border-4 border-[#DCE8E5] border-t-[#0B6357]"></div>'
                : '<div class="mx-auto mt-4 flex h-20 w-20 items-center justify-center rounded-full bg-[#0B6357] text-white"><svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg></div>';
        }
    };

    const extractErrorMessage = (data, status) => {
        if (data && data.errors && typeof data.errors === 'object') {
            const firstError = Object.values(data.errors).flat().find(Boolean);
            if (firstError) return String(firstError);
        }
        if (data && typeof data.message === 'string' && data.message.trim() !== '') {
            return data.message;
        }
        if (status === 419) {
            return 'Sesi halaman sudah kedaluwarsa. Muat ulang halaman lalu coba kirim lagi.';
        }
        if (status === 413) {
            return 'Ukuran foto lampiran terlalu besar. Gunakan gambar dengan ukuran lebih kecil.';
        }
        return 'Terjadi kesalahan saat mengirim keluhan. Silakan coba lagi.';
    };

    const submitActiveForm = async () => {
        if (!activeForm || currentState === 'loading') return;

        const form = activeForm;
        successRedirectUrl = null;

        loadingTitleEl.textContent = form.dataset.loadingTitle || 'Sedang mengirim keluhan...';
        loadingDescEl.textContent = form.dataset.loadingDesc
            || 'Mohon tunggu sebentar, keluhan Anda sedang diteruskan ke dokter Helavio.';

        showView('loading');
        await playLottie(loadingContainer, 'loading', true);

        const csrfToken = form.querySelector('input[name="_token"]')?.value
            || document.querySelector('meta[name="csrf-token"]')?.content
            || '';

        const requestPromise = fetch(form.action, {
            method: (form.method || 'POST').toUpperCase(),
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
            },
            body: new FormData(form),
            credentials: 'same-origin',
        }).then(async (response) => {
            const data = await response.json().catch(() => ({}));
            return { ok: response.ok, status: response.status, data };
        }).catch(() => ({
            ok: false,
            status: 0,
            data: { message: 'Koneksi terputus saat mengirim keluhan. Periksa internet Anda lalu coba lagi.' },
        }));

        const [result] = await Promise.all([requestPromise, sleep(MIN_LOADING_MS)]);

        if (!result.ok) {
            destroyLottie();
            errorMessageEl.innerHTML = escapeHtml(extractErrorMessage(result.data, result.status));
            showView('error');
            closeErrorBtn?.focus();
            return;
        }

        successRedirectUrl = typeof result.data?.redirect_url === 'string' && result.data.redirect_url
            ? result.data.redirect_url
            : null;

        successTitleEl.textContent = form.dataset.successTitle || 'Keluhan Berhasil Dikirim';
        successDescEl.textContent = form.dataset.successDesc
            || 'Keluhan Anda sudah masuk ke antrean dokter Helavio. Jawaban dokter dapat dipantau di riwayat keluhan.';
        doneBtn.textContent = form.dataset.doneLabel || (successRedirectUrl ? 'Buka Percakapan' : 'Selesai');

        form.reset();
        showView('success');
        await playLottie(successContainer, 'success', false);
        doneBtn?.focus();
    };

    forms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();

            if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
                return;
            }

            activeForm = form;
            confirmTitleEl.textContent = form.dataset.confirmTitle || 'Yakin ingin mengirim keluhan?';
            confirmDescEl.textContent = form.dataset.confirmDesc
                || 'Pastikan judul, detail gejala, dan foto pendukung sudah sesuai sebelum diteruskan ke dokter.';
            confirmSubmitBtn.textContent = form.dataset.confirmButton || 'Ya, Kirim';

            const judulInput = form.querySelector('input[name="judul"]');
            const fileInput = form.querySelector('input[type="file"]');
            const judulValue = judulInput?.value?.trim() || '';
            const fileName = fileInput?.files?.[0]?.name || '';

            if (judulValue || fileName) {
                previewWrap.classList.remove('hidden');
                previewTitleEl.textContent = judulValue || 'Keluhan tanpa judul';
                if (fileName) {
                    previewFileEl.textContent = `Lampiran: ${fileName}`;
                    previewFileEl.classList.remove('hidden');
                } else {
                    previewFileEl.classList.add('hidden');
                }
            } else {
                previewWrap.classList.add('hidden');
            }

            showView('confirm');
            openModal();
            confirmSubmitBtn?.focus();
        });
    });

    cancelBtn?.addEventListener('click', closeModal);
    closeErrorBtn?.addEventListener('click', closeModal);
    confirmSubmitBtn?.addEventListener('click', submitActiveForm);
    doneBtn?.addEventListener('click', completeAfterSuccess);

    overlay.addEventListener('click', (event) => {
        if (event.target === overlay) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && currentState && currentState !== 'loading') {
            closeModal();
        }
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initKeluhanSubmitModal, { once: true });
} else {
    initKeluhanSubmitModal();
}
