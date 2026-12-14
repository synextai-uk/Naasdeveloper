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
});
