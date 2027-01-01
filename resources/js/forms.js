// On a slow connection people press the button again. Send each form once, and
// show that something is happening.
const sent = new Set();

document.addEventListener('submit', (e) => {
    const form = e.target;
    if (e.defaultPrevented || form.method !== 'post') return;

    if (sent.has(form)) {
        e.preventDefault();
        return;
    }

    sent.add(form);
    e.submitter?.setAttribute('aria-busy', 'true');
    // If no answer comes, let them try again.
    setTimeout(() => release(form), 20000);
});

function release(form) {
    sent.delete(form);
    form.querySelectorAll('[aria-busy]').forEach((button) => button.removeAttribute('aria-busy'));
}

// Coming back with the Back button shows the page exactly as it was left.
addEventListener('pageshow', () => [...sent].forEach(release));
