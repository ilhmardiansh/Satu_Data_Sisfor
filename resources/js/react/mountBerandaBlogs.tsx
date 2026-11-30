import * as React from 'react';
import { createRoot } from 'react-dom/client';
import BlogsSection, { type BlogsSectionProps } from '@/components/ui/blogs-3';

export function mountBerandaBlogs(targetEl?: HTMLElement | null) {
    const el = targetEl ?? document.getElementById('sd-beranda-blogs-root');
    if (!el || el.dataset.reactBlogsMounted === 'true') {
        return;
    }
    el.dataset.reactBlogsMounted = 'true';

    let props: BlogsSectionProps = {};
    const raw = el.getAttribute('data-props');
    if (raw) {
        try {
            props = JSON.parse(raw) as BlogsSectionProps;
        } catch {
            props = {};
        }
    }

    const root = createRoot(el);
    root.render(
        <React.StrictMode>
            <BlogsSection {...props} />
        </React.StrictMode>,
    );
}
