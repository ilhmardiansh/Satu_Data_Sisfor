import * as React from "react";
import { createRoot } from "react-dom/client";
import WaliGreetingBanner, {
  type WaliGreetingBannerProps,
} from "@/components/ui/wali-greeting-banner";

export function mountWaliGreeting(targetEl?: HTMLElement | null) {
  const el = targetEl ?? document.getElementById("sd-wali-greeting-root");
  if (!el || el.dataset.reactGreetingMounted === "true") {
    return;
  }
  el.dataset.reactGreetingMounted = "true";

  let props: WaliGreetingBannerProps | null = null;
  const raw = el.getAttribute("data-props");
  if (raw) {
    try {
      props = JSON.parse(raw) as WaliGreetingBannerProps;
    } catch {
      props = null;
    }
  }

  if (!props) return;

  const root = createRoot(el);
  root.render(
    <React.StrictMode>
      <WaliGreetingBanner {...props} />
    </React.StrictMode>,
  );
}
