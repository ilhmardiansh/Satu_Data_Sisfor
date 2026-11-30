"use client";

import * as React from "react";
import { useEffect, useRef, useState } from "react";
import { AnimatePresence, motion } from "framer-motion";
import {
  Award,
  BookOpen,
  Building2,
  ChevronDown,
  Compass,
  GraduationCap,
  History,
  Newspaper,
  Target,
  Users,
} from "lucide-react";
import { cn } from "@/lib/utils";
import { VariableFontCursorProximity } from "@/registry/default/motion/variable-font-cursor-proximity";

export type ProximitySubIcon =
  | "compass"
  | "newspaper"
  | "award"
  | "users"
  | "book-open"
  | "history"
  | "target"
  | "graduation-cap"
  | "building-2";

export interface ProximitySubItem {
  label: string;
  href: string;
  icon?: ProximitySubIcon;
}

export interface ProximityNavItem {
  key: string;
  label: string;
  href: string;
  active?: boolean;
  submenuLabel?: string;
  children?: ProximitySubItem[];
}

export interface VariableFontCursorProximityNavProps {
  items?: ProximityNavItem[];
  overHero?: boolean;
  transparentLight?: boolean;
  ariaLabel?: string;
  className?: string;
}

const DEFAULT_DEMO_ITEMS: ProximityNavItem[] = [
  { key: "home", label: "Home", href: "#" },
  { key: "work", label: "Work", href: "#" },
  { key: "about", label: "About", href: "#" },
  { key: "contact", label: "Contact", href: "#" },
];

function SubmenuIcon({ icon }: { icon?: ProximitySubIcon }) {
  const cls = "h-4 w-4 shrink-0 text-[#0069A8]";
  switch (icon) {
    case "compass":
      return <Compass className={cls} aria-hidden="true" />;
    case "newspaper":
      return <Newspaper className={cls} aria-hidden="true" />;
    case "award":
      return <Award className={cls} aria-hidden="true" />;
    case "users":
      return <Users className={cls} aria-hidden="true" />;
    case "book-open":
      return <BookOpen className={cls} aria-hidden="true" />;
    case "history":
      return <History className={cls} aria-hidden="true" />;
    case "target":
      return <Target className={cls} aria-hidden="true" />;
    case "graduation-cap":
      return <GraduationCap className={cls} aria-hidden="true" />;
    case "building-2":
      return <Building2 className={cls} aria-hidden="true" />;
    default:
      return null;
  }
}

export function VariableFontCursorProximityNav({
  items,
  overHero = false,
  transparentLight = false,
  ariaLabel = "Menu utama",
  className,
}: VariableFontCursorProximityNavProps) {
  const isDemoMode = !items || items.length === 0;
  const navItems = isDemoMode ? DEFAULT_DEMO_ITEMS : items;
  const containerRef = useRef<HTMLElement>(null);
  const [scrolled, setScrolled] = useState(false);
  const [openKey, setOpenKey] = useState<string | null>(null);

  useEffect(() => {
    if (isDemoMode) return;

    const syncScroll = () => {
      setScrolled(window.scrollY > 36);
    };
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === "Escape") {
        setOpenKey(null);
      }
    };
    const onClickOutside = (e: MouseEvent) => {
      if (
        containerRef.current &&
        e.target instanceof Node &&
        !containerRef.current.contains(e.target)
      ) {
        setOpenKey(null);
      }
    };

    syncScroll();
    window.addEventListener("scroll", syncScroll, { passive: true });
    window.addEventListener("keydown", onKeyDown);
    document.addEventListener("mousedown", onClickOutside);

    return () => {
      window.removeEventListener("scroll", syncScroll);
      window.removeEventListener("keydown", onKeyDown);
      document.removeEventListener("mousedown", onClickOutside);
    };
  }, [isDemoMode]);

  if (isDemoMode) {
    return (
      <nav
        className={cn(
          "flex min-h-50 flex-wrap items-center justify-center gap-10 px-6",
          className,
        )}
        ref={containerRef}
        aria-label={ariaLabel}
      >
        {navItems.map((item) => (
          <a key={item.key} href={item.href}>
            <VariableFontCursorProximity
              className="cursor-pointer text-xl text-muted-foreground transition-colors hover:text-foreground"
              containerRef={containerRef}
              falloff="exponential"
              fromFontVariationSettings="'wght' 300"
              radius={60}
              toFontVariationSettings="'wght' 800"
            >
              {item.label}
            </VariableFontCursorProximity>
          </a>
        ))}
      </nav>
    );
  }

  const onDarkBackdrop = overHero && !scrolled;

  return (
    <nav
      ref={containerRef}
      aria-label={ariaLabel}
      data-transparent-light={transparentLight ? "true" : "false"}
      className={cn(
        "flex flex-1 items-center justify-center gap-6 px-2 xl:gap-8",
        className,
      )}
    >
      {navItems.map((item) => {
        const hasChildren = Boolean(item.children && item.children.length > 0);
        const isActive = Boolean(item.active);
        const isOpen = openKey === item.key;

        const linkColorClass = isActive
          ? onDarkBackdrop
            ? "text-white"
            : "text-[#0069A8]"
          : onDarkBackdrop
            ? "text-white/85 hover:text-white"
            : "text-[#475569] hover:text-[#0F2747]";

        const indicatorClass = onDarkBackdrop
          ? "bg-[#7DD3FC]"
          : "bg-[#0069A8]";

        const fromWght = isActive ? "'wght' 650" : "'wght' 350";
        const toWght = "'wght' 800";

        if (!hasChildren) {
          return (
            <a
              key={item.key}
              href={item.href}
              aria-current={isActive ? "page" : undefined}
              className={cn(
                "group relative inline-flex items-center py-2 text-[14px] whitespace-nowrap transition-colors xl:text-[14.5px]",
                linkColorClass,
              )}
            >
              <VariableFontCursorProximity
                className="cursor-pointer tracking-[-0.01em]"
                containerRef={containerRef}
                falloff="exponential"
                fromFontVariationSettings={fromWght}
                radius={72}
                toFontVariationSettings={toWght}
              >
                {item.label}
              </VariableFontCursorProximity>
              {isActive && (
                <span
                  aria-hidden="true"
                  className={cn(
                    "absolute inset-x-0 -bottom-0.5 h-[2px] rounded-full",
                    indicatorClass,
                  )}
                />
              )}
            </a>
          );
        }

        return (
          <div
            key={item.key}
            className="relative flex items-center"
            onMouseEnter={() => setOpenKey(item.key)}
            onMouseLeave={() => setOpenKey((cur) => (cur === item.key ? null : cur))}
          >
            <div
              className={cn(
                "relative inline-flex items-center gap-1 py-2 text-[14px] whitespace-nowrap transition-colors xl:text-[14.5px]",
                linkColorClass,
              )}
            >
              <a
                href={item.href}
                aria-current={isActive ? "page" : undefined}
                className="inline-flex items-center"
              >
                <VariableFontCursorProximity
                  className="cursor-pointer tracking-[-0.01em]"
                  containerRef={containerRef}
                  falloff="exponential"
                  fromFontVariationSettings={fromWght}
                  radius={72}
                  toFontVariationSettings={toWght}
                >
                  {item.label}
                </VariableFontCursorProximity>
              </a>

              <button
                type="button"
                onClick={() => setOpenKey((cur) => (cur === item.key ? null : item.key))}
                aria-expanded={isOpen}
                aria-label={item.submenuLabel ?? `Submenu ${item.label}`}
                className="grid h-6 w-5 place-items-center rounded-md opacity-80 transition-opacity hover:opacity-100"
              >
                <ChevronDown
                  className={cn(
                    "h-3.5 w-3.5 transition-transform duration-200",
                    isOpen && "rotate-180",
                  )}
                  aria-hidden="true"
                />
              </button>

              {isActive && (
                <span
                  aria-hidden="true"
                  className={cn(
                    "absolute inset-x-0 -bottom-0.5 h-[2px] rounded-full",
                    indicatorClass,
                  )}
                />
              )}
            </div>

            <AnimatePresence>
              {isOpen && item.children && (
                <motion.div
                  initial={{ opacity: 0, y: 6, scale: 0.97 }}
                  animate={{ opacity: 1, y: 0, scale: 1 }}
                  exit={{ opacity: 0, y: 4, scale: 0.97 }}
                  transition={{ duration: 0.14, ease: [0.22, 1, 0.36, 1] }}
                  className="absolute top-full left-1/2 z-50 w-64 -translate-x-1/2 pt-2.5"
                >
                  <div className="rounded-2xl border border-[#0F2747]/10 bg-white/96 p-1.5 shadow-xl shadow-slate-900/12 backdrop-blur-md">
                    {item.children.map((sub) => (
                      <a
                        key={sub.href}
                        href={sub.href}
                        onClick={() => setOpenKey(null)}
                        className="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-[#45556C] transition-colors hover:bg-[#F0F9FF] hover:text-[#0069A8]"
                      >
                        <SubmenuIcon icon={sub.icon} />
                        <span>{sub.label}</span>
                      </a>
                    ))}
                  </div>
                </motion.div>
              )}
            </AnimatePresence>
          </div>
        );
      })}
    </nav>
  );
}

export default VariableFontCursorProximityNav;
