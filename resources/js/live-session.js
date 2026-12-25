const reduced = () => document.documentElement.dataset.reduce === '1' || window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const lang = () => (document.documentElement.dataset.uiLang === 'am' ? 'am' : 'en');

export function initLiveSession() {
    initSessionCountdown();
    initInterestButtons();
    initChecklist();
    initFinder();
    initCalculator();
    initTicket();
    initTilt();
    celebrate();
    initSessionForm();
    initShare();
    initStickyBar();
}

function initSessionCountdown() {
    const root = document.querySelector('[data-session-countdown]');
    if (!root) return;
    const days = JSON.parse(root.dataset.sessionCountdown).map(({ start, end }) => ({ start: new Date(start).getTime(), end: new Date(end).getTime() }));
    const show = (name, visible) => { root.querySelector(`[data-countdown-${name}]`).hidden = !visible; };
    const mini = document.querySelector('[data-countdown-mini]');
    const units = [['days', 86400, 1000], ['hours', 3600, 24], ['minutes', 60, 60], ['seconds', 1, 60]];

    const tick = () => {
        const now = Date.now();
        const live = days.findIndex(({ start, end }) => now >= start && now < end);
        const next = days.findIndex(({ start }) => now < start);
        const over = live < 0 && next < 0;
        const running = live < 0 && !over;

        show('live', live >= 0);
        show('over', over);
        show('running', running);
        show('first', running && next === 0);
        show('next', running && next > 0);
        document.querySelectorAll('[data-evening]').forEach((el) => {
            const day = Number(el.dataset.evening);
            el.classList.toggle('is-next', day === (live >= 0 ? live : next));
            el.classList.toggle('is-done', now >= days[day].end);
        });
        if (mini) mini.hidden = !running;
        if (over) return;

        if (running) {
            const left = Math.ceil((days[next].start - now) / 1000);
            const values = units.map(([, size, wrap]) => String(Math.floor(left / size) % wrap).padStart(2, '0'));
            units.forEach(([name], index) => setDigits(root.querySelector(`[data-unit="${name}"]`), values[index]));
            if (mini) mini.textContent = `${Number(values[0]) ? `${Number(values[0])}${lang() === 'am' ? ' ቀን' : 'd'} ` : ''}${values.slice(1).join(':')}`;
        }
        window.setTimeout(tick, 1000 - (Date.now() % 1000));
    };
    tick();
}

function setDigits(el, value) {
    while (el.children.length < value.length) el.append(el.lastElementChild.cloneNode(true));
    while (el.children.length > value.length) el.lastElementChild.remove();
    [...value].forEach((digit, index) => {
        const slot = el.children[index];
        if (slot.textContent === digit) return;
        slot.textContent = digit;
        if (!reduced()) {
            slot.animate([
                { transform: 'perspective(200px) rotateX(-85deg)', opacity: 0.3 },
                { transform: 'none', opacity: 1 },
            ], { duration: 320, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' });
        }
    });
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

// Three answers lead to one of the 'interest' values. A first idea, not a final answer.
function fittingSoftware({ records, people, process }) {
    if (process === 'special') return 'build';
    if (people === 'one' || (people === 'few' && records === 'paper')) return 'free';
    return 'choose';
}

function initFinder() {
    const root = document.querySelector('[data-finder]');
    if (!root) return;
    const questions = [...root.querySelectorAll('[data-finder-question]')];
    const results = [...root.querySelectorAll('[data-finder-result]')];
    const dots = [...root.querySelectorAll('[data-finder-dot]')];
    let answers = {};

    const show = (step, moveFocus = true) => {
        const fit = step === questions.length ? fittingSoftware(answers) : null;
        questions.forEach((el, index) => { el.hidden = index !== step; });
        results.forEach((el) => { el.hidden = el.dataset.finderResult !== fit; });
        dots.forEach((el, index) => el.classList.toggle('is-done', index < step));
        const current = [...questions, ...results].find((el) => !el.hidden);
        if (moveFocus) (current.querySelector('legend') || current).focus({ preventScroll: true });
        if (!reduced()) current.animate([{ opacity: 0, transform: 'translateX(24px)' }, { opacity: 1, transform: 'none' }], { duration: 280, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' });
    };

    questions.forEach((question, index) => {
        question.addEventListener('click', (event) => {
            const button = event.target.closest('button');
            if (!button) return;
            answers[question.dataset.finderQuestion] = button.value;
            show(index + 1);
        });
    });
    root.querySelectorAll('[data-finder-again]').forEach((button) => button.addEventListener('click', () => { answers = {}; show(0); }));
}

function initCalculator() {
    const root = document.querySelector('[data-calculator]');
    if (!root) return;
    const sliders = [...root.querySelectorAll('[data-calc]')];
    const number = new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 });
    const paint = () => {
        const value = {};
        sliders.forEach((slider) => {
            value[slider.dataset.calc] = Number(slider.value);
            root.querySelector(`[data-calc-value="${slider.dataset.calc}"]`).textContent = number.format(slider.value);
            slider.style.setProperty('--fill', `${((slider.value - slider.min) / (slider.max - slider.min)) * 100}%`);
        });
        const hours = (value.people * value.hours * 52) / 12;
        root.querySelector('[data-calc-hours]').textContent = number.format(hours);
        root.querySelector('[data-calc-birr]').textContent = number.format(hours * value.pay);
    };
    root.addEventListener('input', paint);
    paint();
}

function initTicket() {
    const ticket = document.querySelector('[data-ticket]');
    const input = document.getElementById('ls-name');
    if (ticket && input) {
        const paint = () => {
            const name = input.value.trim();
            ticket.querySelector('[data-ticket-name]').textContent = name;
            ticket.querySelector('[data-ticket-name]').hidden = !name;
            ticket.querySelector('[data-ticket-placeholder]').hidden = Boolean(name);
        };
        input.addEventListener('input', paint);
        paint();
    }

    const button = document.querySelector('[data-ticket-picture]');
    button?.addEventListener('click', async () => {
        button.disabled = true;
        try {
            const blob = await drawTicket(ticket);
            const file = new File([blob], 'fortix-free-session-ticket.png', { type: 'image/png' });
            if (window.matchMedia('(pointer: coarse)').matches && navigator.canShare?.({ files: [file] })) {
                // Closing the share menu rejects too: that is not an error.
                await navigator.share({ files: [file] }).catch(() => {});
                return;
            }
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = file.name;
            link.click();
            window.setTimeout(() => URL.revokeObjectURL(link.href), 10000);
        } finally {
            button.disabled = false;
        }
    });
}

// A square picture for Telegram, Facebook and WhatsApp.
async function drawTicket(ticket) {
    const size = 1080;
    const left = 90;
    const text = (name) => ticket.querySelector(`[data-ticket-${name}][data-lang="${lang()}"]`)?.textContent.trim() || '';
    const person = ticket.querySelector('[data-ticket-name]').textContent.trim();
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');
    const family = "'Space Grotesk', 'Noto Sans Ethiopic', 'Inter', sans-serif";
    const all = [person, 'Aa0', ...['title', 'date', 'time', 'joining', 'label'].map(text)].join(' ');
    await Promise.all([document.fonts.load(`700 60px ${family}`, all), document.fonts.load(`400 40px ${family}`, all)]);

    const fill = (color) => { ctx.fillStyle = color; };
    const glow = (x, y, radius, color) => {
        const gradient = ctx.createRadialGradient(x, y, 0, x, y, radius);
        gradient.addColorStop(0, color);
        gradient.addColorStop(1, 'transparent');
        fill(gradient);
        ctx.fillRect(0, 0, size, size);
    };
    fill('#030508');
    ctx.fillRect(0, 0, size, size);
    glow(0, 0, 900, 'rgba(45, 212, 160, 0.35)');
    glow(size, size, 850, 'rgba(230, 179, 37, 0.3)');

    const brand = ctx.createLinearGradient(left, 0, size - left, 0);
    brand.addColorStop(0, '#2dd4a0');
    brand.addColorStop(1, '#e6b325');
    ctx.strokeStyle = brand;
    ctx.lineWidth = 4;
    ctx.beginPath();
    ctx.roundRect(40, 40, size - 80, size - 80, 48);
    ctx.stroke();

    const logo = new Image();
    logo.src = ticket.dataset.logo;
    await logo.decode().then(() => ctx.drawImage(logo, left, 95, 300, (300 * logo.naturalHeight) / logo.naturalWidth)).catch(() => {});

    // Writes text over as many lines as it needs and returns the next y.
    const write = (value, y, px, weight, color, maxLines = 2) => {
        const width = size - left * 2;
        let lines;
        do {
            ctx.font = `${weight} ${px}px ${family}`;
            lines = [''];
            value.split(/\s+/).forEach((word) => {
                const line = `${lines.at(-1)} ${word}`.trim();
                if (lines.at(-1) && ctx.measureText(line).width > width) lines.push(word);
                else lines[lines.length - 1] = line;
            });
            px -= 4;
        } while (px > 28 && (lines.length > maxLines || lines.some((line) => ctx.measureText(line).width > width)));
        fill(color);
        lines.forEach((line, index) => ctx.fillText(line, left, y + index * (px + 4) * 1.25));
        return y + lines.length * (px + 4) * 1.25;
    };
    ctx.textBaseline = 'top';
    let y = write(person, 310, 104, 700, brand);
    y = write(text('joining'), y + 30, 44, 400, '#ffffff', 1);
    y = write(text('title'), y + 2, 54, 700, '#ffffff');
    y = write(text('date'), y + 22, 40, 400, '#ffffff');
    write(text('time'), y + 4, 40, 400, '#cbd5e1');
    write(`${text('label')} · ${ticket.dataset.url}`, 930, 40, 700, '#e6b325', 1);

    return new Promise((resolve, reject) => { canvas.toBlob((blob) => (blob ? resolve(blob) : reject(new Error('No picture'))), 'image/png'); });
}

// Cards lean slightly toward the mouse. Not on touch screens.
function initTilt() {
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
    document.querySelectorAll('[data-ticket-tilt]').forEach((card) => {
        card.addEventListener('pointermove', (event) => {
            if (reduced()) return;
            const box = card.getBoundingClientRect();
            const x = (event.clientX - box.left) / box.width - 0.5;
            const y = (event.clientY - box.top) / box.height - 0.5;
            card.style.transform = `perspective(900px) rotateX(${(-y * 6).toFixed(2)}deg) rotateY(${(x * 6).toFixed(2)}deg)`;
        });
        card.addEventListener('pointerleave', () => { card.style.transform = ''; });
    });
}

// Confetti after a new registration, once: reloading the page does not repeat it.
function celebrate() {
    const card = document.querySelector('[data-celebrate]');
    if (!card || reduced()) return;
    const key = `fortix-celebrated-${card.querySelector('[data-ticket-name]')?.textContent}`;
    try {
        if (sessionStorage.getItem(key)) return;
        sessionStorage.setItem(key, '1');
    } catch { /* private browsing: celebrate anyway */ }

    // The page is still scrolling to the card after the form is sent.
    new IntersectionObserver(([entry], observer) => {
        if (!entry.isIntersecting) return;
        observer.disconnect();
        throwConfetti();
    }, { threshold: 0.5 }).observe(card.querySelector('[data-ticket]'));
}

function throwConfetti() {
    const layer = document.createElement('div');
    layer.className = 'confetti';
    layer.setAttribute('aria-hidden', 'true');
    document.body.append(layer);
    const colors = ['#2dd4a0', '#e6b325', '#ffffff'];
    const falls = Array.from({ length: 70 }, (_, index) => {
        const piece = document.createElement('i');
        piece.style.background = colors[index % colors.length];
        layer.append(piece);
        const angle = Math.random() * Math.PI * 2;
        const reach = 120 + Math.random() * 320;
        const x = Math.cos(angle) * reach;
        const y = Math.sin(angle) * reach - 160;
        const spin = Math.random() * 900 - 450;
        return piece.animate([
            { transform: 'translate(0, 0) scale(0.4)', opacity: 1 },
            { transform: `translate(${x}px, ${y}px) rotate(${spin}deg)`, opacity: 1, offset: 0.35, easing: 'ease-in' },
            { transform: `translate(${x * 1.2}px, ${y + 620}px) rotate(${spin * 2}deg)`, opacity: 0 },
        ], { duration: 1900 + Math.random() * 900, delay: 250, easing: 'cubic-bezier(0.15, 0.8, 0.4, 1)', fill: 'both' }).finished;
    });
    Promise.allSettled(falls).then(() => layer.remove());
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
