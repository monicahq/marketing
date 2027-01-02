/* The site's only JavaScript, loaded on every page.
 *
 * Three things, in this order:
 *
 *   instant.page  prefetches a page when the pointer settles on its link, so
 *                 the HTML is usually already in the browser cache by the time
 *                 the click lands.
 *   Turbo Drive   intercepts the click, fetches the page, and swaps <body>
 *                 instead of tearing the document down, so the stylesheet, the
 *                 webfont and this script survive the navigation.
 *   Alpine        the billing toggle, on the pricing page and the homepage,
 *                 the pricing page's calculator and FAQ filters, and the
 *                 two contact converters, whose code is loaded only on
 *                 their own pages (see the end of this file). Nothing else.
 *
 * Besides those, a few small listeners in plain JavaScript: the header menus,
 * the support address, the screenshot lightbox and a guide's reading
 * progress, each described where it is written.
 *
 * Both prefetchers stay on, because they feed different kinds of navigation and
 * neither one covers the other's:
 *
 *   Turbo's prefetch (on by default since Turbo 8, 100ms hover) keeps the
 *   in-flight fetch in its own cache and swaps it straight into the visit when
 *   the click lands. It is the only prefetch a Turbo visit can consume, so
 *   turning it off would leave every internal link fetching on click.
 *
 *   instant.page (65ms hover) issues <link rel="prefetch">, which warms the
 *   browser's HTTP cache. That is what an ordinary browser navigation reads,
 *   which here means the locale picker: those links are `data-turbo="false"`
 *   and Turbo never touches them.
 *
 * On a link Turbo does drive, both fire. The later request is normally served
 * from the cache the earlier one filled, so the duplicate costs little, and
 * dropping either library would leave one class of link unprefetched.
 *
 * Links that must not be Turbo visits carry `data-turbo="false"`. The locale
 * picker is the case that matters: Turbo replaces <body> but leaves <html lang>
 * alone, so a Turbo visit to another language would serve French copy still
 * declaring itself English. */
import 'instant.page';

import * as Turbo from '@hotwired/turbo';

import Alpine from 'alpinejs';

window.Turbo = Turbo;
window.Alpine = Alpine;

/* The pricing page's two components. Both receive everything they need,
 * copy included, as one JSON argument from their Blade partial, and both are
 * drawn in their default state by that partial before Alpine starts. */

/* The relationship-based pricing calculator: `_partials/pricing/calculator`.
 * `quote` is the same arithmetic as the partial's `$quote`, which draws the
 * default quote into the HTML; the two have to agree. */
Alpine.data('pricingCalculator', (rules) => {
    const money = new Intl.NumberFormat(rules.locale, { style: 'currency', currency: 'USD', currencyDisplay: 'narrowSymbol' });
    const decimal = new Intl.NumberFormat(rules.locale);

    const format = (n) => money.format(Math.abs(n));
    const signed = (n) => (n === 0 ? format(0) : (n > 0 ? '+' : '−') + format(n));
    const fill = (text, count, rate = 0) => text.replace(':count', decimal.format(count)).replace(':rate', format(rate));

    return {
        ...rules.defaults,

        reset() {
            Object.assign(this, rules.defaults);
        },

        get quote() {
            const r = rules.rates;
            const l = rules.lines;
            const base = rules.base[this.plan];

            // [label, amount, shown]. A number is a charge or a credit; a
            // string is a word in place of one ("included", "free").
            const items = {
                people: [fill(l.people, this.people, r.people), this.people * r.people, true],
                reminders: [fill(l.reminders, this.reminders), l.included, true],
                birthdays: [fill(l.birthdays, this.birthdays, r.birthdays), this.birthdays * r.birthdays, true],
                coffee: [fill(l.coffee, this.coffee, r.coffee), this.coffee * r.coffee, true],
                cousins: [fill(l.cousins, this.cousins, r.cousins), this.cousins * r.cousins, true],
                mum: [fill(l.mum, this.mum, Math.abs(r.mum)), this.mum * r.mum, true],
                pretend: [l.pretend, r.pretend, this.pretend],
                notes: [l.notes, l.free, this.notes],
                dentist: [l.dentist, r.dentist, this.dentist],
                belated: [l.belated, r.belated, this.belated],
            };

            const raw = Object.values(items).reduce((sum, [, amount, shown]) => sum + (shown && typeof amount === 'number' ? amount : 0), 0);
            const mult = rules.multipliers[this.social];
            items.multiplier = [l.multiplier.replace(':rate', decimal.format(mult)), raw * mult - raw, true];
            const subtotal = base + raw * mult;

            const lines = { base: { label: l.base[this.plan], amount: format(base), tone: 'charge', on: true } };
            for (const [key, [label, amount, shown]] of Object.entries(items)) {
                const number = typeof amount === 'number';
                lines[key] = {
                    label,
                    amount: number ? signed(amount) : amount,
                    tone: !number ? 'muted' : amount < 0 ? 'credit' : 'charge',
                    on: !!shown,
                };
            }

            const v = rules.verdicts;
            const verdict =
                this.birthdays >= 10 ? v.birthdays.replace(':count', this.birthdays)
                : this.coffee >= 50 ? v.coffee
                : this.mum === 0 ? v.mum
                : v.default;

            return {
                id: 'Q-' + (((this.people * 7 + this.birthdays * 131 + this.coffee * 17 + this.cousins * 3 + this.mum * 29) % 9000) + 1000),
                lines,
                subtotal: format(subtotal),
                refund: signed(base - subtotal),
                total: rules.prices[this.plan],
                per: rules.per[this.plan],
                verdict,
            };
        },
    };
});

/* The pricing FAQ's search, topic chips, reading progress and random pick:
 * `_partials/pricing/faq`. The questions themselves are native <details>;
 * this only hides the ones that do not match and counts the ones opened. */
Alpine.data('pricingFaq', (state) => ({
    query: '',
    cat: 'all',
    opened: {},

    visible(i) {
        const item = state.items[i];
        const query = this.query.trim().toLocaleLowerCase();

        return (this.cat === 'all' || item.cat === this.cat) && (!query || item.text.includes(query));
    },

    get none() {
        return state.items.every((_, i) => !this.visible(i));
    },

    track(i, open) {
        if (open) this.opened[i] = true;
    },

    get count() {
        return Object.keys(this.opened).length;
    },

    get percent() {
        return Math.round((this.count / state.items.length) * 100);
    },

    get progress() {
        const total = state.items.length;
        const p = state.progress;
        const text = this.count === 0 ? p.none : this.count < 5 ? p.some : this.count < total ? p.many : p.all;

        return text.replace(':count', this.count).replace(':total', total);
    },

    // Opens one question nobody has opened yet, and only that one.
    surprise() {
        const details = [...this.$root.querySelectorAll('details[data-faq]')];
        const unread = details.filter((_, i) => !this.opened[i]);
        const pool = unread.length ? unread : details;
        const pick = pool[Math.floor(Math.random() * pool.length)];

        this.query = '';
        this.cat = 'all';
        details.forEach((d) => (d.open = d === pick));
        this.$nextTick(() => pick.scrollIntoView({ block: 'nearest' }));
    },
}));

/* No `turbo:load` hook re-initialising Alpine. Turbo replaces the whole <body>,
 * which is a mutation of <html>, and Alpine's own MutationObserver is already
 * watching there and initialises the new tree. Calling `Alpine.initTree` on top
 * of that would bind every directive twice. (A project using Turbo's morph
 * refreshes does need the hook, because morph patches nodes in place.) */
/* The free tools (_partials/vcard-to-csv/, _partials/csv-to-vcard/ and
 * _partials/vcard-viewer/, _partials/vcard-merger/) are the pages whose script would weigh on every other, so it is not in this
 * file. Their markup carries `x-ignore`, which makes Alpine skip it, and a
 * data attribute naming the converter. On a page that has one, its
 * controller is imported (a file of its own, fetched only there),
 * registered, and the section handed to Alpine. Its worker, which holds the
 * reading and the writing, is a third file, fetched only when a reader adds
 * a file.
 *
 * On `turbo:load`, which also fires for the first page, because a Turbo
 * visit can bring a converter in without a new document. These are the only
 * `initTree` calls on the site, and they bind nothing twice: Alpine's
 * observer skipped the section because of `x-ignore`. */
const converterControllers = {
    'data-vcard-converter': async () => ['vcardConverter', (await import('./tools/vcard-to-csv/controller')).vcardConverter],
    'data-csv-converter': async () => ['csvConverter', (await import('./tools/csv-to-vcard/controller')).csvConverter],
    'data-vcard-viewer': async () => ['vcardViewer', (await import('./tools/vcard-viewer/controller')).vcardViewer],
    'data-vcard-merger': async () => ['vcardMerger', (await import('./tools/vcard-merger/controller')).vcardMerger],
};

document.addEventListener('turbo:load', async () => {
    for (const [attribute, load] of Object.entries(converterControllers)) {
        const converters = document.querySelectorAll(`[${attribute}][x-ignore]`);

        if (converters.length === 0) {
            continue;
        }

        const [name, controller] = await load();
        Alpine.data(name, controller);

        for (const converter of converters) {
            if (converter.isConnected && converter.hasAttribute('x-ignore')) {
                // `x-ignore` leaves a flag on the element that outlives the
                // attribute, and `initTree` would still skip it.
                converter.removeAttribute('x-ignore');
                delete converter._x_ignore;
                Alpine.initTree(converter);
            }
        }
    }
});

/* The press page's search and filters, fetched only there. */
document.addEventListener('turbo:load', async () => {
    const press = document.querySelector('[data-press]');
    if (press) (await import('./tools/press/controller')).pressPage(press);
});

Alpine.start();

/* The features and docs menus in the header and the language menus in the header and the footer are
 * native <details>, so they open, close and take focus with no script at all.
 * What <details> does not do on its own is close when the reader presses
 * Escape or clicks somewhere else, which is what a menu is expected to do.
 * These listeners add that to any <details data-menu>.
 *
 * On the document rather than on each menu, so they survive Turbo swapping
 * <body> without having to be bound again. */
const openMenus = () => document.querySelectorAll('details[data-menu][open]');

document.addEventListener('click', (event) => {
    openMenus().forEach((menu) => {
        // A link inside the menu closes it too: a same-page `#fragment` is not
        // a navigation, so nothing else would, and the panel would sit open
        // over the section it just jumped to.
        if (!menu.contains(event.target) || event.target.closest('a')) menu.open = false;
    });
});

/* A <details data-menu data-menu-hover> (the features and docs menus, by the owner's
 * decision) also opens when a mouse rests on it, and closes a moment after the
 * mouse leaves it, so the pointer can cross the gap between the button and the
 * panel. Only a mouse: a touch screen has no hover, and taps keep toggling it
 * as before. A click on the button of a menu the mouse opened keeps it open,
 * rather than toggling it shut under the reader's hand, and from then on it
 * stays open until Escape or a click elsewhere, as a clicked menu does.
 *
 * On the document, with `pointerover`/`pointerout` (which bubble, unlike
 * `pointerenter`), so it survives Turbo swapping <body>. */
const hoverMenus = new WeakMap(); // menu -> { timer, hovered }

const hoverMenu = (event) => {
    if (event.pointerType !== 'mouse') return null;

    return event.target.closest?.('details[data-menu-hover]') ?? null;
};

document.addEventListener('pointerover', (event) => {
    const menu = hoverMenu(event);
    if (!menu) return;

    const state = hoverMenus.get(menu) ?? {};
    clearTimeout(state.timer);
    // Only on the way in. Moving between the menu's own children fires this
    // too, and a menu just closed with Escape must not reopen under the mouse.
    if (!menu.open && !menu.contains(event.relatedTarget)) {
        // The header has two such menus side by side (features and docs).
        // Moving from one to the other closes the first at once, rather than
        // after its delay, so the two panels never sit on top of each other.
        openMenus().forEach((other) => {
            if (other !== menu) other.open = false;
        });
        menu.open = true;
        state.hovered = true;
    }
    hoverMenus.set(menu, state);
});

document.addEventListener('pointerout', (event) => {
    const menu = hoverMenu(event);
    if (!menu || menu.contains(event.relatedTarget)) return;

    const state = hoverMenus.get(menu);
    if (!state?.hovered) return;

    state.timer = setTimeout(() => {
        menu.open = false;
        state.hovered = false;
    }, 250);
});

document.addEventListener('click', (event) => {
    const summary = event.target.closest('details[data-menu-hover] > summary');
    if (!summary) return;

    const state = hoverMenus.get(summary.parentElement);
    if (!state?.hovered) return;

    event.preventDefault();
    clearTimeout(state.timer);
    state.hovered = false;
});

/* Turbo snapshots the page as it leaves it, and Back restores the snapshot, so
 * a menu open at that moment would come back open. */
document.addEventListener('turbo:before-cache', () => {
    openMenus().forEach((menu) => {
        menu.open = false;
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;

    openMenus().forEach((menu) => {
        menu.open = false;
        menu.querySelector('summary')?.focus();
    });
});

/* The support address, decoded in the browser so it never sits in the HTML
 * where a scraper could read it. `data-email` holds the address reversed and
 * base64-encoded; see _partials/support/email.blade.php for the markup.
 *
 * On `turbo:load`, which fires on the first page load as well as after every
 * Turbo visit, because Turbo swaps in a fresh <body> each time. The attribute is
 * removed once decoded, so a page restored from Turbo's cache is not decoded
 * twice. */
document.addEventListener('turbo:load', () => {
    for (const link of document.querySelectorAll('a[data-email]')) {
        const address = atob(link.dataset.email).split('').reverse().join('');

        link.href = `mailto:${address}`;
        if (link.hasAttribute('data-email-text')) link.textContent = address;
        link.removeAttribute('data-email');
    }
});

/* The screenshot lightbox on feature posts. See _partials/blog/lightbox.blade.php
 * for the dialog and $screenshotFigures in config.php for the links.
 *
 * Every screenshot is a link to its own file, so without this a click opens the
 * image. With it, the click opens the dialog on that image instead, and the
 * arrows walk through the other screenshots of the same post. A click with a
 * modifier key is left alone, so "open in a new tab" still does that.
 *
 * Everything is delegated to the document, like the menus above, so it keeps
 * working after Turbo swaps the <body>. */
const lightbox = { items: [], index: 0 };

const lightboxDialog = () => document.querySelector('dialog[data-lightbox-dialog]');

const showScreenshot = (dialog, index) => {
    const count = lightbox.items.length;
    lightbox.index = (index + count) % count;

    const link = lightbox.items[lightbox.index];
    const thumbnail = link.querySelector('img');
    const image = dialog.querySelector('[data-lightbox-image]');
    const caption = link.closest('figure')?.querySelector('figcaption')?.textContent.trim();

    image.src = link.href;
    image.alt = thumbnail?.alt ?? '';
    for (const attribute of ['width', 'height']) {
        const value = thumbnail?.getAttribute(attribute);
        value ? image.setAttribute(attribute, value) : image.removeAttribute(attribute);
    }

    dialog.querySelector('[data-lightbox-caption]').textContent = caption || image.alt;
    dialog.querySelector('[data-lightbox-position]').textContent = dialog.dataset.position
        .replace(':position', lightbox.index + 1)
        .replace(':total', count);

    for (const button of dialog.querySelectorAll('[data-lightbox-previous], [data-lightbox-next]')) {
        button.classList.toggle('hidden', count < 2);
        button.classList.toggle('grid', count > 1);
    }
};

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[data-lightbox]');
    const dialog = lightboxDialog();
    if (!dialog) return;

    if (link) {
        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        event.preventDefault();
        const group = link.closest('[data-lightbox-group]') ?? document;
        lightbox.items = [...group.querySelectorAll('a[data-lightbox]')];
        showScreenshot(dialog, lightbox.items.indexOf(link));
        dialog.showModal();
        return;
    }

    if (!dialog.open || !dialog.contains(event.target)) return;

    if (event.target.closest('[data-lightbox-previous]')) showScreenshot(dialog, lightbox.index - 1);
    else if (event.target.closest('[data-lightbox-next]')) showScreenshot(dialog, lightbox.index + 1);
    // The close button, or anywhere on the scrim around the image.
    else if (event.target.closest('[data-lightbox-close]') || !event.target.closest('img')) dialog.close();
});

document.addEventListener('keydown', (event) => {
    const dialog = lightboxDialog();
    if (!dialog?.open || lightbox.items.length < 2) return;

    if (event.key === 'ArrowLeft') showScreenshot(dialog, lightbox.index - 1);
    if (event.key === 'ArrowRight') showScreenshot(dialog, lightbox.index + 1);
});

/* Closed before Turbo snapshots the page, or Back would restore it open. */
document.addEventListener('turbo:before-cache', () => lightboxDialog()?.close());

/* A guide (`_layouts/guide.blade.php`, `[data-guide]`): how far down the reader
 * is, in the bar across the top of the window and in words beside the guide,
 * which section the contents mark as current, and how many of the checklist's
 * boxes are ticked. The page reads whole without any of it: the bars stay
 * empty, the words are `js-only`, and the contents are ordinary links.
 *
 * One listener on the window for the whole session, which returns at once on
 * any page that is not a guide, so Turbo visits neither stack listeners nor
 * leave one behind. */
const guideFrame = { pending: false };

const updateGuide = () => {
    guideFrame.pending = false;

    const guide = document.querySelector('[data-guide]');
    if (!guide) return;

    const root = document.documentElement;
    const max = root.scrollHeight - root.clientHeight;
    const progress = max > 0 ? Math.min(1, Math.max(0, root.scrollTop / max)) : 0;
    const percent = Math.round(progress * 100);

    guide.querySelectorAll('[data-guide-bar]').forEach((bar) => (bar.style.width = `${progress * 100}%`));

    const minutes = Math.ceil(Number(guide.dataset.minutes) * (1 - progress));
    const left = guide.querySelector('[data-guide-left]');
    if (left) left.textContent = minutes > 0 ? guide.dataset.minutesLeft.replace(':count', minutes) : guide.dataset.finished;

    const label = guide.querySelector('[data-guide-percent]');
    if (label) label.textContent = guide.dataset.progress.replace(':count', percent);

    // The current section is the last one whose heading has passed a line
    // near the top of the window, as the design has it.
    const links = [...guide.querySelectorAll('[data-guide-link]')];
    let current = links[0];
    links.forEach((link) => {
        const heading = document.getElementById(link.hash.slice(1));
        if (heading && heading.getBoundingClientRect().top < 160) current = link;
    });
    links.forEach((link) => {
        const on = link === current;
        link.toggleAttribute('data-active', on);
        on ? link.setAttribute('aria-current', 'location') : link.removeAttribute('aria-current');
    });
};

const scheduleGuide = () => {
    if (guideFrame.pending) return;
    guideFrame.pending = true;
    requestAnimationFrame(updateGuide);
};

window.addEventListener('scroll', scheduleGuide, { passive: true });
window.addEventListener('resize', scheduleGuide);
document.addEventListener('turbo:load', updateGuide);

document.addEventListener('change', (event) => {
    const list = event.target.closest('[data-checklist]');
    const guide = event.target.closest('[data-guide]');
    if (!list || !guide) return;

    const boxes = list.querySelectorAll('input[type="checkbox"]');
    const done = [...boxes].filter((box) => box.checked).length;
    list.querySelector('[data-checklist-count]').textContent = guide.dataset.checklistDone
        .replace(':done', done)
        .replace(':total', boxes.length);
});
