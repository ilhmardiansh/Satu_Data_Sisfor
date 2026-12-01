"use client";

import * as React from "react";
import { useEffect, useRef, useState } from "react";
import {
  motion,
  type MotionValue,
  useReducedMotion,
  useScroll,
  useSpring,
  useTransform,
} from "framer-motion";

export interface SiteFooterLink {
  label: string;
  href?: string;
}

export interface SiteFooterColumn {
  heading: string;
  items: SiteFooterLink[];
}

export interface SiteFooterProps {
  homeHref: string;
  logoSrc: string;
  brandTitle: string;
  tagline: string;
  copyrightText: string;
  navAriaLabel: string;
  columns: SiteFooterColumn[];
}

function AnimatedFooterItem({
  item,
  colIndex,
  itemIndex,
  progress,
  useScrollMotion,
}: {
  item: SiteFooterLink;
  colIndex: number;
  itemIndex: number;
  progress: MotionValue<number>;
  useScrollMotion: boolean;
}) {
  const start = Math.min(0.1 + colIndex * 0.08 + itemIndex * 0.045, 0.5);
  const end = Math.min(start + 0.38, 0.92);
  const y = useTransform(progress, [start, end], [18, 0]);
  const opacity = useTransform(progress, [start, end], [0, 1]);

  if (!item.href) {
    return (
      <motion.li
        style={useScrollMotion ? { y, opacity } : undefined}
        className="text-[13.5px] leading-relaxed font-medium text-[#475569]"
      >
        {item.label}
      </motion.li>
    );
  }

  return (
    <motion.li style={useScrollMotion ? { y, opacity } : undefined}>
      <a
        href={item.href}
        className="group relative inline-flex py-0.5 text-[13.5px] font-semibold text-[#0F2747] transition-all duration-200 hover:translate-x-0.5 hover:text-[#0069A8] focus-visible:rounded focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]"
      >
        <span>{item.label}</span>
        <span
          aria-hidden="true"
          className="absolute inset-x-0 -bottom-0.5 h-px origin-left scale-x-0 bg-[#0069A8]/65 transition-transform duration-200 group-hover:scale-x-100"
        />
      </a>
    </motion.li>
  );
}

function AnimatedFooterColumn({
  column,
  colIndex,
  progress,
  useScrollMotion,
}: {
  column: SiteFooterColumn;
  colIndex: number;
  progress: MotionValue<number>;
  useScrollMotion: boolean;
}) {
  const headStart = Math.min(0.06 + colIndex * 0.08, 0.42);
  const headEnd = Math.min(headStart + 0.36, 0.85);
  const headY = useTransform(progress, [headStart, headEnd], [16, 0]);
  const headOpacity = useTransform(progress, [headStart, headEnd], [0, 1]);

  return (
    <div className="min-w-0">
      <motion.p
        style={useScrollMotion ? { y: headY, opacity: headOpacity } : undefined}
        className="text-[12.5px] font-medium text-[#64748B]"
      >
        {column.heading}
      </motion.p>
      <ul className="mt-3.5 space-y-2.5">
        {column.items.map((item, idx) => (
          <AnimatedFooterItem
            key={`${column.heading}-${item.label}-${idx}`}
            item={item}
            colIndex={colIndex}
            itemIndex={idx}
            progress={progress}
            useScrollMotion={useScrollMotion}
          />
        ))}
      </ul>
    </div>
  );
}

export function SiteFooter({
  homeHref,
  logoSrc,
  brandTitle,
  tagline,
  copyrightText,
  navAriaLabel,
  columns,
}: SiteFooterProps) {
  const prefersReduced = useReducedMotion() ?? false;
  const footerRef = useRef<HTMLElement>(null);
  const [nonScrollable, setNonScrollable] = useState(false);

  useEffect(() => {
    const checkScrollable = () => {
      const docHeight = document.documentElement.scrollHeight;
      const winHeight = window.innerHeight;
      setNonScrollable(docHeight <= winHeight + 40);
    };

    checkScrollable();
    window.addEventListener("resize", checkScrollable, { passive: true });
    const ro = new ResizeObserver(checkScrollable);
    ro.observe(document.body);

    return () => {
      window.removeEventListener("resize", checkScrollable);
      ro.disconnect();
    };
  }, []);

  const { scrollYProgress } = useScroll({
    target: footerRef,
    offset: ["start end", "end end"],
  });

  const smoothProgress = useSpring(scrollYProgress, {
    stiffness: 130,
    damping: 26,
    mass: 0.35,
  });

  // Scroll-linked top & bottom blue-to-white gradient lines + brand block entrance
  const topLineScaleX = useTransform(smoothProgress, [0, 0.68], [0.12, 1]);
  const topLineOpacity = useTransform(smoothProgress, [0, 0.45], [0.3, 1]);

  const bottomLineScaleX = useTransform(smoothProgress, [0.22, 0.92], [0.12, 1]);
  const bottomLineOpacity = useTransform(smoothProgress, [0.22, 0.72], [0.25, 1]);

  const brandY = useTransform(smoothProgress, [0, 0.56], [20, 0]);
  const brandOpacity = useTransform(smoothProgress, [0, 0.52], [0, 1]);

  const tagY = useTransform(smoothProgress, [0.08, 0.64], [18, 0]);
  const tagOpacity = useTransform(smoothProgress, [0.08, 0.6], [0, 1]);

  const copyY = useTransform(smoothProgress, [0.18, 0.74], [16, 0]);
  const copyOpacity = useTransform(smoothProgress, [0.18, 0.7], [0, 1]);

  const useScrollMotion = !prefersReduced && !nonScrollable;

  return (
    <footer
      ref={footerRef}
      data-site-footer="animated"
      className="relative overflow-hidden bg-gradient-to-b from-white via-[#F4F8FD] to-[#EDF4FC] text-[#475569]"
    >
      {/* Top Blue-to-White Gradient Line */}
      <motion.div
        aria-hidden="true"
        style={
          useScrollMotion
            ? { scaleX: topLineScaleX, opacity: topLineOpacity }
            : undefined
        }
        className="h-[2px] w-full origin-center bg-[linear-gradient(90deg,#FFFFFF_0%,#BAE6FD_22%,#0069A8_50%,#BAE6FD_78%,#FFFFFF_100%)]"
      />

      <div className="mx-auto w-full max-w-[1280px] px-5 py-11 sm:px-8 sm:py-12 lg:px-12">
        <div className="grid grid-cols-1 gap-10 md:grid-cols-12 md:gap-8">
          {/* Left Minimal Brand, Tagline & Copyright */}
          <div className="md:col-span-5">
            <motion.div
              style={
                useScrollMotion
                  ? { y: brandY, opacity: brandOpacity }
                  : undefined
              }
            >
              <a
                href={homeHref}
                className="group inline-flex items-center gap-2.5 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069A8]"
              >
                <img
                  src={logoSrc}
                  alt="Logo Satu Data Sistem Informasi UNUSA"
                  width={30}
                  height={30}
                  className="h-[30px] w-[30px] shrink-0 object-contain transition-transform duration-200 group-hover:scale-105"
                />
                <span className="text-[15.5px] font-extrabold tracking-tight text-[#0F2747]">
                  {brandTitle}
                </span>
              </a>
            </motion.div>

            <motion.p
              style={
                useScrollMotion
                  ? { y: tagY, opacity: tagOpacity }
                  : undefined
              }
              className="mt-3 max-w-[270px] text-[13px] leading-relaxed text-[#64748B]"
            >
              {tagline}
            </motion.p>

            <motion.p
              style={
                useScrollMotion
                  ? { y: copyY, opacity: copyOpacity }
                  : undefined
              }
              className="mt-5 text-[12px] tabular-nums text-[#64748B]"
            >
              {copyrightText}
            </motion.p>
          </div>

          {/* Right Clean 3-Column Links */}
          <nav
            aria-label={navAriaLabel}
            className="grid grid-cols-2 gap-x-8 gap-y-8 sm:grid-cols-3 md:col-span-7 md:pl-8"
          >
            {columns.map((column, idx) => (
              <AnimatedFooterColumn
                key={column.heading}
                column={column}
                colIndex={idx}
                progress={smoothProgress}
                useScrollMotion={useScrollMotion}
              />
            ))}
          </nav>
        </div>
      </div>

      {/* Bottom Blue-to-White Gradient Line */}
      <motion.div
        aria-hidden="true"
        style={
          useScrollMotion
            ? { scaleX: bottomLineScaleX, opacity: bottomLineOpacity }
            : undefined
        }
        className="h-[2px] w-full origin-center bg-[linear-gradient(90deg,#FFFFFF_0%,#BAE6FD_22%,#0069A8_50%,#BAE6FD_78%,#FFFFFF_100%)]"
      />
    </footer>
  );
}

export default SiteFooter;
