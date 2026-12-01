import * as React from "react";
import { createRoot } from "react-dom/client";
import SiteFooter, { type SiteFooterProps } from "@/components/ui/site-footer";

export function mountSiteFooter(targetEl?: HTMLElement | null) {
  const el = targetEl ?? document.getElementById("sd-site-footer-root");
  if (!el || el.dataset.reactFooterMounted === "true") {
    return;
  }
  el.dataset.reactFooterMounted = "true";

  const raw = el.getAttribute("data-props");
  if (!raw) return;

  let props: SiteFooterProps | null = null;
  try {
    props = JSON.parse(raw) as SiteFooterProps;
  } catch {
    props = null;
  }

  if (!props) return;

  const root = createRoot(el);
  root.render(
    <React.StrictMode>
      <SiteFooter {...props} />
    </React.StrictMode>,
  );
}
