import React from 'react';
import { createRoot } from 'react-dom/client';
import ScrollAnimatorApp from './ScrollAnimatorApp.jsx';

export function mountReactScrollAnimations(targetEl) {
    const el = targetEl || document.getElementById('sd-react-scroll-root');
    if (!el || el.dataset.reactMounted === 'true') {
        return;
    }
    el.dataset.reactMounted = 'true';

    const root = createRoot(el);
    root.render(<ScrollAnimatorApp />);
}
