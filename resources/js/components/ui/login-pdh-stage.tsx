"use client";

import * as React from "react";
import { useEffect, useRef } from "react";
import { useAnimationFrame, useReducedMotion } from "framer-motion";

export interface LoginPdhStageProps {
  initialMood?: string;
}

export function LoginPdhStage({ initialMood = "idle" }: LoginPdhStageProps) {
  const prefersReduced = useReducedMotion();
  const stageRef = useRef<HTMLDivElement>(null);

  // Exact SVG user-space skeletal & scene refs (60fps, zero joint detachment)
  const discRef = useRef<SVGCircleElement>(null);
  const orbitRing1Ref = useRef<SVGEllipseElement>(null);
  const orbitRing2Ref = useRef<SVGEllipseElement>(null);
  const packet1Ref = useRef<SVGCircleElement>(null);
  const packet2Ref = useRef<SVGCircleElement>(null);
  const packet3Ref = useRef<SVGCircleElement>(null);

  const upperBodyRef = useRef<SVGGElement>(null);
  const waveShoulderRef = useRef<SVGGElement>(null);
  const waveElbowRef = useRef<SVGGElement>(null);
  const laptopArmRef = useRef<SVGGElement>(null);
  const laptopGlowRef = useRef<SVGPolygonElement>(null);
  const headRef = useRef<SVGGElement>(null);
  const eyesBlinkRef = useRef<SVGGElement>(null);
  const pupilsRef = useRef<SVGGElement>(null);

  const cardBarRef = useRef<SVGGElement>(null);
  const cardFormRef = useRef<SVGGElement>(null);
  const cardNetworkRef = useRef<SVGGElement>(null);
  const cardDonutRef = useRef<SVGGElement>(null);
  const cardDbRef = useRef<SVGGElement>(null);
  const cardTableRef = useRef<SVGGElement>(null);
  const pillBarsRef = useRef<SVGGElement>(null);
  const pillWaveRef = useRef<SVGGElement>(null);

  const liveBar1Ref = useRef<SVGRectElement>(null);
  const liveBar2Ref = useRef<SVGRectElement>(null);
  const liveBar3Ref = useRef<SVGRectElement>(null);
  const liveBar4Ref = useRef<SVGRectElement>(null);
  const donutSweepRef = useRef<SVGCircleElement>(null);
  const netPulseRef = useRef<SVGCircleElement>(null);
  const tableScanRef = useRef<SVGRectElement>(null);
  const eq1Ref = useRef<SVGRectElement>(null);
  const eq2Ref = useRef<SVGRectElement>(null);
  const eq3Ref = useRef<SVGRectElement>(null);
  const eq4Ref = useRef<SVGRectElement>(null);
  const eq5Ref = useRef<SVGRectElement>(null);
  const sparkle1Ref = useRef<SVGPathElement>(null);
  const sparkle2Ref = useRef<SVGPathElement>(null);
  const sparkle3Ref = useRef<SVGPathElement>(null);

  const pointerTargetRef = useRef({ x: 0, y: 0 });
  const pointerSmoothRef = useRef({ x: 0, y: 0 });
  const moodRef = useRef<string>(initialMood);
  const celebrateRef = useRef({ active: true, elapsed: 0 });
  const nodRef = useRef({ active: false, elapsed: 0 });
  const errorShakeRef = useRef({ active: initialMood === "error", elapsed: 0 });
  const elapsedRef = useRef(0);

  useEffect(() => {
    const onMood = (e: Event) => {
      const next = (e as CustomEvent<{ mood?: string }>)?.detail?.mood;
      if (!next) return;
      moodRef.current = next;
      if (next === "ready" || next === "submit") {
        celebrateRef.current = { active: true, elapsed: 0 };
      } else if (next === "error") {
        errorShakeRef.current = { active: true, elapsed: 0 };
      }
    };

    const onType = () => {
      nodRef.current = { active: true, elapsed: 0 };
    };

    const onPointerMove = (e: PointerEvent) => {
      const el = stageRef.current;
      if (!el) return;
      const rect = el.getBoundingClientRect();
      if (!rect.width || !rect.height) return;
      const nx = ((e.clientX - rect.left) / rect.width) * 2 - 1;
      const ny = ((e.clientY - rect.top) / rect.height) * 2 - 1;
      pointerTargetRef.current.x = Math.max(-1, Math.min(1, nx));
      pointerTargetRef.current.y = Math.max(-1, Math.min(1, ny));
    };

    window.addEventListener("login-scene:mood", onMood);
    window.addEventListener("login-scene:type", onType);
    window.addEventListener("pointermove", onPointerMove, { passive: true });

    return () => {
      window.removeEventListener("login-scene:mood", onMood);
      window.removeEventListener("login-scene:type", onType);
      window.removeEventListener("pointermove", onPointerMove);
    };
  }, []);

  useAnimationFrame((_, deltaMs) => {
    if (prefersReduced) return;

    const dt = Math.min(Math.max(deltaMs / 1000, 0.001), 0.05);
    elapsedRef.current += dt;
    const t = elapsedRef.current;
    const mood = moodRef.current;

    const smooth = 1 - Math.exp(-8 * dt);
    pointerSmoothRef.current.x +=
      (pointerTargetRef.current.x - pointerSmoothRef.current.x) * smooth;
    pointerSmoothRef.current.y +=
      (pointerTargetRef.current.y - pointerSmoothRef.current.y) * smooth;
    const px = pointerSmoothRef.current.x;
    const py = pointerSmoothRef.current.y;

    // 1. Soft pastel-sky gradient disc breathing + subtle parallax
    if (discRef.current) {
      const s = 1 + Math.sin(t * 1.15) * 0.022;
      const dx = -px * 7;
      const dy = -py * 4;
      discRef.current.setAttribute(
        "transform",
        `translate(${(270 + dx).toFixed(2)} ${(272 + dy).toFixed(2)}) scale(${s.toFixed(4)}) translate(-270 -272)`,
      );
    }

    // 2. Orbital dashed paths & glowing data packets
    if (orbitRing1Ref.current) {
      orbitRing1Ref.current.setAttribute("stroke-dashoffset", (-t * 15).toFixed(1));
    }
    if (orbitRing2Ref.current) {
      orbitRing2Ref.current.setAttribute("stroke-dashoffset", (t * 11).toFixed(1));
    }

    const setOrbitPoint = (
      el: SVGCircleElement | null,
      angle: number,
      rx: number,
      ry: number,
      tiltDeg: number,
    ) => {
      if (!el) return;
      const lx = Math.cos(angle) * rx;
      const ly = Math.sin(angle) * ry;
      const rad = (tiltDeg * Math.PI) / 180;
      const x = 270 + lx * Math.cos(rad) - ly * Math.sin(rad);
      const y = 272 + lx * Math.sin(rad) + ly * Math.cos(rad);
      el.setAttribute("cx", x.toFixed(1));
      el.setAttribute("cy", y.toFixed(1));
    };

    setOrbitPoint(packet1Ref.current, t * 0.7, 224, 110, -20);
    setOrbitPoint(packet2Ref.current, t * 0.7 + Math.PI, 224, 110, -20);
    setOrbitPoint(packet3Ref.current, -t * 0.52 + 1.0, 212, 130, 25);

    // 3. Mood-responsive character waves, nods, privacy glance & error shake
    const waveCycle = t % 6.0;
    let waveEnv = 0;
    let burstBoost = 0;
    if (celebrateRef.current.active) {
      celebrateRef.current.elapsed += dt;
      const u = celebrateRef.current.elapsed / 1.9;
      if (u >= 1) {
        celebrateRef.current.active = false;
      } else {
        waveEnv = Math.sin(u * Math.PI);
        burstBoost = Math.sin(u * Math.PI);
      }
    } else if (mood === "ready" || mood === "submit") {
      waveEnv = 0.85;
    } else if (waveCycle < 1.9 && mood !== "password") {
      waveEnv = Math.sin((waveCycle / 1.9) * Math.PI);
    }

    let typeNod = 0;
    if (nodRef.current.active) {
      nodRef.current.elapsed += dt;
      const u = nodRef.current.elapsed / 0.28;
      if (u >= 1) {
        nodRef.current.active = false;
      } else {
        typeNod = Math.sin(u * Math.PI) * 2.2;
      }
    }

    let errShake = 0;
    if (errorShakeRef.current.active) {
      errorShakeRef.current.elapsed += dt;
      const u = errorShakeRef.current.elapsed / 0.65;
      if (u >= 1) {
        errorShakeRef.current.active = false;
      } else {
        errShake = Math.sin(u * Math.PI * 5) * (1 - u) * 7.5;
      }
    }

    // Upper body subtle breathing & attentive lean toward right-side form when typing
    const leanDeg = mood === "nim" || mood === "peek" ? 2.2 : mood === "password" ? -2.4 : 0;
    const breathY = Math.sin(t * 1.75) * 2.1 - burstBoost * 3.2;
    const swayDeg = Math.sin(t * 1.05) * 1.0 + px * 1.0 + leanDeg;
    if (upperBodyRef.current) {
      upperBodyRef.current.setAttribute(
        "transform",
        `translate(0 ${breathY.toFixed(2)}) rotate(${swayDeg.toFixed(2)} 270 326)`,
      );
    }

    // Waving Left Arm (viewer right — Shoulder 314,206 -> Elbow 352,200)
    const waveOsc = Math.sin(t * 10.2) * waveEnv;
    const shoulderAngle = -6 * waveEnv + waveOsc * 3.5;
    const elbowAngle = -10 * waveEnv + waveOsc * 16.5;
    if (waveShoulderRef.current) {
      waveShoulderRef.current.setAttribute(
        "transform",
        `rotate(${shoulderAngle.toFixed(2)} 314 206)`,
      );
    }
    if (waveElbowRef.current) {
      waveElbowRef.current.setAttribute(
        "transform",
        `rotate(${elbowAngle.toFixed(2)} 352 200)`,
      );
    }

    // Laptop-holding Right Arm (viewer left — Shoulder 226,206)
    if (laptopArmRef.current) {
      const lapAngle = Math.sin(t * 2.6) * 1.3 + typeNod * 0.4;
      laptopArmRef.current.setAttribute(
        "transform",
        `rotate(${lapAngle.toFixed(2)} 226 206)`,
      );
    }
    if (laptopGlowRef.current) {
      const glowOp = 0.16 + Math.sin(t * 3.2) * 0.08 + burstBoost * 0.12;
      laptopGlowRef.current.setAttribute("opacity", glowOp.toFixed(3));
    }

    // Head tilt + mood reaction anchored at neck (270, 184)
    if (headRef.current) {
      const moodHeadTilt =
        mood === "nim"
          ? 3.5
          : mood === "peek"
            ? 5.0
            : mood === "password"
              ? -6.5
              : 0;
      const headRot = Math.sin(t * 1.3) * 1.6 + px * 2.4 + moodHeadTilt + errShake;
      const nodY = Math.sin(t * 8.0) * burstBoost * 1.5 + typeNod;
      headRef.current.setAttribute(
        "transform",
        `translate(0 ${nodY.toFixed(2)}) rotate(${headRot.toFixed(2)} 270 184)`,
      );
    }

    // Eye blink (gently squinted/looking away on password privacy!)
    if (eyesBlinkRef.current) {
      const blinkCycle = t % 4.1;
      let sy = 1;
      if (mood === "password") {
        sy = 0.14; // Politely closes eyes while password is typed!
      } else if (blinkCycle > 3.84 && blinkCycle < 4.06) {
        const p = (blinkCycle - 3.84) / 0.22;
        sy = Math.max(0.08, 1 - Math.sin(p * Math.PI) * 0.92);
      }
      eyesBlinkRef.current.setAttribute(
        "transform",
        `translate(0 139) scale(1 ${sy.toFixed(3)}) translate(0 -139)`,
      );
    }

    // Pupils look toward right-side form on nim/peek, away left on password, follow cursor on idle
    if (pupilsRef.current) {
      const lookX =
        mood === "nim" || mood === "peek"
          ? 2.5
          : mood === "password"
            ? -2.6
            : px * 2.2;
      const lookY = mood === "nim" ? 0.6 : mood === "password" ? -1.4 : py * 1.3;
      pupilsRef.current.setAttribute(
        "transform",
        `translate(${lookX.toFixed(2)} ${lookY.toFixed(2)})`,
      );
    }

    // 4. Floating 2D Satu Data Cards
    const setFloat = (
      el: SVGGElement | null,
      ampY: number,
      speed: number,
      phase: number,
      baseRot: number,
      rotAmp: number,
      cx: number,
      cy: number,
      pxMul: number,
      pyMul: number,
    ) => {
      if (!el) return;
      const y = Math.sin(t * speed + phase) * ampY + py * pyMul - burstBoost * 5.5;
      const x = px * pxMul;
      const rot = baseRot + Math.cos(t * (speed * 0.85) + phase) * rotAmp;
      el.setAttribute(
        "transform",
        `translate(${x.toFixed(2)} ${y.toFixed(2)}) rotate(${rot.toFixed(2)} ${cx} ${cy})`,
      );
    };

    setFloat(cardBarRef.current, 8.0, 1.35, 0.0, -5, 2.5, 48, 34, -12, -8);
    setFloat(cardFormRef.current, 8.5, 1.25, 1.2, 5.5, 2.4, 48, 36, 10, -9);
    setFloat(cardNetworkRef.current, 7.5, 1.45, 2.1, -3, 3.8, 42, 42, -9, 7);
    setFloat(cardDonutRef.current, 7.0, 1.38, 0.7, 4, 2.8, 42, 34, 13, -7);
    setFloat(cardDbRef.current, 6.5, 1.5, 1.7, -6, 2.6, 38, 36, 10, 8);
    setFloat(cardTableRef.current, 7.5, 1.3, 2.8, 6, 2.5, 46, 34, -10, 8);
    setFloat(pillBarsRef.current, 5.0, 1.6, 0.5, 0, 1.4, 36, 18, 8, 5);
    setFloat(pillWaveRef.current, 5.5, 1.45, 1.9, 0, 1.4, 38, 16, -8, -5);

    const setBar = (el: SVGRectElement | null, baseY: number, s: number) => {
      if (!el) return;
      el.setAttribute(
        "transform",
        `translate(0 ${baseY}) scale(1 ${s.toFixed(3)}) translate(0 ${-baseY})`,
      );
    };
    setBar(liveBar1Ref.current, 56, 0.78 + Math.sin(t * 2.4) * 0.24);
    setBar(liveBar2Ref.current, 56, 0.9 + Math.sin(t * 2.1 + 1.0) * 0.2);
    setBar(liveBar3Ref.current, 56, 0.82 + Math.sin(t * 2.6 + 2.0) * 0.24);
    setBar(liveBar4Ref.current, 56, 0.92 + Math.sin(t * 1.9 + 3.0) * 0.18);

    setBar(eq1Ref.current, 28, 0.65 + Math.sin(t * 3.1) * 0.35);
    setBar(eq2Ref.current, 28, 0.8 + Math.sin(t * 2.8 + 0.9) * 0.3);
    setBar(eq3Ref.current, 28, 0.7 + Math.sin(t * 3.4 + 1.8) * 0.35);
    setBar(eq4Ref.current, 28, 0.85 + Math.sin(t * 2.6 + 2.5) * 0.28);
    setBar(eq5Ref.current, 28, 0.68 + Math.sin(t * 3.0 + 3.2) * 0.32);

    if (donutSweepRef.current) {
      const deg = (t * 32) % 360;
      donutSweepRef.current.setAttribute("transform", `rotate(${deg.toFixed(1)} 42 34)`);
    }

    if (netPulseRef.current) {
      const u = (t * 0.7) % 1;
      netPulseRef.current.setAttribute("cx", (22 + u * 40).toFixed(1));
      netPulseRef.current.setAttribute("cy", (24 + u * 34).toFixed(1));
    }

    if (tableScanRef.current) {
      const rowStep = Math.floor((t * 1.1) % 3);
      tableScanRef.current.setAttribute("y", String(26 + rowStep * 12));
    }

    const setSparkle = (el: SVGPathElement | null, cx: number, cy: number, phase: number) => {
      if (!el) return;
      const s = 0.78 + Math.sin(t * 2.9 + phase) * 0.3 + burstBoost * 0.25;
      const op = Math.min(1, 0.45 + Math.sin(t * 2.9 + phase) * 0.45 + burstBoost * 0.3);
      el.setAttribute(
        "transform",
        `translate(${cx} ${cy}) scale(${s.toFixed(3)}) translate(${-cx} ${-cy})`,
      );
      el.setAttribute("opacity", op.toFixed(3));
    };
    setSparkle(sparkle1Ref.current, 162, 86, 0);
    setSparkle(sparkle2Ref.current, 376, 134, 1.3);
    setSparkle(sparkle3Ref.current, 140, 412, 2.4);
  });

  const triggerCelebrate = () => {
    celebrateRef.current = { active: true, elapsed: 0 };
  };

  return (
    <div
      ref={stageRef}
      onClick={triggerCelebrate}
      title="Klik untuk animasi interaktif"
      className="relative flex h-full w-full cursor-pointer items-center justify-center"
    >
      <svg
        viewBox="0 0 540 540"
        className="h-full w-full max-w-[500px] overflow-visible select-none"
        role="img"
        aria-label="Ilustrasi animasi mahasiswa Sistem Informasi UNUSA berseragam PDH memegang laptop dikelilingi elemen Satu Data"
      >
        <defs>
          <linearGradient id="lpDiscGrad" x1="12%" y1="8%" x2="88%" y2="92%">
            <stop offset="0%" stopColor="#E0F2FE" />
            <stop offset="44%" stopColor="#BAE6FD" />
            <stop offset="78%" stopColor="#93C5FD" />
            <stop offset="100%" stopColor="#DBEAFE" />
          </linearGradient>
          <linearGradient id="lpPdhNavy" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" stopColor="#243B70" />
            <stop offset="100%" stopColor="#16274F" />
          </linearGradient>
          <linearGradient id="lpPdhSky" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" stopColor="#A6C4F0" />
            <stop offset="100%" stopColor="#82A7E0" />
          </linearGradient>
          <linearGradient id="lpPants" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" stopColor="#2F3D66" />
            <stop offset="100%" stopColor="#1E2847" />
          </linearGradient>
          <linearGradient id="lpSkin" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" stopColor="#FDE2CF" />
            <stop offset="100%" stopColor="#F4BE9E" />
          </linearGradient>
          <linearGradient id="lpHair" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stopColor="#202D52" />
            <stop offset="100%" stopColor="#0F172A" />
          </linearGradient>
          <linearGradient id="lpLaptop" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stopColor="#38BDF8" />
            <stop offset="100%" stopColor="#0284C7" />
          </linearGradient>
          <linearGradient id="lpLaptopBeam" x1="0%" y1="100%" x2="100%" y2="0%">
            <stop offset="0%" stopColor="#38BDF8" stopOpacity="0.45" />
            <stop offset="100%" stopColor="#7DD3FC" stopOpacity="0" />
          </linearGradient>
          <linearGradient id="lpCard" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stopColor="#FFFFFF" />
            <stop offset="100%" stopColor="#F4F9FF" />
          </linearGradient>
          <filter id="lpCardShadow" x="-30%" y="-30%" width="160%" height="160%">
            <feDropShadow dx="0" dy="10" stdDeviation="9" floodColor="#0F2747" floodOpacity="0.14" />
          </filter>
          <filter id="lpCharShadow" x="-25%" y="-15%" width="150%" height="140%">
            <feDropShadow dx="0" dy="12" stdDeviation="10" floodColor="#0F2747" floodOpacity="0.18" />
          </filter>
        </defs>

        {/* Soft Pastel Gradient Disc Behind Character */}
        <circle ref={discRef} cx="270" cy="272" r="174" fill="url(#lpDiscGrad)" opacity="0.88" />

        {/* Orbital Dashed Data Streams & Moving Packets (Tuned for Crisp White Canvas) */}
        <g>
          <ellipse
            ref={orbitRing1Ref}
            cx="270"
            cy="272"
            rx="224"
            ry="110"
            transform="rotate(-20 270 272)"
            fill="none"
            stroke="rgba(0,105,168,0.22)"
            strokeWidth="1.4"
            strokeDasharray="6 9"
          />
          <ellipse
            ref={orbitRing2Ref}
            cx="270"
            cy="272"
            rx="212"
            ry="130"
            transform="rotate(25 270 272)"
            fill="none"
            stroke="rgba(0,105,168,0.16)"
            strokeWidth="1.25"
            strokeDasharray="4 10"
          />

          <circle ref={packet1Ref} cx="478" cy="196" r="5.5" fill="#0EA5E9" />
          <circle ref={packet2Ref} cx="62" cy="348" r="4.5" fill="#0284C7" />
          <circle ref={packet3Ref} cx="364" cy="154" r="4.8" fill="#0069A8" />

          <path
            ref={sparkle1Ref}
            d="M162 76 L165 83.2 L172 86 L165 88.8 L162 96 L159 88.8 L152 86 L159 83.2 Z"
            fill="#0EA5E9"
          />
          <path
            ref={sparkle2Ref}
            d="M376 125 L378.5 131.5 L385 134 L378.5 136.5 L376 143 L373.5 136.5 L367 134 L373.5 131.5 Z"
            fill="#38BDF8"
          />
          <path
            ref={sparkle3Ref}
            d="M140 403 L142.5 409.5 L149 412 L142.5 414.5 L140 421 L137.5 414.5 L131 412 L137.5 409.5 Z"
            fill="#0069A8"
          />
        </g>

        {/* Soft Ground Contact Shadow Below Sneakers */}
        <ellipse cx="270" cy="491" rx="70" ry="11" fill="#0F2747" opacity="0.14" />

        {/* Full-Body Animated 2D Vector Student in PDH Sistem Informasi UNUSA */}
        <g filter="url(#lpCharShadow)">
          <g>
            {/* Left Leg */}
            <path d="M236 322 H265 L259 462 H234 Z" fill="url(#lpPants)" />
            <path d="M242 326 L239 456" stroke="rgba(148,163,184,0.2)" strokeWidth="4" strokeLinecap="round" />
            <rect x="232" y="454" width="29" height="9" rx="4" fill="#1E2847" />
            <rect x="238" y="462" width="17" height="10" rx="3" fill="#CBD5E1" />
            <path d="M214 484 C214 473, 224 468, 236 468 H256 C260 468, 261 474, 261 484 Z" fill="#2563EB" />
            <path d="M234 468 L244 468 L242 475 L233 475 Z" fill="#6EE7B7" />
            <path d="M225 473 H233 M223 477 H231" stroke="#E0F2FE" strokeWidth="2.2" strokeLinecap="round" />
            <rect x="211" y="481" width="52" height="8" rx="4" fill="#BAE6FD" />

            {/* Right Leg */}
            <path d="M275 322 H304 L306 462 H281 Z" fill="url(#lpPants)" />
            <path d="M286 326 L288 456" stroke="rgba(148,163,184,0.18)" strokeWidth="4" strokeLinecap="round" />
            <rect x="279" y="454" width="29" height="9" rx="4" fill="#1E2847" />
            <rect x="285" y="462" width="17" height="10" rx="3" fill="#CBD5E1" />
            <path d="M279 484 C279 474, 281 468, 287 468 H307 C318 468, 326 473, 326 484 Z" fill="#2563EB" />
            <path d="M294 468 L304 468 L306 475 L296 475 Z" fill="#6EE7B7" />
            <path d="M306 473 H314 M308 477 H316" stroke="#E0F2FE" strokeWidth="2.2" strokeLinecap="round" />
            <rect x="277" y="481" width="52" height="8" rx="4" fill="#BAE6FD" />
          </g>

          {/* Breathing Upper Body Group */}
          <g ref={upperBodyRef}>
            {/* Waving Left Arm (Viewer Right — Shoulder 314,206 -> Elbow 352,200) */}
            <g ref={waveShoulderRef}>
              <circle cx="314" cy="206" r="14" fill="url(#lpPdhNavy)" />
              <path
                d="M314 206 Q334 206, 352 200"
                fill="none"
                stroke="url(#lpPdhNavy)"
                strokeWidth="24"
                strokeLinecap="round"
              />
              {/* Sistem Informasi Green-Cyan 'S' Patch */}
              <g transform="translate(331, 203) rotate(-8)">
                <circle cx="0" cy="0" r="8.5" fill="#0F2347" stroke="#7DD3FC" strokeWidth="1.2" />
                <path
                  d="M3 -3.5 C1 -5.2, -3.5 -4.5, -3 -2 C-2.5 0.5, 3 0, 3.2 2.5 C3.4 4.8, -1.5 5.2, -3.5 3.5"
                  fill="none"
                  stroke="#34D399"
                  strokeWidth="2.2"
                  strokeLinecap="round"
                />
              </g>
              <path d="M346 190 L351 211" stroke="#15244A" strokeWidth="6.5" strokeLinecap="round" />

              <g ref={waveElbowRef}>
                <circle cx="352" cy="200" r="8.5" fill="url(#lpSkin)" />
                <path
                  d="M352 200 Q361 180, 366 158"
                  fill="none"
                  stroke="url(#lpSkin)"
                  strokeWidth="14.5"
                  strokeLinecap="round"
                />
                <g transform="translate(362, 169) rotate(14)">
                  <rect x="-8" y="-3.5" width="16" height="7" rx="3" fill="#0F172A" />
                  <rect x="-4" y="-4.5" width="8" height="9" rx="2.2" fill="#1E293B" stroke="#38BDF8" strokeWidth="1" />
                </g>
                <g transform="translate(368, 146) rotate(12)">
                  <rect x="-9" y="-9" width="18" height="18" rx="8" fill="url(#lpSkin)" />
                  <rect x="-9.5" y="-19" width="4.2" height="13" rx="2.1" fill="url(#lpSkin)" transform="rotate(-12 -7 -9)" />
                  <rect x="-4.5" y="-23" width="4.4" height="16" rx="2.2" fill="url(#lpSkin)" transform="rotate(-3 -2 -9)" />
                  <rect x="0.8" y="-24" width="4.4" height="17" rx="2.2" fill="url(#lpSkin)" transform="rotate(4 3 -9)" />
                  <rect x="5.8" y="-20" width="4.2" height="14" rx="2.1" fill="url(#lpSkin)" transform="rotate(13 8 -9)" />
                  <rect x="-15" y="-4" width="10" height="4.6" rx="2.3" fill="url(#lpSkin)" transform="rotate(28 -9 -2)" />
                </g>
              </g>
            </g>

            {/* PDH Sistem Informasi UNUSA Shirt Torso */}
            <g>
              <path
                d="M220 206 C220 191, 238 184, 270 184 C302 184, 320 191, 320 206 L317 328 C317 333, 312 336, 306 336 H234 C228 336, 223 333, 223 328 Z"
                fill="url(#lpPdhNavy)"
              />
              <path d="M222 214 L227 332" stroke="rgba(255,255,255,0.06)" strokeWidth="4" strokeLinecap="round" />
              <path d="M318 214 L313 332" stroke="rgba(10,18,40,0.35)" strokeWidth="5" strokeLinecap="round" />
              <path d="M254 184 H286 L270 208 Z" fill="#1E293B" />

              {/* Center Placket Stripe */}
              <rect x="264.5" y="198" width="11" height="138" rx="2" fill="url(#lpPdhSky)" />
              <circle cx="270" cy="222" r="1.5" fill="#1E315E" opacity="0.65" />
              <circle cx="270" cy="248" r="1.5" fill="#1E315E" opacity="0.65" />
              <circle cx="270" cy="274" r="1.5" fill="#1E315E" opacity="0.65" />
              <circle cx="270" cy="300" r="1.5" fill="#1E315E" opacity="0.65" />

              {/* Pointed Sky Collar */}
              <path
                d="M255 182 L239 204 L263 210 L269 194 Z"
                fill="url(#lpPdhSky)"
                stroke="#6C93D1"
                strokeWidth="1"
                strokeLinejoin="round"
              />
              <path
                d="M285 182 L301 204 L277 210 L271 194 Z"
                fill="url(#lpPdhSky)"
                stroke="#6C93D1"
                strokeWidth="1"
                strokeLinejoin="round"
              />

              {/* Left Chest Pocket with Light Periwinkle Trim */}
              <g transform="translate(282, 228)">
                <path
                  d="M0 0 H28 V24 C28 28, 24 31, 14 31 C4 31, 0 28, 0 24 Z"
                  fill="#192B56"
                  stroke="#2B4480"
                  strokeWidth="1.2"
                />
                <rect x="0" y="0" width="28" height="6.5" rx="2" fill="url(#lpPdhSky)" />
              </g>

              {/* Right Chest Name Tag */}
              <g transform="translate(232, 229)">
                <rect width="24" height="7" rx="2" fill="rgba(255,255,255,0.9)" />
                <rect x="3" y="2.5" width="18" height="2" rx="1" fill="#1E315E" opacity="0.65" />
              </g>
            </g>

            {/* Right Arm Holding Open Cyan Laptop */}
            <g ref={laptopArmRef}>
              <circle cx="226" cy="206" r="14" fill="url(#lpPdhNavy)" />
              <path
                d="M226 206 C210 218, 202 238, 207 256"
                fill="none"
                stroke="url(#lpPdhNavy)"
                strokeWidth="24"
                strokeLinecap="round"
              />
              {/* Indonesian Flag Patch (Merah Putih) */}
              <g transform="translate(205, 222) rotate(-14)">
                <rect width="14" height="5" rx="1" fill="#DC2626" />
                <rect y="5" width="14" height="5" rx="1" fill="#FFFFFF" />
              </g>
              <path d="M196 254 L217 256" stroke="#15244A" strokeWidth="6.5" strokeLinecap="round" />

              <path
                d="M207 256 Q216 276, 244 274"
                fill="none"
                stroke="url(#lpSkin)"
                strokeWidth="14.5"
                strokeLinecap="round"
              />

              <polygon
                ref={laptopGlowRef}
                points="190,224 252,226 272,174 176,178"
                fill="url(#lpLaptopBeam)"
                opacity="0.2"
              />

              <g transform="translate(172, 220)">
                <path
                  d="M4 0 L68 0 C72 0, 74 3, 75 7 L83 46 L14 46 L2 7 C1 3, 2 0, 4 0 Z"
                  fill="url(#lpLaptop)"
                  stroke="#7DD3FC"
                  strokeWidth="1.2"
                />
                <polygon points="42,15 49,19 49,27 42,31 35,27 35,19" fill="#FFFFFF" opacity="0.95" />
                <rect x="13" y="45" width="96" height="7" rx="3.5" fill="#0369A1" />
                <rect x="16" y="45" width="90" height="3.5" rx="1.75" fill="#38BDF8" />
              </g>

              <g transform="translate(232, 272)">
                <rect x="-10" y="-6" width="22" height="12" rx="6" fill="url(#lpSkin)" />
                <rect x="-12" y="-8" width="6" height="9" rx="3" fill="url(#lpSkin)" />
                <rect x="-5" y="-9" width="6" height="9" rx="3" fill="url(#lpSkin)" />
                <rect x="2" y="-8" width="6" height="8" rx="3" fill="url(#lpSkin)" />
              </g>
            </g>

            {/* Neck + Chin Shadow */}
            <path d="M260 165 H280 V188 C280 194, 260 194, 260 188 Z" fill="url(#lpSkin)" />
            <path
              d="M260 167 C264 176, 276 176, 280 167 V175 C276 181, 264 181, 260 175 Z"
              fill="#E5A27C"
              opacity="0.65"
            />

            {/* Expressive Head */}
            <g ref={headRef}>
              <g fill="url(#lpHair)">
                <circle cx="246" cy="116" r="18" />
                <circle cx="264" cy="103" r="20" />
                <circle cx="285" cy="107" r="19" />
                <circle cx="298" cy="122" r="15" />
                <circle cx="242" cy="130" r="13" />
              </g>

              <circle cx="238" cy="141" r="7.5" fill="#F2BA9A" />
              <circle cx="302" cy="141" r="7.5" fill="#F2BA9A" />

              <path
                d="M240 130 C240 105, 300 105, 300 130 C300 154, 288 175, 270 175 C252 175, 240 154, 240 130 Z"
                fill="url(#lpSkin)"
              />

              <g fill="url(#lpHair)">
                <circle cx="250" cy="112" r="14" />
                <circle cx="268" cy="106" r="16" />
                <circle cx="286" cy="112" r="14" />
                <path d="M292 118 C298 124, 300 134, 297 142 C294 134, 291 127, 286 122 Z" />
                <path d="M248 118 C242 124, 240 134, 243 142 C246 134, 249 127, 254 122 Z" />
              </g>
              <path
                d="M256 98 C266 93, 278 94, 286 100"
                fill="none"
                stroke="rgba(186,230,253,0.34)"
                strokeWidth="2.5"
                strokeLinecap="round"
              />

              <ellipse cx="251" cy="150" rx="6" ry="3.2" fill="#F49D8E" fillOpacity="0.45" />
              <ellipse cx="289" cy="150" rx="6" ry="3.2" fill="#F49D8E" fillOpacity="0.45" />

              <path d="M250 128 Q257 125 264 128" fill="none" stroke="#1E293B" strokeWidth="2.4" strokeLinecap="round" />
              <path d="M276 128 Q283 125 290 128" fill="none" stroke="#1E293B" strokeWidth="2.4" strokeLinecap="round" />

              <g ref={eyesBlinkRef}>
                <g ref={pupilsRef}>
                  <circle cx="257" cy="139" r="3.6" fill="#0F172A" />
                  <circle cx="258.3" cy="137.7" r="1.2" fill="#FFFFFF" />
                  <circle cx="283" cy="139" r="3.6" fill="#0F172A" />
                  <circle cx="284.3" cy="137.7" r="1.2" fill="#FFFFFF" />
                </g>
              </g>

              <path d="M270 142 V148 Q270 150 267.5 150" fill="none" stroke="#D99B7A" strokeWidth="1.8" strokeLinecap="round" />
              <path d="M261 156 Q270 165 279 156 Z" fill="#B4463C" />
              <path d="M263.5 156.5 Q270 159 276.5 156.5" fill="none" stroke="#FFFFFF" strokeWidth="2.2" strokeLinecap="round" />
            </g>
          </g>
        </g>

        {/* 6 Floating Living 2D Satu Data Cards (Crisp Light-Mode Borders) */}
        <g transform="translate(24, 46)">
          <g ref={cardBarRef} filter="url(#lpCardShadow)">
            <rect width="96" height="68" rx="16" fill="url(#lpCard)" stroke="#DBEAFE" strokeWidth="1.2" />
            <rect x="12" y="11" width="32" height="5" rx="2.5" fill="#CBD5E1" />
            <circle cx="82" cy="13.5" r="3.8" fill="#10B981" />
            <rect ref={liveBar1Ref} x="14" y="34" width="12" height="22" rx="4" fill="#7DD3FC" />
            <rect ref={liveBar2Ref} x="32" y="26" width="12" height="30" rx="4" fill="#0069A8" />
            <rect ref={liveBar3Ref} x="50" y="31" width="12" height="25" rx="4" fill="#0EA5E9" />
            <rect ref={liveBar4Ref} x="68" y="21" width="12" height="35" rx="4" fill="#10B981" />
          </g>
        </g>

        <g transform="translate(414, 44)">
          <g ref={cardFormRef} filter="url(#lpCardShadow)">
            <rect width="96" height="72" rx="16" fill="url(#lpCard)" stroke="#DBEAFE" strokeWidth="1.2" />
            <path d="M0 16 C0 7.2 7.2 0 16 0 H80 C88.8 0 96 7.2 96 16 V19 H0 Z" fill="#0069A8" />
            <circle cx="14" cy="9.5" r="2.5" fill="#BAE6FD" />
            <circle cx="23" cy="9.5" r="2.5" fill="#7DD3FC" />
            <circle cx="17" cy="33" r="5.5" fill="#D1FAE5" />
            <path d="M14.3 33 L16.2 34.8 L19.8 31.2" fill="none" stroke="#059669" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
            <rect x="28" y="30.5" width="52" height="5" rx="2.5" fill="#CBD5E1" />
            <circle cx="17" cy="48" r="5.5" fill="#D1FAE5" />
            <path d="M14.3 48 L16.2 49.8 L19.8 46.2" fill="none" stroke="#059669" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
            <rect x="28" y="45.5" width="40" height="5" rx="2.5" fill="#94A3B8" />
            <circle cx="17" cy="61.5" r="5" fill="#E0F2FE" />
            <circle cx="17" cy="61.5" r="2.3" fill="#00A6F4" />
            <rect x="28" y="59" width="46" height="5" rx="2.5" fill="#E2E8F0" />
          </g>
        </g>

        <g transform="translate(14, 212)">
          <g ref={cardNetworkRef} filter="url(#lpCardShadow)">
            <rect width="84" height="84" rx="20" fill="#0F2347" stroke="#BAE6FD" strokeWidth="1.4" />
            <g stroke="#38BDF8" strokeWidth="2" strokeOpacity="0.65">
              <line x1="22" y1="24" x2="62" y2="22" />
              <line x1="22" y1="24" x2="24" y2="62" />
              <line x1="22" y1="24" x2="62" y2="58" />
              <line x1="62" y1="22" x2="62" y2="58" />
              <line x1="24" y1="62" x2="62" y2="58" />
              <line x1="62" y1="22" x2="24" y2="62" />
            </g>
            <circle cx="22" cy="24" r="7" fill="#67E8F9" />
            <circle cx="62" cy="22" r="6" fill="#7DD3FC" />
            <circle cx="24" cy="62" r="6" fill="#38BDF8" />
            <circle cx="62" cy="58" r="7.5" fill="#34D399" />
            <circle ref={netPulseRef} cx="42" cy="41" r="4" fill="#FFFFFF" />
          </g>
        </g>

        <g transform="translate(432, 224)">
          <g ref={cardDonutRef} filter="url(#lpCardShadow)">
            <rect width="84" height="68" rx="16" fill="url(#lpCard)" stroke="#DBEAFE" strokeWidth="1.2" />
            <circle cx="42" cy="34" r="18" fill="none" stroke="#E0F2FE" strokeWidth="7.5" />
            <circle ref={donutSweepRef} cx="42" cy="34" r="18" fill="none" stroke="#0069A8" strokeWidth="7.5" strokeDasharray="58 114" strokeLinecap="round" />
            <circle cx="42" cy="34" r="18" fill="none" stroke="#34D399" strokeWidth="7.5" strokeDasharray="24 114" strokeDashoffset="-64" strokeLinecap="round" />
            <circle cx="42" cy="34" r="18" fill="none" stroke="#FB923C" strokeWidth="7.5" strokeDasharray="16 114" strokeDashoffset="-94" strokeLinecap="round" />
          </g>
        </g>

        <g transform="translate(30, 368)">
          <g ref={cardDbRef} filter="url(#lpCardShadow)">
            <rect width="76" height="72" rx="18" fill="url(#lpCard)" stroke="#DBEAFE" strokeWidth="1.2" />
            <path d="M18 39 V51 C18 54.5 27 57.5 38 57.5 C49 57.5 58 54.5 58 51 V39" fill="#182654" />
            <ellipse cx="38" cy="39" rx="20" ry="6.2" fill="#0284C7" />
            <path d="M18 26 V39 C18 42.5 27 45.5 38 45.5 C49 45.5 58 42.5 58 39 V26" fill="#0069A8" />
            <ellipse cx="38" cy="26" rx="20" ry="6.4" fill="#38BDF8" />
            <circle cx="48" cy="34" r="2.2" fill="#6EE7B7" />
            <circle cx="48" cy="47" r="2.2" fill="#6EE7B7" />
          </g>
        </g>

        <g transform="translate(414, 372)">
          <g ref={cardTableRef} filter="url(#lpCardShadow)">
            <rect width="94" height="68" rx="16" fill="url(#lpCard)" stroke="#DBEAFE" strokeWidth="1.2" />
            <path d="M0 16 C0 7.2 7.2 0 16 0 H78 C86.8 0 94 7.2 94 16 V19 H0 Z" fill="#00A6F4" />
            <rect ref={tableScanRef} x="8" y="26" width="78" height="10" rx="4" fill="#DBEAFE" />
            <g fill="#94A3B8" opacity="0.72">
              <rect x="13" y="29" width="20" height="4" rx="2" fill="#0069A8" />
              <rect x="38" y="29" width="22" height="4" rx="2" />
              <rect x="65" y="29" width="16" height="4" rx="2" fill="#10B981" />
              <rect x="13" y="41" width="18" height="4" rx="2" />
              <rect x="38" y="41" width="24" height="4" rx="2" />
              <rect x="65" y="41" width="14" height="4" rx="2" fill="#0EA5E9" />
              <rect x="13" y="53" width="22" height="4" rx="2" />
              <rect x="38" y="53" width="18" height="4" rx="2" />
              <rect x="65" y="53" width="16" height="4" rx="2" fill="#38BDF8" />
            </g>
          </g>
        </g>

        <g transform="translate(106, 308)">
          <g ref={pillBarsRef} filter="url(#lpCardShadow)">
            <rect width="74" height="36" rx="18" fill="#0F2347" stroke="#BAE6FD" strokeWidth="1.2" />
            <rect ref={eq1Ref} x="15" y="16" width="6" height="12" rx="3" fill="#67E8F9" />
            <rect ref={eq2Ref} x="25" y="10" width="6" height="18" rx="3" fill="#38BDF8" />
            <rect ref={eq3Ref} x="35" y="14" width="6" height="14" rx="3" fill="#0EA5E9" />
            <rect ref={eq4Ref} x="45" y="8" width="6" height="20" rx="3" fill="#34D399" />
            <rect ref={eq5Ref} x="55" y="15" width="6" height="13" rx="3" fill="#7DD3FC" />
          </g>
        </g>

        <g transform="translate(362, 148)">
          <g ref={pillWaveRef} filter="url(#lpCardShadow)">
            <rect width="78" height="32" rx="16" fill="#0F2347" stroke="#BAE6FD" strokeWidth="1.2" />
            <circle cx="15" cy="16" r="4" fill="#34D399" />
            <path
              d="M25 22 L35 16 L44 19 L55 11 L66 13"
              fill="none"
              stroke="#67E8F9"
              strokeWidth="2.4"
              strokeLinecap="round"
              strokeLinejoin="round"
            />
          </g>
        </g>
      </svg>
    </div>
  );
}

export default LoginPdhStage;
