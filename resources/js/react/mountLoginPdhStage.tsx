import * as React from "react";
import { createRoot } from "react-dom/client";
import LoginPdhStage, { type LoginPdhStageProps } from "@/components/ui/login-pdh-stage";

export function mountLoginPdhStage(targetEl?: HTMLElement | null) {
  const el = targetEl ?? document.getElementById("sd-login-pdh-root");
  if (!el || el.dataset.reactLoginPdhMounted === "true") {
    return;
  }
  el.dataset.reactLoginPdhMounted = "true";

  const props: LoginPdhStageProps = {
    initialMood: el.getAttribute("data-initial-mood") || "idle",
  };

  const root = createRoot(el);
  root.render(
    <React.StrictMode>
      <LoginPdhStage {...props} />
    </React.StrictMode>,
  );
}
