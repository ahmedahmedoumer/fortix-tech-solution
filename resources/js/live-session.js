const reduced = () => document.documentElement.dataset.reduce === '1' || window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const lang = () => (document.documentElement.dataset.uiLang === 'am' ? 'am' : 'en');

export function initLiveSession() {
    initSessionCountdown();
    initInterestButtons();
    initChecklist();
    initSessionForm();
    initShare();
    initStickyBar();
}

function initSessionCountdown() {
    const root = document.querySelector('[data-session-countdown]');
    if (!root) return;
    const target = new Date(root.dataset.sessionCountdown).getTime();
    const units = [['days', 86400, Infinity], ['hours', 3600, 24], ['minutes', 60, 60], ['seconds', 1, 60]]
        .map(([name, size, wrap]) => ({ el: root.querySelector(`[data-unit="${name}"]`), size, wrap }));

    const tick = () => {
        const left = Math.floor((target - Date.now()) / 1000);
        if (left <= 0) {
            root.querySelectorAll('[data-countdown-running]').forEach((el) => { el.hidden = true; });
            root.querySelector('[data-countdown-live]').hidden = false;
            return;
        }
        units.forEach(({ el, size, wrap }) => {
            el.textContent = String(wrap === Infinity ? Math.floor(left / size) : Math.floor(left / size) % wrap).padStart(2, '0');
        });
        window.setTimeout(tick, 1000);
    };
    tick();
}

function initInterestButtons() {
    document.querySelectorAll('[data-interest]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const radio = document.querySelector(`#live-session-form input[name="interest"][value="${CSS.escape(link.dataset.interest)}"]`);
            if (!radio) return; // success screen is showing: follow the normal link
            event.preventDefault();
            radio.checked = true;
            radio.dispatchEvent(new Event('change', { bubbles: true }));
            document.getElementById('register').scrollIntoView({ behavior: reduced() ? 'auto' : 'smooth' });
            document.getElementById('ls-name').focus({ preventScroll: true });
        });
    });
}

function initChecklist() {
    const root = document.querySelector('[data-checklist]');
    if (!root) return;
    const boxes = [...root.querySelectorAll('input[type="checkbox"]')];
    const paint = () => {
        const share = boxes.filter((box) => box.checked).length / boxes.length;
        const level = share < 0.5 ? 'low' : share < 1 ? 'mid' : 'high';
        root.querySelectorAll('[data-checklist-count]').forEach((el) => { el.textContent = Math.round(share * boxes.length); });
        root.querySelectorAll('[data-checklist-bar]').forEach((el) => { el.style.transform = `scaleX(${share})`; });
        root.querySelectorAll('[data-checklist-result]').forEach((el) => { el.hidden = el.dataset.checklistResult !== level; });
    };
    root.addEventListener('change', paint);
    paint();
}

// Same rules as LiveSessionRegistrationController. The server always checks again.
const rules = {
    full_name: (value) => (value.length < 2 ? 'name_required' : null),
    phone: (value) => {
        if (!value) return 'phone_required';
        return /^(?:(?:\+|00)?251)?0?[79]\d{8}$/.test(value.replace(/[\s().-]+/g, '')) ? null : 'phone_invalid';
    },
    business_type: (value) => (value ? null : 'business_type_required'),
    email: (value) => (!value || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) ? null : 'email_invalid'),
    telegram: (value) => (!value || /^(?:(?:https?:\/\/)?t\.me\/|@)?[a-z]\w{3,31}$/i.test(value) ? null : 'telegram_invalid'),
    consent: (value) => (value ? null : 'consent_required'),
};

function initSessionForm() {
    const form = document.getElementById('live-session-form');
    if (!form) return;
    const messages = JSON.parse(document.getElementById('live-session-errors').textContent);
    form.noValidate = true; // our bilingual messages replace the browser's own

    const check = (name) => {
        const key = rules[name](String(new FormData(form).get(name) || '').trim());
        const slot = document.getElementById(`error-${name}`);
        slot.replaceChildren(...(key ? ['en', 'am'].map((code) => {
            const span = document.createElement('span');
            span.dataset.lang = code;
            span.lang = code;
            if (code === 'am') span.className = 'am';
            span.textContent = messages[key][code];
            return span;
        }) : []));
        slot.hidden = !key;
        form.querySelectorAll(`[name="${name}"]`).forEach((input) => {
            if (key) input.setAttribute('aria-invalid', 'true');
            else input.removeAttribute('aria-invalid');
        });
        return !key;
    };

    form.addEventListener('change', (event) => {
        // Wait a moment: an error appearing during a tap on the button would move the button away.
        if (rules[event.target.name]) window.setTimeout(() => check(event.target.name), 250);
    });
    form.addEventListener('input', (event) => {
        if (event.target.getAttribute('aria-invalid') === 'true') check(event.target.name);
    });
    form.addEventListener('submit', (event) => {
        const failed = Object.keys(rules).filter((name) => !check(name));
        if (failed.length) {
            event.preventDefault();
            const first = form.querySelector(`[name="${failed[0]}"]`);
            const details = first.closest('details');
            if (details) details.open = true;
            first.focus();
            return;
        }
        form.elements.locale.value = lang();
        setBusy(true);
    });

    const setBusy = (busy) => {
        form.querySelector('[type="submit"]').disabled = busy;
        form.querySelector('[data-submit-idle]').hidden = busy;
        form.querySelector('[data-submit-busy]').hidden = !busy;
    };
    // Coming back with the browser's back button must not leave the button disabled.
    window.addEventListener('pageshow', () => setBusy(false));
}

function initShare() {
    const link = document.querySelector('[data-share-url]');
    if (!link || !navigator.share) return;
    link.addEventListener('click', (event) => {
        event.preventDefault();
        navigator.share({ text: lang() === 'am' ? link.dataset.shareAm : link.dataset.shareEn, url: link.dataset.shareUrl }).catch(() => {});
    });
}

// The sticky bar and the back-to-top button would cover the form, so they hide while it is on screen.
function initStickyBar() {
    const floating = document.querySelectorAll('[data-sticky-register], [data-to-top]');
    const target = document.getElementById('register');
    if (!target || !('IntersectionObserver' in window)) return;
    new IntersectionObserver(([entry]) => floating.forEach((el) => el.classList.toggle('is-away', entry.isIntersecting))).observe(target);
}
