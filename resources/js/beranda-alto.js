/**
 * Satu Data Sistem Informasi UNUSA — Beranda editorial interactions
 * Sticky Hero scroll descent (2013 -> 2026 HUD + subtle campus parallax),
 * Band 2 radial disc scaling, and display typography tracking.
 */

function clamp(v, a = 0, b = 1) {
    return Math.min(b, Math.max(a, v));
}

function paintGrain(node) {
    if (!node) return;
    const c = document.createElement('canvas');
    c.width = 160;
    c.height = 160;
    const x = c.getContext('2d');
    if (!x) return;
    const img = x.createImageData(160, 160);
    const d = img.data;
    for (let i = 0; i < d.length; i += 4) {
        const v = Math.random() < 0.5 ? 255 : 0;
        d[i] = v;
        d[i + 1] = v;
        d[i + 2] = v;
        d[i + 3] = Math.random() * 18;
    }
    x.putImageData(img, 0, 0);
    node.style.setProperty('--ac-grain', `url("${c.toDataURL()}")`);
}

function initBerandaAlto() {
    const root = document.querySelector('[data-beranda-alto]');
    if (!root || root.dataset.altoBound === 'true') return;
    root.dataset.altoBound = 'true';

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    paintGrain(root);

    const hero = root.querySelector('.ac-hero');
    const heroStage = root.querySelector('.ac-hero-stage');
    const heroPhoto = root.querySelector('.ac-hero-photo');
    const hudMark = root.querySelector('.ac-hud-mark');
    const hudProgress = root.querySelector('.ac-hud-progress');
    const hudYearEl = root.querySelector('[data-hud-year]');
    const startYear = Number(hudYearEl?.dataset.startYear || 2013);
    const endYear = Number(hudYearEl?.dataset.endYear || new Date().getFullYear());

    const crop = root.querySelector('.ac-crop');
    const cropDisc = root.querySelector('.ac-disc');

    const displays = [...root.querySelectorAll('.ac-display')];

    let rafId = 0;

    function update() {
        rafId = 0;
        const vh = window.innerHeight || 1;

        // 1. Sticky Hero descent progress -> vertical timeline HUD (startYear -> endYear) & subtle campus parallax
        if (hero && !reducedMotion) {
            const stageH = heroStage ? heroStage.offsetHeight : vh;
            const stickyTop = 0;
            const scrollSpan = Math.max(hero.offsetHeight - stageH, 1);
            const r = hero.getBoundingClientRect();
            const heroP = clamp((stickyTop - r.top) / scrollSpan, 0, 1);

            if (heroPhoto) {
                heroPhoto.style.transform = `scale(${(1.02 + heroP * 0.08).toFixed(3)}) translate3d(0, ${(heroP * -20).toFixed(1)}px, 0)`;
            }
            if (hudMark) {
                hudMark.style.transform = `translate3d(0, ${(heroP * 97).toFixed(1)}%, 0)`;
            }
            if (hudProgress) {
                hudProgress.style.transform = `scaleY(${heroP.toFixed(4)})`;
            }
            if (hudYearEl) {
                const yr = Math.round(startYear + heroP * (endYear - startYear));
                const nextText = String(yr);
                if (hudYearEl.textContent !== nextText) {
                    hudYearEl.textContent = nextText;
                }
            }
        }

        // 2. Band 2 focal radial glow gentle scale
        if (crop && cropDisc && !reducedMotion) {
            const r = crop.getBoundingClientRect();
            const p = clamp((vh - r.top) / (vh + r.height), 0, 1);
            const scale = 0.78 + Math.sin(p * Math.PI) * 0.34;
            cropDisc.style.transform = `scale(${scale.toFixed(3)})`;
        }

        // 3. Band 6 display headline tracking tighten
        if (displays.length > 0 && !reducedMotion) {
            displays.forEach((d) => {
                const r = d.getBoundingClientRect();
                const center = clamp(1 - Math.abs(r.top + r.height / 2 - vh / 2) / vh, 0, 1);
                d.style.letterSpacing = `${(0.02 - center * 0.04).toFixed(4)}em`;
            });
        }
    }

    function onScrollOrResize() {
        if (!rafId) {
            rafId = window.requestAnimationFrame(update);
        }
    }

    window.addEventListener('scroll', onScrollOrResize, { passive: true });
    window.addEventListener('resize', onScrollOrResize, { passive: true });

    update();
}

export function mountBerandaAlto() {
    initBerandaAlto();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initBerandaAlto, { once: true });
} else {
    initBerandaAlto();
}
