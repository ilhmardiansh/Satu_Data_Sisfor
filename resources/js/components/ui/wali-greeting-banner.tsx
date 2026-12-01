"use client";

import * as React from "react";
import { useEffect, useMemo, useRef, useState } from "react";
import { motion, useAnimationFrame, useReducedMotion } from "framer-motion";
import { Calendar, Plus, RotateCcw, SlidersHorizontal } from "lucide-react";

export interface WaliGreetingBannerProps {
  userName: string;
  roleLabel?: string;
  formsNeedPreproc?: number;
  rawSubmissionsCount?: number;
  openFormsCount?: number;
  createFormUrl: string;
  preprocessingUrl: string;
  isAdmin?: boolean;
  resetDemoUrl?: string;
}

const ID_DAYS = [
  "Minggu",
  "Senin",
  "Selasa",
  "Rabu",
  "Kamis",
  "Jumat",
  "Sabtu",
];

const ID_MONTHS = [
  "Jan",
  "Feb",
  "Mar",
  "Apr",
  "Mei",
  "Jun",
  "Jul",
  "Agu",
  "Sep",
  "Okt",
  "Nov",
  "Des",
];

function getTimeGreeting(hour: number): string {
  if (hour >= 4 && hour < 11) return "Selamat Pagi";
  if (hour >= 11 && hour < 15) return "Selamat Siang";
  if (hour >= 15 && hour < 18) return "Selamat Sore";
  return "Selamat Malam";
}

function formatClock(now: Date): {
  dateLabel: string;
  timeLabel: string;
  dayName: string;
  greeting: string;
} {
  const day = now.getDate();
  const month = ID_MONTHS[now.getMonth()] ?? "";
  const year = now.getFullYear();
  const hours = String(now.getHours()).padStart(2, "0");
  const minutes = String(now.getMinutes()).padStart(2, "0");

  return {
    dateLabel: `${day} ${month} ${year}`,
    timeLabel: `${hours}:${minutes} WIB`,
    dayName: ID_DAYS[now.getDay()] ?? "Hari ini",
    greeting: getTimeGreeting(now.getHours()),
  };
}

export function WaliGreetingBanner({
  userName,
  formsNeedPreproc = 0,
  rawSubmissionsCount = 0,
  openFormsCount = 0,
  createFormUrl,
  preprocessingUrl,
  isAdmin = false,
  resetDemoUrl = "",
}: WaliGreetingBannerProps) {
  const prefersReduced = useReducedMotion();
  const bannerRef = useRef<HTMLElement>(null);
  const [now, setNow] = useState<Date>(() => new Date());

  // Skeletal SVG refs driven via exact SVG user-space transforms (zero joint detachment!)
  const contourRef = useRef<SVGGElement>(null);
  const charRootRef = useRef<SVGGElement>(null);
  const upperArmRef = useRef<SVGGElement>(null);
  const forearmRef = useRef<SVGGElement>(null);
  const headRef = useRef<SVGGElement>(null);
  const eyesBlinkRef = useRef<SVGGElement>(null);
  const pupilsRef = useRef<SVGGElement>(null);

  const floatBarCardRef = useRef<SVGGElement>(null);
  const floatDbCardRef = useRef<SVGGElement>(null);
  const floatFormCardRef = useRef<SVGGElement>(null);
  const floatDonutCardRef = useRef<SVGGElement>(null);
  const donutArcRef = useRef<SVGCircleElement>(null);
  const floatMugRef = useRef<SVGGElement>(null);
  const steam1Ref = useRef<SVGPathElement>(null);
  const steam2Ref = useRef<SVGPathElement>(null);
  const sparkle1Ref = useRef<SVGPathElement>(null);
  const sparkle2Ref = useRef<SVGPathElement>(null);
  const bar1Ref = useRef<SVGRectElement>(null);
  const bar2Ref = useRef<SVGRectElement>(null);
  const bar3Ref = useRef<SVGRectElement>(null);
  const bar4Ref = useRef<SVGRectElement>(null);

  const pointerTargetRef = useRef({ x: 0, y: 0 });
  const pointerSmoothRef = useRef({ x: 0, y: 0 });
  const waveBurstRef = useRef({ active: true, elapsed: 0 });
  const elapsedRef = useRef(0);

  useEffect(() => {
    const id = window.setInterval(() => setNow(new Date()), 30_000);
    return () => window.clearInterval(id);
  }, []);

  const clock = useMemo(() => formatClock(now), [now]);

  const statusSentence = useMemo(() => {
    if (formsNeedPreproc > 0) {
      return `Semoga hari ${clock.dayName} Anda menyenangkan! Ada ${formsNeedPreproc} formulir siap pre-processing.`;
    }
    if (rawSubmissionsCount > 0) {
      return `Semoga hari ${clock.dayName} Anda menyenangkan! ${rawSubmissionsCount} respons baru tercatat di sistem.`;
    }
    if (openFormsCount > 0) {
      return `Semoga hari ${clock.dayName} Anda menyenangkan! ${openFormsCount} instrumen formulir sedang aktif.`;
    }
    return `Semoga hari ${clock.dayName} Anda menyenangkan! Siap mengelola data Program Studi hari ini.`;
  }, [clock.dayName, formsNeedPreproc, openFormsCount, rawSubmissionsCount]);

  useAnimationFrame((_, deltaMs) => {
    if (prefersReduced) return;

    const dt = Math.min(Math.max(deltaMs / 1000, 0.001), 0.05);
    elapsedRef.current += dt;
    const t = elapsedRef.current;

    // Smooth pointer parallax
    const smooth = 1 - Math.exp(-8 * dt);
    pointerSmoothRef.current.x +=
      (pointerTargetRef.current.x - pointerSmoothRef.current.x) * smooth;
    pointerSmoothRef.current.y +=
      (pointerTargetRef.current.y - pointerSmoothRef.current.y) * smooth;
    const px = pointerSmoothRef.current.x;
    const py = pointerSmoothRef.current.y;

    // Gentle contour background drift
    if (contourRef.current) {
      const cx = Math.sin(t * 0.45) * 10 - px * 5;
      const cy = Math.cos(t * 0.38) * 4 - py * 3;
      contourRef.current.setAttribute(
        "transform",
        `translate(${cx.toFixed(2)} ${cy.toFixed(2)})`,
      );
    }

    // Character breathing bob
    const breathY = Math.sin(t * 1.65) * 2.6;
    if (charRootRef.current) {
      charRootRef.current.setAttribute(
        "transform",
        `translate(0 ${breathY.toFixed(2)})`,
      );
    }

    // Periodic & interactive hello wave (exact locked shoulder & elbow pivots!)
    const waveCycle = t % 6.2;
    let waveEnvelope = 0;
    if (waveBurstRef.current.active) {
      waveBurstRef.current.elapsed += dt;
      const u = waveBurstRef.current.elapsed / 1.9;
      if (u >= 1) {
        waveBurstRef.current.active = false;
      } else {
        waveEnvelope = Math.sin(u * Math.PI);
      }
    } else if (waveCycle < 1.9) {
      waveEnvelope = Math.sin((waveCycle / 1.9) * Math.PI);
    }

    const waveOsc = Math.sin(t * 9.5) * waveEnvelope;
    const shoulderAngle = -3.5 * waveEnvelope + waveOsc * 3.2;
    const elbowAngle = -5 * waveEnvelope + waveOsc * 14.5;

    if (upperArmRef.current) {
      upperArmRef.current.setAttribute(
        "transform",
        `rotate(${shoulderAngle.toFixed(2)} 192 174)`,
      );
    }
    if (forearmRef.current) {
      forearmRef.current.setAttribute(
        "transform",
        `rotate(${elbowAngle.toFixed(2)} 150 165)`,
      );
    }

    // Head subtle tilt + pointer glance (locked to neck base 238, 146)
    if (headRef.current) {
      const headAngle = Math.sin(t * 1.2) * 1.6 + px * 2.4;
      headRef.current.setAttribute(
        "transform",
        `rotate(${headAngle.toFixed(2)} 238 146)`,
      );
    }

    // Natural eye blink around eye center line y=108
    if (eyesBlinkRef.current) {
      const blinkCycle = t % 4.3;
      let sy = 1;
      if (blinkCycle > 4.02 && blinkCycle < 4.24) {
        const p = (blinkCycle - 4.02) / 0.22;
        sy = Math.max(0.08, 1 - Math.sin(p * Math.PI) * 0.92);
      }
      eyesBlinkRef.current.setAttribute(
        "transform",
        `translate(0 108) scale(1 ${sy.toFixed(3)}) translate(0 -108)`,
      );
    }

    // Subtle pupil follow
    if (pupilsRef.current) {
      pupilsRef.current.setAttribute(
        "transform",
        `translate(${(px * 2.0).toFixed(2)} ${(py * 1.2).toFixed(2)})`,
      );
    }

    // Floating data cards (local transforms inside fixed outer anchors)
    if (floatBarCardRef.current) {
      const y = Math.sin(t * 1.35) * 7 - py * 5;
      const x = -px * 8;
      const rot = -6 + Math.sin(t * 1.1) * 2.2;
      floatBarCardRef.current.setAttribute(
        "transform",
        `translate(${x.toFixed(2)} ${y.toFixed(2)}) rotate(${rot.toFixed(2)} 44 32)`,
      );
    }
    if (floatDbCardRef.current) {
      const y = Math.sin(t * 1.55 + 1.1) * 6 - py * 4;
      const x = -px * 6;
      const rot = 6 + Math.cos(t * 1.25) * 2.5;
      floatDbCardRef.current.setAttribute(
        "transform",
        `translate(${x.toFixed(2)} ${y.toFixed(2)}) rotate(${rot.toFixed(2)} 26 26)`,
      );
    }
    if (floatFormCardRef.current) {
      const y = Math.sin(t * 1.28 + 2.0) * 8 - py * 5;
      const x = -px * 9;
      const rot = 6.5 + Math.sin(t * 1.0 + 0.8) * 2.4;
      floatFormCardRef.current.setAttribute(
        "transform",
        `translate(${x.toFixed(2)} ${y.toFixed(2)}) rotate(${rot.toFixed(2)} 44 34)`,
      );
    }
    if (floatDonutCardRef.current) {
      const y = Math.sin(t * 1.48 + 3.1) * 6 - py * 4;
      const x = -px * 7;
      const rot = -4.5 + Math.cos(t * 1.15) * 2.2;
      floatDonutCardRef.current.setAttribute(
        "transform",
        `translate(${x.toFixed(2)} ${y.toFixed(2)}) rotate(${rot.toFixed(2)} 28 24)`,
      );
    }
    if (donutArcRef.current) {
      const deg = (t * 28) % 360;
      donutArcRef.current.setAttribute("transform", `rotate(${deg.toFixed(1)} 28 24)`);
    }
    if (floatMugRef.current) {
      const y = Math.sin(t * 1.32 + 1.6) * 5.5 - py * 3.5;
      const x = -px * 6;
      const rot = Math.sin(t * 1.05) * 2.0;
      floatMugRef.current.setAttribute(
        "transform",
        `translate(${x.toFixed(2)} ${y.toFixed(2)}) rotate(${rot.toFixed(2)} 24 28)`,
      );
    }

    // Living chart bars (scaleY anchored to bar baseline y=52)
    const setBarScale = (el: SVGRectElement | null, s: number) => {
      if (!el) return;
      el.setAttribute("transform", `translate(0 52) scale(1 ${s.toFixed(3)}) translate(0 -52)`);
    };
    setBarScale(bar1Ref.current, 0.82 + Math.sin(t * 2.2) * 0.2);
    setBarScale(bar2Ref.current, 0.92 + Math.sin(t * 1.9 + 1.0) * 0.18);
    setBarScale(bar3Ref.current, 0.85 + Math.sin(t * 2.4 + 2.1) * 0.22);
    setBarScale(bar4Ref.current, 0.9 + Math.sin(t * 1.8 + 3.2) * 0.18);

    // Rising mug steam wisps
    const updateSteam = (el: SVGPathElement | null, phase: number) => {
      if (!el) return;
      const p = ((t * 0.42 + phase) % 1 + 1) % 1;
      const dy = 2 - p * 14;
      const opacity = Math.sin(p * Math.PI) * 0.78;
      el.setAttribute("transform", `translate(0 ${dy.toFixed(2)})`);
      el.setAttribute("opacity", opacity.toFixed(3));
    };
    updateSteam(steam1Ref.current, 0);
    updateSteam(steam2Ref.current, 0.5);

    // Twinkling 4-point sparkles
    const updateSparkle = (el: SVGPathElement | null, cx: number, cy: number, phase: number) => {
      if (!el) return;
      const s = 0.8 + Math.sin(t * 2.6 + phase) * 0.28;
      const op = 0.55 + Math.sin(t * 2.6 + phase) * 0.4;
      el.setAttribute(
        "transform",
        `translate(${cx} ${cy}) scale(${s.toFixed(3)}) translate(${-cx} ${-cy})`,
      );
      el.setAttribute("opacity", op.toFixed(3));
    };
    updateSparkle(sparkle1Ref.current, 134, 62, 0);
    updateSparkle(sparkle2Ref.current, 356, 136, 1.8);
  });

  const handlePointerMove = (e: React.PointerEvent<HTMLElement>) => {
    if (prefersReduced || !bannerRef.current) return;
    const rect = bannerRef.current.getBoundingClientRect();
    if (!rect.width || !rect.height) return;
    const nx = ((e.clientX - rect.left) / rect.width) * 2 - 1;
    const ny = ((e.clientY - rect.top) / rect.height) * 2 - 1;
    pointerTargetRef.current.x = Math.max(-1, Math.min(1, nx));
    pointerTargetRef.current.y = Math.max(-1, Math.min(1, ny));
  };

  const handlePointerLeave = () => {
    pointerTargetRef.current.x = 0;
    pointerTargetRef.current.y = 0;
  };

  const triggerWave = () => {
    waveBurstRef.current = { active: true, elapsed: 0 };
  };

  const triggerResetConfirm = () => {
    if (!resetDemoUrl) return;
    window.dispatchEvent(
      new CustomEvent("open-confirm", {
        detail: {
          title: "Reset ke kondisi bersih?",
          message:
            "Semua formulir, respons, dataset, dan visualisasi akan dikosongkan.",
          action: resetDemoUrl,
          method: "POST",
          buttonText: "Ya, reset bersih",
        },
      }),
    );
  };

  return (
    <section
      ref={bannerRef}
      onPointerMove={handlePointerMove}
      onPointerLeave={handlePointerLeave}
      className="relative mb-6 overflow-hidden rounded-[28px] bg-[linear-gradient(122deg,#163E7A_0%,#1C5C9E_54%,#266EB3_100%)] text-white shadow-[0_20px_42px_-26px_rgba(22,62,122,0.42)]"
    >
      {/* Delicate Topographic Contour Waves & Soft Sky Halo */}
      <svg
        aria-hidden="true"
        viewBox="0 0 1100 280"
        preserveAspectRatio="xMidYMid slice"
        className="pointer-events-none absolute inset-0 h-full w-full"
      >
        <defs>
          <radialGradient id="wdHelloHalo" cx="76%" cy="56%" r="40%">
            <stop offset="0%" stopColor="#38BDF8" stopOpacity="0.24" />
            <stop offset="55%" stopColor="#0069A8" stopOpacity="0.12" />
            <stop offset="100%" stopColor="#0C2345" stopOpacity="0" />
          </radialGradient>
        </defs>
        <rect width="1100" height="280" fill="url(#wdHelloHalo)" />

        <g
          ref={contourRef}
          fill="none"
          stroke="rgba(186,230,253,0.11)"
          strokeWidth="1.2"
        >
          <path d="M-40 52 C110 20, 210 112, 370 76 C530 40, 620 140, 810 92 C960 54, 1040 120, 1150 86" />
          <path d="M-40 118 C140 84, 240 176, 420 132 C600 88, 700 198, 900 144 C1010 114, 1070 165, 1150 140" />
          <path d="M-40 192 C160 156, 290 248, 480 204 C670 160, 770 258, 980 206 C1050 188, 1100 218, 1150 202" />
          <path d="M430 -20 C500 60, 450 180, 570 290" stroke="rgba(186,230,253,0.06)" />
          <path d="M485 -20 C565 72, 515 186, 638 290" stroke="rgba(186,230,253,0.045)" />
          <circle cx="800" cy="150" r="112" stroke="rgba(186,230,253,0.08)" />
          <circle cx="800" cy="150" r="154" stroke="rgba(186,230,253,0.05)" />
        </g>
      </svg>

      {/* Main Responsive Split Composition */}
      <div className="relative z-10 grid grid-cols-1 items-center lg:grid-cols-12">
        {/* Left: Calm Date Meta, Friendly Greeting & Pill Actions */}
        <div className="px-6 pt-6 pb-6 sm:px-8 sm:py-7 lg:col-span-7 lg:py-8 lg:pr-4 lg:pl-9">
          <motion.p
            initial={prefersReduced ? false : { opacity: 0, y: -6 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.4, ease: [0.22, 1, 0.36, 1] }}
            className="flex flex-wrap items-center gap-2 text-xs font-semibold text-[#BAE6FD]"
          >
            <Calendar className="h-3.5 w-3.5 shrink-0 text-[#7DD3FC]" aria-hidden="true" />
            <span className="tabular-nums">{clock.dateLabel}</span>
            <span className="text-white/35" aria-hidden="true">·</span>
            <span className="tabular-nums text-[#E0F2FE]">{clock.timeLabel}</span>
            <span className="text-white/35" aria-hidden="true">·</span>
            <span>{clock.greeting}</span>
          </motion.p>

          <motion.div
            initial={prefersReduced ? false : { opacity: 0, y: 10 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.45, delay: 0.06, ease: [0.22, 1, 0.36, 1] }}
            className="mt-3"
          >
            <h1 className="text-2xl leading-tight font-extrabold tracking-tight text-white sm:text-[28px] xl:text-[32px]">
              Halo, {userName}!
            </h1>
            <p className="mt-2 max-w-xl text-xs leading-relaxed text-sky-100/90 sm:text-[14px]">
              {statusSentence}
            </p>
          </motion.div>

          <motion.div
            initial={prefersReduced ? false : { opacity: 0, y: 10 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.45, delay: 0.12, ease: [0.22, 1, 0.36, 1] }}
            className="mt-5 flex flex-wrap items-center gap-2.5"
          >
            <a
              href={createFormUrl}
              className="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-full bg-white px-5 text-xs font-bold text-[#0F2747] shadow-[0_8px_20px_-10px_rgba(9,18,44,0.45)] transition-all duration-200 hover:bg-[#E0F2FE] active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#7DD3FC]"
            >
              <Plus className="h-4 w-4 text-[#0069A8]" aria-hidden="true" />
              <span>Buat formulir</span>
            </a>

            <a
              href={preprocessingUrl}
              className="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-full bg-white/14 px-5 text-xs font-semibold text-white transition-all duration-200 hover:bg-white/22 active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#7DD3FC]"
            >
              <SlidersHorizontal className="h-3.5 w-3.5 text-[#7DD3FC]" aria-hidden="true" />
              <span>Pre-processing</span>
              {formsNeedPreproc > 0 && (
                <span className="rounded-full bg-[#FBBF24] px-2 py-0.5 text-[10.5px] font-bold tabular-nums text-[#0F2747]">
                  {formsNeedPreproc}
                </span>
              )}
            </a>

            {isAdmin && resetDemoUrl && (
              <button
                type="button"
                onClick={triggerResetConfirm}
                className="inline-flex min-h-[44px] cursor-pointer items-center justify-center gap-1.5 rounded-full bg-white/10 px-4 text-xs font-semibold text-sky-100 transition-colors hover:bg-white/18 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#7DD3FC]"
              >
                <RotateCcw className="h-3.5 w-3.5" aria-hidden="true" />
                <span>Reset Bersih</span>
              </button>
            )}
          </motion.div>
        </div>

        {/* Right: Studio Editorial Illustrated Character + Floating Data Objects */}
        <div
          onClick={triggerWave}
          onMouseEnter={triggerWave}
          title="Klik untuk sapaan"
          className="relative flex h-[215px] cursor-pointer items-end justify-center overflow-hidden px-2 sm:h-[234px] lg:col-span-5 lg:h-[248px] lg:justify-end lg:pr-4"
        >
          <svg
            viewBox="0 0 480 246"
            className="h-full w-full max-w-[460px] overflow-visible select-none"
            role="img"
            aria-label="Ilustrasi animasi Wali Data menyapa dengan elemen data melayang"
          >
            <defs>
              <linearGradient id="wdCoat" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stopColor="#FFFFFF" />
                <stop offset="100%" stopColor="#E4EFFA" />
              </linearGradient>
              <linearGradient id="wdCoatShade" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stopColor="#DCE8F6" />
                <stop offset="100%" stopColor="#C3D7EF" />
              </linearGradient>
              <linearGradient id="wdInnerTop" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stopColor="#1B3A7A" />
                <stop offset="100%" stopColor="#0E204A" />
              </linearGradient>
              <linearGradient id="wdSkin" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stopColor="#FEE5D3" />
                <stop offset="100%" stopColor="#F5C4A6" />
              </linearGradient>
              <linearGradient id="wdSkinShade" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stopColor="#F1B896" />
                <stop offset="100%" stopColor="#E5A27C" />
              </linearGradient>
              <linearGradient id="wdHair" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stopColor="#1E2B4D" />
                <stop offset="100%" stopColor="#0F172A" />
              </linearGradient>
              <linearGradient id="wdCardGlow" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stopColor="#FFFFFF" />
                <stop offset="100%" stopColor="#F0F8FF" />
              </linearGradient>
              <filter id="wdFloatShadow" x="-25%" y="-25%" width="150%" height="150%">
                <feDropShadow
                  dx="0"
                  dy="8"
                  stdDeviation="6"
                  floodColor="#091C4A"
                  floodOpacity="0.22"
                />
              </filter>
            </defs>

            {/* Layer 1: Ambient Floating Sparkles & Soft Dots */}
            <g>
              <circle cx="116" cy="40" r="4.5" fill="#7DD3FC" fillOpacity="0.72" />
              <circle cx="308" cy="32" r="3.8" fill="#BAE6FD" fillOpacity="0.82" />
              <circle cx="444" cy="54" r="5" fill="#38BDF8" fillOpacity="0.58" />
              <circle cx="128" cy="204" r="3.5" fill="#BAE6FD" fillOpacity="0.65" />

              <path
                ref={sparkle1Ref}
                d="M134 52 L136.8 59.2 L144 62 L136.8 64.8 L134 72 L131.2 64.8 L124 62 L131.2 59.2 Z"
                fill="#E0F2FE"
              />
              <path
                ref={sparkle2Ref}
                d="M356 127 L358.4 133.6 L365 136 L358.4 138.4 L356 145 L353.6 138.4 L347 136 L353.6 133.6 Z"
                fill="#BAE6FD"
              />
            </g>

            {/* Layer 2: Floating Animated Data Props */}
            {/* 1. Floating Bar Chart Card (Top Left) */}
            <g transform="translate(20, 28)">
              <g ref={floatBarCardRef} filter="url(#wdFloatShadow)">
                <rect width="88" height="64" rx="14" fill="url(#wdCardGlow)" />
                <rect x="11" y="10" width="30" height="4.5" rx="2.25" fill="#CBD5E1" />
                <circle cx="74" cy="12.2" r="3.5" fill="#34D399" />

                <rect ref={bar1Ref} x="14" y="32" width="11.5" height="20" rx="3.5" fill="#93C5FD" />
                <rect ref={bar2Ref} x="30.5" y="24" width="11.5" height="28" rx="3.5" fill="#0069A8" />
                <rect ref={bar3Ref} x="47" y="29" width="11.5" height="23" rx="3.5" fill="#00A6F4" />
                <rect ref={bar4Ref} x="63.5" y="21" width="11.5" height="31" rx="3.5" fill="#10B981" />
              </g>
            </g>

            {/* 2. Floating Database Stack Badge (Mid Left) */}
            <g transform="translate(56, 128)">
              <g ref={floatDbCardRef} filter="url(#wdFloatShadow)">
                <rect width="52" height="52" rx="14" fill="url(#wdCardGlow)" />
                <path
                  d="M13 27 V35 C13 37.5 18.8 39.5 26 39.5 C33.2 39.5 39 37.5 39 35 V27"
                  fill="#182654"
                />
                <ellipse cx="26" cy="27" rx="13" ry="4.2" fill="#0284C7" />
                <path
                  d="M13 18 V27 C13 29.5 18.8 31.5 26 31.5 C33.2 31.5 39 29.5 39 27 V18"
                  fill="#0069A8"
                />
                <ellipse cx="26" cy="18" rx="13" ry="4.4" fill="#38BDF8" />
              </g>
            </g>

            {/* 3. Floating Form Checklist Card (Top Right) */}
            <g transform="translate(336, 20)">
              <g ref={floatFormCardRef} filter="url(#wdFloatShadow)">
                <rect width="88" height="68" rx="14" fill="url(#wdCardGlow)" />
                <path
                  d="M0 14 C0 6.3 6.3 0 14 0 H74 C81.7 0 88 6.3 88 14 V17 H0 Z"
                  fill="#0069A8"
                />
                <circle cx="13" cy="8.5" r="2.2" fill="#BAE6FD" />
                <circle cx="21" cy="8.5" r="2.2" fill="#7DD3FC" />

                <circle cx="16" cy="30" r="5" fill="#D1FAE5" />
                <path
                  d="M13.5 30 L15.2 31.8 L18.6 28.3"
                  fill="none"
                  stroke="#059669"
                  strokeWidth="1.8"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                />
                <rect x="26" y="27.5" width="48" height="5" rx="2.5" fill="#CBD5E1" />

                <circle cx="16" cy="44" r="5" fill="#D1FAE5" />
                <path
                  d="M13.5 44 L15.2 45.8 L18.6 42.3"
                  fill="none"
                  stroke="#059669"
                  strokeWidth="1.8"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                />
                <rect x="26" y="41.5" width="38" height="5" rx="2.5" fill="#94A3B8" />

                <circle cx="16" cy="57.5" r="5" fill="#E0F2FE" />
                <circle cx="16" cy="57.5" r="2.2" fill="#00A6F4" />
                <rect x="26" y="55" width="44" height="5" rx="2.5" fill="#E2E8F0" />
              </g>
            </g>

            {/* 4. Floating Mini Donut Chart Chip (Mid Right) */}
            <g transform="translate(394, 102)">
              <g ref={floatDonutCardRef} filter="url(#wdFloatShadow)">
                <rect width="56" height="48" rx="14" fill="url(#wdCardGlow)" />
                <circle cx="28" cy="24" r="12" fill="none" stroke="#E0F2FE" strokeWidth="5.5" />
                <circle
                  ref={donutArcRef}
                  cx="28"
                  cy="24"
                  r="12"
                  fill="none"
                  stroke="#0069A8"
                  strokeWidth="5.5"
                  strokeDasharray="46 76"
                  strokeLinecap="round"
                />
                <circle
                  cx="28"
                  cy="24"
                  r="12"
                  fill="none"
                  stroke="#34D399"
                  strokeWidth="5.5"
                  strokeDasharray="18 76"
                  strokeDashoffset="-50"
                  strokeLinecap="round"
                />
              </g>
            </g>

            {/* 5. Floating White Coffee Mug + Animated Steam (Bottom Right) */}
            <g transform="translate(372, 168)">
              <g ref={floatMugRef} filter="url(#wdFloatShadow)">
                <path
                  ref={steam1Ref}
                  d="M15 2 C11 -4, 19 -8, 15 -14"
                  fill="none"
                  stroke="#E0F2FE"
                  strokeWidth="2"
                  strokeLinecap="round"
                  opacity="0.6"
                />
                <path
                  ref={steam2Ref}
                  d="M26 1 C22 -5, 30 -9, 26 -16"
                  fill="none"
                  stroke="#BAE6FD"
                  strokeWidth="2"
                  strokeLinecap="round"
                  opacity="0.5"
                />
                <path
                  d="M39 14 H45 C49 14 51 17 51 21 V26 C51 30 49 33 45 33 H39"
                  fill="none"
                  stroke="#E0F2FE"
                  strokeWidth="4.5"
                  strokeLinecap="round"
                />
                <path
                  d="M4 9 H39 V38 C39 44.5 34.5 48 28 48 H15 C8.5 48 4 44.5 4 38 V9 Z"
                  fill="#FFFFFF"
                />
                <ellipse cx="21.5" cy="9" rx="17.5" ry="3.5" fill="#DBEAFE" />
                <rect x="13" y="23" width="17" height="10" rx="5" fill="#E0F2FE" />
                <circle cx="21.5" cy="28" r="3" fill="#0069A8" />
              </g>
            </g>

            {/* Layer 3: Center Editorial Character (100% Connected Jointed Rig) */}
            <g ref={charRootRef}>
              {/* Luminous Backdrop Aura */}
              <circle cx="238" cy="154" r="82" fill="rgba(255,255,255,0.13)" />
              <circle cx="238" cy="154" r="64" fill="rgba(255,255,255,0.08)" />

              {/* Waving Right Arm (Viewer Left): Shoulder -> Elbow -> Forearm + Hand */}
              <g ref={upperArmRef}>
                {/* Seamless Shoulder Cap Overlap */}
                <circle cx="192" cy="174" r="14" fill="url(#wdCoat)" />
                {/* Upper Arm Sleeve: Shoulder (192, 174) -> Elbow (150, 165) */}
                <path
                  d="M192 174 Q171 176, 150 165"
                  fill="none"
                  stroke="url(#wdCoat)"
                  strokeWidth="24"
                  strokeLinecap="round"
                />
                {/* Soft Underside Shading on Upper Sleeve */}
                <path
                  d="M188 182 Q168 184, 150 174"
                  fill="none"
                  stroke="#C7D9EE"
                  strokeWidth="5"
                  strokeLinecap="round"
                  opacity="0.7"
                />

                {/* Forearm + Cuff + Sculpted Hand Pivoting Around Exact Elbow (150, 165) */}
                <g ref={forearmRef}>
                  {/* Seamless Elbow Joint Cap */}
                  <circle cx="150" cy="165" r="11.5" fill="url(#wdCoat)" />
                  {/* Forearm Sleeve: Elbow (150, 165) -> Wrist (138, 124) */}
                  <path
                    d="M150 165 Q142 146, 138 124"
                    fill="none"
                    stroke="url(#wdCoat)"
                    strokeWidth="21"
                    strokeLinecap="round"
                  />
                  {/* Sleeve Cuff Trim */}
                  <path
                    d="M129 125 L147 121"
                    stroke="#BAE6FD"
                    strokeWidth="4.5"
                    strokeLinecap="round"
                  />

                  {/* Wrist Connecting Directly Into Open Waving Hand */}
                  <path
                    d="M138 122 L136 111"
                    stroke="url(#wdSkin)"
                    strokeWidth="12"
                    strokeLinecap="round"
                  />
                  {/* Sculpted Friendly Waving Hand */}
                  <g transform="translate(136, 108) rotate(-10)">
                    {/* Palm */}
                    <rect x="-9.5" y="-10" width="19" height="19" rx="8.5" fill="url(#wdSkin)" />
                    {/* Pinky */}
                    <rect
                      x="-10.5"
                      y="-20"
                      width="4.4"
                      height="13.5"
                      rx="2.2"
                      fill="url(#wdSkin)"
                      transform="rotate(-14 -8 -10)"
                    />
                    {/* Ring */}
                    <rect
                      x="-5.2"
                      y="-24"
                      width="4.6"
                      height="16.5"
                      rx="2.3"
                      fill="url(#wdSkin)"
                      transform="rotate(-4 -3 -10)"
                    />
                    {/* Middle */}
                    <rect
                      x="0.4"
                      y="-25"
                      width="4.6"
                      height="17.5"
                      rx="2.3"
                      fill="url(#wdSkin)"
                      transform="rotate(3 2 -10)"
                    />
                    {/* Index */}
                    <rect
                      x="5.6"
                      y="-21"
                      width="4.5"
                      height="14.5"
                      rx="2.25"
                      fill="url(#wdSkin)"
                      transform="rotate(12 7 -10)"
                    />
                    {/* Thumb */}
                    <rect
                      x="7"
                      y="-5"
                      width="10.5"
                      height="4.8"
                      rx="2.4"
                      fill="url(#wdSkin)"
                      transform="rotate(-26 9 -3)"
                    />
                    {/* Soft Palm Crease */}
                    <path
                      d="M-4 -1 Q0 2 5 -1"
                      fill="none"
                      stroke="#E2A482"
                      strokeWidth="1.2"
                      strokeLinecap="round"
                      opacity="0.7"
                    />
                  </g>
                </g>
              </g>

              {/* Main Torso: Crisp Pearl-White Tailored Blazer Over UNUSA Navy Top */}
              <g>
                {/* Blazer Outer Silhouette Anchored to Bottom */}
                <path
                  d="M174 246 C174 202, 179 172, 194 162 C207 154, 222 152, 238 152 C254 152, 269 154, 282 162 C297 172, 302 202, 302 246 Z"
                  fill="url(#wdCoat)"
                />
                {/* Soft Shoulder & Side Contour Shading */}
                <path
                  d="M174 246 C174 214, 179 186, 189 172 L195 246 Z"
                  fill="url(#wdCoatShade)"
                  opacity="0.55"
                />
                <path
                  d="M302 246 C302 214, 297 186, 287 172 L281 246 Z"
                  fill="url(#wdCoatShade)"
                  opacity="0.55"
                />

                {/* Deep UNUSA Navy Inner Shirt */}
                <path d="M212 152 L238 220 L264 152 Z" fill="url(#wdInnerTop)" />

                {/* Clean Tailored Coat Lapels */}
                <path
                  d="M212 152 L199 175 L211 182 L205 193 L238 220 Z"
                  fill="#F1F6FC"
                  stroke="#CBD5E1"
                  strokeWidth="1"
                  strokeLinejoin="round"
                />
                <path
                  d="M264 152 L277 175 L265 182 L271 193 L238 220 Z"
                  fill="#F1F6FC"
                  stroke="#CBD5E1"
                  strokeWidth="1"
                  strokeLinejoin="round"
                />

                {/* Sky-Blue UNUSA Lanyard & Crisp ID Card */}
                <path
                  d="M222 153 L238 202 L254 153"
                  fill="none"
                  stroke="#38BDF8"
                  strokeWidth="3"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                />
                <g transform="translate(228, 198)">
                  <rect width="20" height="26" rx="4.5" fill="#FFFFFF" stroke="#CBD5E1" strokeWidth="1" />
                  <rect x="3" y="3.5" width="14" height="4" rx="2" fill="#00A6F4" />
                  <circle cx="10" cy="14" r="3.4" fill="#0069A8" />
                  <rect x="4.5" y="20" width="11" height="2.2" rx="1.1" fill="#CBD5E1" />
                </g>
              </g>

              {/* Left Arm (Viewer Right): Continuous Bent Sleeve Holding Sleek Tablet */}
              <g>
                {/* Continuous Arm Path: Shoulder (286, 174) -> Elbow (307, 204) -> Forearm (292, 224) */}
                <path
                  d="M286 174 C304 182, 311 199, 304 214 C299 223, 290 227, 280 226"
                  fill="none"
                  stroke="url(#wdCoat)"
                  strokeWidth="23"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                />
                {/* Inner Sleeve Fold Shading */}
                <path
                  d="M286 184 C297 192, 301 205, 294 215"
                  fill="none"
                  stroke="#C7D9EE"
                  strokeWidth="4.5"
                  strokeLinecap="round"
                  opacity="0.7"
                />

                {/* Sleek Satu Data Analytics Tablet Held Against Torso */}
                <g transform="translate(244, 186) rotate(-6)">
                  <rect
                    width="58"
                    height="46"
                    rx="9"
                    fill="#0F2747"
                    stroke="#38BDF8"
                    strokeWidth="1.6"
                  />
                  <rect x="4" y="4" width="50" height="38" rx="5.5" fill="#F0F9FF" />
                  <rect x="9" y="26" width="7.5" height="11" rx="2" fill="#38BDF8" />
                  <rect x="19.5" y="20" width="7.5" height="17" rx="2" fill="#0069A8" />
                  <rect x="30" y="14" width="7.5" height="23" rx="2" fill="#00A6F4" />
                  <rect x="40.5" y="22" width="7.5" height="15" rx="2" fill="#10B981" />
                  <path
                    d="M10 16 L22 11 L34 12.5 L46 8.5"
                    fill="none"
                    stroke="#182654"
                    strokeWidth="1.6"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                  />
                </g>

                {/* Cuff + Continuous Hand Wrapping Around Tablet Right Edge */}
                <path
                  d="M294 212 L299 227"
                  stroke="#BAE6FD"
                  strokeWidth="4.5"
                  strokeLinecap="round"
                />
                <g transform="translate(291, 217)">
                  {/* Wrist & Palm */}
                  <rect x="-3" y="-6" width="13" height="15" rx="6" fill="url(#wdSkin)" />
                  {/* Curved Thumb & Fingers Gripping Tablet Bezel */}
                  <rect x="-8" y="-5" width="9" height="4.2" rx="2.1" fill="url(#wdSkin)" />
                  <rect x="-7" y="0" width="8.5" height="4" rx="2" fill="url(#wdSkin)" />
                  <rect x="-6" y="4.5" width="7.5" height="3.8" rx="1.9" fill="url(#wdSkin)" />
                </g>
              </g>

              {/* Neck + Subtle Chin Shadow */}
              <path
                d="M227 132 H249 V155 C249 161, 227 161, 227 155 Z"
                fill="url(#wdSkin)"
              />
              <path
                d="M227 134 C232 144, 244 144, 249 134 V143 C244 149, 232 149, 227 143 Z"
                fill="url(#wdSkinShade)"
                opacity="0.7"
              />

              {/* Head, Layered Hair & Expressive Face (Pivots at Neck Base 238, 146) */}
              <g ref={headRef}>
                {/* Back Layered Hair Silhouette */}
                <path
                  d="M198 102 C196 64, 280 64, 278 102 C280 124, 276 142, 265 147 C258 150, 249 148, 245 144 H231 C227 148, 218 150, 211 147 C200 142, 196 124, 198 102 Z"
                  fill="url(#wdHair)"
                />

                {/* Ears */}
                <circle cx="204" cy="111" r="7.5" fill="#F3C0A2" />
                <path d="M203 108 Q200 111 203 114" fill="none" stroke="#DF9F7C" strokeWidth="1.4" strokeLinecap="round" />
                <circle cx="272" cy="111" r="7.5" fill="#F3C0A2" />
                <path d="M273 108 Q276 111 273 114" fill="none" stroke="#DF9F7C" strokeWidth="1.4" strokeLinecap="round" />

                {/* Sculpted Face Oval with Natural Chin */}
                <path
                  d="M206 98 C206 72, 270 72, 270 98 C270 122, 258 143, 238 143 C218 143, 206 122, 206 98 Z"
                  fill="url(#wdSkin)"
                />

                {/* Soft Rosy Cheeks */}
                <ellipse cx="217" cy="119" rx="6.5" ry="3.4" fill="#F49D8E" fillOpacity="0.45" />
                <ellipse cx="259" cy="119" rx="6.5" ry="3.4" fill="#F49D8E" fillOpacity="0.45" />

                {/* Swept Front Hair Fringe + Soft Sheen */}
                <path
                  d="M203 101 C204 71, 226 62, 245 64 C264 66, 274 79, 273 101 C265 89, 251 84, 234 86 C220 88, 211 94, 203 101 Z"
                  fill="url(#wdHair)"
                />
                <path
                  d="M221 75 C233 69, 248 70, 258 76"
                  fill="none"
                  stroke="rgba(186,230,253,0.32)"
                  strokeWidth="2.4"
                  strokeLinecap="round"
                />

                {/* Expressive Eyebrows */}
                <path d="M217 98 Q224 94.5 231 98" fill="none" stroke="#1E293B" strokeWidth="2.2" strokeLinecap="round" />
                <path d="M245 98 Q252 94.5 259 98" fill="none" stroke="#1E293B" strokeWidth="2.2" strokeLinecap="round" />

                {/* Animated Blinking Eyes + Cursor-Tracking Pupils */}
                <g ref={eyesBlinkRef}>
                  <g ref={pupilsRef}>
                    <circle cx="224" cy="108" r="3.4" fill="#0F172A" />
                    <circle cx="225.2" cy="106.7" r="1.15" fill="#FFFFFF" />
                    <circle cx="252" cy="108" r="3.4" fill="#0F172A" />
                    <circle cx="253.2" cy="106.7" r="1.15" fill="#FFFFFF" />
                  </g>
                </g>

                {/* Sleek Thin Rounded Glasses with Subtle Lens Reflection */}
                <g>
                  <rect
                    x="214.5"
                    y="101"
                    width="19"
                    height="14"
                    rx="6.5"
                    fill="rgba(255,255,255,0.14)"
                    stroke="#1E3A8A"
                    strokeWidth="1.65"
                  />
                  <rect
                    x="242.5"
                    y="101"
                    width="19"
                    height="14"
                    rx="6.5"
                    fill="rgba(255,255,255,0.14)"
                    stroke="#1E3A8A"
                    strokeWidth="1.65"
                  />
                  <path d="M233.5 107.5 Q238 105.5 242.5 107.5" fill="none" stroke="#1E3A8A" strokeWidth="1.65" />
                  <path d="M206 106 L214.5 107" stroke="#1E3A8A" strokeWidth="1.5" />
                  <path d="M261.5 107 L270 106" stroke="#1E3A8A" strokeWidth="1.5" />
                </g>

                {/* Delicate Nose */}
                <path
                  d="M238 111 V117 Q238 119 235.5 119"
                  fill="none"
                  stroke="#D99B7A"
                  strokeWidth="1.7"
                  strokeLinecap="round"
                />

                {/* Warm Friendly Open Smile */}
                <path
                  d="M228 124 Q238 134 248 124 Z"
                  fill="#B4463C"
                />
                <path
                  d="M230.5 124.5 Q238 127 245.5 124.5"
                  fill="none"
                  stroke="#FFFFFF"
                  strokeWidth="2.2"
                  strokeLinecap="round"
                />
              </g>
            </g>
          </svg>
        </div>
      </div>
    </section>
  );
}

export default WaliGreetingBanner;
