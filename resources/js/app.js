import './bootstrap';

function trackEvent(name, params = {}) {
    if (typeof window.gtag === 'function') {
        window.gtag('event', name, params);
    }
    if (typeof window.fbq === 'function' && name === 'generate_lead') {
        window.fbq('track', 'Lead');
    }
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
    if (header) {
        const onScroll = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const reveals = document.querySelectorAll('.reveal');

    if (reduceMotion) {
        reveals.forEach((el) => el.classList.add('is-visible'));
    } else if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -6% 0px' }
        );
        reveals.forEach((el) => observer.observe(el));
    } else {
        reveals.forEach((el) => el.classList.add('is-visible'));
    }
});
