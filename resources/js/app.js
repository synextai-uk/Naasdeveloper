import './bootstrap';

document.documentElement.dataset.assetRevision = '20261223';

function trackEvent(name, params = {}) {
    if (typeof window.gtag === 'function') {
        window.gtag('event', name, params);
    }
    if (typeof window.fbq === 'function' && name === 'generate_lead') {
        window.fbq('track', 'Lead');
    }
}

function formatCounter(value, format) {
    if (format === 'decimal') {
        return value.toFixed(1);
    }
    if (format === 'comma') {
        return Math.round(value).toLocaleString('en-US');
    }
    return Math.round(value).toString();
}

function animateCounter(el) {
    const target = Number(el.getAttribute('data-counter') || 0);
    const format = el.getAttribute('data-counter-format') || 'int';
    const duration = 1400;
    const start = performance.now();

    const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = formatCounter(target * eased, format);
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

    const logoRoot = document.querySelector('[data-logo-typewriter]');
    if (logoRoot) {
        const markLine = logoRoot.querySelector('.header-logo-mark');
        const subLine = logoRoot.querySelector('.header-logo-sub');
        const markTyped = markLine?.querySelector('.header-logo-typed');
        const subTyped = subLine?.querySelector('.header-logo-typed');
        const markText = markLine?.getAttribute('data-logo-type') || 'NAAS';
        const subText = subLine?.getAttribute('data-logo-type') || 'DEVELOPERS';

        const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

        const typeInto = async (el, text, speed = 110) => {
            el.textContent = '';
            for (let i = 0; i < text.length; i += 1) {
                el.textContent += text[i];
                await wait(speed);
            }
        };

        const eraseFrom = async (el, speed = 55) => {
            while (el.textContent.length > 0) {
                el.textContent = el.textContent.slice(0, -1);
                await wait(speed);
            }
        };

        const runLogoTypewriter = async () => {
            if (!markTyped || !subTyped) return;

            if (reduceMotion) {
                markTyped.textContent = markText;
                subTyped.textContent = subText;
                return;
            }

            while (true) {
                logoRoot.classList.remove('is-typing-sub');
                await typeInto(markTyped, markText, 120);
                await wait(280);
                logoRoot.classList.add('is-typing-sub');
                await typeInto(subTyped, subText, 70);
                await wait(2200);
                await eraseFrom(subTyped, 40);
                logoRoot.classList.remove('is-typing-sub');
                await eraseFrom(markTyped, 50);
                await wait(450);
            }
        };

        runLogoTypewriter();
    }

    const reveals = document.querySelectorAll('.reveal');

    if (reduceMotion) {
        reveals.forEach((el) => el.classList.add('is-visible'));
        document.querySelectorAll('[data-counter]').forEach((el) => {
            const target = Number(el.getAttribute('data-counter') || 0);
            const format = el.getAttribute('data-counter-format') || 'int';
            el.textContent = formatCounter(target, format);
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

    const buildRoot = document.querySelector('[data-build-story]');
    const heroBuild = document.querySelector('[data-hero-build]');
    const blueprintCards = Array.from(document.querySelectorAll('[data-blueprint-media]')).map((m) => m.closest('article') || m);
    if (!reduceMotion && (buildRoot || heroBuild || blueprintCards.length)) {
        import('./home-motion').then(({ initBuildStory, initHeroBuild, initProjectWipes }) => {
            if (heroBuild) initHeroBuild(heroBuild);
            if (buildRoot) initBuildStory(buildRoot);
            if (blueprintCards.length) initProjectWipes(blueprintCards);
        });
    }

    const roomRoot = document.querySelector('[data-room-tabs]');
    if (roomRoot) {
        const titles = [
            'Premium Glazing',
            'Warm Timber Finishes',
            'Premium Materials',
            'Chef-Ready Kitchens',
            'Open Balcony Living',
        ];
        const copies = [
            'High-performance glass improves efficiency and natural illumination.',
            'Natural materials bring depth, warmth, and sophistication to the home.',
            'Natural stone, wood, and refined finishes create lasting elegance.',
            'Layouts and joinery shaped around cooking, hosting, and daily ritual.',
            'Outdoor edges finished for permanence in Islamabad’s light and climate.',
        ];

        roomRoot.querySelectorAll('[data-room-tab]').forEach((tab) => {
            tab.addEventListener('click', () => {
                const index = tab.getAttribute('data-room-tab');
                roomRoot.querySelectorAll('[data-room-tab]').forEach((t) => t.classList.remove('is-active'));
                tab.classList.add('is-active');
                roomRoot.querySelectorAll('[data-room-panel]').forEach((panelImg) => {
                    const on = panelImg.getAttribute('data-room-panel') === index;
                    panelImg.classList.toggle('is-active', on);
                    panelImg.classList.toggle('opacity-100', on);
                    panelImg.classList.toggle('opacity-0', !on);
                });
                const title = roomRoot.querySelector('[data-room-title]');
                const copy = roomRoot.querySelector('[data-room-copy]');
                if (title) title.textContent = titles[Number(index)] || titles[0];
                if (copy) copy.textContent = copies[Number(index)] || copies[0];
            });
        });
    }

    const slidingRoot = document.querySelector('[data-sliding-cards]');
    if (slidingRoot) {
        slidingRoot.querySelectorAll('[data-sliding-trigger]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const card = trigger.closest('[data-sliding-card]');
                if (!card) return;
                slidingRoot.querySelectorAll('[data-sliding-card]').forEach((c) => c.classList.remove('is-active'));
                card.classList.add('is-active');
            });
        });
        slidingRoot.querySelectorAll('[data-sliding-card]').forEach((card) => {
            card.addEventListener('mouseenter', () => {
                if (window.matchMedia('(min-width: 768px)').matches) {
                    slidingRoot.querySelectorAll('[data-sliding-card]').forEach((c) => c.classList.remove('is-active'));
                    card.classList.add('is-active');
                }
            });
        });
    }

    function formatPkrCrore(value) {
        const crore = value / 10000000;
        if (crore >= 1) {
            return `PKR ${crore.toFixed(2)} Cr`;
        }
        const lakh = value / 100000;
        return `PKR ${lakh.toFixed(1)} Lakh`;
    }

    const costForm = document.querySelector('[data-cost-calculator]');
    if (costForm) {
        const rates = JSON.parse(costForm.getAttribute('data-rates') || '{}');
        const coveredInput = costForm.querySelector('[data-cost-covered]');
        const preset = costForm.querySelector('[data-cost-preset]');
        const tierSelect = costForm.querySelector('[data-cost-tier]');
        const run = costForm.querySelector('[data-cost-run]');

        const finishBands = {
            standard: [rates.finish_standard_min, rates.finish_standard_max],
            premium: [rates.finish_premium_min, rates.finish_premium_max],
            luxury: [rates.finish_luxury_min, rates.finish_luxury_max],
        };

        const calc = () => {
            const covered = Number(coveredInput?.value || 0);
            const tier = tierSelect?.value || 'premium';
            const [fMin, fMax] = finishBands[tier] || finishBands.premium;
            const greyMin = covered * (rates.grey_min || 3000);
            const greyMax = covered * (rates.grey_max || 4400);
            const finishMin = covered * fMin;
            const finishMax = covered * fMax;
            const turnMin = greyMin + finishMin;
            const turnMax = greyMax + finishMax;

            const set = (sel, text) => {
                const el = document.querySelector(sel);
                if (el) el.textContent = text;
            };
            set('[data-out-grey]', `${formatPkrCrore(greyMin)} – ${formatPkrCrore(greyMax)}`);
            set('[data-out-finish]', `${formatPkrCrore(finishMin)} – ${formatPkrCrore(finishMax)}`);
            set('[data-out-turnkey]', `${formatPkrCrore(turnMin)} – ${formatPkrCrore(turnMax)}`);
            set('[data-out-note]', `${covered.toLocaleString()} sq ft · ${tier} finishing · excludes land & approvals`);
            trackEvent('tool_cost_calculate', { event_label: tier, value: covered });
        };

        preset?.addEventListener('change', () => {
            if (preset.value) coveredInput.value = preset.value;
        });
        run?.addEventListener('click', calc);
        calc();
    }

    const timelineForm = document.querySelector('[data-timeline-tool]');
    if (timelineForm) {
        const base = [
            { label: 'Consultation & brief', months: 0.5 },
            { label: 'Design & revisions', months: 1.5 },
            { label: 'Approvals (variable)', months: 2 },
            { label: 'Grey structure', months: 5 },
            { label: 'Finishing', months: 4 },
            { label: 'Inspection & handover', months: 0.5 },
        ];

        const run = () => {
            const scale = Number(timelineForm.querySelector('[data-tl-scale]')?.value || 1);
            const finish = Number(timelineForm.querySelector('[data-tl-finish]')?.value || 1);
            const basement = timelineForm.querySelector('[data-tl-basement]')?.checked ? 1.2 : 1;
            let total = 0;
            const breakdown = document.querySelector('[data-tl-breakdown]');
            if (breakdown) breakdown.innerHTML = '';
            base.forEach((stage) => {
                let m = stage.months * scale;
                if (stage.label.includes('Finishing')) m *= finish;
                if (stage.label.includes('Grey')) m *= basement;
                total += m;
                if (breakdown) {
                    const li = document.createElement('li');
                    li.className = 'flex justify-between border-b border-ink/10 pb-2';
                    li.innerHTML = `<span>${stage.label}</span><span class="font-semibold">${m.toFixed(1)} mo</span>`;
                    breakdown.appendChild(li);
                }
            });
            const totalEl = document.querySelector('[data-tl-total]');
            if (totalEl) totalEl.textContent = `~${Math.round(total)}`;
            trackEvent('tool_timeline_calculate', { value: Math.round(total) });
        };

        timelineForm.querySelector('[data-tl-run]')?.addEventListener('click', run);
        run();
    }

    const plotForm = document.querySelector('[data-plot-converter]');
    if (plotForm) {
        const toSqft = (unit, amount) => {
            if (unit === 'sqft') return amount;
            if (unit === 'sqyd') return amount * 9;
            if (unit === 'marla') return amount * 225;
            if (unit === 'kanal') return amount * 4500;
            return amount;
        };

        const run = () => {
            const unit = plotForm.querySelector('[data-plot-unit]')?.value || 'marla';
            const amount = Number(plotForm.querySelector('[data-plot-amount]')?.value || 0);
            const sqft = toSqft(unit, amount);
            const set = (sel, val) => {
                const el = document.querySelector(sel);
                if (el) el.textContent = val;
            };
            set('[data-out-sqft]', sqft.toLocaleString(undefined, { maximumFractionDigits: 2 }));
            set('[data-out-sqyd]', (sqft / 9).toLocaleString(undefined, { maximumFractionDigits: 2 }));
            set('[data-out-marla]', (sqft / 225).toLocaleString(undefined, { maximumFractionDigits: 2 }));
            set('[data-out-kanal]', (sqft / 4500).toLocaleString(undefined, { maximumFractionDigits: 3 }));
        };

        plotForm.querySelector('[data-plot-run]')?.addEventListener('click', run);
        plotForm.querySelector('[data-plot-amount]')?.addEventListener('input', run);
        plotForm.querySelector('[data-plot-unit]')?.addEventListener('change', run);
        run();
    }
});
