const EASE = 'cubic-bezier(.22,1,.36,1)';

export const motionConfig = {
    ease: EASE,
    fast: 160,
    base: 280,
    slow: 600,
};

const root = document.documentElement;

export function motionOn() {
    return root.classList.contains('js-motion') && root.dataset.reduce !== '1';
}

export function initMotionLayer() {
    initLoops();
    initScrollProgress();
    initTypewriter();
    initCarouselFocus();
    initTilt();
    initCursor();
    initBackToTop();
    initToasts();
    initReduceToggle();
    initLogoBurst();
    initViewTransitions();
    watchFrames();
}

function initLoops() {
    const nodes = [...document.querySelectorAll('[data-loop]')];
    if (!nodes.length) return;
    const sync = () => {
        nodes.forEach((node) => {
            const box = node.getBoundingClientRect();
            const on = !document.hidden && box.bottom > 0 && box.top < window.innerHeight;
            node.classList.toggle('is-paused', !on);
        });
    };
    sync();
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(sync, { threshold: 0 });
        nodes.forEach((node) => observer.observe(node));
    }
    document.addEventListener('visibilitychange', sync);
    window.addEventListener('scroll', sync, { passive: true });
}

function initScrollProgress() {
    const bar = document.querySelector('[data-scroll-progress]');
    if (!bar) return;
    const paint = () => {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        const value = max > 0 ? window.scrollY / max : 0;
        bar.style.transform = `scaleX(${value})`;
    };
    paint();
    window.addEventListener('scroll', paint, { passive: true });
}

function initTypewriter() {
    const words = {
        en: ['Retail', 'Manufacturing', 'Furniture', 'Kiosks', 'Restaurants'],
        am: ['ችርቻሮ', 'ማምረቻ', 'የቤት ዕቃ', 'ኪዮስክ', 'ሬስቶራንት'],
    };
    let index = 0;
    const tick = () => {
        if (!motionOn()) return;
        const lang = root.dataset.uiLang === 'am' ? 'am' : 'en';
        const list = words[lang];
        index = (index + 1) % list.length;
        document.querySelectorAll(`[data-type-word][data-lang-word="${lang}"]`).forEach((el) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(6px)';
            window.setTimeout(() => {
                el.textContent = list[index];
                el.style.opacity = '1';
                el.style.transform = 'none';
            }, motionConfig.fast);
        });
    };
    window.setInterval(tick, 2200);
}

function initCarouselFocus() {
    const track = document.querySelector('[data-work-track]');
    if (!track || !motionOn()) return;
    const cards = [...track.children];
    const mark = () => {
        const center = track.getBoundingClientRect().left + track.clientWidth / 2;
        let best = null;
        let bestDist = Infinity;
        cards.forEach((card) => {
            const box = card.getBoundingClientRect();
            const dist = Math.abs(box.left + box.width / 2 - center);
            if (dist < bestDist) {
                bestDist = dist;
                best = card;
            }
        });
        cards.forEach((card) => card.classList.toggle('is-active', card === best));
    };
    mark();
    track.addEventListener('scroll', mark, { passive: true });
}

function allowHeavy() {
    return motionOn() && !root.classList.contains('lite-motion') && window.matchMedia('(hover: hover) and (pointer: fine) and (min-width: 1024px)').matches;
}

function initTilt() {
    document.querySelectorAll('.card, .mock-card').forEach((card) => {
        card.addEventListener('mousemove', (event) => {
            if (!allowHeavy()) return;
            const box = card.getBoundingClientRect();
            const px = (event.clientX - box.left) / box.width - 0.5;
            const py = (event.clientY - box.top) / box.height - 0.5;
            card.style.transform = `perspective(800px) rotateX(${(-py * 6).toFixed(2)}deg) rotateY(${(px * 6).toFixed(2)}deg)`;
        });
        card.addEventListener('mouseleave', () => { card.style.transform = ''; });
    });
}

function initCursor() {
    if (!window.matchMedia('(hover: hover) and (pointer: fine) and (min-width: 1024px)').matches) return;
    const glow = document.createElement('div');
    glow.className = 'cursor-glow';
    glow.setAttribute('aria-hidden', 'true');
    document.body.append(glow);
    window.addEventListener('pointermove', (event) => {
        if (!allowHeavy()) {
            glow.style.opacity = '0';
            return;
        }
        glow.style.opacity = '1';
        glow.style.transform = `translate3d(${event.clientX}px, ${event.clientY}px, 0)`;
    }, { passive: true });
}

function initBackToTop() {
    const button = document.querySelector('[data-to-top]');
    const ring = button?.querySelector('circle');
    if (!button) return;
    const paint = () => {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        const value = max > 0 ? window.scrollY / max : 0;
        button.hidden = window.scrollY < 500;
        if (ring) ring.style.strokeDashoffset = String(100 - value * 100);
    };
    paint();
    window.addEventListener('scroll', paint, { passive: true });
    button.addEventListener('click', () => window.scrollTo({ top: 0, behavior: motionOn() ? 'smooth' : 'auto' }));
}

export function showToast(message) {
    let toast = document.querySelector('[data-toast]');
    if (!toast) {
        toast = document.createElement('div');
        toast.className = 'toast';
        toast.dataset.toast = '';
        document.body.append(toast);
    }
    toast.textContent = message;
    toast.classList.add('is-on');
    window.setTimeout(() => toast.classList.remove('is-on'), 2200);
}

function initToasts() {
    document.querySelectorAll('form').forEach((form) => {
        if (form.id === 'training-form' || form.id === 'contact-form' || form.dataset.noToast !== undefined) return;
        form.addEventListener('submit', () => showToast('Thanks. We have your note.'));
    });
}

function initReduceToggle() {
    const button = document.querySelector('[data-reduce-toggle]');
    if (!button) return;
    const paint = () => {
        const on = root.dataset.reduce === '1' || !root.classList.contains('js-motion');
        button.setAttribute('aria-pressed', on ? 'true' : 'false');
    };
    paint();
    button.addEventListener('click', () => {
        const reduce = root.dataset.reduce !== '1';
        if (reduce) {
            root.dataset.reduce = '1';
            root.classList.remove('js-motion');
        } else {
            delete root.dataset.reduce;
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) root.classList.add('js-motion');
        }
        try { localStorage.setItem('fortix-reduce', reduce ? '1' : '0'); } catch (e) {}
        paint();
    });
}

function burst(x, y) {
    if (!motionOn()) return;
    const canvas = document.createElement('canvas');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    canvas.style.cssText = 'position:fixed;inset:0;z-index:75;pointer-events:none';
    document.body.append(canvas);
    const ctx = canvas.getContext('2d');
    const dots = Array.from({ length: 18 }, () => ({
        x, y,
        vx: (Math.random() - 0.5) * 6,
        vy: (Math.random() - 0.8) * 6,
        life: 1,
        color: Math.random() > 0.5 ? '#2dd4a0' : '#e6b325',
    }));
    const frame = () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        let alive = false;
        dots.forEach((dot) => {
            dot.life -= 0.03;
            if (dot.life <= 0) return;
            alive = true;
            dot.x += dot.vx;
            dot.y += dot.vy;
            ctx.globalAlpha = dot.life;
            ctx.fillStyle = dot.color;
            ctx.beginPath();
            ctx.arc(dot.x, dot.y, 3, 0, Math.PI * 2);
            ctx.fill();
        });
        if (alive) requestAnimationFrame(frame);
        else canvas.remove();
    };
    frame();
}

function initLogoBurst() {
    document.querySelector('.header-logo')?.closest('a')?.addEventListener('click', (event) => {
        burst(event.clientX, event.clientY);
    });
    const keys = ['ArrowUp', 'ArrowUp', 'ArrowDown', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'ArrowLeft', 'ArrowRight', 'b', 'a'];
    let step = 0;
    window.addEventListener('keydown', (event) => {
        step = event.key === keys[step] ? step + 1 : 0;
        if (step === keys.length) {
            step = 0;
            burst(window.innerWidth / 2, window.innerHeight / 2);
        }
    });
}

function initViewTransitions() {
    if (!document.startViewTransition || !motionOn()) return;
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a');
        if (!link || event.defaultPrevented || event.metaKey || event.ctrlKey || link.target) return;
        const url = new URL(link.href, location.href);
        if (url.origin !== location.origin || url.pathname === location.pathname) return;
        event.preventDefault();
        try {
            document.startViewTransition(() => { location.href = url.href; });
        } catch (e) {
            location.href = url.href;
        }
    });
}

function watchFrames() {
    if (window.matchMedia('(max-width: 1023px)').matches) {
        root.classList.add('lite-motion');
        return;
    }
    let frames = 0;
    const begin = performance.now() + 800;
    const sample = (now) => {
        if (now < begin) {
            requestAnimationFrame(sample);
            return;
        }
        frames += 1;
        if (now - begin < 700) {
            requestAnimationFrame(sample);
            return;
        }
        const fps = frames / ((now - begin) / 1000);
        if (fps < 24) root.classList.add('lite-motion');
    };
    requestAnimationFrame(sample);
}

export function shake(element) {
    if (!element) return;
    element.classList.remove('is-shaking');
    void element.offsetWidth;
    element.classList.add('is-shaking');
}
