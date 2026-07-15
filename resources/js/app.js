import { createIcons, icons } from 'lucide';

document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });

    initTechNetwork();
    initHeader();
    initMobileNav();
    initReveal();
    initCounters();
    initTestimonials();
    initContactForm();
});

function initTechNetwork() {
    const canvas = document.getElementById('tech-network-bg');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let width = 0;
    let height = 0;
    let nodes = [];
    let animationId = null;
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const resize = () => {
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = width * devicePixelRatio;
        canvas.height = height * devicePixelRatio;
        canvas.style.width = `${width}px`;
        canvas.style.height = `${height}px`;
        ctx.setTransform(devicePixelRatio, 0, 0, devicePixelRatio, 0, 0);
        buildNodes();
    };

    const buildNodes = () => {
        const count = Math.min(90, Math.floor((width * height) / 18000));
        nodes = Array.from({ length: count }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            vx: (Math.random() - 0.5) * 0.35,
            vy: (Math.random() - 0.5) * 0.35,
            r: Math.random() * 1.8 + 0.8,
            glow: Math.random() > 0.85,
        }));
    };

    const draw = () => {
        ctx.clearRect(0, 0, width, height);
        ctx.fillStyle = '#030508';
        ctx.fillRect(0, 0, width, height);

        const maxDist = width < 768 ? 110 : 150;

        for (let i = 0; i < nodes.length; i++) {
            const a = nodes[i];
            if (!prefersReduced) {
                a.x += a.vx;
                a.y += a.vy;
                if (a.x < 0 || a.x > width) a.vx *= -1;
                if (a.y < 0 || a.y > height) a.vy *= -1;
            }

            for (let j = i + 1; j < nodes.length; j++) {
                const b = nodes[j];
                const dx = a.x - b.x;
                const dy = a.y - b.y;
                const dist = Math.hypot(dx, dy);
                if (dist < maxDist) {
                    const alpha = (1 - dist / maxDist) * 0.35;
                    ctx.strokeStyle = `rgba(45, 212, 160, ${alpha})`;
                    ctx.lineWidth = 0.6;
                    ctx.beginPath();
                    ctx.moveTo(a.x, a.y);
                    ctx.lineTo(b.x, b.y);
                    ctx.stroke();
                }
            }
        }

        nodes.forEach((node) => {
            const color = node.glow
                ? 'rgba(230, 179, 37, 0.95)'
                : 'rgba(45, 212, 160, 0.85)';
            ctx.fillStyle = color;
            ctx.beginPath();
            ctx.arc(node.x, node.y, node.r, 0, Math.PI * 2);
            ctx.fill();

            if (node.glow) {
                ctx.fillStyle = 'rgba(230, 179, 37, 0.15)';
                ctx.beginPath();
                ctx.arc(node.x, node.y, node.r * 4, 0, Math.PI * 2);
                ctx.fill();
            }
        });

        animationId = requestAnimationFrame(draw);
    };

    resize();
    draw();
    window.addEventListener('resize', resize);

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            cancelAnimationFrame(animationId);
        } else {
            draw();
        }
    });
}

function initHeader() {
    const header = document.getElementById('site-header');
    if (!header) return;

    const onScroll = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 24);
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

function initMobileNav() {
    const btn = document.getElementById('mobile-menu-btn');
    const closeBtn = document.getElementById('mobile-menu-close');
    const drawer = document.getElementById('mobile-drawer');
    const overlay = document.getElementById('mobile-overlay');

    if (!btn || !drawer || !overlay) return;

    const open = () => {
        drawer.classList.add('is-open');
        overlay.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    };

    const close = () => {
        drawer.classList.remove('is-open');
        overlay.classList.remove('is-open');
        document.body.style.overflow = '';
    };

    btn.addEventListener('click', open);
    closeBtn?.addEventListener('click', close);
    overlay.addEventListener('click', close);
    drawer.querySelectorAll('a').forEach((link) => link.addEventListener('click', close));
}

function initReveal() {
    const elements = document.querySelectorAll('.reveal, .reveal-left, .reveal-scale');
    if (!elements.length) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    elements.forEach((el) => observer.observe(el));
}

function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    const animate = (el) => {
        const target = el.dataset.counter || '0';
        const numeric = parseFloat(target.replace(/[^\d.]/g, '')) || 0;
        const suffix = target.replace(/[\d.,\s]/g, '');
        const duration = 1600;
        const start = performance.now();

        const tick = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(numeric * eased);
            el.textContent = current.toLocaleString() + suffix;
            if (progress < 1) requestAnimationFrame(tick);
            else el.textContent = target;
        };

        requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animate(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.4 }
    );

    counters.forEach((el) => observer.observe(el));
}

function initTestimonials() {
    const track = document.getElementById('testimonial-track');
    const prev = document.getElementById('testimonial-prev');
    const next = document.getElementById('testimonial-next');
    const dots = document.querySelectorAll('[data-testimonial-dot]');

    if (!track) return;

    const slides = track.children.length;
    let index = 0;

    const go = (i) => {
        index = (i + slides) % slides;
        track.style.transform = `translateX(-${index * 100}%)`;
        dots.forEach((dot, di) => {
            dot.classList.toggle('bg-fortix-emerald', di === index);
            dot.classList.toggle('bg-white/20', di !== index);
        });
    };

    prev?.addEventListener('click', () => go(index - 1));
    next?.addEventListener('click', () => go(index + 1));
    dots.forEach((dot, di) => dot.addEventListener('click', () => go(di)));

    setInterval(() => go(index + 1), 6000);
}

function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const data = new FormData(form);
        const name = data.get('name') || '';
        const email = data.get('email') || '';
        const subject = data.get('subject') || 'Website inquiry';
        const message = data.get('message') || '';
        const to = form.dataset.email || 'info@fortixtech.com';
        const body = `Name: ${name}\nEmail: ${email}\n\n${message}`;
        window.location.href = `mailto:${to}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    });
}
