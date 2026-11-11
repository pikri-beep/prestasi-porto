<?php
/**
 * Komponen Modal Tailwind Bersama (Feedback & Konfirmasi) serta AJAX Form Handler.
 * Bergaya seragam dengan panel modal `#modal-evidence` (tanpa library eksternal).
 */
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

$presporFlashPopup = null;
if (!empty($_SESSION['flash_popup']) && is_array($_SESSION['flash_popup'])) {
    $presporFlashPopup = [
        'tipe' => ($_SESSION['flash_popup']['tipe'] ?? 'info') === 'success' ? 'success' : 'error',
        'title' => (string)($_SESSION['flash_popup']['title'] ?? 'Pemberitahuan'),
        'message' => (string)($_SESSION['flash_popup']['message'] ?? ''),
    ];
    unset($_SESSION['flash_popup']);
}
?>

<!-- Modal Feedback (Sukses / Error) -->
<div id="prespor-feedback-modal" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="prespor-feedback-title" role="dialog" aria-modal="true">
    <div id="prespor-feedback-backdrop" class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>
    <div class="flex min-h-full items-center justify-center p-4 text-center">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full max-w-md border-2 border-slate-300">
            <div class="bg-white px-6 py-4 flex items-center justify-between border-b-2 border-slate-200">
                <h3 id="prespor-feedback-title" class="text-sm font-black text-slate-900">Pemberitahuan</h3>
                <button type="button" id="prespor-feedback-close-x" class="rounded-lg p-1.5 text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition" aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 flex items-start gap-3.5">
                <div id="prespor-feedback-icon" class="w-10 h-10 rounded-xl border-2 flex items-center justify-center shrink-0"></div>
                <div class="flex-1 min-w-0 pt-0.5">
                    <p id="prespor-feedback-message" class="text-xs text-slate-700 leading-relaxed font-medium"></p>
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t-2 border-slate-200 flex items-center justify-end gap-2.5">
                <button type="button" id="prespor-feedback-action" class="px-4 py-2 text-xs font-bold bg-slate-900 hover:bg-slate-800 text-white rounded-xl transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Aksi (Tolak / Hapus) -->
<div id="prespor-confirm-modal" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="prespor-confirm-title" role="dialog" aria-modal="true">
    <div id="prespor-confirm-backdrop" class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>
    <div class="flex min-h-full items-center justify-center p-4 text-center">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 w-full max-w-md border-2 border-slate-300">
            <div class="bg-white px-6 py-4 flex items-center justify-between border-b-2 border-slate-200">
                <h3 id="prespor-confirm-title" class="text-sm font-black text-slate-900">Konfirmasi Tindakan</h3>
                <button type="button" id="prespor-confirm-close-x" class="rounded-lg p-1.5 text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition" aria-label="Tutup">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 flex items-start gap-3.5">
                <div id="prespor-confirm-icon" class="w-10 h-10 rounded-xl border-2 flex items-center justify-center shrink-0 bg-rose-50 border-rose-200 text-rose-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="flex-1 min-w-0 pt-0.5">
                    <p id="prespor-confirm-message" class="text-xs text-slate-700 leading-relaxed font-medium"></p>
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t-2 border-slate-200 flex items-center justify-end gap-2.5">
                <button type="button" id="prespor-confirm-cancel" class="px-4 py-2 text-xs font-bold text-slate-700 bg-white border-2 border-slate-200 hover:bg-slate-100 rounded-xl transition">
                    Batal
                </button>
                <button type="button" id="prespor-confirm-accept" class="px-4 py-2 text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white rounded-xl transition">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
</div>

<?php if ($presporFlashPopup !== null): ?>
<script id="prespor-flash-data" type="application/json"><?= json_encode($presporFlashPopup, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>

<script>
(function () {
    if (window.PresPorModal) return;

    const feedbackModal = document.getElementById('prespor-feedback-modal');
    const feedbackBackdrop = document.getElementById('prespor-feedback-backdrop');
    const feedbackTitle = document.getElementById('prespor-feedback-title');
    const feedbackMessage = document.getElementById('prespor-feedback-message');
    const feedbackIcon = document.getElementById('prespor-feedback-icon');
    const feedbackAction = document.getElementById('prespor-feedback-action');
    const feedbackCloseX = document.getElementById('prespor-feedback-close-x');

    const confirmModal = document.getElementById('prespor-confirm-modal');
    const confirmBackdrop = document.getElementById('prespor-confirm-backdrop');
    const confirmTitle = document.getElementById('prespor-confirm-title');
    const confirmMessage = document.getElementById('prespor-confirm-message');
    const confirmIcon = document.getElementById('prespor-confirm-icon');
    const confirmCancel = document.getElementById('prespor-confirm-cancel');
    const confirmAccept = document.getElementById('prespor-confirm-accept');
    const confirmCloseX = document.getElementById('prespor-confirm-close-x');

    let pendingFeedbackRedirect = '';
    let pendingConfirmResolve = null;

    function closeFeedback() {
        if (!feedbackModal) return;
        feedbackModal.classList.add('hidden');
        const nextUrl = pendingFeedbackRedirect;
        pendingFeedbackRedirect = '';
        if (nextUrl) {
            window.location.href = nextUrl;
        }
    }

    function showFeedback(opts) {
        if (!feedbackModal) return;
        const tipe = opts && opts.tipe === 'success' ? 'success' : 'error';
        const title = (opts && opts.title) ? String(opts.title) : (tipe === 'success' ? 'Berhasil' : 'Terjadi Kesalahan');
        const message = (opts && opts.message) ? String(opts.message) : '';
        const redirect = (opts && opts.redirect && tipe === 'success') ? String(opts.redirect) : '';

        pendingFeedbackRedirect = redirect;
        feedbackTitle.textContent = title;
        feedbackMessage.textContent = message;

        if (tipe === 'success') {
            feedbackIcon.className = 'w-10 h-10 rounded-xl border-2 flex items-center justify-center shrink-0 bg-emerald-50 border-emerald-200 text-emerald-700';
            feedbackIcon.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>';
            feedbackAction.className = 'px-4 py-2 text-xs font-bold bg-slate-900 hover:bg-slate-800 text-white rounded-xl transition';
            feedbackAction.textContent = redirect ? 'Lanjutkan' : 'Tutup';
        } else {
            feedbackIcon.className = 'w-10 h-10 rounded-xl border-2 flex items-center justify-center shrink-0 bg-rose-50 border-rose-200 text-rose-700';
            feedbackIcon.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>';
            feedbackAction.className = 'px-4 py-2 text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white rounded-xl transition';
            feedbackAction.textContent = 'Tutup';
        }

        feedbackModal.classList.remove('hidden');
        feedbackAction.focus();
    }

    function settleConfirm(result) {
        if (confirmModal) confirmModal.classList.add('hidden');
        const resolver = pendingConfirmResolve;
        pendingConfirmResolve = null;
        if (typeof resolver === 'function') {
            resolver(Boolean(result));
        }
    }

    function confirmDialog(opts) {
        if (pendingConfirmResolve) {
            settleConfirm(false);
        }
        const title = (opts && opts.title) ? String(opts.title) : 'Konfirmasi Tindakan';
        const message = (opts && opts.message) ? String(opts.message) : 'Apakah Anda yakin ingin melanjutkan?';
        const confirmLabel = (opts && opts.confirmLabel) ? String(opts.confirmLabel) : 'Ya, Lanjutkan';
        const cancelLabel = (opts && opts.cancelLabel) ? String(opts.cancelLabel) : 'Batal';
        const tone = (opts && opts.tone) ? String(opts.tone) : 'danger';

        confirmTitle.textContent = title;
        confirmMessage.textContent = message;
        confirmCancel.textContent = cancelLabel;
        confirmAccept.textContent = confirmLabel;

        if (tone === 'dark') {
            confirmIcon.className = 'w-10 h-10 rounded-xl border-2 flex items-center justify-center shrink-0 bg-slate-100 border-slate-300 text-slate-800';
            confirmAccept.className = 'px-4 py-2 text-xs font-bold bg-slate-900 hover:bg-slate-800 text-white rounded-xl transition';
        } else {
            confirmIcon.className = 'w-10 h-10 rounded-xl border-2 flex items-center justify-center shrink-0 bg-rose-50 border-rose-200 text-rose-700';
            confirmAccept.className = 'px-4 py-2 text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white rounded-xl transition';
        }

        confirmModal.classList.remove('hidden');
        confirmCancel.focus();

        return new Promise((resolve) => {
            pendingConfirmResolve = resolve;
        });
    }

    async function submitAjaxForm(form) {
        const submitBtns = Array.from(form.querySelectorAll('button[type="submit"], input[type="submit"]'));
        const origTexts = submitBtns.map((btn) => (btn.tagName === 'BUTTON' ? btn.textContent : btn.value));
        submitBtns.forEach((btn) => {
            btn.disabled = true;
        });

        try {
            const actionUrl = form.getAttribute('action') || window.location.href;
            const res = await fetch(actionUrl, {
                method: (form.getAttribute('method') || 'POST').toUpperCase(),
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const contentType = res.headers.get('content-type') || '';
            if (res.redirected && !contentType.includes('application/json')) {
                window.location.href = res.url;
                return;
            }
            if (!contentType.includes('application/json')) {
                window.location.href = res.url || actionUrl;
                return;
            }

            const data = await res.json();
            if (data.autoRedirect && data.redirect) {
                window.location.href = data.redirect;
                return;
            }

            const isOk = Boolean(data.ok || data.success);
            showFeedback({
                tipe: isOk ? 'success' : 'error',
                title: data.title || (isOk ? 'Berhasil' : 'Gagal'),
                message: data.message || '',
                redirect: isOk ? (data.redirect || window.location.href) : ''
            });
        } catch (err) {
            showFeedback({
                tipe: 'error',
                title: 'Koneksi Bermasalah',
                message: 'Gagal menghubungi server. Silakan periksa koneksi Anda lalu coba lagi.'
            });
        } finally {
            submitBtns.forEach((btn, idx) => {
                btn.disabled = false;
                if (btn.tagName === 'BUTTON') btn.textContent = origTexts[idx];
                else btn.value = origTexts[idx];
            });
        }
    }

    feedbackAction?.addEventListener('click', closeFeedback);
    feedbackCloseX?.addEventListener('click', closeFeedback);
    feedbackBackdrop?.addEventListener('click', closeFeedback);

    confirmAccept?.addEventListener('click', () => settleConfirm(true));
    confirmCancel?.addEventListener('click', () => settleConfirm(false));
    confirmCloseX?.addEventListener('click', () => settleConfirm(false));
    confirmBackdrop?.addEventListener('click', () => settleConfirm(false));

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        if (confirmModal && !confirmModal.classList.contains('hidden')) {
            settleConfirm(false);
        } else if (feedbackModal && !feedbackModal.classList.contains('hidden')) {
            closeFeedback();
        }
    });

    document.addEventListener('submit', async (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;

        const confirmMsg = form.dataset.confirm;
        if (confirmMsg && form.dataset.confirmBypassed !== '1') {
            e.preventDefault();
            const accepted = await confirmDialog({
                title: form.dataset.confirmTitle || 'Konfirmasi Tindakan',
                message: confirmMsg,
                confirmLabel: form.dataset.confirmLabel || 'Ya, Lanjutkan',
                tone: form.dataset.confirmTone || 'danger'
            });
            if (!accepted) return;

            if (form.dataset.ajaxForm === 'true') {
                await submitAjaxForm(form);
                return;
            }
            form.dataset.confirmBypassed = '1';
            form.submit();
            return;
        }

        if (form.dataset.ajaxForm === 'true') {
            e.preventDefault();
            await submitAjaxForm(form);
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        const flashEl = document.getElementById('prespor-flash-data');
        if (!flashEl) return;
        try {
            const payload = JSON.parse(flashEl.textContent || '{}');
            if (payload && payload.message) {
                showFeedback({
                    tipe: payload.tipe || 'error',
                    title: payload.title || 'Pemberitahuan',
                    message: payload.message || '',
                    redirect: ''
                });
            }
        } catch (err) {}
    });

    window.PresPorModal = {
        showFeedback,
        closeFeedback,
        confirm: confirmDialog,
        submitAjaxForm
    };
})();
</script>
