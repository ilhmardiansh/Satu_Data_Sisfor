import * as React from "react";
import { createRoot } from "react-dom/client";
import BerandaHero, { type BerandaHeroProps } from "@/components/ui/beranda-hero";

export function mountBerandaHero(targetEl?: HTMLElement | null) {
  const el = targetEl ?? document.getElementById("sd-beranda-hero-root");
  if (!el || el.dataset.reactHeroMounted === "true") {
    return;
  }
  el.dataset.reactHeroMounted = "true";

  let props: BerandaHeroProps | null = null;
  const raw = el.getAttribute("data-props");
  if (raw) {
    try {
      props = JSON.parse(raw) as BerandaHeroProps;
    } catch {
      props = null;
    }
  }

  if (!props) return;

  const root = createRoot(el);
  root.render(
    <React.StrictMode>
      <BerandaHero {...props} />
    </React.StrictMode>,
  );
}
