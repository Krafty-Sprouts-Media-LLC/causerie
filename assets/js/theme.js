/**
 * Causerie's one script: the phone menu, the rail's topics, the search panel,
 * the top bar's lists, grid or list, Copy link, the contents list, the edition
 * date and Back to top. No library and no inline script. Without it every page
 * still reads: menus stand open, searching is a link to a plain form, and the
 * controls that need it are not shown (see the `scripting` rules in chrome.css).
 *
 * @package   causerie
 * @since     0.2.0
 * @copyright Krafty Sprouts Media, LLC
 * @license   MIT
 */

const all = (selector, root = document) => [...root.querySelectorAll(selector)];
const one = (selector, root = document) => root.querySelector(selector);

/** A choice kept on this device. Storage may be off, full or blocked, and then it is simply not kept. */
const memory = {
    get(key) {
        try {
            return localStorage.getItem(key);
        } catch {
            return null;
        }
    },
    set(key, value) {
        try {
            localStorage.setItem(key, value);
        } catch {
            /* Not kept. */
        }
    },
};

/* Buttons that open and close the part named by aria-controls: the phone menu and each section's topics. */
const fold = (button, open) => {
    button.setAttribute('aria-expanded', String(open));
    document.getElementById(button.getAttribute('aria-controls')).dataset.fold = open ? 'open' : 'shut';
};
const isOpen = (button) => button.getAttribute('aria-expanded') === 'true';
all('[data-fold-button]').forEach((button) => {
    button.addEventListener('click', () => fold(button, !isOpen(button)));
});
const menu = one('[data-menu-button]');
const closeMenu = () => menu && fold(menu, false);
all('[data-menu-close]').forEach((link) => link.addEventListener('click', closeMenu));

/* The search panel, a <dialog>: the browser keeps the focus inside it and closes it on Escape. */
const search = one('[data-search-panel]');
const openSearch = (event) => {
    event.preventDefault();
    closeMenu();
    search.showModal();
};
if (search) {
    all('[data-search-open]').forEach((link) => link.addEventListener('click', openSearch));
    search.addEventListener('click', (event) => {
        if (event.target === search || event.target.closest('[data-search-close]')) {
            search.close();
        }
    });
}

/* The top bar's lists are <details>. They open by themselves; this closes them on a click elsewhere. */
const lists = all('.top-pick');
document.addEventListener('click', (event) => {
    lists.forEach((list) => {
        if (!list.contains(event.target)) {
            list.open = false;
        }
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        lists.forEach((list) => {
            if (list.open) {
                list.open = false;
                one('summary', list).focus();
            }
        });
        if (menu && isOpen(menu)) {
            closeMenu();
            menu.focus();
        }
    }
    const typing = event.target.closest?.('input, textarea, select, [contenteditable]');
    if (
        event.key === '/' &&
        search &&
        !search.open &&
        !typing &&
        !event.metaKey &&
        !event.ctrlKey &&
        !event.altKey
    ) {
        openSearch(event);
    }
});

/* Grid or list. The choice is the reader's and the server never knows it. */
all('[data-layout]').forEach((section) => {
    const feed = one('[data-feed]', section);
    const buttons = all('[data-view]', section);
    const show = (view) => {
        const list = view === 'list';
        feed.classList.toggle('as-list', list);
        all('.card', feed).forEach((card) => card.classList.toggle('card-row', list));
        buttons.forEach((button) =>
            button.setAttribute('aria-pressed', String(button.dataset.view === view)),
        );
    };
    if (buttons.length && memory.get('causerie:view') === 'list') {
        show('list');
    }
    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            show(button.dataset.view);
            memory.set('causerie:view', button.dataset.view);
        });
    });
});

/* Copy link. */
all('[data-copy]').forEach((button) => {
    const [idle, done] = [one('[data-copy-idle]', button), one('[data-copy-done]', button)];
    const say = (copied) => {
        idle.hidden = copied;
        done.hidden = !copied;
    };
    button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(button.dataset.copy);
            say(true);
            setTimeout(() => say(false), 2000);
        } catch {
            say(false);
        }
    });
});

/* Today's date over the front page, in the page's language and the reader's time zone. A kept page would hold an old one. */
all('[data-edition-date]').forEach((time) => {
    time.textContent = new Intl.DateTimeFormat(document.documentElement.lang || undefined, {
        dateStyle: 'full',
    }).format(new Date());
});

/* Back to top, once the reader is well down the page. */
const toTop = one('[data-to-top]');
const top = one('[data-top]');
if (toTop && top) {
    new IntersectionObserver(([entry]) => {
        toTop.hidden = entry.isIntersecting;
    }).observe(top);
    toTop.addEventListener('click', () => {
        const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
        scrollTo({ top: 0, behavior: calm ? 'auto' : 'smooth' });
    });
}

/* "In this story": the last heading above the top 30% of the view is the one being read. */
const links = new Map(all('[data-toc-link]').map((link) => [decodeURIComponent(link.hash.slice(1)), link]));
const heads = [...links.keys()].map((id) => document.getElementById(id)).filter(Boolean);
if (heads.length) {
    const passed = new Set();
    const spy = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => passed[entry.isIntersecting ? 'add' : 'delete'](entry.target));
            const reading = heads.findLast((head) => passed.has(head)) ?? heads[0];
            links.forEach((link, id) => link.setAttribute('aria-current', String(id === reading.id)));
        },
        { rootMargin: '100000px 0px -70% 0px' },
    );
    heads.forEach((head) => spy.observe(head));
}

/* The reading bar follows CSS where the browser can, and this elsewhere. */
const bar = one('[data-progress]');
if (bar && !CSS.supports('animation-timeline: scroll()')) {
    const draw = () => {
        const max = document.documentElement.scrollHeight - innerHeight;
        bar.style.setProperty('--p', max > 0 ? scrollY / max : 0);
    };
    addEventListener('scroll', () => requestAnimationFrame(draw), { passive: true });
}
