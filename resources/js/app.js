import { initMotionLayer, shake } from './motion';
import {
    createIcons,
    ArrowUpRight,
    Menu,
    X,
    Megaphone,
    ArrowLeft,
    ExternalLink,
    ArrowRight,
    Cpu,
    MapPin,
    Clock,
    Mail,
    Rocket,
    Globe,
    Handshake,
    BadgeCheck,
    CheckCircle,
    ChevronLeft,
    ChevronRight,
    Quote,
    Plus,
    Send,
    Phone,
    Store,
    BookOpen,
    ShoppingBag,
    Users,
    Utensils,
    Building2,
    Factory,
    Sofa,
    MonitorSmartphone,
    Gift,
    CalendarPlus,
    MessageCircle,
    Check,
    Code2,
    Smartphone,
    Cloud,
    Sparkles,
    Shield,
    Boxes,
    GraduationCap,
    Compass,
    Orbit,
} from 'lucide';

document.addEventListener('DOMContentLoaded', () => {
    createIcons({
        icons: {
            ArrowUpRight,
            Menu,
            X,
            Megaphone,
            ArrowLeft,
            ExternalLink,
            ArrowRight,
            Cpu,
            MapPin,
            Clock,
            Mail,
            Rocket,
            Globe,
            Handshake,
            BadgeCheck,
            CheckCircle,
            ChevronLeft,
            ChevronRight,
            Quote,
            Plus,
            Send,
            Phone,
            Store,
            BookOpen,
            ShoppingBag,
            Users,
            Utensils,
            Building2,
            Factory,
            Sofa,
            MonitorSmartphone,
            Gift,
            CalendarPlus,
            MessageCircle,
            Check,
            Code2,
            Smartphone,
            Cloud,
            Sparkles,
            Shield,
            Boxes,
            GraduationCap,
            Compass,
            Orbit,
        },
    });

    initTechNetwork();
    initHeader();
    initMobileNav();
    initReveal();
    initCounters();
    initTestimonials();
    initContactForm();
    initCountdown();
    initSessionPicker();
    initSoftwareQuiz();
    initLanguage();
    initMegaMenu();
    initNavIndicator();
    initCommandPalette();
    initSpotlight();
    initParallax();
    initMagnetic();
    initTimeline();
    initTabs();
    initWorkCarousel();
    initRegisterWizard();
    initMotionLayer();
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
    if (prefersReduced) return;

    let paused = false;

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
        if (paused || document.hidden) return;
        ctx.clearRect(0, 0, width, height);
        ctx.fillStyle = '#030508';
        ctx.fillRect(0, 0, width, height);

        const maxDist = width < 768 ? 110 : 150;

        for (let i = 0; i < nodes.length; i++) {
            const a = nodes[i];
            a.x += a.vx;
            a.y += a.vy;
            if (a.x < 0 || a.x > width) a.vx *= -1;
            if (a.y < 0 || a.y > height) a.vy *= -1;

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

    const hero = document.getElementById('home');
    if (hero) {
        const observer = new IntersectionObserver((entries) => {
            paused = !entries.some((entry) => entry.isIntersecting);
            if (!paused) draw();
        }, { threshold: 0 });
        observer.observe(hero);
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            cancelAnimationFrame(animationId);
            animationId = null;
        } else if (!paused) {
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

function initCountdown() {
    const el = document.querySelector('[data-countdown]');
    if (!el) return;

    const target = new Date(el.dataset.countdown).getTime();
    if (Number.isNaN(target)) return;

    const tick = () => {
        const diff = target - Date.now();
        if (diff <= 0) {
            el.textContent = 'Starting now';
            return;
        }

        const parts = [
            ['d', Math.floor(diff / 86400000)],
            ['h', Math.floor((diff % 86400000) / 3600000)],
            ['m', Math.floor((diff % 3600000) / 60000)],
            ['s', Math.floor((diff % 60000) / 1000)],
        ];
        if (document.documentElement.classList.contains('js-motion')) {
            el.innerHTML = `<span class="flip-row">${parts.map(([unit, value]) => `<span><span class="flip-num">${value}</span><span class="ml-0.5 text-xs text-fortix-muted">${unit}</span></span>`).join('')}</span>`;
        } else {
            el.textContent = parts.map(([unit, value]) => `${value}${unit}`).join(' ');
        }
        window.setTimeout(tick, 1000);
    };

    tick();
}

function initSessionPicker() {
    document.querySelectorAll('[data-select-session]').forEach((link) => {
        link.addEventListener('click', () => {
            const box = document.querySelector(`input[name="sessions[]"][value="${CSS.escape(link.dataset.selectSession)}"]`);
            if (box && !box.disabled) box.checked = true;
        });
    });
}

function initSoftwareQuiz() {
    const root = document.querySelector('[data-quiz]');
    if (!root) return;

    const answers = {};
    const steps = [...root.querySelectorAll('[data-quiz-step]')];
    const result = root.querySelector('[data-quiz-result]');
    const progress = root.querySelector('[data-quiz-progress]');
    let recommendation = null;

    const showStep = (number) => {
        steps.forEach((step) => {
            step.hidden = Number(step.dataset.quizStep) !== number;
        });
        result.hidden = true;
        if (progress) progress.textContent = `Question ${number} of 4`;
    };

    const recommend = () => {
        const business = answers.business_type;
        const pain = answers.pain;
        if (pain === 'Stock' || pain === 'Orders' || pain === 'Sales') {
            return {
                title: 'Free software and price',
                body: 'The Tahsas 24 class explains how to get free software, how price is managed, and how to use it. Claim a Stock Management System spot if one is still open.',
                business_type: business || 'Import Export',
                session: 'website-stock',
                gift: true,
            };
        }
        if (pain === 'Website') {
            return {
                title: 'Company website with AI',
                body: 'The Tahsas 25 class teaches a step-by-step way to build a company website with AI. The same simple process fits any company.',
                business_type: business || 'Other',
                session: 'company-website',
                gift: false,
            };
        }
        return {
            title: 'Start with what software is',
            body: 'The Tahsas 23 class covers what software is, how a business owner uses it, and the topics we will discuss for every kind of business.',
            business_type: business || 'Import Export',
            session: 'choose-software',
            gift: false,
        };
    };

    root.addEventListener('click', (event) => {
        const choice = event.target.closest('[data-quiz-key]');
        if (!choice || !root.contains(choice)) return;

        answers[choice.dataset.quizKey] = choice.dataset.quizValue;
        const step = Number(choice.closest('[data-quiz-step]')?.dataset.quizStep || 1);
        if (step < 4) {
            showStep(step + 1);
            return;
        }

        recommendation = recommend();
        steps.forEach((item) => {
            item.hidden = true;
        });
        result.hidden = false;
        result.querySelector('[data-quiz-title]').textContent = recommendation.title;
        result.querySelector('[data-quiz-body]').textContent = recommendation.body;
        if (progress) progress.textContent = 'Recommendation';
    });

    root.querySelector('[data-quiz-apply]')?.addEventListener('click', () => {
        if (!recommendation) return;
        const form = document.querySelector('#register form');
        if (!form) return;

        const business = form.querySelector('[name="business_type"]');
        const source = form.querySelector('[name="source"]');
        const gift = form.querySelector('input[type="checkbox"][name="claims_stock_gift"]');
        const session = form.querySelector(`input[name="sessions[]"][value="${CSS.escape(recommendation.session)}"]`);

        if (business) {
            business.value = recommendation.business_type;
            business.dispatchEvent(new Event('change'));
        }
        if (source) source.value = 'quiz';
        if (gift) gift.checked = recommendation.gift;
        if (session && !session.disabled) session.checked = true;

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        document.getElementById('register')?.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
        document.dispatchEvent(new CustomEvent('fortix:register-ready'));
    });

    root.querySelector('[data-quiz-restart]')?.addEventListener('click', () => {
        Object.keys(answers).forEach((key) => delete answers[key]);
        recommendation = null;
        showStep(1);
    });
}

function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) return;

    const error = document.getElementById('contact-form-error');
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const data = new FormData(form);
        const name = String(data.get('name') || '').trim();
        const email = String(data.get('email') || '').trim();
        const subject = String(data.get('subject') || 'Website inquiry');
        const message = String(data.get('message') || '').trim();
        if (!name || !email.includes('@') || !message) {
            if (error) {
                error.hidden = false;
                error.classList.remove('hidden');
                error.textContent = 'Add your name, a valid email, and a message. ስም፣ ኢሜይል እና መልዕክት ያስገቡ።';
            }
            return;
        }
        if (error) error.classList.add('hidden');
        const to = form.dataset.email || 'info@fortixtech.com';
        const body = `Name: ${name}\nEmail: ${email}\n\n${message}`;
        window.location.href = `mailto:${to}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    });
}

const motionOk = () => !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function initLanguage() {
    const root = document.documentElement;
    const apply = (lang) => {
        const next = lang === 'am' ? 'am' : 'en';
        root.dataset.uiLang = next;
        root.lang = next === 'am' ? 'am' : 'en';
        document.querySelectorAll('[data-set-lang]').forEach((button) => {
            button.setAttribute('aria-pressed', button.dataset.setLang === next ? 'true' : 'false');
        });
        try { localStorage.setItem('fortix-lang', next); } catch (e) {}
    };
    apply(root.dataset.uiLang || 'en');
    document.querySelectorAll('[data-set-lang]').forEach((button) => {
        button.addEventListener('click', () => apply(button.dataset.setLang));
    });
}

function initMegaMenu() {
    const open = document.querySelector('[data-mega-open]');
    const panel = document.querySelector('[data-mega]');
    if (!open || !panel) return;
    const set = (shown) => {
        panel.hidden = !shown;
        panel.classList.toggle('hidden', !shown);
        open.setAttribute('aria-expanded', shown ? 'true' : 'false');
    };
    open.addEventListener('click', () => set(panel.hidden));
    document.addEventListener('click', (event) => {
        if (!panel.contains(event.target) && !open.contains(event.target)) set(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') set(false);
    });
}

function initNavIndicator() {
    const nav = document.getElementById('desktop-nav');
    const indicator = document.querySelector('[data-nav-indicator]');
    if (!nav || !indicator) return;
    const links = [...nav.querySelectorAll('[data-nav-link]')];
    const move = (link) => {
        if (!link) return;
        const navBox = nav.getBoundingClientRect();
        const box = link.getBoundingClientRect();
        indicator.hidden = false;
        indicator.style.width = `${box.width}px`;
        indicator.style.transform = `translateX(${box.left - navBox.left}px)`;
    };
    const sections = links
        .map((link) => ({ link, id: (link.getAttribute('href') || '').split('#')[1] }))
        .filter((item) => item.id)
        .map((item) => ({ ...item, el: document.getElementById(item.id) }))
        .filter((item) => item.el);
    if (!sections.length) return;
    const mark = () => {
        const line = window.scrollY + 140;
        let current = sections[0];
        sections.forEach((item) => {
            const top = item.el.getBoundingClientRect().top + window.scrollY;
            if (top <= line) current = item;
        });
        links.forEach((link) => link.classList.toggle('is-active', link === current.link));
        move(current.link);
    };
    mark();
    window.addEventListener('scroll', mark, { passive: true });
    window.addEventListener('resize', mark);
}

function initCommandPalette() {
    const dialog = document.getElementById('command-palette');
    const input = document.getElementById('palette-input');
    const list = document.getElementById('palette-list');
    if (!dialog || !input || !list) return;
    const wanted = ['home', 'about', 'services', 'industries', 'process', 'products', 'our-work', 'training', 'software-quiz', 'register', 'faq', 'contact', 'news', 'careers'];
    const items = wanted.map((id) => {
        const el = document.getElementById(id);
        if (!el) return null;
        return { id, label: el.querySelector('h1, h2, h3')?.textContent?.replace(/\s+/g, ' ').trim() || id };
    }).filter(Boolean);
    let active = 0;
    const render = () => {
        const query = input.value.trim().toLowerCase();
        const matches = items.filter((item) => item.label.toLowerCase().includes(query) || item.id.includes(query)).slice(0, 8);
        list.innerHTML = '';
        matches.forEach((item, index) => {
            const li = document.createElement('li');
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'palette-item flex w-full items-center rounded-xl px-3 text-left text-sm hover:bg-white/5';
            button.textContent = item.label;
            button.setAttribute('role', 'option');
            if (index === active) button.style.background = 'rgba(255,255,255,0.06)';
            button.addEventListener('click', () => {
                dialog.close();
                document.getElementById(item.id)?.scrollIntoView({ behavior: motionOk() ? 'smooth' : 'auto', block: 'start' });
            });
            li.append(button);
            list.append(li);
        });
        return matches;
    };
    const open = () => {
        if (typeof dialog.showModal === 'function') dialog.showModal();
        input.value = '';
        active = 0;
        render();
        input.focus();
    };
    document.querySelectorAll('[data-open-palette]').forEach((button) => button.addEventListener('click', open));
    document.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            open();
        }
        if (!dialog.open) return;
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            const count = list.children.length || 1;
            active = (active + (event.key === 'ArrowDown' ? 1 : -1) + count) % count;
            render();
        }
        if (event.key === 'Enter') {
            event.preventDefault();
            list.querySelectorAll('button')[active]?.click();
        }
    });
    input.addEventListener('input', () => { active = 0; render(); });
}

function initSpotlight() {
    document.querySelectorAll('.spotlight').forEach((card) => {
        card.addEventListener('mousemove', (event) => {
            const box = card.getBoundingClientRect();
            card.style.setProperty('--mx', `${event.clientX - box.left}px`);
            card.style.setProperty('--my', `${event.clientY - box.top}px`);
        });
    });
}

function initParallax() {
    const stack = document.querySelector('[data-parallax]');
    if (!stack || !motionOk() || !window.matchMedia('(hover: hover)').matches) return;
    stack.addEventListener('mousemove', (event) => {
        const box = stack.getBoundingClientRect();
        const x = (event.clientX - box.left) / box.width - 0.5;
        const y = (event.clientY - box.top) / box.height - 0.5;
        stack.querySelectorAll('.mock-card').forEach((card, index) => {
            const depth = (index + 1) * 6;
            card.style.translate = `${x * depth}px ${y * depth}px`;
        });
    });
    stack.addEventListener('mouseleave', () => {
        stack.querySelectorAll('.mock-card').forEach((card) => { card.style.translate = ''; });
    });
}

function initMagnetic() {
    if (!motionOk() || !window.matchMedia('(hover: hover)').matches) return;
    document.querySelectorAll('.btn-magnetic').forEach((button) => {
        button.addEventListener('mousemove', (event) => {
            const box = button.getBoundingClientRect();
            const x = event.clientX - box.left - box.width / 2;
            const y = event.clientY - box.top - box.height / 2;
            button.style.transform = `translate(${x * 0.12}px, ${y * 0.18}px)`;
        });
        button.addEventListener('mouseleave', () => { button.style.transform = ''; });
    });
}

function initTimeline() {
    const steps = [...document.querySelectorAll('[data-timeline-step]')];
    const fill = document.querySelector('[data-timeline-fill]');
    if (!steps.length) return;
    const paint = () => {
        const on = steps.filter((step) => step.classList.contains('is-on')).length;
        if (fill) fill.style.transform = `scaleY(${on / steps.length})`;
    };
    if (!motionOk()) {
        steps.forEach((step) => step.classList.add('is-on'));
        paint();
        return;
    }
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) entry.target.classList.add('is-on');
        });
        paint();
    }, { threshold: 0.55 });
    steps.forEach((step) => observer.observe(step));
}

function initTabs() {
    document.querySelectorAll('[data-tabs]').forEach((root) => {
        const tabs = [...root.querySelectorAll('[role="tab"]')];
        const panels = [...root.querySelectorAll('[role="tabpanel"]')];
        const select = (index) => {
            tabs.forEach((tab, i) => {
                const on = i === index;
                tab.setAttribute('aria-selected', on ? 'true' : 'false');
                tab.tabIndex = on ? 0 : -1;
            });
            panels.forEach((panel, i) => { panel.hidden = i !== index; });
        };
        tabs.forEach((tab, index) => tab.addEventListener('click', () => select(index)));
    });
}

function initWorkCarousel() {
    const track = document.querySelector('[data-work-track]');
    if (!track) return;
    track.addEventListener('keydown', (event) => {
        if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;
        event.preventDefault();
        track.scrollBy({ left: (event.key === 'ArrowRight' ? 1 : -1) * track.clientWidth * 0.8, behavior: motionOk() ? 'smooth' : 'auto' });
    });
}

function initRegisterWizard() {
    const form = document.getElementById('training-form');
    if (!form) return;
    const steps = [...form.querySelectorAll('[data-reg-step]')];
    const label = form.querySelector('[data-step-label]');
    const bar = form.querySelector('[data-step-bar]');
    let index = 0;
    const show = (next) => {
        index = Math.max(0, Math.min(steps.length - 1, next));
        steps.forEach((step, i) => {
            const on = i === index;
            step.classList.toggle('hidden', !on);
            step.classList.toggle('is-step-on', on);
        });
        if (label) label.textContent = `Step ${index + 1} of ${steps.length}`;
        if (bar) bar.style.transform = `scaleX(${(index + 1) / steps.length})`;
    };
    const message = (step, text) => {
        const slot = step.querySelector('[data-step-error]');
        if (!slot) return;
        slot.textContent = text;
        slot.classList.toggle('hidden', !text);
    };
    const validate = (step) => {
        if (step.dataset.regStep === '1') {
            const name = step.querySelector('[name="name"]');
            const phone = step.querySelector('[name="phone"]');
            const email = step.querySelector('[name="email"]');
            if (!name.value.trim() || !phone.value.trim() || !email.value.includes('@')) {
                message(step, 'Add your name, phone, and a valid email. ስም፣ ስልክ እና ትክክለኛ ኢሜይል ያስገቡ።');
                shake(step);
                return false;
            }
        }
        if (step.dataset.regStep === '2') {
            const business = step.querySelector('[name="business_type"]');
            const other = step.querySelector('[name="business_type_other"]');
            if (!business.value) {
                message(step, 'Choose a business type. የንግድ አይነት ይምረጡ።');
                shake(step);
                return false;
            }
            if (business.value === 'Other' && !other.value.trim()) {
                message(step, 'Type your business type. የንግድ አይነትዎን ይጻፉ።');
                shake(step);
                return false;
            }
        }
        if (step.dataset.regStep === '3' && !form.querySelector('input[name="sessions[]"]:checked')) {
            message(step, 'Choose at least one session. ቢያንስ አንድ ክፍለ ጊዜ ይምረጡ።');
            shake(step);
            return false;
        }
        message(step, '');
        return true;
    };
    const business = form.querySelector('[name="business_type"]');
    const otherWrap = form.querySelector('[data-business-other]');
    const syncOther = () => {
        if (!otherWrap || !business) return;
        otherWrap.classList.toggle('hidden', business.value !== 'Other');
    };
    business?.addEventListener('change', syncOther);
    form.addEventListener('click', (event) => {
        if (event.target.closest('[data-step-next]')) {
            if (validate(steps[index])) show(index + 1);
        }
        if (event.target.closest('[data-step-back]')) show(index - 1);
    });
    form.addEventListener('submit', (event) => {
        if (!validate(steps[index])) event.preventDefault();
    });
    document.addEventListener('fortix:register-ready', () => show(2));
    if (!form.dataset.skipDraft && form.dataset.draft) {
        try {
            const saved = JSON.parse(localStorage.getItem(form.dataset.draft) || '{}');
            Object.entries(saved).forEach(([key, value]) => {
                const field = form.elements.namedItem(key);
                if (!field || field.value) return;
                field.value = value;
            });
        } catch (e) {}
        form.addEventListener('input', () => {
            const data = {};
            ['name', 'phone', 'email', 'business_type', 'business_type_other'].forEach((key) => {
                const field = form.elements.namedItem(key);
                if (field) data[key] = field.value;
            });
            localStorage.setItem(form.dataset.draft, JSON.stringify(data));
        });
    }
    syncOther();
    show(0);
}
