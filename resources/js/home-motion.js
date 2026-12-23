import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { DrawSVGPlugin } from 'gsap/DrawSVGPlugin';

gsap.registerPlugin(ScrollTrigger, DrawSVGPlugin);

const PORTAL_UPDATES = [
    'Brief recorded',
    'Site report uploaded',
    'Drawings shared for approval',
    'Scope & payment plan signed',
    'Weekly site photos posted',
    'Inspection report filed',
    'Finish samples approved',
    'Handover documents shared',
];

// Start time of each stage on the build timeline (stage 05 Construction runs two units).
const STAGE_TIMES = [0, 1, 2, 3, 4, 6, 7, 8];
const TIMELINE_END = 9;
const LEVEL_TRAVEL = 504;
const TOWER_HEIGHT_M = 43;

function buildTimeline(svg) {
    const q = (name) => gsap.utils.toArray(svg.querySelectorAll(`[data-b="${name}"]`));
    const kids = (name) => q(name).flatMap((el) => Array.from(el.children));
    const bottom = { transformOrigin: '50% 100%' };

    const tl = gsap.timeline({ paused: true, defaults: { ease: 'power2.out', duration: 0.4 } });

    // 01 Consultation — the drafting sheet
    tl.from(q('sheet'), { opacity: 0, duration: 0.6 }, 0)
        .from(q('frame'), { drawSVG: 0, duration: 0.7, ease: 'power1.inOut' }, 0)
        .from(q('titleblock'), { opacity: 0, y: -12 }, 0.35)
        .from(q('scalebar'), { opacity: 0, x: -12 }, 0.5)
        .from(q('ground'), { drawSVG: '50% 50%', duration: 0.6 }, 0.4);

    // 02 Site & project assessment
    tl.from(q('dim'), { drawSVG: 0, duration: 0.5, stagger: 0.1 }, 1)
        .from(q('dimlabel'), { opacity: 0, y: 6, stagger: 0.1 }, 1.25)
        .from(q('stake'), { scaleY: 0, ...bottom, stagger: 0.08, ease: 'back.out(2)' }, 1.15)
        .from(q('setback'), { scaleY: 0, ...bottom, stagger: 0.06, duration: 0.5 }, 1.4);

    // 03 Design & planning — ghost outline of the final buildings
    tl.from(q('ghost'), { drawSVG: 0, opacity: 0.6, duration: 0.8, stagger: 0.15, ease: 'power1.inOut' }, 2)
        .from(q('villa-dim'), { opacity: 0 }, 2.5);

    // 04 Cost & scope — setting out, excavation, crane mobilised
    tl.from(q('mark'), { scale: 0, transformOrigin: '50% 50%', stagger: 0.03, ease: 'back.out(3)' }, 3)
        .from(q('excavate'), { scaleY: 0, transformOrigin: '50% 0%', duration: 0.5 }, 3.3)
        .to(q('crane'), { opacity: 1, duration: 0.2 }, 3.4)
        .from(q('crane-line'), { drawSVG: 0, duration: 0.5, stagger: 0.06 }, 3.4)
        .from(q('crane-solid'), { opacity: 0 }, 3.7)
        .from(q('level'), { opacity: 0, duration: 0.2 }, 3.9);

    // 05 Construction — villa frame
    tl.from(kids('v-footing'), { scaleY: 0, ...bottom, stagger: 0.04, duration: 0.25 }, 4)
        .from(q('v-plinth'), { scaleX: 0, transformOrigin: '0% 50%', duration: 0.3 }, 4.15)
        .from(kids('v-gf-cols'), { scaleY: 0, ...bottom, stagger: 0.05, duration: 0.25 }, 4.35)
        .from(kids('v-gf-walls'), { scaleY: 0, opacity: 0, ...bottom, stagger: 0.08, duration: 0.3 }, 4.7)
        .from(q('v-slab1'), { scaleX: 0, transformOrigin: '0% 50%', duration: 0.3 }, 4.65)
        .from(kids('v-ff-cols'), { scaleY: 0, ...bottom, stagger: 0.05, duration: 0.25 }, 4.95)
        .from(q('v-slab2'), { scaleX: 0, transformOrigin: '0% 50%', duration: 0.3 }, 5.2)
        .from(kids('v-ff-walls'), { scaleY: 0, opacity: 0, ...bottom, stagger: 0.08, duration: 0.3 }, 5.3)
        .from(q('v-parapet'), { scaleY: 0, ...bottom, duration: 0.2 }, 5.45)
        .from(q('v-mumty'), { scaleY: 0, ...bottom, duration: 0.25 }, 5.55);

    // 05 Construction — tower: raft, slip-formed core, floors placed one by one
    tl.from(q('t-raft'), { scaleX: 0, transformOrigin: '50% 50%', duration: 0.3 }, 4)
        .from(q('t-core'), { scaleY: 0, ...bottom, duration: 1.75, ease: 'none' }, 4.15)
        .from(q('t-floor'), { opacity: 0, y: -26, duration: 0.22, stagger: 0.14, ease: 'power3.out' }, 4.25)
        .from(q('t-crown'), { opacity: 0, y: -16, duration: 0.25 }, 5.85)
        .fromTo(q('level'), { y: LEVEL_TRAVEL }, { y: 0, duration: 1.85, ease: 'none' }, 4.25)
        .to(q('ghost'), { opacity: 0.07, duration: 0.6 }, 5.4);

    const trolley = q('trolley');
    const hook = q('hook');
    const cable = q('cable');
    [
        { x: 760, y: 560 },
        { x: 950, y: 500 },
        { x: 740, y: 420 },
        { x: 960, y: 340 },
        { x: 790, y: 260 },
        { x: 940, y: 170 },
    ].forEach((lift, i) => {
        const t = 4.2 + i * 0.29;
        const down = lift.y - 40;
        tl.to(trolley, { x: lift.x, duration: 0.11, ease: 'power1.inOut' }, t)
            .to(hook, { y: down, duration: 0.1, ease: 'power1.in' }, t + 0.11)
            .to(cable, { attr: { y2: down }, duration: 0.1, ease: 'power1.in' }, t + 0.11)
            .to(hook, { y: 130, duration: 0.08, ease: 'power1.out' }, t + 0.21)
            .to(cable, { attr: { y2: 130 }, duration: 0.08, ease: 'power1.out' }, t + 0.21);
    });

    // 06 Quality control — MEP rough-in and inspection sign-offs
    tl.to(q('mep'), { opacity: 1, duration: 0.15 }, 6)
        .from(q('mep-line'), { drawSVG: 0, duration: 0.5, stagger: 0.08, ease: 'power1.inOut' }, 6)
        .to(q('qc'), { opacity: 1, duration: 0.1 }, 6.2)
        .from(q('check'), { scale: 0, transformOrigin: '50% 50%', stagger: 0.08, ease: 'back.out(2.5)', duration: 0.3 }, 6.25);

    // 07 Finishing — services concealed, skins, glazing, lights
    tl.to([...q('mep'), ...q('qc')], { opacity: 0, duration: 0.25 }, 7)
        .from(q('v-skin'), { opacity: 0, stagger: 0.04, duration: 0.3 }, 7.05)
        .from(kids('v-glass'), { scaleY: 0, ...bottom, stagger: 0.08, duration: 0.3 }, 7.3)
        .from(kids('v-fins'), { scaleY: 0, transformOrigin: '50% 0%', stagger: 0.02, duration: 0.2 }, 7.35)
        .from(q('t-glass'), { opacity: 0, stagger: { each: 0.045, from: 'start' }, duration: 0.2 }, 7.05)
        .from(q('t-crown-finish'), { opacity: 0, duration: 0.3 }, 7.55)
        .from([...kids('v-light'), ...q('t-light')], { opacity: 0, stagger: 0.03, duration: 0.25 }, 7.65);

    // 08 Inspection & handover — crane leaves, landscape, keys
    tl.to(q('crane'), { opacity: 0, x: 70, duration: 0.4, ease: 'power2.in' }, 8)
        .to(q('level'), { opacity: 0, duration: 0.2 }, 8)
        .to([...q('excavate'), ...q('v-footing'), ...q('t-raft')], { opacity: 0.35, duration: 0.4 }, 8.05)
        .from(q('lawn'), { scaleX: 0, transformOrigin: '50% 50%', duration: 0.4 }, 8.05)
        .from(q('tree'), { scale: 0, ...bottom, stagger: 0.07, ease: 'back.out(1.8)', duration: 0.35 }, 8.15)
        .from(q('stamp'), { opacity: 0, scale: 1.6, transformOrigin: '50% 50%', stagger: 0.15, ease: 'back.out(2)', duration: 0.3 }, 8.4)
        .to({}, { duration: TIMELINE_END - 8.85 }, 8.85);

    return tl;
}

export function initBuildStory(root) {
    const svg = root.querySelector('[data-build-svg]');
    if (!svg) return;

    const tl = buildTimeline(svg);
    const stages = Array.from(root.querySelectorAll('[data-build-stage]'));
    const titles = stages.map((li) => li.querySelector('.build-stage-title')?.textContent?.trim() || '');
    const levelEl = svg.querySelector('[data-b="level"]');
    const levelSvgText = svg.querySelector('[data-b-level-text]');
    const sheetNo = svg.querySelector('[data-b-sheet-no]');
    const out = {
        num: root.querySelector('[data-build-stage-num]'),
        title: root.querySelector('[data-build-stage-title]'),
        level: root.querySelector('[data-build-level]'),
        pct: root.querySelector('[data-build-pct]'),
        bar: root.querySelector('[data-build-progress]'),
        portal: root.querySelector('[data-build-portal]'),
        portalText: root.querySelector('[data-build-portal-text]'),
    };

    let current = -1;

    const stageAt = (time) => {
        let idx = 0;
        STAGE_TIMES.forEach((start, i) => {
            if (time >= start) idx = i;
        });
        return idx;
    };

    const render = () => {
        const time = tl.time();
        const idx = stageAt(time);
        const start = STAGE_TIMES[idx];
        const end = STAGE_TIMES[idx + 1] ?? TIMELINE_END - 0.15;
        const within = Math.min(1, Math.max(0, (time - start) / (end - start)));

        stages.forEach((li, i) => {
            li.classList.toggle('is-active', i === idx);
            li.classList.toggle('is-done', i < idx);
            const fill = li.querySelector('.build-stage-bar span');
            if (fill) fill.style.transform = `scaleX(${i < idx ? 1 : i === idx ? within : 0})`;
        });

        const y = Number(gsap.getProperty(levelEl, 'y')) || 0;
        const metres = `+${(((LEVEL_TRAVEL - y) / LEVEL_TRAVEL) * TOWER_HEIGHT_M).toFixed(1)}`;
        if (out.level) out.level.textContent = `${metres} m`;
        if (levelSvgText) levelSvgText.textContent = `${metres} M`;

        const pct = Math.round(Math.min(1, time / (TIMELINE_END - 0.15)) * 100);
        if (out.pct) out.pct.textContent = String(pct);
        if (out.bar) out.bar.style.transform = `scaleX(${pct / 100})`;

        if (idx !== current) {
            current = idx;
            const num = String(idx + 1).padStart(2, '0');
            if (out.num) out.num.textContent = num;
            if (out.title) out.title.textContent = titles[idx] || '';
            if (sheetNo) sheetNo.textContent = `A-${num}`;
            if (out.portalText) out.portalText.textContent = PORTAL_UPDATES[idx];
            if (out.portal) {
                out.portal.classList.remove('is-ping');
                void out.portal.offsetWidth;
                out.portal.classList.add('is-ping');
            }
        }
    };

    tl.eventCallback('onUpdate', render);
    tl.progress(0);
    render();
    root.classList.add('is-animated');

    const mm = gsap.matchMedia();
    let trigger = null;

    mm.add('(min-width: 1024px) and (min-height: 640px)', () => {
        trigger = ScrollTrigger.create({
            trigger: root,
            pin: root.querySelector('[data-build-pin]'),
            start: 'top top',
            end: '+=380%',
            scrub: 0.6,
            animation: tl,
            anticipatePin: 1,
            invalidateOnRefresh: true,
        });
        return () => {
            trigger = null;
        };
    });

    mm.add('(max-width: 1023px), (max-height: 639px)', () => {
        tl.timeScale(0.85);
        const st = ScrollTrigger.create({
            trigger: root,
            start: 'top 65%',
            once: true,
            onEnter: () => tl.play(),
        });
        return () => st.kill();
    });

    root.querySelectorAll('[data-build-goto]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const i = Number(btn.getAttribute('data-build-goto'));
            const target = Math.min((STAGE_TIMES[i + 1] ?? TIMELINE_END) - 0.05, TIMELINE_END);
            if (trigger) {
                const y = trigger.start + (trigger.end - trigger.start) * (target / tl.duration());
                window.scrollTo({ top: y, behavior: 'smooth' });
            } else {
                tl.tweenTo(target, { duration: 1.1, ease: 'power2.inOut' });
            }
        });
    });

    root.querySelectorAll('[data-build-mode]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const mode = btn.getAttribute('data-build-mode');
            root.setAttribute('data-mode', mode);
            root.querySelectorAll('[data-build-mode]').forEach((b) => {
                const on = b === btn;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
        });
    });
}

const HERO_STAGES = [
    { max: 16, stage: 'Setting out', scope: 'Plot, levels and the site plan', mode: 'commercial' },
    { max: 44, stage: 'Commercial podium', scope: 'Lobby, parking and street frontage', mode: 'commercial' },
    { max: 76, stage: 'Residential floors', scope: 'Homes rising floor by floor', mode: 'residential' },
    { max: 99, stage: 'Finishing', scope: 'Facade, glazing and final handover', mode: 'residential' },
    { max: 100, stage: 'Residential & commercial', scope: 'Homes and commercial buildings, built to occupy', mode: 'both' },
];

function heroStageFor(value) {
    return HERO_STAGES.find((stage) => value <= stage.max) || HERO_STAGES[HERO_STAGES.length - 1];
}

function paintHeroBuild(root, value) {
    const stage = heroStageFor(value);
    root.querySelectorAll('[data-hero-pct]').forEach((el) => {
        el.textContent = String(value);
    });
    root.querySelectorAll('[data-hero-stage]').forEach((el) => {
        el.textContent = stage.stage;
    });
    root.querySelectorAll('[data-hero-scope]').forEach((el) => {
        el.textContent = stage.scope;
    });
    root.querySelectorAll('[data-hero-meter]').forEach((el) => {
        el.style.transform = `scaleX(${value / 100})`;
    });
    root.querySelectorAll('[data-hero-mode]').forEach((el) => {
        const mode = el.getAttribute('data-hero-mode');
        const on = stage.mode === 'both' || stage.mode === mode || (value >= 100);
        el.classList.toggle('is-active', on);
    });
    root.dataset.heroPhase = stage.mode;
}

export function initHeroBuild(root) {
    const lines = Array.from(root.querySelectorAll('[data-hero-level]'));
    const line = lines.find((el) => el.getClientRects().length > 0) || lines[0];
    if (!line) return;

    root.classList.add('is-constructing');
    paintHeroBuild(root, 0);

    const anim = line.getAnimations?.().find((a) => a.animationName === 'hero-level');
    const finish = () => {
        paintHeroBuild(root, 100);
        root.classList.remove('is-constructing');
        root.classList.add('is-built');
    };

    if (!anim || anim.playState === 'finished') {
        finish();
        return;
    }

    const height = line.getBoundingClientRect().height || root.getBoundingClientRect().height || 1;
    const startRatio = 0.62;
    let done = false;

    const tick = () => {
        if (done) return;
        const matrix = new DOMMatrixReadOnly(getComputedStyle(line).transform);
        const ratio = Math.max(0, Math.min(1, matrix.m42 / height));
        const value = Math.round(((startRatio - ratio) / startRatio) * 100);
        paintHeroBuild(root, Math.max(0, Math.min(100, value)));
        requestAnimationFrame(tick);
    };

    anim.finished
        .catch(() => {})
        .then(() => {
            done = true;
            finish();
        });

    requestAnimationFrame(tick);
}

export function initProjectWipes(cards) {
    cards.forEach((card) => {
        const media = card.matches('[data-blueprint-media]') ? card : card.querySelector('[data-blueprint-media]');
        if (!media) return;

        const top = media.getBoundingClientRect().top;
        if (top > window.innerHeight * 0.8) {
            media.classList.add('is-armed');
        } else {
            media.classList.add('is-armed', 'is-built');
        }

        ScrollTrigger.create({
            trigger: card,
            start: 'top 80%',
            once: true,
            onEnter: () => media.classList.add('is-built'),
        });

        if (!window.matchMedia('(hover: hover)').matches) return;

        media.addEventListener('pointermove', (e) => {
            const rect = media.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            media.style.setProperty('--wipe', `${Math.max(0, Math.min(100, x)).toFixed(1)}%`);
            media.classList.add('is-scrubbing');
        });
        media.addEventListener('pointerleave', () => {
            media.classList.remove('is-scrubbing');
        });
    });
}
