import * as React from "react";
import { createRoot } from "react-dom/client";
import VariableFontCursorProximityNav, {
  type VariableFontCursorProximityNavProps,
} from "@/components/ui/m-variable-font-cursor-proximity-3";

export function mountNavbarProximity(targetEl?: HTMLElement | null) {
  const el = targetEl ?? document.getElementById("sd-navbar-proximity-root");
  if (!el || el.dataset.reactNavMounted === "true") {
    return;
  }
  el.dataset.reactNavMounted = "true";

  let props: VariableFontCursorProximityNavProps = {};
  const raw = el.getAttribute("data-props");
  if (raw) {
    try {
      props = JSON.parse(raw) as VariableFontCursorProximityNavProps;
    } catch {
      props = {};
    }
  }

  const root = createRoot(el);
  root.render(
    <React.StrictMode>
      <VariableFontCursorProximityNav {...props} />
    </React.StrictMode>,
  );
}
