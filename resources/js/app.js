import './bootstrap';

function trackEvent(name, params = {}) {
    if (typeof window.gtag === 'function') {
        window.gtag('event', name, params);
    }
    if (typeof window.fbq === 'function' && name === 'generate_lead') {
        window.fbq('track', 'Lead');
    }
}

function animateCounter(el) {
    const target = Number(el.getAttribute('data-counter') || 0);
    const duration = 1400;
    const start = performance.now();

    const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.round(target * eased).toString();
        if (progress < 1) requestAnimationFrame(tick);
    };

    requestAnimationFrame(tick);
}

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-nav-toggle]');
    const panel = document.querySelector('[data-nav-panel]');

    if (toggle && panel) {
        toggle.addEventListener('click', () => {
            const open = panel.classList.toggle('hidden') === false;
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    document.querySelectorAll('[data-faq-button]').forEach((button) => {
        button.addEventListener('click', () => {
            const item = button.closest('[data-faq-item]');
            const panelEl = item?.querySelector('[data-faq-panel]');
            const expanded = button.getAttribute('aria-expanded') === 'true';
            button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            panelEl?.classList.toggle('hidden', expanded);
        });
    });

    document.querySelectorAll('[data-ga-event]').forEach((el) => {
        el.addEventListener('click', () => {
            trackEvent(el.getAttribute('data-ga-event'), {
                event_label: el.getAttribute('data-ga-label') || undefined,
                link_url: el.getAttribute('href') || undefined,
            });
        });
    });

    const leadFlag = document.querySelector('[data-ga-lead-success]');
    if (leadFlag) {
        trackEvent('generate_lead', { event_label: 'contact_form' });
    }

    const header = document.querySelector('[data-site-header]');
    const homeHeader = header?.getAttribute('data-home-header') === '1';
    if (header && homeHeader) {
        const onScroll = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 40);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const reveals = document.querySelectorAll('.reveal');

    if (reduceMotion) {
        reveals.forEach((el) => el.classList.add('is-visible'));
        document.querySelectorAll('[data-counter]').forEach((el) => {
            el.textContent = el.getAttribute('data-counter') || '0';
        });
    } else if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    entry.target.querySelectorAll('[data-counter]').forEach(animateCounter);
                    if (entry.target.hasAttribute('data-counter')) {
                        animateCounter(entry.target);
                    }
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.15, rootMargin: '0px 0px -8% 0px' }
        );
        reveals.forEach((el) => observer.observe(el));
        document.querySelectorAll('.stat-block').forEach((el) => observer.observe(el));
    } else {
        reveals.forEach((el) => el.classList.add('is-visible'));
    }

    const roomRoot = document.querySelector('[data-room-tabs]');
    if (roomRoot) {
        const titles = [
            'Premium Glazing & Light',
            'Quiet Bedroom Suites',
            'Spa-Inspired Bathrooms',
            'Kitchens Built Around Ritual',
            'Exterior Presence',
        ];
        const copies = [
            'High-performance finishes improve comfort and natural illumination across living spaces shaped by NAAS.',
            'Private suites planned for rest, storage, and calm circulation away from guest areas.',
            'Bathrooms detailed with durable materials and considered lighting for daily ease.',
            'Layouts and joinery that follow how you cook, host, and move through the home.',
            'Elevations and outdoor edges finished for permanence in Islamabad’s light and climate.',
        ];

        roomRoot.querySelectorAll('[data-room-tab]').forEach((tab) => {
            tab.addEventListener('click', () => {
                const index = tab.getAttribute('data-room-tab');
                roomRoot.querySelectorAll('[data-room-tab]').forEach((t) => t.classList.remove('is-active'));
                tab.classList.add('is-active');
                roomRoot.querySelectorAll('[data-room-panel]').forEach((panelImg) => {
                    panelImg.classList.toggle('opacity-100', panelImg.getAttribute('data-room-panel') === index);
                    panelImg.classList.toggle('opacity-0', panelImg.getAttribute('data-room-panel') !== index);
                });
                const title = roomRoot.querySelector('[data-room-title]');
                const copy = roomRoot.querySelector('[data-room-copy]');
                if (title) title.textContent = titles[Number(index)] || titles[0];
                if (copy) copy.textContent = copies[Number(index)] || copies[0];
            });
        });
    }
});
