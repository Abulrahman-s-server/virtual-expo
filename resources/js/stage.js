// The stage on the public expo: one booth in the lights at a time. The booths
// are copies of the ones in the hall below, so the page stays light to send.
document.addEventListener('DOMContentLoaded', () => {
    const links = [...document.querySelectorAll('.show-rail a')];
    const sections = links.map((link) => document.querySelector(link.hash));
    if (! links.length) return;

    // The menu shows where in the expo the visitor is.
    const mark = () => {
        const atEnd = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;
        const passed = sections.filter((section) => section.getBoundingClientRect().top < window.innerHeight * 0.45).length;
        const here = atEnd && window.scrollY > 0 ? links.length - 1 : Math.max(0, passed - 1);
        links.forEach((link, i) => (i === here ? link.setAttribute('aria-current', 'true') : link.removeAttribute('aria-current')));
    };
    window.addEventListener('scroll', mark, { passive: true });
    mark();

    const stage = document.querySelector('[data-stage]');
    if (! stage) return;

    const scene = stage.querySelector('[data-stage-scene]');
    const hall = stage.querySelector('.show-hall');
    const tiles = [...stage.querySelectorAll('[data-stage-tile]')];
    const infos = [...stage.querySelectorAll('[data-stage-info]')];
    const rtl = document.documentElement.dir === 'rtl';
    const count = tiles.length;
    let current = 0;

    const booths = tiles.map((tile, i) => {
        const booth = document.createElement('div');
        booth.className = 'show-booth';
        booth.append(document.querySelector(`.booth-card-trigger[data-modal-target="${tile.dataset.booth}"] .booth-stand`).cloneNode(true));
        booth.querySelector('path[id^="booth-name"]').id = `stage-name-${i}`;
        booth.querySelector('textPath').setAttribute('href', `#stage-name-${i}`);
        scene.append(booth);
        return booth;
    });

    function show(index, { scrollDock = true } = {}) {
        current = (index + count) % count;
        const half = Math.floor(count / 2);

        booths.forEach((booth, i) => {
            const away = ((i - current + count + half) % count) - half;
            booth.dataset.slot = Math.max(-3, Math.min(3, away));
        });
        infos.forEach((info, i) => (info.hidden = i !== current));
        tiles.forEach((tile, i) => (i === current ? tile.setAttribute('aria-current', 'true') : tile.removeAttribute('aria-current')));
        hall.style.setProperty('--pan', (count > 1 ? 1 - (2 * current) / (count - 1) : 0) * (rtl ? -1.4 : 1.4));

        if (scrollDock) {
            const dock = tiles[current].parentElement;
            const tile = tiles[current].getBoundingClientRect();
            const box = dock.getBoundingClientRect();
            dock.scrollBy({ left: tile.left + tile.width / 2 - box.left - box.width / 2, behavior: 'smooth' });
        }
    }

    // The booths glide past by themselves, and wait whenever the visitor takes over.
    const EVERY = 2000;
    const auto = stage.querySelector('[data-stage-auto]');
    let playing = count > 1 && ! matchMedia('(prefers-reduced-motion: reduce)').matches;
    let waitUntil = Date.now() + 2500;
    const hold = (ms) => (waitUntil = Math.max(waitUntil, Date.now() + ms));

    // A booth the visitor picked is read out; the ones gliding past are not.
    function choose(index) {
        hold(6000);
        stage.querySelector('[data-stage-infos]').setAttribute('aria-live', 'polite');
        show(index);
    }

    function setPlaying(on) {
        playing = on;
        const label = on ? auto.dataset.pause : auto.dataset.play;
        auto.dataset.on = on;
        auto.setAttribute('aria-label', label);
        auto.title = label;
    }

    if (auto) {
        setPlaying(playing);
        auto.classList.replace('hidden', 'flex');
        auto.addEventListener('click', () => {
            setPlaying(! playing);
            waitUntil = 0;
        });

        stage.addEventListener('pointerdown', (e) => e.target.closest('[data-stage-auto]') || hold(6000));
        stage.addEventListener('pointermove', (e) => e.target.closest('.show-booth, [data-stage-step], .show-tile') && hold(2500));

        setInterval(() => {
            const busy = ! playing || Date.now() < waitUntil || document.hidden
                || document.querySelector('.booth-modal:not(.hidden)')
                || stage.querySelector('[data-stage-open]:hover, :focus-visible:not([data-stage-auto])')
                || stage.getBoundingClientRect().bottom < window.innerHeight * 0.4;
            if (busy) return;
            waitUntil = Date.now() + EVERY;
            stage.querySelector('[data-stage-infos]').setAttribute('aria-live', 'off');
            show(current + 1);
        }, 200);
    }

    const opener = stage.querySelector('[data-stage-open]');
    const open = () => window.openBooth(document.getElementById(tiles[current].dataset.booth), opener);

    opener.addEventListener('click', open);
    stage.querySelectorAll('[data-stage-step]').forEach((button) => button.addEventListener('click', () => choose(current + Number(button.dataset.stageStep))));
    tiles.forEach((tile, i) => tile.addEventListener('click', () => choose(i)));

    // Swipe across the hall, or press a booth: the one in the lights opens.
    let from = null;
    scene.addEventListener('pointerdown', (e) => (from = e.clientX));
    scene.addEventListener('click', (e) => {
        const moved = from === null ? 0 : e.clientX - from;
        from = null;
        if (Math.abs(moved) > 40) return choose(current + (moved < 0 ? 1 : -1) * (rtl ? -1 : 1));

        const i = booths.indexOf(e.target.closest('.show-booth'));
        if (i === current) open();
        else if (i >= 0) choose(i);
    });
    scene.addEventListener('dragstart', (e) => e.preventDefault());

    document.addEventListener('keydown', (e) => {
        if (! ['ArrowLeft', 'ArrowRight'].includes(e.key) || e.altKey || e.ctrlKey || e.metaKey) return;
        if (e.target.closest('input, textarea, select, .booth-modal') || document.querySelector('.booth-modal:not(.hidden)')) return;
        if (stage.getBoundingClientRect().bottom < window.innerHeight * 0.4) return;
        choose(current + ((e.key === 'ArrowRight') !== rtl ? 1 : -1));
    });

    // Which booths this visitor has seen, kept in their own browser.
    const key = `visited-booths-${document.body.dataset.visitor}`;
    let visited = new Set();
    try {
        visited = new Set(JSON.parse(localStorage.getItem(key)) ?? []);
    } catch { /* private browsing: start from none */ }

    function markVisited() {
        const done = tiles.filter((tile) => {
            const seen = visited.has(tile.dataset.slug);
            tile.classList.toggle('is-visited', seen);
            return seen;
        }).length;
        document.querySelectorAll('[data-visit-count]').forEach((el) => (el.textContent = el.dataset.template.replace(':done', done).replace(':total', count)));
        document.querySelectorAll('[data-visit-ring]').forEach((el) => el.setAttribute('stroke-dasharray', `${(done / count) * 100} 200`));
    }

    document.addEventListener('booth:open', (e) => {
        const i = tiles.findIndex((tile) => tile.dataset.booth === e.detail);
        if (i < 0) return;
        show(i);
        visited.add(tiles[i].dataset.slug);
        try {
            localStorage.setItem(key, JSON.stringify([...visited]));
        } catch { /* nothing to keep it in */ }
        markVisited();
    });

    document.addEventListener('booth:applied', (e) => {
        const i = tiles.findIndex((tile) => tile.dataset.booth === e.detail);
        if (i < 0 || tiles[i].dataset.applied === '1') return;
        tiles[i].dataset.applied = '1';
        infos[i].querySelector('[data-stage-sent]').classList.remove('!hidden');
        document.querySelectorAll('[data-sent-count]').forEach((el) => {
            el.dataset.sentCount = Number(el.dataset.sentCount) + 1;
            el.textContent = el.dataset.template.replace(':count', el.dataset.sentCount);
        });
    });

    markVisited();
    // Come back to where the walk stopped: the first booth not seen yet.
    show(Math.max(0, tiles.findIndex((tile) => ! visited.has(tile.dataset.slug))), { scrollDock: visited.size > 0 });
});
