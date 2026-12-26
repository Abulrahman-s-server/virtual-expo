function fitBoothCurvedText(svg) {
    const text = svg.querySelector('.booth-name-text');
    if (! text || ! svg.getClientRects().length) return; // not on screen, so not measurable

    const maxWidth = 780;
    const maxFont = 42;
    const minFont = 18;

    let fontSize = maxFont;
    text.setAttribute('font-size', fontSize);

    while (text.getBBox().width > maxWidth && fontSize > minFont) {
        fontSize -= 2;
        text.setAttribute('font-size', fontSize);
    }
}

window.fitBoothCurvedText = fitBoothCurvedText;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-booth-name-svg]').forEach(fitBoothCurvedText);
});

let lastTrigger = null;

function setHash(slug) {
    history.replaceState(null, '', slug ? `#booth-${slug}` : location.pathname + location.search);
}

// A booth has up to three views: look around, send a CV, and done.
function showView(modal, name, focus = true) {
    modal.querySelectorAll('[data-view]').forEach((view) => {
        const active = view.dataset.view === name;
        view.classList.toggle('hidden', ! active);
        view.classList.toggle('flex', active);
        if (active && focus) view.querySelector('[data-view-title]')?.focus({ preventScroll: true });
    });
}

function closeModal(modal, { restoreFocus = true } = {}) {
    modal.classList.add('hidden');
    delete modal.dataset.from;
    document.body.classList.remove('overflow-hidden');
    setHash(null);
    showView(modal, 'info', false);

    // Hiding an iframe does not stop it: reload the player so a video does not
    // keep playing behind the page.
    modal.querySelectorAll('iframe').forEach((frame) => (frame.src = frame.src));

    if (restoreFocus) {
        lastTrigger?.focus({ preventScroll: true });
        lastTrigger = null;
    }
}

function visibleBooths() {
    return [...document.querySelectorAll('.booth-card-trigger')].filter((card) => ! card.classList.contains('!hidden'));
}

function openModal(modal, trigger = null) {
    lastTrigger = trigger ?? document.querySelector(`[data-modal-target="${modal.id}"]`);
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
    setHash(modal.dataset.boothSlug);
    modal.querySelectorAll('[data-booth-name-svg]').forEach(fitBoothCurvedText);
    modal.querySelectorAll('.booth-step').forEach((button) => button.classList.toggle('hidden', visibleBooths().length < 2));
    modal.querySelector('.modal-panel').focus({ preventScroll: true });
    document.dispatchEvent(new CustomEvent('booth:open', { detail: modal.id }));
}

window.openBooth = openModal;

// Walk to the booth beside this one, in the order shown in the hall.
function walk(modal, step) {
    // From the stage every booth is next in line; from the hall, only those the search shows.
    const stage = lastTrigger?.closest('[data-stage]');
    const booths = stage ? [...document.querySelectorAll('.booth-card-trigger')] : visibleBooths();
    const here = booths.findIndex((card) => card.dataset.modalTarget === modal.id);
    const next = booths[(here + step + booths.length) % booths.length];
    const nextModal = next && document.getElementById(next.dataset.modalTarget);
    if (! nextModal || nextModal === modal) return;

    closeModal(modal, { restoreFocus: false });
    nextModal.dataset.from = step > 0 ? 'next' : 'prev';
    nextModal.querySelectorAll('.booth-scroll').forEach((el) => (el.scrollTop = 0));
    openModal(nextModal, stage ? lastTrigger : next);

    // Keep the hall behind in step, so closing leaves the visitor at this booth.
    if (! stage) next.scrollIntoView({ block: 'center', behavior: 'instant' });
}

// A booth's address can be shared: /#booth-school-name opens it directly.
document.addEventListener('DOMContentLoaded', () => {
    if (! location.hash.startsWith('#booth-')) return;

    const slug = decodeURIComponent(location.hash.slice(7));
    const modal = document.querySelector(`.booth-modal[data-booth-slug="${CSS.escape(slug)}"]`);
    if (modal) openModal(modal);
});

// Search and filter the booths already on the page.
document.addEventListener('DOMContentLoaded', () => {
    const hall = document.querySelector('[data-booth-hall]');
    const search = document.getElementById('booth-search');
    if (! hall || ! search) return;

    const booths = [...hall.querySelectorAll('[data-booth-search]')];
    const types = [...hall.querySelectorAll('[data-booth-type]')];
    const count = hall.querySelector('[data-booth-count]');
    const empty = hall.querySelector('[data-booth-empty]');
    let type = '';

    const apply = () => {
        const words = search.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
        let shown = 0;

        booths.forEach((booth) => {
            const matches = (! type || (type === 'sent' ? booth.dataset.applied === '1' : booth.dataset.boothTypeValue === type))
                && words.every((word) => booth.dataset.boothSearch.includes(word));
            booth.classList.toggle('!hidden', ! matches);
            shown += matches ? 1 : 0;
        });

        types.forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.boothType === type)));
        count.textContent = count.dataset.template.replace(':shown', shown).replace(':total', booths.length);
        empty.classList.toggle('hidden', shown > 0);
    };

    search.addEventListener('input', apply);
    types.forEach((button) => button.addEventListener('click', () => {
        type = button.dataset.boothType;
        apply();
    }));
    hall.querySelector('[data-booth-reset]').addEventListener('click', () => {
        type = '';
        search.value = '';
        apply();
        search.focus();
    });

    // The browser may restore typed text when the visitor comes back.
    if (search.value) apply();
});

document.addEventListener('click', (e) => {
    const trigger = e.target.closest('.booth-card-trigger');
    if (trigger) {
        const modal = document.getElementById(trigger.dataset.modalTarget);
        if (modal) openModal(modal, trigger);
        return;
    }

    const closeBtn = e.target.closest('.modal-close');
    if (closeBtn) {
        closeModal(closeBtn.closest('.booth-modal'));
        return;
    }

    const openModalEl = e.target.closest('.booth-modal:not(.hidden)');
    if (openModalEl && ! e.target.closest('.modal-panel')) {
        closeModal(openModalEl);
        return;
    }

    const modal = e.target.closest('.booth-modal');
    if (! modal) return;

    const step = e.target.closest('.booth-step');
    if (step) return walk(modal, Number(step.dataset.step));

    if (e.target.closest('.apply-trigger')) return showView(modal, 'apply');
    if (e.target.closest('.apply-back')) return showView(modal, 'info');

    if (e.target.closest('.cv-use-other')) {
        const form = e.target.closest('.apply-form');
        form.elements.use_last_cv.value = 0;
        form.querySelector('.cv-last').classList.add('hidden');
        form.querySelector('.cv-dropzone').classList.remove('hidden');
        form.elements.cv.click();
    }
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.booth-modal:not(.hidden)').forEach(closeModal);
    }

    // Keep keyboard focus inside an open booth.
    const modal = e.key === 'Tab' && document.querySelector('.booth-modal:not(.hidden)');
    if (! modal) return;

    const items = [...modal.querySelectorAll('a[href], button, input, textarea, iframe')].filter((el) => ! el.disabled && el.getClientRects().length);
    const [first, last] = [items[0], items[items.length - 1]];

    if (e.shiftKey && (document.activeElement === first || ! items.includes(document.activeElement))) {
        e.preventDefault();
        last.focus();
    } else if (! e.shiftKey && document.activeElement === last) {
        e.preventDefault();
        first.focus();
    }
});

function setCvDropzoneFile(dropzone, name) {
    const data = dropzone.closest('.apply-form').dataset;

    dropzone.querySelector('.cv-dropzone-text').textContent = name || data.textUploadDefault;
    dropzone.querySelector('.cv-dropzone-hint').textContent = name ? data.hintUploadReady : data.hintUploadDefault;
    dropzone.classList.toggle('is-ready', Boolean(name));
}

// After one school has the CV, every other booth offers the same file.
function rememberCv(name) {
    document.querySelectorAll('.apply-form').forEach((form) => {
        form.elements.use_last_cv.value = 1;
        form.querySelector('.cv-last-name').textContent = name;
        form.querySelector('.cv-last').classList.remove('hidden');
        form.querySelector('.cv-dropzone').classList.add('hidden');
        form.elements.cv.value = '';
        setCvDropzoneFile(form.querySelector('.cv-dropzone'), null);
    });
}

document.addEventListener('change', (e) => {
    const input = e.target.closest('.apply-form .cv-dropzone input[type="file"]');
    if (! input) return;

    const dropzone = input.closest('.cv-dropzone');
    setCvDropzoneFile(dropzone, input.files[0]?.name ?? null);
});

document.addEventListener('submit', async (e) => {
    const form = e.target.closest('.apply-form');
    if (! form) return;

    e.preventDefault();

    const modal = form.closest('.booth-modal');
    const feedback = form.querySelector('.apply-feedback');
    const submitBtn = form.querySelector('.apply-submit');
    const submitText = submitBtn.querySelector('span');
    const sendLabel = submitText.textContent;
    form.querySelectorAll('.field-error').forEach((el) => (el.textContent = ''));
    feedback.textContent = '';

    if (form.elements.use_last_cv.value !== '1' && ! form.elements.cv.files.length) {
        form.querySelector('.field-error[data-field="cv"]').textContent = form.dataset.msgChooseFile;
        return;
    }

    submitBtn.disabled = true;
    submitText.textContent = form.dataset.textSending;

    try {
        const response = await fetch(form.dataset.applyUrl, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: new FormData(form),
        });

        // Not every reply is JSON: a web server rejecting a large upload, or a
        // maintenance page, answers in HTML.
        const data = await response.json().catch(() => null);

        if (response.status === 413) {
            feedback.textContent = form.dataset.msgTooLarge || 'This file is too large to upload.';
        } else if (response.status === 422 && data?.errors) {
            Object.entries(data.errors).forEach(([field, messages]) => {
                const el = form.querySelector(`.field-error[data-field="${field}"]`);
                if (el) el.textContent = messages[0];
            });
            feedback.textContent = form.dataset.msgFixErrors || 'Please correct the errors above.';
        } else if (! response.ok || ! data) {
            feedback.textContent = data?.message || form.dataset.msgGenericError || 'Something went wrong. Please try again.';
        } else {
            form.reset();
            if (data.cv_name) rememberCv(data.cv_name);

            const card = document.querySelector(`[data-modal-target="${modal.id}"]`);
            card.dataset.applied = '1';
            document.dispatchEvent(new CustomEvent('booth:applied', { detail: modal.id }));
            card.querySelector('.booth-applied').classList.remove('hidden');
            modal.querySelector('.cv-sent').classList.remove('hidden');
            document.querySelector('[data-booth-type="sent"]')?.classList.remove('hidden');
            if (! modal.classList.contains('hidden')) showView(modal, 'done');
        }
    } catch (err) {
        feedback.textContent = form.dataset.msgNetworkError || 'Network error. Please try again.';
    } finally {
        submitBtn.disabled = false;
        submitText.textContent = sendLabel;
    }
});
