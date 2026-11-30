"use client";

import * as React from "react";
import { useEffect, useRef } from "react";
import {
  motion,
  useMotionTemplate,
  useMotionValue,
  useReducedMotion,
  useSpring,
  useTransform,
} from "framer-motion";
import { ArrowRight, ArrowUpRight, CheckCircle2, Database, FileSpreadsheet, Layers } from "lucide-react";

export interface BerandaHeroProps {
  eyebrow: string;
  titleTop: string;
  titlePrefix: string;
  titleHighlight: string;
  subtitle: string;
  primaryCtaLabel: string;
  primaryCtaHref: string;
  secondaryCtaLabel: string;
  secondaryCtaHref: string;
  tertiaryCtaLabel: string;
  tertiaryCtaHref: string;
  consoleTitle: string;
  consoleLiveLabel: string;
  verifiedLabel: string;
  scrollHintLabel: string;
}

/**
 * Interactive 3D perspective luminous data-wave & geodesic mesh canvas
 * inspired by Stripe / Linear precision, tailored to UNUSA Royal Cerulean.
 */
function LuminousDataWaveCanvas({ reduced }: { reduced: boolean }) {
  const canvasRef = useRef<HTMLCanvasElement>(null);

  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return;
    const ctx = canvas.getContext("2d");
    if (!ctx) return;

    let rafId = 0;
    let width = 0;
    let height = 0;
    let dpr = 1;
    const pointer = { x: 0.65, y: 0.45, active: false };

    const resize = () => {
      const rect = canvas.getBoundingClientRect();
      width = Math.max(1, rect.width);
      height = Math.max(1, rect.height);
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      canvas.width = Math.round(width * dpr);
      canvas.height = Math.round(height * dpr);
    };

    const onPointerMove = (e: PointerEvent) => {
      const rect = canvas.getBoundingClientRect();
      if (!rect.width || !rect.height) return;
      pointer.x = (e.clientX - rect.left) / rect.width;
      pointer.y = (e.clientY - rect.top) / rect.height;
      pointer.active = true;
    };

    const onPointerLeave = () => {
      pointer.active = false;
    };

    resize();
    const ro = new ResizeObserver(resize);
    ro.observe(canvas);
    window.addEventListener("pointermove", onPointerMove, { passive: true });
    window.addEventListener("pointerleave", onPointerLeave);

    const COLS = 30;
    const ROWS = 14;
    const startTime = performance.now();

    const draw = (now: number) => {
      const t = reduced ? 1.2 : (now - startTime) * 0.00075;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      ctx.clearRect(0, 0, width, height);

      // Project a 3D undulating silk-like data grid across the lower/right horizon
      const pts: Array<Array<{ x: number; y: number; z: number; boost: number }>> = [];
      const px = pointer.x * width;
      const py = pointer.y * height;

      for (let r = 0; r < ROWS; r++) {
        const rowArr: Array<{ x: number; y: number; z: number; boost: number }> = [];
        const rz = r / (ROWS - 1); // 0 = far horizon, 1 = foreground
        const persp = 0.48 + rz * 0.85;
        const baseY = height * (0.44 + rz * 0.58);

        for (let c = 0; c < COLS; c++) {
          const cx = c / (COLS - 1);
          const spreadX = (cx - 0.5) * width * (1.18 + rz * 0.42) + width * 0.54;
          const wave1 = Math.sin(cx * 5.2 + t * 1.4 + rz * 2.6) * (18 + rz * 16);
          const wave2 = Math.cos(cx * 3.1 - t * 1.1 + rz * 4.0) * (10 + rz * 10);
          let y = baseY + wave1 + wave2;

          let boost = 0;
          if (pointer.active && !reduced) {
            const dist = Math.hypot(spreadX - px, y - py);
            if (dist < 170) {
              boost = Math.pow(1 - dist / 170, 2);
              y -= boost * 22;
            }
          }

          rowArr.push({ x: spreadX, y, z: persp, boost });
        }
        pts.push(rowArr);
      }

      // Draw delicate geodesic ribbons along rows and columns
      ctx.lineWidth = 1;
      for (let r = 0; r < ROWS; r++) {
        const rz = r / (ROWS - 1);
        const alpha = 0.04 + rz * 0.14;
        ctx.strokeStyle = `rgba(56, 189, 248, ${alpha.toFixed(3)})`;
        ctx.beginPath();
        for (let c = 0; c < COLS; c++) {
          const p = pts[r][c];
          if (c === 0) ctx.moveTo(p.x, p.y);
          else ctx.lineTo(p.x, p.y);
        }
        ctx.stroke();
      }

      for (let c = 0; c < COLS; c += 2) {
        ctx.strokeStyle = "rgba(125, 211, 252, 0.065)";
        ctx.beginPath();
        for (let r = 0; r < ROWS; r++) {
          const p = pts[r][c];
          if (r === 0) ctx.moveTo(p.x, p.y);
          else ctx.lineTo(p.x, p.y);
        }
        ctx.stroke();
      }

      // Draw luminous glowing data nodes
      for (let r = 0; r < ROWS; r++) {
        const rz = r / (ROWS - 1);
        for (let c = 0; c < COLS; c++) {
          const p = pts[r][c];
          const highlight = ((c * 7 + r * 13) % 19 === 0) || p.boost > 0.15;
          const radius = (highlight ? 2.2 : 1.15) * p.z + p.boost * 1.8;
          const op = Math.min(0.92, 0.12 + rz * 0.36 + (highlight ? 0.3 : 0) + p.boost * 0.45);

          ctx.fillStyle = highlight
            ? `rgba(186, 230, 253, ${op.toFixed(3)})`
            : `rgba(56, 189, 248, ${op.toFixed(3)})`;
          ctx.beginPath();
          ctx.arc(p.x, p.y, radius, 0, Math.PI * 2);
          ctx.fill();
        }
      }

      if (!reduced) {
        rafId = window.requestAnimationFrame(draw);
      }
    };

    rafId = window.requestAnimationFrame(draw);

    return () => {
      window.cancelAnimationFrame(rafId);
      ro.disconnect();
      window.removeEventListener("pointermove", onPointerMove);
      window.removeEventListener("pointerleave", onPointerLeave);
    };
  }, [reduced]);

  return (
    <canvas
      ref={canvasRef}
      aria-hidden="true"
      className="pointer-events-none absolute inset-0 h-full w-full opacity-85"
    />
  );
}

export function BerandaHero({
  eyebrow,
  titleTop,
  titlePrefix,
  titleHighlight,
  subtitle,
  primaryCtaLabel,
  primaryCtaHref,
  secondaryCtaLabel,
  secondaryCtaHref,
  tertiaryCtaLabel,
  tertiaryCtaHref,
  consoleTitle,
  consoleLiveLabel,
  verifiedLabel,
  scrollHintLabel,
}: BerandaHeroProps) {
  const prefersReduced = Boolean(useReducedMotion());
  const heroRef = useRef<HTMLElement>(null);

  const rawX = useMotionValue(0);
  const rawY = useMotionValue(0);
  const spotX = useMotionValue(50);
  const spotY = useMotionValue(40);

  const smoothX = useSpring(rawX, { stiffness: 90, damping: 22 });
  const smoothY = useSpring(rawY, { stiffness: 90, damping: 22 });

  const tiltY = useTransform(smoothX, [-1, 1], [-8, 6]);
  const tiltX = useTransform(smoothY, [-1, 1], [6, -6]);
  const fgShiftX = useTransform(smoothX, [-1, 1], [-14, 14]);
  const fgShiftY = useTransform(smoothY, [-1, 1], [-10, 10]);
  const fgRevX = useTransform(smoothX, [-1, 1], [12, -12]);
  const fgRevY = useTransform(smoothY, [-1, 1], [8, -8]);

  const cardSpotlight = useMotionTemplate`radial-gradient(360px circle at ${spotX}% ${spotY}%, rgba(56, 189, 248, 0.16), transparent 72%)`;

  const handlePointerMove = (e: React.PointerEvent<HTMLElement>) => {
    if (prefersReduced || !heroRef.current) return;
    const rect = heroRef.current.getBoundingClientRect();
    if (!rect.width || !rect.height) return;
    const nx = ((e.clientX - rect.left) / rect.width) * 2 - 1;
    const ny = ((e.clientY - rect.top) / rect.height) * 2 - 1;
    rawX.set(Math.max(-1, Math.min(1, nx)));
    rawY.set(Math.max(-1, Math.min(1, ny)));
    spotX.set(((e.clientX - rect.left) / rect.width) * 100);
    spotY.set(((e.clientY - rect.top) / rect.height) * 100);
  };

  const handlePointerLeave = () => {
    rawX.set(0);
    rawY.set(0);
  };

  return (
    <section
      ref={heroRef}
      onPointerMove={handlePointerMove}
      onPointerLeave={handlePointerLeave}
      data-hero-observatory="true"
      aria-label="Satu Data Sistem Informasi UNUSA"
      className="relative isolate flex min-h-[clamp(620px,94dvh,860px)] w-full flex-col justify-center overflow-hidden bg-[linear-gradient(155deg,#050B18_0%,#0A1833_46%,#0D234A_100%)] text-white"
    >
      {/* Subtle Architectural Engineering Grid Mask */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute inset-0 opacity-45"
        style={{
          backgroundImage:
            "linear-gradient(rgba(148,163,184,0.08) 1px, transparent 1px), linear-gradient(90deg, rgba(148,163,184,0.08) 1px, transparent 1px)",
          backgroundSize: "56px 56px",
          maskImage: "radial-gradient(ellipse 85% 75% at 50% 42%, #000 30%, transparent 100%)",
          WebkitMaskImage:
            "radial-gradient(ellipse 85% 75% at 50% 42%, #000 30%, transparent 100%)",
        }}
      />

      {/* Ambient UNUSA Cerulean & Deep Sapphire Aurora Blooms */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute -top-32 right-[12%] h-[420px] w-[480px] rounded-full bg-[#00A6F4]/18 blur-[130px]"
      />
      <div
        aria-hidden="true"
        className="pointer-events-none absolute -bottom-28 -left-24 h-[380px] w-[440px] rounded-full bg-[#1D4ED8]/22 blur-[125px]"
      />

      {/* Interactive 60fps 3D Perspective Luminous Data-Wave Terrain */}
      <LuminousDataWaveCanvas reduced={prefersReduced} />

      {/* Main Two-Column Architectural Layout */}
      <div className="relative z-10 mx-auto w-full max-w-[1320px] px-5 pt-28 pb-16 sm:px-8 sm:pt-32 sm:pb-20 lg:px-12 lg:pt-24 lg:pb-16">
        <div className="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-10">
          {/* LEFT COLUMN: Precision Editorial Typography & Actions */}
          <div className="lg:col-span-6">
            {/* Refined Live Eyebrow Pill */}
            <motion.div
              initial={prefersReduced ? false : { opacity: 0, y: 12 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.45, ease: [0.22, 1, 0.36, 1] }}
              className="inline-flex items-center gap-2.5 rounded-full border border-[#7DD3FC]/25 bg-white/[0.06] px-3.5 py-1.5 backdrop-blur-md"
            >
              <span className="relative flex h-2 w-2">
                <span className="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#38BDF8] opacity-75" />
                <span className="relative inline-flex h-2 w-2 rounded-full bg-[#38BDF8]" />
              </span>
              <span className="text-[11px] font-bold tracking-[0.15em] text-[#BAE6FD] uppercase">
                {eyebrow}
              </span>
            </motion.div>

            {/* Monumental Editorial Display Headline */}
            <motion.h1
              initial={prefersReduced ? false : { opacity: 0, y: 18 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.55, delay: 0.06, ease: [0.22, 1, 0.36, 1] }}
              className="mt-6 text-[clamp(2.75rem,5.4vw,4.5rem)] leading-[1.03] font-extrabold tracking-[-0.04em] text-white"
            >
              <span className="block">{titleTop}</span>
              <span className="mt-1 block">
                {titlePrefix}{" "}
                <span className="bg-gradient-to-r from-[#E0F2FE] via-[#7DD3FC] to-[#38BDF8] bg-clip-text text-transparent">
                  {titleHighlight}
                </span>
              </span>
            </motion.h1>

            {/* Concise Editorial Lead */}
            <motion.p
              initial={prefersReduced ? false : { opacity: 0, y: 14 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.55, delay: 0.13, ease: [0.22, 1, 0.36, 1] }}
              className="mt-5 max-w-[490px] text-[15px] leading-relaxed text-[#A8BCD6] sm:text-[16.5px]"
            >
              {subtitle}
            </motion.p>

            {/* Action Cluster */}
            <motion.div
              initial={prefersReduced ? false : { opacity: 0, y: 14 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.55, delay: 0.2, ease: [0.22, 1, 0.36, 1] }}
              className="mt-8 flex flex-wrap items-center gap-3.5"
            >
              <a
                href={primaryCtaHref}
                className="group inline-flex min-h-[48px] items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#00A6F4] via-[#0284C7] to-[#0069A8] px-7 py-2.5 text-[14px] font-bold text-white shadow-[0_16px_36px_-12px_rgba(0,166,244,0.68)] transition hover:brightness-110 active:scale-[0.98]"
              >
                <span>{primaryCtaLabel}</span>
                <ArrowRight
                  className="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5"
                  aria-hidden="true"
                />
              </a>

              <a
                href={secondaryCtaHref}
                className="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-full border border-white/18 bg-white/[0.06] px-6 py-2.5 text-[14px] font-semibold text-white/95 backdrop-blur-md transition hover:border-[#7DD3FC]/55 hover:bg-white/[0.12] active:scale-[0.98]"
              >
                <Database className="h-4 w-4 text-[#7DD3FC]" aria-hidden="true" />
                <span>{secondaryCtaLabel}</span>
              </a>

              <a
                href={tertiaryCtaHref}
                className="inline-flex min-h-[44px] items-center gap-1 px-2 text-[13.5px] font-semibold text-[#93C5FD] transition hover:text-white"
              >
                <span>{tertiaryCtaLabel}</span>
                <ArrowUpRight className="h-3.5 w-3.5" aria-hidden="true" />
              </a>
            </motion.div>
          </div>

          {/* RIGHT COLUMN: 3D Cursor-Tilting Layered Glassmorphic Portal Console */}
          <div
            className="relative mx-auto w-full max-w-[580px] lg:col-span-6 lg:max-w-none"
            style={{ perspective: "1200px" }}
          >
            <motion.div
              initial={prefersReduced ? false : { opacity: 0, y: 26, scale: 0.96 }}
              animate={{ opacity: 1, y: 0, scale: 1 }}
              transition={{ duration: 0.72, delay: 0.14, ease: [0.22, 1, 0.36, 1] }}
              style={
                prefersReduced
                  ? undefined
                  : {
                      rotateX: tiltX,
                      rotateY: tiltY,
                      transformStyle: "preserve-3d",
                    }
              }
              className="relative py-6 sm:px-4"
            >
              {/* Soft Ambient Glow Directly Behind Console */}
              <div
                aria-hidden="true"
                className="pointer-events-none absolute inset-6 rounded-[28px] bg-gradient-to-tr from-[#0069A8]/35 via-[#38BDF8]/25 to-[#818CF8]/25 blur-3xl"
              />

              {/* Main Elevated Obsidian-Glass Analytics Console */}
              <div className="relative overflow-hidden rounded-[24px] border border-white/16 bg-[#09152B]/82 p-5 shadow-[0_36px_90px_-24px_rgba(0,0,0,0.82),inset_0_1px_0_rgba(255,255,255,0.14)] backdrop-blur-xl sm:p-6">
                {/* Interactive Cursor Light Sheen Overlay */}
                {!prefersReduced && (
                  <motion.div
                    aria-hidden="true"
                    className="pointer-events-none absolute inset-0"
                    style={{ background: cardSpotlight }}
                  />
                )}

                {/* Console Top Chrome Bar */}
                <div className="relative flex items-center justify-between gap-3 border-b border-white/10 pb-3.5">
                  <div className="flex items-center gap-2.5">
                    <span className="flex gap-1.5" aria-hidden="true">
                      <span className="h-2.5 w-2.5 rounded-full bg-[#38BDF8]/80" />
                      <span className="h-2.5 w-2.5 rounded-full bg-[#60A5FA]/50" />
                      <span className="h-2.5 w-2.5 rounded-full bg-white/20" />
                    </span>
                    <span className="text-xs font-semibold tracking-tight text-slate-200">
                      {consoleTitle}
                    </span>
                  </div>
                  <span className="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/25 bg-emerald-400/12 px-2.5 py-0.5 text-[11px] font-bold text-emerald-300">
                    <span className="h-1.5 w-1.5 rounded-full bg-emerald-300" />
                    {consoleLiveLabel}
                  </span>
                </div>

                {/* Living Hybrid Area-Spline & Rising Columns Visualization */}
                <div className="relative mt-5 rounded-2xl border border-white/8 bg-[#060F22]/70 p-4">
                  <svg
                    viewBox="0 0 420 164"
                    className="h-[155px] w-full overflow-visible sm:h-[172px]"
                    role="img"
                    aria-label="Pratinjau grafik analitik interaktif Satu Data Sistem Informasi UNUSA"
                  >
                    <defs>
                      <linearGradient id="obsAreaGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stopColor="#38BDF8" stopOpacity="0.34" />
                        <stop offset="100%" stopColor="#0284C7" stopOpacity="0" />
                      </linearGradient>
                      <linearGradient id="obsLineGrad" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stopColor="#38BDF8" />
                        <stop offset="55%" stopColor="#7DD3FC" />
                        <stop offset="100%" stopColor="#34D399" />
                      </linearGradient>
                      <linearGradient id="obsBarGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stopColor="#38BDF8" stopOpacity="0.82" />
                        <stop offset="100%" stopColor="#0069A8" stopOpacity="0.22" />
                      </linearGradient>
                    </defs>

                    {/* Subtle Horizontal Grid Hairlines */}
                    {[28, 66, 104, 142].map((gy) => (
                      <line
                        key={gy}
                        x1="8"
                        y1={gy}
                        x2="412"
                        y2={gy}
                        stroke="rgba(148,163,184,0.12)"
                        strokeDasharray={gy === 142 ? undefined : "3 5"}
                      />
                    ))}

                    {/* 8 Subtle Living Data Columns */}
                    {[
                      { x: 24, h: 48, d: 0 },
                      { x: 74, h: 68, d: 0.25 },
                      { x: 124, h: 56, d: 0.5 },
                      { x: 174, h: 86, d: 0.15 },
                      { x: 224, h: 74, d: 0.4 },
                      { x: 274, h: 98, d: 0.65 },
                      { x: 324, h: 90, d: 0.3 },
                      { x: 374, h: 112, d: 0.55 },
                    ].map((col, idx) => (
                      <motion.rect
                        key={idx}
                        x={col.x}
                        y={142 - col.h}
                        width="22"
                        height={col.h}
                        rx="5"
                        fill="url(#obsBarGrad)"
                        style={{ transformBox: "fill-box", transformOrigin: "50% 100%" }}
                        animate={
                          prefersReduced
                            ? undefined
                            : { scaleY: [0.86, 1.06, 0.9, 1, 0.86] }
                        }
                        transition={{
                          duration: 4.2 + idx * 0.25,
                          delay: col.d,
                          repeat: Infinity,
                          ease: "easeInOut",
                        }}
                      />
                    ))}

                    {/* Luminous Area Fill Under Spline */}
                    <path
                      d="M16 116 C64 98, 92 84, 135 90 C180 96, 204 54, 248 62 C292 70, 326 38, 385 26 L404 22 V142 H16 Z"
                      fill="url(#obsAreaGrad)"
                    />

                    {/* Crisp Glowing Trend Spline */}
                    <motion.path
                      d="M16 116 C64 98, 92 84, 135 90 C180 96, 204 54, 248 62 C292 70, 326 38, 385 26 L404 22"
                      fill="none"
                      stroke="url(#obsLineGrad)"
                      strokeWidth="2.8"
                      strokeLinecap="round"
                      initial={prefersReduced ? false : { pathLength: 0 }}
                      animate={{ pathLength: 1 }}
                      transition={{ duration: 1.4, delay: 0.25, ease: [0.22, 1, 0.36, 1] }}
                    />

                    {/* Highlight Anchor Nodes */}
                    {[
                      { cx: 135, cy: 90 },
                      { cx: 248, cy: 62 },
                      { cx: 385, cy: 26 },
                    ].map((pt, idx) => (
                      <g key={idx}>
                        <motion.circle
                          cx={pt.cx}
                          cy={pt.cy}
                          r="8"
                          fill="#38BDF8"
                          animate={
                            prefersReduced
                              ? undefined
                              : { opacity: [0.15, 0.42, 0.15], scale: [0.85, 1.25, 0.85] }
                          }
                          style={{ transformBox: "fill-box", transformOrigin: "50% 50%" }}
                          transition={{
                            duration: 2.8,
                            delay: idx * 0.6,
                            repeat: Infinity,
                            ease: "easeInOut",
                          }}
                        />
                        <circle
                          cx={pt.cx}
                          cy={pt.cy}
                          r="3.8"
                          fill="#FFFFFF"
                          stroke="#0284C7"
                          strokeWidth="2"
                        />
                      </g>
                    ))}
                  </svg>
                </div>

                {/* Clean Bottom Signal Rows Inside Console */}
                <div className="relative mt-4 grid grid-cols-3 gap-2.5">
                  {[
                    { label: "Visualisasi", tone: "from-[#38BDF8] to-[#0069A8]", w: "w-[86%]" },
                    { label: "Dataset", tone: "from-[#34D399] to-[#059669]", w: "w-[74%]" },
                    { label: "Instrumen", tone: "from-[#818CF8] to-[#2563EB]", w: "w-[80%]" },
                  ].map((item) => (
                    <div
                      key={item.label}
                      className="rounded-xl border border-white/8 bg-white/[0.03] px-3 py-2.5"
                    >
                      <p className="text-[11px] font-semibold text-slate-300">
                        {item.label}
                      </p>
                      <div className="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-white/10">
                        <div
                          className={`h-full rounded-full bg-gradient-to-r ${item.tone} ${item.w}`}
                        />
                      </div>
                    </div>
                  ))}
                </div>
              </div>

              {/* Foreground Floating Glass Card 1 (Top-Right): Live Multi-Arc Orbital Ring */}
              <motion.div
                style={prefersReduced ? undefined : { x: fgShiftX, y: fgShiftY }}
                className="pointer-events-none absolute -top-2 right-0 z-20 hidden sm:block lg:-right-3"
              >
                <motion.div
                  animate={prefersReduced ? undefined : { y: [0, -7, 0] }}
                  transition={{ duration: 4.8, repeat: Infinity, ease: "easeInOut" }}
                  className="flex items-center gap-3 rounded-2xl border border-white/18 bg-[#0C1D3B]/90 px-3.5 py-2.5 shadow-[0_22px_44px_-14px_rgba(0,0,0,0.75)] backdrop-blur-xl"
                >
                  <svg width="38" height="38" viewBox="0 0 38 38" className="shrink-0">
                    <circle cx="19" cy="19" r="14" fill="none" stroke="rgba(255,255,255,0.12)" strokeWidth="4" />
                    <motion.circle
                      cx="19"
                      cy="19"
                      r="14"
                      fill="none"
                      stroke="#38BDF8"
                      strokeWidth="4"
                      strokeDasharray="56 88"
                      strokeLinecap="round"
                      style={{ transformBox: "fill-box", transformOrigin: "50% 50%" }}
                      animate={prefersReduced ? undefined : { rotate: [0, 360] }}
                      transition={{ duration: 14, repeat: Infinity, ease: "linear" }}
                    />
                    <circle
                      cx="19"
                      cy="19"
                      r="8.5"
                      fill="none"
                      stroke="#34D399"
                      strokeWidth="3"
                      strokeDasharray="34 54"
                      strokeLinecap="round"
                    />
                  </svg>
                  <div className="pr-1">
                    <p className="flex items-center gap-1 text-[11px] font-bold text-white">
                      <Layers className="h-3 w-3 text-[#7DD3FC]" aria-hidden="true" />
                      <span>SI UNUSA</span>
                    </p>
                    <p className="text-[10.5px] font-medium text-sky-200/80">
                      Terintegrasi
                    </p>
                  </div>
                </motion.div>
              </motion.div>

              {/* Foreground Floating Glass Card 2 (Bottom-Left): Verified CSV & XLSX Pill */}
              <motion.div
                style={prefersReduced ? undefined : { x: fgRevX, y: fgRevY }}
                className="pointer-events-none absolute -bottom-1 left-0 z-20 hidden sm:block lg:-left-4"
              >
                <motion.div
                  animate={prefersReduced ? undefined : { y: [0, 6, 0] }}
                  transition={{ duration: 5.2, delay: 0.6, repeat: Infinity, ease: "easeInOut" }}
                  className="flex items-center gap-2.5 rounded-2xl border border-white/18 bg-[#0C1D3B]/92 px-3.5 py-2.5 shadow-[0_22px_44px_-14px_rgba(0,0,0,0.75)] backdrop-blur-xl"
                >
                  <span className="grid h-8 w-8 place-items-center rounded-xl bg-emerald-400/18 text-emerald-300">
                    <FileSpreadsheet className="h-4 w-4" aria-hidden="true" />
                  </span>
                  <div className="pr-1">
                    <div className="flex items-center gap-1.5">
                      <span className="rounded bg-sky-400/20 px-1.5 py-0.5 text-[10px] font-bold tracking-wider text-[#BAE6FD]">
                        CSV
                      </span>
                      <span className="rounded bg-indigo-400/20 px-1.5 py-0.5 text-[10px] font-bold tracking-wider text-indigo-200">
                        XLSX
                      </span>
                    </div>
                    <p className="mt-1 flex items-center gap-1 text-[10.5px] font-semibold text-emerald-300">
                      <CheckCircle2 className="h-3 w-3" aria-hidden="true" />
                      <span>{verifiedLabel}</span>
                    </p>
                  </div>
                </motion.div>
              </motion.div>
            </motion.div>
          </div>
        </div>
      </div>

      {/* Subtle Scroll Cue at Bottom Edge */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute inset-x-0 bottom-4 z-10 hidden items-center justify-center sm:flex"
      >
        <motion.div
          animate={prefersReduced ? undefined : { y: [0, 4, 0] }}
          transition={{ duration: 2.2, repeat: Infinity, ease: "easeInOut" }}
          className="flex items-center gap-2 text-[11px] font-semibold tracking-[0.14em] text-sky-200/55 uppercase"
        >
          <span>{scrollHintLabel}</span>
          <span className="inline-block h-3.5 w-2 rounded-full border border-sky-200/45 p-[1.5px]">
            <span className="block h-1 w-full rounded-full bg-[#7DD3FC]" />
          </span>
        </motion.div>
      </div>
    </section>
  );
}

export default BerandaHero;
