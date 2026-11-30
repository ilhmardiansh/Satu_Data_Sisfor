import React, { useEffect, useState } from 'react';
import { AnimatePresence, motion } from 'framer-motion';

const BERANDA_SECTIONS = [
    { id: 'profil-prodi', label: 'Profil' },
    { id: 'berita', label: 'Kabar Prodi' },
    { id: 'prestasi', label: 'Prestasi' },
    { id: 'dosen', label: 'Dosen' },
    { id: 'kurikulum', label: 'Kurikulum' },
];

function clamp(v, a = 0, b = 1) {
    return Math.min(b, Math.max(a, v));
}

function paintGrain(node) {
    if (!node || node.dataset.grainPainted === 'true') return;
    node.dataset.grainPainted = 'true';
    const c = document.createElement('canvas');
    c.width = 160;
    c.height = 160;
    const ctx = c.getContext('2d');
    if (!ctx) return;
    const img = ctx.createImageData(160, 160);
    const d = img.data;
    for (let i = 0; i < d.length; i += 4) {
        const v = Math.random() < 0.5 ? 255 : 0;
        d[i] = v;
        d[i + 1] = v;
        d[i + 2] = v;
        d[i + 3] = Math.random() * 18;
    }
    ctx.putImageData(img, 0, 0);
    node.style.setProperty('--ac-grain', `url("${c.toDataURL()}")`);
}

function revealStaggerContainer(container) {
    if (!container) return;
    const items = [...container.querySelectorAll('[data-react-stagger-item]')];
    let visibleIndex = 0;
    items.forEach((item) => {
        const hiddenByStyle = item.style.display === 'none' || window.getComputedStyle(item).display === 'none';
        if (hiddenByStyle) {
            return;
        }
        item.style.setProperty('--react-stagger-delay', `${Math.min(visibleIndex * 50, 350)}ms`);
        item.classList.add('is-revealed');
        visibleIndex += 1;
    });
}

export default function ScrollAnimatorApp() {
    const [hasBeranda, setHasBeranda] = useState(false);
    const [showBackTop, setShowBackTop] = useState(false);
    const [activeSection, setActiveSection] = useState('Profil');
    const [reducedMotion, setReducedMotion] = useState(false);

    useEffect(() => {
        document.documentElement.dataset.reactScrollReady = 'true';

        const mq = window.matchMedia('(prefers-reduced-motion: reduce)');
        setReducedMotion(mq.matches);

        const altoRoot = document.querySelector('[data-beranda-alto]');
        setHasBeranda(Boolean(altoRoot));
        if (altoRoot) {
            paintGrain(altoRoot);
        }

        const singleNodes = [...document.querySelectorAll('[data-react-reveal], [data-rise]')];
        const staggerContainers = [...document.querySelectorAll('[data-react-stagger]')];
        const mutationObservers = [];

        let io = null;

        if (mq.matches || !('IntersectionObserver' in window)) {
            singleNodes.forEach((el) => el.classList.add('is-revealed'));
            staggerContainers.forEach((container) => {
                container.dataset.staggerActivated = 'true';
                revealStaggerContainer(container);
            });
        } else {
            io = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const target = entry.target;
                        if (target.hasAttribute('data-react-stagger')) {
                            target.dataset.staggerActivated = 'true';
                            revealStaggerContainer(target);
                        } else {
                            target.classList.add('is-revealed');
                        }
                        io?.unobserve(target);
                    });
                },
                { threshold: 0.08, rootMargin: '0px 0px -36px 0px' }
            );

            singleNodes.forEach((el) => io.observe(el));
            staggerContainers.forEach((container) => io.observe(container));
        }

        staggerContainers.forEach((container) => {
            const mo = new MutationObserver(() => {
                const inViewport = container.getBoundingClientRect().top < window.innerHeight * 0.96;
                if (container.dataset.staggerActivated === 'true' || inViewport) {
                    container.dataset.staggerActivated = 'true';
                    window.requestAnimationFrame(() => revealStaggerContainer(container));
                }
            });
            mo.observe(container, {
                attributes: true,
                attributeFilter: ['style', 'class'],
                subtree: true,
            });
            mutationObservers.push(mo);
        });

        const hero = altoRoot?.querySelector('.ac-hero') || null;
        const heroPhoto = altoRoot?.querySelector('.ac-hero-photo') || null;
        const crop = altoRoot?.querySelector('.ac-crop') || null;
        const cropDisc = altoRoot?.querySelector('.ac-disc') || null;
        const displays = altoRoot ? [...altoRoot.querySelectorAll('.ac-display')] : [];

        let rafId = 0;

        const updateOnFrame = () => {
            rafId = 0;
            const vh = window.innerHeight || 1;
            const sy = window.scrollY || window.pageYOffset || 0;

            if (altoRoot) {
                setShowBackTop(sy > 360);

                const triggerY = vh * 0.42;
                let currentLabel = BERANDA_SECTIONS[0].label;
                for (let i = 0; i < BERANDA_SECTIONS.length; i += 1) {
                    const secEl = document.getElementById(BERANDA_SECTIONS[i].id);
                    if (!secEl) continue;
                    if (secEl.getBoundingClientRect().top <= triggerY) {
                        currentLabel = BERANDA_SECTIONS[i].label;
                    }
                }
                setActiveSection(currentLabel);

                if (!mq.matches) {
                    if (hero && heroPhoto) {
                        const r = hero.getBoundingClientRect();
                        if (r.bottom > 0 && r.top < vh) {
                            const heroP = clamp(-r.top / Math.max(hero.offsetHeight, 1), 0, 1);
                            heroPhoto.style.transform = `scale(${(1.02 + heroP * 0.06).toFixed(3)}) translate3d(0, ${(heroP * -18).toFixed(1)}px, 0)`;
                        }
                    }

                    if (crop && cropDisc) {
                        const r = crop.getBoundingClientRect();
                        const p = clamp((vh - r.top) / (vh + r.height), 0, 1);
                        const discScale = 0.78 + Math.sin(p * Math.PI) * 0.34;
                        cropDisc.style.transform = `scale(${discScale.toFixed(3)})`;
                    }

                    if (displays.length > 0) {
                        displays.forEach((d) => {
                            const r = d.getBoundingClientRect();
                            const center = clamp(1 - Math.abs(r.top + r.height / 2 - vh / 2) / vh, 0, 1);
                            d.style.letterSpacing = `${(0.02 - center * 0.04).toFixed(4)}em`;
                        });
                    }
                }
            }
        };

        const scheduleFrame = () => {
            if (!rafId) {
                rafId = window.requestAnimationFrame(updateOnFrame);
            }
        };

        window.addEventListener('scroll', scheduleFrame, { passive: true });
        window.addEventListener('resize', scheduleFrame, { passive: true });

        const onMotionChange = (e) => {
            setReducedMotion(e.matches);
            if (e.matches) {
                singleNodes.forEach((el) => el.classList.add('is-revealed'));
                staggerContainers.forEach((c) => revealStaggerContainer(c));
                if (heroPhoto) heroPhoto.style.transform = '';
                if (cropDisc) cropDisc.style.transform = '';
                displays.forEach((d) => {
                    d.style.letterSpacing = '';
                });
            }
        };
        mq.addEventListener('change', onMotionChange);

        updateOnFrame();

        return () => {
            io?.disconnect();
            mutationObservers.forEach((mo) => mo.disconnect());
            window.removeEventListener('scroll', scheduleFrame);
            window.removeEventListener('resize', scheduleFrame);
            mq.removeEventListener('change', onMotionChange);
            if (rafId) {
                window.cancelAnimationFrame(rafId);
            }
        };
    }, []);

    return (
        <>
            <AnimatePresence>
                {hasBeranda && showBackTop && (
                    <motion.div
                        initial={reducedMotion ? { opacity: 1 } : { opacity: 0, y: 16, scale: 0.94 }}
                        animate={{ opacity: 1, y: 0, scale: 1 }}
                        exit={reducedMotion ? { opacity: 0 } : { opacity: 0, y: 12, scale: 0.94 }}
                        transition={{ type: 'spring', stiffness: 280, damping: 24 }}
                        className="fixed right-4 bottom-4 z-40 flex items-center gap-2 rounded-full border border-[#0F2747]/12 bg-white/90 py-1 pr-1.5 pl-3.5 shadow-lg shadow-[#0F2747]/12 backdrop-blur-md sm:right-6 sm:bottom-6"
                    >
                        <span className="text-xs font-bold tracking-tight text-[#0F2747]">
                            {activeSection}
                        </span>
                        <motion.button
                            type="button"
                            whileHover={reducedMotion ? undefined : { scale: 1.06 }}
                            whileTap={reducedMotion ? undefined : { scale: 0.94 }}
                            onClick={() => window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' })}
                            aria-label="Kembali ke atas"
                            className="grid h-10 w-10 place-items-center rounded-full bg-[#0069A8] text-white transition-colors hover:bg-[#005187] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]"
                        >
                            <svg className="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.2" aria-hidden="true">
                                <path strokeLinecap="round" strokeLinejoin="round" d="m18 15-6-6-6 6" />
                            </svg>
                        </motion.button>
                    </motion.div>
                )}
            </AnimatePresence>
        </>
    );
}
