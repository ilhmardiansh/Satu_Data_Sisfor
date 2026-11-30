import * as React from 'react';
import { cn } from '@/lib/utils';

const DEFAULT_FALLBACK_SVG =
    'data:image/svg+xml;utf8,' +
    encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 360" fill="none">' +
            '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">' +
            '<stop offset="0%" stop-color="#163B72"/>' +
            '<stop offset="100%" stop-color="#0D1D38"/>' +
            '</linearGradient></defs>' +
            '<rect width="640" height="360" fill="url(#g)"/>' +
            '<circle cx="320" cy="180" r="44" stroke="#74D4FF" stroke-opacity="0.35" stroke-width="2"/>' +
            '<rect x="298" y="162" width="44" height="36" rx="6" stroke="#74D4FF" stroke-opacity="0.7" stroke-width="2.5"/>' +
            '<path d="M306 188l9-10 8 7 11-13 6 16H306z" fill="#74D4FF" fill-opacity="0.65"/>' +
        '</svg>',
    );

export type LazyImageProps = Omit<React.ComponentProps<'img'>, 'src'> & {
    src?: string | null;
    alt: string;
    ratio?: number;
    fallback?: string;
    inView?: boolean;
    containerClassName?: string;
};

export function LazyImage({
    src,
    alt,
    ratio = 16 / 9,
    fallback = DEFAULT_FALLBACK_SVG,
    inView = true,
    className,
    containerClassName,
    loading = 'lazy',
    ...props
}: LazyImageProps) {
    const containerRef = React.useRef<HTMLDivElement | null>(null);
    const [shouldLoad, setShouldLoad] = React.useState(!inView);
    const [loaded, setLoaded] = React.useState(false);
    const [failed, setFailed] = React.useState(!src);

    React.useEffect(() => {
        setFailed(!src);
        setLoaded(false);
    }, [src]);

    React.useEffect(() => {
        if (!inView || shouldLoad) {
            return;
        }
        const el = containerRef.current;
        if (!el || !('IntersectionObserver' in window)) {
            setShouldLoad(true);
            return;
        }
        const observer = new IntersectionObserver(
            (entries) => {
                if (entries.some((entry) => entry.isIntersecting)) {
                    setShouldLoad(true);
                    observer.disconnect();
                }
            },
            { rootMargin: '140px 0px' },
        );
        observer.observe(el);
        return () => observer.disconnect();
    }, [inView, shouldLoad]);

    const resolvedSrc = failed || !src ? fallback : src;

    return (
        <div
            ref={containerRef}
            className={cn(
                'relative w-full overflow-hidden bg-muted',
                containerClassName,
            )}
            style={{ aspectRatio: String(ratio) }}
        >
            {shouldLoad && (
                <img
                    src={resolvedSrc}
                    alt={alt}
                    loading={loading}
                    onLoad={() => setLoaded(true)}
                    onError={() => {
                        if (!failed) {
                            setFailed(true);
                            setLoaded(true);
                        }
                    }}
                    className={cn(
                        'h-full w-full object-cover transition-opacity duration-500',
                        loaded || failed ? 'opacity-100' : 'opacity-0',
                        className,
                    )}
                    {...props}
                />
            )}
        </div>
    );
}
