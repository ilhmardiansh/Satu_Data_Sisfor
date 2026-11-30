"use client";

import * as React from "react";
import { forwardRef, useEffect, useMemo, useRef } from "react";
import { useAnimationFrame } from "framer-motion";
import { cn } from "@/lib/utils";

type FalloffType = "linear" | "exponential" | "gaussian";

export interface VariableFontCursorProximityProps
  extends Omit<React.HTMLAttributes<HTMLSpanElement>, "children"> {
  children?: React.ReactNode;
  label?: string;
  fromFontVariationSettings: string;
  toFontVariationSettings: string;
  containerRef: React.RefObject<HTMLElement | null>;
  radius?: number;
  falloff?: FalloffType;
}

interface ParsedAxis {
  axis: string;
  fromValue: number;
  toValue: number;
}

function parseVariationSettings(settingsStr: string): Map<string, number> {
  const map = new Map<string, number>();
  const regex = /['"]([a-zA-Z0-9]{4})['"]\s+([+-]?\d*\.?\d+)/g;
  let match: RegExpExecArray | null = regex.exec(settingsStr);
  while (match !== null) {
    const axis = match[1];
    const value = Number.parseFloat(match[2]);
    if (Number.isFinite(value)) {
      map.set(axis, value);
    }
    match = regex.exec(settingsStr);
  }
  return map;
}

function extractText(node: React.ReactNode, fallback?: string): string {
  if (typeof fallback === "string") return fallback;
  if (typeof node === "string" || typeof node === "number") return String(node);
  if (Array.isArray(node)) {
    return node.map((child) => extractText(child)).join("");
  }
  return "";
}

function calculateFalloff(
  distance: number,
  radius: number,
  falloff: FalloffType,
): number {
  const norm = Math.min(Math.max(1 - distance / Math.max(radius, 1), 0), 1);
  switch (falloff) {
    case "exponential":
      return norm ** 2;
    case "gaussian":
      return Math.exp(-((distance / Math.max(radius / 2, 1)) ** 2) / 2);
    case "linear":
    default:
      return norm;
  }
}

export const VariableFontCursorProximity = forwardRef<
  HTMLSpanElement,
  VariableFontCursorProximityProps
>(function VariableFontCursorProximity(
  {
    children,
    label,
    fromFontVariationSettings,
    toFontVariationSettings,
    containerRef,
    radius = 60,
    falloff = "linear",
    className,
    style,
    ...props
  },
  ref,
) {
  const text = useMemo(() => extractText(children, label), [children, label]);
  const words = useMemo(() => text.split(" "), [text]);

  const letterRefs = useRef<(HTMLSpanElement | null)[]>([]);
  const currentWeightsRef = useRef<number[]>([]);
  const pointerRef = useRef<{ x: number; y: number; active: boolean }>({
    x: 0,
    y: 0,
    active: false,
  });
  const reducedMotionRef = useRef(false);

  const parsedSettings = useMemo<ParsedAxis[]>(() => {
    const fromMap = parseVariationSettings(fromFontVariationSettings);
    const toMap = parseVariationSettings(toFontVariationSettings);

    return Array.from(fromMap.entries()).map(([axis, fromValue]) => ({
      axis,
      fromValue,
      toValue: toMap.get(axis) ?? fromValue,
    }));
  }, [fromFontVariationSettings, toFontVariationSettings]);

  useEffect(() => {
    const mq = window.matchMedia("(prefers-reduced-motion: reduce)");
    reducedMotionRef.current = mq.matches;
    const onMotionChange = (e: MediaQueryListEvent) => {
      reducedMotionRef.current = e.matches;
      if (e.matches) {
        letterRefs.current.forEach((letterEl) => {
          if (letterEl) {
            letterEl.style.fontVariationSettings = fromFontVariationSettings;
          }
        });
      }
    };
    mq.addEventListener("change", onMotionChange);

    const updatePosition = (clientX: number, clientY: number) => {
      const container = containerRef.current;
      if (!container) return;
      const rect = container.getBoundingClientRect();
      const pad = radius + 24;
      const inside =
        clientX >= rect.left - pad &&
        clientX <= rect.right + pad &&
        clientY >= rect.top - pad &&
        clientY <= rect.bottom + pad;

      pointerRef.current.x = clientX - rect.left;
      pointerRef.current.y = clientY - rect.top;
      pointerRef.current.active = inside;
    };

    const onMouseMove = (e: MouseEvent) => {
      updatePosition(e.clientX, e.clientY);
    };

    const onTouchMove = (e: TouchEvent) => {
      const touch = e.touches[0];
      if (touch) {
        updatePosition(touch.clientX, touch.clientY);
      }
    };

    const onPointerLeave = () => {
      pointerRef.current.active = false;
    };

    window.addEventListener("mousemove", onMouseMove, { passive: true });
    window.addEventListener("touchmove", onTouchMove, { passive: true });
    window.addEventListener("blur", onPointerLeave);
    document.addEventListener("mouseleave", onPointerLeave);

    return () => {
      mq.removeEventListener("change", onMotionChange);
      window.removeEventListener("mousemove", onMouseMove);
      window.removeEventListener("touchmove", onTouchMove);
      window.removeEventListener("blur", onPointerLeave);
      document.removeEventListener("mouseleave", onPointerLeave);
    };
  }, [containerRef, fromFontVariationSettings, radius]);

  useAnimationFrame((_, delta) => {
    if (reducedMotionRef.current || parsedSettings.length === 0) return;
    const container = containerRef.current;
    if (!container) return;

    const containerRect = container.getBoundingClientRect();
    const { x, y, active } = pointerRef.current;
    const dt = Math.min(Math.max(delta / 1000, 0.001), 0.05);
    const smoothing = 1 - Math.exp(-16 * dt);

    letterRefs.current.forEach((letterEl, idx) => {
      if (!letterEl) return;

      let targetFactor = 0;
      if (active) {
        const rect = letterEl.getBoundingClientRect();
        const centerX = rect.left + rect.width / 2 - containerRect.left;
        const centerY = rect.top + rect.height / 2 - containerRect.top;
        const distance = Math.hypot(x - centerX, y - centerY);

        if (distance < radius) {
          targetFactor = calculateFalloff(distance, radius, falloff);
        }
      }

      const prev = currentWeightsRef.current[idx] ?? 0;
      const next =
        Math.abs(targetFactor - prev) < 0.002
          ? targetFactor
          : prev + (targetFactor - prev) * smoothing;

      if (Math.abs(next - prev) < 0.0005 && next === targetFactor) {
        return;
      }

      currentWeightsRef.current[idx] = next;

      const settings = parsedSettings
        .map(({ axis, fromValue, toValue }) => {
          const val = fromValue + (toValue - fromValue) * next;
          return `'${axis}' ${val.toFixed(1)}`;
        })
        .join(", ");

      letterEl.style.fontVariationSettings = settings;
    });
  });

  let globalIndex = 0;

  return (
    <span
      ref={ref}
      className={cn("inline-flex items-baseline", className)}
      style={{ fontVariationSettings: fromFontVariationSettings, ...style }}
      {...props}
    >
      <span className="sr-only">{text}</span>
      <span aria-hidden="true" className="inline">
        {words.map((word, wordIdx) => (
          <span
            key={`${word}-${wordIdx}`}
            className="inline-block whitespace-nowrap"
          >
            {Array.from(word).map((char) => {
              const currentIndex = globalIndex;
              globalIndex += 1;
              return (
                <span
                  key={currentIndex}
                  ref={(el) => {
                    letterRefs.current[currentIndex] = el;
                  }}
                  style={{ fontVariationSettings: fromFontVariationSettings }}
                  className="inline-block"
                >
                  {char}
                </span>
              );
            })}
            {wordIdx < words.length - 1 && (
              <span className="inline-block">&nbsp;</span>
            )}
          </span>
        ))}
      </span>
    </span>
  );
});

export default VariableFontCursorProximity;
