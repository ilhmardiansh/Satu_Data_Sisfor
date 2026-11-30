import type * as React from 'react';
import { cn } from '@/lib/utils';

type DividerProps = React.ComponentProps<'div'> & {
    contained?: boolean;
    position?: 'top' | 'bottom';
};

export function FullWidthDivider({
    className,
    contained = false,
    position,
    ...props
}: DividerProps) {
    return (
        <div
            aria-hidden="true"
            className={cn(
                'h-px bg-border',
                contained
                    ? 'w-full'
                    : 'pointer-events-none relative left-1/2 w-screen -translate-x-1/2',
                position && 'pointer-events-none absolute right-0 left-0',
                position === 'top' && '-top-px',
                position === 'bottom' && '-bottom-px',
                className,
            )}
            {...props}
        />
    );
}
