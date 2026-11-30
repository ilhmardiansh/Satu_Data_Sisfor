import * as React from 'react';
import { motion, useReducedMotion } from 'framer-motion';
import { ArrowRight } from 'lucide-react';
import { cn } from '@/lib/utils';
import { FullWidthDivider } from '@/components/ui/blogs-3-utils/full-width-divider';
import { LazyImage } from '@/components/ui/lazy-image';

export type BlogType = {
    title: string;
    href: string;
    description: string;
    author: string;
    createdAt: string;
    readTime: string;
    image: string;
    badge?: string;
};

export type BlogsSectionProps = {
    heading?: string;
    subheading?: string;
    eyebrow?: string;
    allHref?: string;
    allLabel?: string;
    emptyText?: string;
    allTopicsLabel?: string;
    byPrefix?: string;
    blogs?: BlogType[];
};

const defaultBlogs: BlogType[] = [
    {
        title: 'Design Systems That Scale',
        href: '#',
        description:
            'Learn how to build and maintain scalable design systems that empower teams to move faster while staying consistent.',
        image:
            'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=960&q=80',
        createdAt: '2025-08-25',
        author: 'Ava Mitchell',
        readTime: '7 min read',
    },
    {
        title: 'The Psychology of Color in UI',
        href: '#',
        description:
            'Explore how different colors influence user perception, emotion, and conversion in digital product design.',
        image:
            'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=960&q=80',
        createdAt: '2025-07-14',
        author: 'Liam Carter',
        readTime: '5 min read',
    },
    {
        title: 'Microinteractions That Delight',
        href: '#',
        description:
            'Discover how subtle animations and interactions can enhance usability and bring joy to your users.',
        image:
            'https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3?auto=format&fit=crop&w=960&q=80',
        createdAt: '2025-06-30',
        author: 'Sophia Kim',
        readTime: '6 min read',
    },
];

export function BlogsSection({
    heading = 'Kabar Prodi',
    subheading = 'Berita terkini, riset dosen, dan kegiatan akademik Sistem Informasi UNUSA.',
    eyebrow,
    allHref,
    allLabel = 'Semua Berita',
    emptyText = 'Belum ada berita prodi yang diterbitkan.',
    allTopicsLabel = 'Semua Topik',
    byPrefix = 'oleh',
    blogs = defaultBlogs,
}: BlogsSectionProps) {
    const prefersReducedMotion = useReducedMotion();
    const [selectedTopic, setSelectedTopic] = React.useState<string>('all');

    const topics = React.useMemo(() => {
        const seen = new Set<string>();
        blogs.forEach((b) => {
            const tag = b.badge?.trim();
            if (tag) seen.add(tag);
        });
        return Array.from(seen);
    }, [blogs]);

    const visibleBlogs = React.useMemo(() => {
        if (selectedTopic === 'all') {
            return blogs;
        }
        return blogs.filter((b) => b.badge === selectedTopic);
    }, [blogs, selectedTopic]);

    return (
        <div className="mx-auto w-full max-w-5xl grow">
            <div className="flex flex-col gap-4 px-4 py-7 md:flex-row md:items-end md:justify-between md:px-6">
                <div className="space-y-1.5">
                    {eyebrow && (
                        <p className="text-[11.5px] font-bold tracking-[0.18em] text-[#0069A8] uppercase">
                            {eyebrow}
                        </p>
                    )}
                    <h2 className="text-2xl font-semibold tracking-tight text-[#0F2747] md:text-3xl">
                        {heading}
                    </h2>
                    {subheading && (
                        <p className="max-w-xl text-sm text-muted-foreground md:text-base">
                            {subheading}
                        </p>
                    )}
                </div>

                {allHref && (
                    <a
                        href={allHref}
                        className="inline-flex min-h-[40px] shrink-0 items-center gap-2 self-start rounded-full border border-[#0069A8]/30 bg-white px-4 py-2 text-xs font-semibold text-[#0F2747] transition-colors hover:border-[#0069A8] hover:bg-[#0069A8] hover:text-white md:self-auto"
                    >
                        <span>{allLabel}</span>
                        <ArrowRight className="h-3.5 w-3.5" aria-hidden="true" />
                    </a>
                )}
            </div>

            <FullWidthDivider contained={true} />

            {topics.length > 1 && (
                <div
                    className="flex flex-wrap items-center gap-2 px-4 pt-4 md:px-6"
                    role="tablist"
                    aria-label={allTopicsLabel}
                >
                    <button
                        type="button"
                        role="tab"
                        aria-selected={selectedTopic === 'all'}
                        onClick={() => setSelectedTopic('all')}
                        className={cn(
                            'inline-flex min-h-[34px] items-center gap-1.5 rounded-full border px-3.5 text-xs font-semibold transition-colors',
                            selectedTopic === 'all'
                                ? 'border-[#0069A8] bg-[#0069A8] text-white'
                                : 'border-[#0F2747]/15 bg-white text-[#334155] hover:border-[#0069A8] hover:text-[#0069A8]',
                        )}
                    >
                        <span>{allTopicsLabel}</span>
                        <span className="tabular-nums opacity-80">{blogs.length}</span>
                    </button>
                    {topics.map((topic) => {
                        const active = selectedTopic === topic;
                        const count = blogs.filter((b) => b.badge === topic).length;
                        return (
                            <button
                                key={topic}
                                type="button"
                                role="tab"
                                aria-selected={active}
                                onClick={() => setSelectedTopic(topic)}
                                className={cn(
                                    'inline-flex min-h-[34px] items-center gap-1.5 rounded-full border px-3.5 text-xs font-semibold transition-colors',
                                    active
                                        ? 'border-[#0069A8] bg-[#0069A8] text-white'
                                        : 'border-[#0F2747]/15 bg-white text-[#334155] hover:border-[#0069A8] hover:text-[#0069A8]',
                                )}
                            >
                                <span>{topic}</span>
                                <span className="tabular-nums opacity-80">{count}</span>
                            </button>
                        );
                    })}
                </div>
            )}

            {visibleBlogs.length === 0 ? (
                <div className="mx-4 my-6 rounded-xl border border-dashed border-border bg-white/70 p-8 text-center text-sm text-muted-foreground md:mx-6">
                    {emptyText}
                </div>
            ) : (
                <div className="z-10 grid gap-1 p-4 md:grid-cols-2 lg:grid-cols-3">
                    {visibleBlogs.map((blog, idx) => (
                        <motion.div
                            key={`${blog.href}-${blog.title}`}
                            initial={prefersReducedMotion ? false : { opacity: 0, y: 18 }}
                            whileInView={{ opacity: 1, y: 0 }}
                            viewport={{ once: true, amount: 0.15 }}
                            transition={{
                                duration: 0.45,
                                delay: prefersReducedMotion ? 0 : Math.min(idx * 0.05, 0.25),
                                ease: [0.22, 1, 0.36, 1],
                            }}
                        >
                            <BlogCard byPrefix={byPrefix} {...blog} />
                        </motion.div>
                    ))}
                </div>
            )}
        </div>
    );
}

export function BlogCard({
    title,
    description,
    createdAt,
    readTime,
    image,
    author,
    byPrefix = 'by',
    badge,
    className,
    ...props
}: React.ComponentProps<'a'> &
    BlogType & {
        byPrefix?: string;
    }) {
    return (
        <a
            className={cn(
                'group flex h-full flex-col gap-2.5 rounded-lg p-3 transition-colors hover:bg-muted/70 active:bg-muted',
                className,
            )}
            {...props}
        >
            <LazyImage
                alt={title}
                className="transition-all duration-500 group-hover:scale-105"
                containerClassName="cn-rounded shadow-md outline outline-offset-3 outline-border/50"
                inView={true}
                ratio={16 / 9}
                src={image}
            />
            <div className="space-y-1.5 px-1.5 pb-1.5">
                <div className="flex flex-wrap items-center gap-2 text-[11px] text-muted-foreground group-hover:text-foreground sm:text-xs">
                    {badge && (
                        <>
                            <span className="font-semibold text-[#0069A8]">{badge}</span>
                            <div className="size-1 rounded-full bg-muted-foreground/60" />
                        </>
                    )}
                    <p>
                        {byPrefix} {author}
                    </p>
                    {createdAt && (
                        <>
                            <div className="size-1 rounded-full bg-muted-foreground/60" />
                            <p>{createdAt}</p>
                        </>
                    )}
                    {readTime && (
                        <>
                            <div className="size-1 rounded-full bg-muted-foreground/60" />
                            <p>{readTime}</p>
                        </>
                    )}
                </div>
                <h3 className="line-clamp-2 text-base font-semibold leading-snug text-[#0F2747] group-hover:text-[#0069A8] sm:text-lg">
                    {title}
                </h3>
                {description && (
                    <p className="line-clamp-3 text-sm leading-relaxed text-muted-foreground group-active:text-foreground">
                        {description}
                    </p>
                )}
            </div>
        </a>
    );
}

export default BlogsSection;
