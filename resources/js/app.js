import { gformStudio } from './gform-studio.js';
import { publicGFormRunner, submissionFixEditor } from './gform-runner.js';

window.gformStudio = gformStudio;
window.publicGFormRunner = publicGFormRunner;
window.submissionFixEditor = submissionFixEditor;

document.addEventListener('alpine:init', () => {
    if (window.Alpine?.data) {
        window.Alpine.data('gformStudio', gformStudio);
        window.Alpine.data('publicGFormRunner', publicGFormRunner);
        window.Alpine.data('submissionFixEditor', submissionFixEditor);
    }
});

const palettes = {
    sky: ['#0069a8', '#00a6f4', '#74d4ff', '#182654', '#0284c7', '#64748b'],
    blue: ['#182654', '#1e3575', '#0069a8', '#00a6f4', '#74d4ff', '#64748b'],
    indigo: ['#4338ca', '#6366f1', '#818cf8', '#312e81', '#a5b4fc', '#64748b'],
    cyan: ['#0e7490', '#06b6d4', '#22d3ee', '#164e63', '#67e8f9', '#64748b'],
    teal: ['#0f766e', '#14b8a6', '#2dd4bf', '#134e4a', '#5eead4', '#64748b'],
    violet: ['#6d28d9', '#8b5cf6', '#a78bfa', '#4c1d95', '#c4b5fd', '#64748b'],
};

const kinds = [
    ['number', 'Angka'],
    ['donut', 'Donat'],
    ['pie', 'Pai'],
    ['bar', 'Batang'],
    ['hbar', 'Horizontal'],
    ['line', 'Garis'],
    ['area', 'Area'],
    ['radar', 'Radar'],
];

function escapeAttr(val) {
    return String(val ?? '')
        .replace(/&/g, '&amp;')
        .replace(/"/g, '&quot;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}

function parseNum(v) {
    if (typeof v === 'number') return Number.isFinite(v) ? v : null;
    if (v === null || v === undefined) return null;
    const t = String(v).replace(/rp|\s|%/gi, '');
    if (!/^-?[\d.,]+$/.test(t)) return null;
    let normalized;
    if (/,\d{1,2}$/.test(t)) {
        normalized = t.replace(/\./g, '').replace(',', '.');
    } else if (/^-?[\d,]*\.\d{1,2}$/.test(t)) {
        normalized = t.replace(/,/g, '');
    } else {
        normalized = t.replace(/[.,]/g, '');
    }
    const n = Number(normalized);
    return Number.isFinite(n) ? n : null;
}

function numericCols(rows, cols) {
    if (!Array.isArray(rows) || !rows.length || !Array.isArray(cols)) return [];
    return cols
        .map((_, i) => i)
        .filter((i) => rows.every((r) => parseNum(r[i]) !== null));
}

function isNaLike(v) {
    if (v === null || v === undefined) return true;
    const clean = String(v).trim().toLowerCase();
    if (!clean || clean === '-' || clean === 'n/a' || clean === 'na' || clean === 'null' || clean === 'tidak berlaku (n/a)' || clean === 'kosong (missing)') {
        return true;
    }
    return clean.startsWith('n/a') || clean.startsWith('tidak berlaku');
}

function series(rows, labelCol, valueCol) {
    if (!Array.isArray(rows)) return [];
    return rows.map((r) => ({
        n: String(r[labelCol] ?? ''),
        v: parseNum(r[valueCol]) ?? 0,
    }));
}

function buildSeries(rows, labelCol, valueCol, aggregation = 'auto', excludeNa = true) {
    if (!Array.isArray(rows) || !rows.length) return [];

    const lCol = Number(labelCol) || 0;
    const vCol = Number(valueCol);
    const agg = aggregation || (vCol < 0 ? 'count' : 'auto');

    if (Number.isNaN(vCol) || vCol < 0 || agg === 'count') {
        const counts = new Map();
        rows.forEach((r) => {
            const rawLabel = r?.[lCol];
            let label;
            if (isNaLike(rawLabel)) {
                if (excludeNa) return;
                label = 'Tidak diisi / N/A';
            } else {
                label = String(rawLabel).trim();
            }
            counts.set(label, (counts.get(label) || 0) + 1);
        });
        return Array.from(counts.entries())
            .map(([n, v], idx) => ({ n, v, idx }))
            .sort((a, b) => (b.v === a.v ? a.idx - b.idx : b.v - a.v))
            .map(({ n, v }) => ({ n, v }));
    }

    const pairs = [];
    rows.forEach((r) => {
        const rawLabel = r?.[lCol];
        const rawVal = r?.[vCol];
        if (excludeNa && (isNaLike(rawLabel) || isNaLike(rawVal))) return;

        const label = isNaLike(rawLabel) ? 'Tidak diisi / N/A' : String(rawLabel).trim();
        const num = parseNum(rawVal);
        if (num === null) {
            if (excludeNa) return;
            pairs.push({ n: label, v: 0 });
        } else {
            pairs.push({ n: label, v: num });
        }
    });

    if (!pairs.length) return [];

    let effectiveAgg = agg;
    if (effectiveAgg === 'auto') {
        const uniq = new Set(pairs.map((p) => p.n));
        effectiveAgg = uniq.size < pairs.length ? 'sum' : 'none';
    }

    const cleanNum = (num) => {
        if (Math.abs(num - Math.round(num)) < 0.00001) return Math.round(num);
        return Math.round(num * 100) / 100;
    };

    if (effectiveAgg === 'none') {
        return pairs.map((p) => ({ n: p.n, v: cleanNum(p.v) }));
    }

    const grouped = new Map();
    pairs.forEach((p) => {
        if (!grouped.has(p.n)) grouped.set(p.n, { sum: 0, count: 0 });
        const cur = grouped.get(p.n);
        cur.sum += p.v;
        cur.count += 1;
    });

    return Array.from(grouped.entries()).map(([n, stat]) => ({
        n,
        v: cleanNum(effectiveAgg === 'avg' ? stat.sum / Math.max(1, stat.count) : stat.sum),
    }));
}

function fmtPct(x, total) {
    if (!total || total <= 0) return '0,0%';
    return `${((x / total) * 100).toFixed(1).replace('.', ',')}%`;
}

function fmtCompact(val) {
    const num = Number(val) || 0;
    if (Math.abs(num) >= 1000000) {
        return `${(num / 1000000).toFixed(1).replace('.', ',')} jt`;
    }
    if (Math.abs(num) >= 10000) {
        return `${(num / 1000).toFixed(1).replace('.', ',')} rb`;
    }
    return Number.isInteger(num)
        ? num.toLocaleString('id-ID')
        : num.toLocaleString('id-ID', { maximumFractionDigits: 2 });
}

function shortLabel(text, max = 9) {
    const clean = String(text ?? '').trim();
    if (clean.length <= max) return clean;
    return `${clean.slice(0, max - 1)}…`;
}

function buildSmoothPath(pts) {
    if (!pts.length) return '';
    if (pts.length === 1) return `M ${pts[0].x.toFixed(2)} ${pts[0].y.toFixed(2)}`;
    if (pts.length === 2) {
        return `M ${pts[0].x.toFixed(2)} ${pts[0].y.toFixed(2)} L ${pts[1].x.toFixed(2)} ${pts[1].y.toFixed(2)}`;
    }

    // Fritsch-Carlson monotone cubic spline so curves stay silky without overshooting below baseline
    const n = pts.length;
    const dx = [];
    const dy = [];
    const m = [];
    for (let i = 0; i < n - 1; i++) {
        dx.push(pts[i + 1].x - pts[i].x);
        dy.push(pts[i + 1].y - pts[i].y);
        m.push(dx[i] !== 0 ? dy[i] / dx[i] : 0);
    }

    const tangents = [m[0]];
    for (let i = 1; i < n - 1; i++) {
        if (m[i - 1] * m[i] <= 0) {
            tangents.push(0);
        } else {
            tangents.push((m[i - 1] + m[i]) / 2);
        }
    }
    tangents.push(m[n - 2]);

    for (let i = 0; i < n - 1; i++) {
        if (Math.abs(m[i]) < 1e-6) {
            tangents[i] = 0;
            tangents[i + 1] = 0;
        } else {
            const a = tangents[i] / m[i];
            const b = tangents[i + 1] / m[i];
            const h = Math.hypot(a, b);
            if (h > 3) {
                const t = 3 / h;
                tangents[i] = t * a * m[i];
                tangents[i + 1] = t * b * m[i];
            }
        }
    }

    let d = `M ${pts[0].x.toFixed(2)} ${pts[0].y.toFixed(2)}`;
    for (let i = 0; i < n - 1; i++) {
        const seg = dx[i] / 3;
        const cp1x = pts[i].x + seg;
        const cp1y = pts[i].y + tangents[i] * seg;
        const cp2x = pts[i + 1].x - seg;
        const cp2y = pts[i + 1].y - tangents[i + 1] * seg;
        d += ` C ${cp1x.toFixed(2)} ${cp1y.toFixed(2)}, ${cp2x.toFixed(2)} ${cp2y.toFixed(2)}, ${pts[i + 1].x.toFixed(2)} ${pts[i + 1].y.toFixed(2)}`;
    }
    return d;
}

function renderSvg(kind, data, colors, width = 300, height = 180) {
    const pal = colors && colors.length ? colors : palettes.sky;
    if (!Array.isArray(data) || !data.length) {
        return '<div class="grid h-full place-items-center text-xs font-medium text-[#64748B]">Belum ada data</div>';
    }

    const uid = Math.random().toString(36).slice(2, 8);

    if (kind === 'number') {
        const sum = data.reduce((acc, item) => acc + (Number(item.v) || 0), 0);
        const avg = data.length > 0 ? sum / data.length : 0;
        const top = [...data].sort((a, b) => (Number(b.v) || 0) - (Number(a.v) || 0))[0];
        return `
            <div class="sd-chart-fade-up flex h-full flex-col items-start justify-center px-2 py-4">
                <p class="text-[28px] leading-none font-bold tracking-tight tabular-nums text-[#0F2747] sm:text-[32px]">${sum.toLocaleString('id-ID')}</p>
                <p class="mt-2.5 text-xs font-medium tabular-nums text-[#64748B]">
                    ${data.length} segmen · Rata-rata ${fmtCompact(Math.round(avg * 10) / 10)}
                </p>
                ${top ? `<p class="mt-1 max-w-full truncate text-xs text-[#475569]">Tertinggi: <span class="font-semibold text-[#0F2747]">${escapeAttr(top.n)}</span> (${Number(top.v).toLocaleString('id-ID')})</p>` : ''}
            </div>
        `;
    }

    const total = data.reduce((acc, item) => acc + Math.max(0, Number(item.v) || 0), 0);

    if (kind === 'donut' || kind === 'pie') {
        const isDonut = kind === 'donut';
        const cx = width / 2;
        const cy = height / 2;
        const R = Math.max(36, Math.min(width, height) / 2 - 12);
        const r = isDonut ? R * 0.72 : 0;

        if (total <= 0) {
            const ring = isDonut
                ? `<circle cx="${cx}" cy="${cy}" r="${(R + r) / 2}" fill="none" stroke="#E2E8F0" stroke-width="${R - r}" />`
                : `<circle cx="${cx}" cy="${cy}" r="${R}" fill="#E2E8F0" />`;
            return `<svg viewBox="0 0 ${width} ${height}" class="h-full w-full">${ring}</svg>`;
        }

        const nonZero = data.filter((d) => (Number(d.v) || 0) > 0);
        if (nonZero.length === 1) {
            const d = nonZero[0];
            const idx = data.indexOf(d);
            const color = pal[idx % pal.length];
            const tip = escapeAttr(`${d.n}: ${d.v.toLocaleString('id-ID')} (100%)`);
            const valLabel = escapeAttr(Number(d.v).toLocaleString('id-ID'));
            const nameLabel = escapeAttr(shortLabel(d.n, 16));
            const shape = isDonut
                ? `<circle cx="${cx}" cy="${cy}" r="${(R + r) / 2}" fill="none" stroke="${color}" stroke-width="${R - r}" data-chart-idx="${idx}" data-chart-tip="${tip}" data-donut-val="${valLabel}" data-donut-label="${nameLabel}" class="sd-chart-el cursor-pointer" />`
                : `<circle cx="${cx}" cy="${cy}" r="${R}" fill="${color}" stroke="#FFFFFF" stroke-width="2" data-chart-idx="${idx}" data-chart-tip="${tip}" class="sd-chart-el cursor-pointer" />`;
            return `<svg viewBox="0 0 ${width} ${height}" class="sd-chart-pop h-full w-full">${shape}</svg>`;
        }

        let currentAngle = -Math.PI / 2;
        let paths = '';

        data.forEach((d, i) => {
            const val = Math.max(0, Number(d.v) || 0);
            if (val <= 0) return;
            const sliceAngle = (val / total) * 2 * Math.PI;
            const endAngle = currentAngle + sliceAngle;

            const x1 = cx + R * Math.cos(currentAngle);
            const y1 = cy + R * Math.sin(currentAngle);
            const x2 = cx + R * Math.cos(endAngle);
            const y2 = cy + R * Math.sin(endAngle);
            const largeArc = sliceAngle > Math.PI ? 1 : 0;

            let pathData = '';
            if (isDonut) {
                const x3 = cx + r * Math.cos(endAngle);
                const y3 = cy + r * Math.sin(endAngle);
                const x4 = cx + r * Math.cos(currentAngle);
                const y4 = cy + r * Math.sin(currentAngle);
                pathData = `M ${x1.toFixed(2)} ${y1.toFixed(2)} A ${R} ${R} 0 ${largeArc} 1 ${x2.toFixed(2)} ${y2.toFixed(2)} L ${x3.toFixed(2)} ${y3.toFixed(2)} A ${r} ${r} 0 ${largeArc} 0 ${x4.toFixed(2)} ${y4.toFixed(2)} Z`;
            } else {
                pathData = `M ${cx} ${cy} L ${x1.toFixed(2)} ${y1.toFixed(2)} A ${R} ${R} 0 ${largeArc} 1 ${x2.toFixed(2)} ${y2.toFixed(2)} Z`;
            }

            const color = pal[i % pal.length];
            const tip = escapeAttr(`${d.n}: ${val.toLocaleString('id-ID')} (${fmtPct(val, total)})`);
            const donutAttrs = isDonut
                ? ` data-donut-val="${escapeAttr(val.toLocaleString('id-ID'))}" data-donut-label="${escapeAttr(shortLabel(d.n, 16))}"`
                : '';
            paths += `<path d="${pathData}" fill="${color}" stroke="#FFFFFF" stroke-width="2" class="sd-chart-el cursor-pointer" data-chart-idx="${i}" data-chart-tip="${tip}"${donutAttrs}><title>${tip}</title></path>`;
            currentAngle = endAngle;
        });

        return `<svg viewBox="0 0 ${width} ${height}" class="sd-chart-pop h-full w-full">${paths}</svg>`;
    }

    if (kind === 'bar') {
        const padL = 42;
        const padR = 14;
        const padT = 22;
        const n = data.length;
        const showX = n <= 9;
        const padB = showX ? 28 : 10;
        const maxVal = Math.max(...data.map((d) => Number(d.v) || 0), 1);
        const usableW = Math.max(100, width - padL - padR);
        const gap = n <= 3 ? 32 : Math.min(22, Math.max(8, Math.floor(usableW / (n * 2.6))));
        const rawBarW = (usableW - (n - 1) * gap) / n;
        const barW = Math.min(32, Math.max(rawBarW, 7));
        const totalBarsW = n * barW + Math.max(0, n - 1) * gap;
        const viewW = Math.max(width, padL + padR + totalBarsW);
        const startX = totalBarsW < usableW ? padL + (usableW - totalBarsW) / 2 : padL;
        const plotH = Math.max(48, height - padT - padB);

        const ticks = maxVal <= 2 ? [0, 1] : [0, 0.5, 1];
        const gridLines = ticks
            .map((t) => {
                const gy = padT + t * plotH;
                const val = maxVal * (1 - t);
                const label = t === 1 ? '0' : fmtCompact(maxVal >= 4 ? Math.round(val) : Math.round(val * 10) / 10);
                return `
                    <line x1="${padL}" y1="${gy.toFixed(1)}" x2="${viewW - padR}" y2="${gy.toFixed(1)}" stroke="${t === 1 ? '#CBD5E1' : '#E2E8F0'}" stroke-width="1" stroke-opacity="${t === 1 ? '0.9' : '0.65'}" ${t < 1 ? 'stroke-dasharray="2 4"' : ''} />
                    <text x="${padL - 8}" y="${(gy + 3.5).toFixed(1)}" text-anchor="end" font-size="10.5" font-weight="500" fill="#475569">${escapeAttr(label)}</text>
                `;
            })
            .join('');

        let rects = '';
        let valLabels = '';
        let xLabels = '';
        const labelLimit = n <= 3 ? 20 : n <= 5 ? 14 : 10;

        data.forEach((d, i) => {
            const val = Math.max(0, Number(d.v) || 0);
            const barH = Math.max((val / maxVal) * plotH, val > 0 ? 6 : 0);
            const x = startX + i * (barW + gap);
            const y = height - padB - barH;
            const color = pal[i % pal.length];
            const tip = escapeAttr(`${d.n}: ${val.toLocaleString('id-ID')} (${fmtPct(val, total)})`);
            const rx = Math.min(8, Math.round(barW * 0.38));
            const delay = Math.min(i * 35, 240);
            rects += `<rect x="${x.toFixed(1)}" y="${y.toFixed(1)}" width="${barW.toFixed(1)}" height="${barH.toFixed(1)}" rx="${rx}" ry="${rx}" fill="${color}" class="sd-chart-el sd-chart-bar-rise cursor-pointer" style="animation-delay:${delay}ms" data-chart-idx="${i}" data-chart-tip="${tip}"><title>${tip}</title></rect>`;
            if (n <= 10) {
                valLabels += `<text x="${(x + barW / 2).toFixed(1)}" y="${Math.max(12, y - 6).toFixed(1)}" text-anchor="middle" font-size="10.5" font-weight="600" fill="#0F2747" class="sd-chart-el" data-chart-idx="${i}">${escapeAttr(fmtCompact(val))}</text>`;
            }
            if (showX) {
                xLabels += `<text x="${(x + barW / 2).toFixed(1)}" y="${height - 8}" text-anchor="middle" font-size="10.5" font-weight="500" fill="#475569">${escapeAttr(shortLabel(d.n, labelLimit))}</text>`;
            }
        });

        return `<svg viewBox="0 0 ${viewW} ${height}" class="h-full w-full">${gridLines}${rects}${valLabels}${xLabels}</svg>`;
    }

    if (kind === 'hbar') {
        const n = data.length;
        const padY = 10;
        const padL = n <= 12 ? Math.min(136, Math.max(88, Math.round(width * 0.3))) : 14;
        const padR = 46;
        const maxVal = Math.max(...data.map((d) => Number(d.v) || 0), 1);
        const gap = n > 14 ? 4 : n > 8 ? 8 : 13;
        const barH = Math.min(14, Math.max((height - 2 * padY - (n - 1) * gap) / n, 6));
        const contentH = 2 * padY + n * barH + Math.max(0, n - 1) * gap;
        const viewH = Math.max(height, contentH);
        const topOffset = contentH < height ? padY + (height - contentH) / 2 : padY;
        const plotW = Math.max(70, width - padL - padR);

        let rects = '';
        let labels = '';
        let catLabels = '';
        data.forEach((d, i) => {
            const val = Math.max(0, Number(d.v) || 0);
            const barW = Math.max((val / maxVal) * plotW, val > 0 ? barH : 0);
            const y = topOffset + i * (barH + gap);
            const r = barH / 2;
            const color = pal[i % pal.length];
            const tip = escapeAttr(`${d.n}: ${val.toLocaleString('id-ID')} (${fmtPct(val, total)})`);
            const delay = Math.min(i * 35, 240);
            rects += `<rect x="${padL}" y="${y.toFixed(1)}" width="${barW.toFixed(1)}" height="${barH.toFixed(1)}" rx="${r.toFixed(1)}" ry="${r.toFixed(1)}" fill="${color}" class="sd-chart-el sd-chart-hbar-grow cursor-pointer" style="animation-delay:${delay}ms" data-chart-idx="${i}" data-chart-tip="${tip}"><title>${tip}</title></rect>`;
            if (n <= 12) {
                catLabels += `<text x="${padL - 10}" y="${(y + barH / 2 + 3.5).toFixed(1)}" text-anchor="end" font-size="10.5" font-weight="500" fill="#475569">${escapeAttr(shortLabel(d.n, 18))}</text>`;
                labels += `<text x="${(padL + barW + 8).toFixed(1)}" y="${(y + barH / 2 + 3.5).toFixed(1)}" font-size="10.5" font-weight="600" fill="#0F2747" class="sd-chart-el" data-chart-idx="${i}">${escapeAttr(fmtCompact(val))}</text>`;
            }
        });

        return `<svg viewBox="0 0 ${width} ${viewH}" class="h-full w-full">${rects}${catLabels}${labels}</svg>`;
    }

    if (kind === 'line' || kind === 'area') {
        const isArea = kind === 'area';
        const padL = 44;
        const padR = 16;
        const padT = 22;
        const padB = 28;
        const rawVals = data.map((d) => (isArea ? Math.max(0, Number(d.v) || 0) : Number(d.v) || 0));
        const maxVal = Math.max(...rawVals, isArea ? 1 : rawVals[0] ?? 1);
        const minVal = isArea ? 0 : Math.min(...rawVals);
        const n = data.length;
        const range = maxVal - minVal || 1;
        const plotW = Math.max(70, width - padL - padR);
        const plotH = Math.max(48, height - padT - padB);
        const gradId = `sd-${kind}-${uid}`;

        const ticks = maxVal <= 2 && isArea ? [0, 1] : [0, 0.5, 1];
        const gridLines = ticks
            .map((t) => {
                const gy = padT + t * plotH;
                const val = maxVal === minVal ? maxVal : maxVal - t * range;
                const displayVal = t === 1 && isArea ? '0' : fmtCompact(range >= 4 ? Math.round(val) : Math.round(val * 10) / 10);
                return `
                    <line x1="${padL}" y1="${gy.toFixed(1)}" x2="${width - padR}" y2="${gy.toFixed(1)}" stroke="${t === 1 ? '#CBD5E1' : '#E2E8F0'}" stroke-width="1" />
                    <text x="${padL - 8}" y="${(gy + 3.5).toFixed(1)}" text-anchor="end" font-size="10.5" font-weight="500" fill="#64748B">${escapeAttr(displayVal)}</text>
                `;
            })
            .join('');

        const pts = data.map((d, i) => {
            const val = rawVals[i];
            const x = n === 1 ? padL + plotW / 2 : padL + i * (plotW / (n - 1));
            const y = maxVal === minVal
                ? padT + plotH / 2
                : height - padB - ((val - minVal) / range) * plotH;
            return { x, y, v: val, n: d.n };
        });

        const curveD = buildSmoothPath(pts);
        const baselineY = height - padB;
        const areaD = isArea && n > 1
            ? `${curveD} L ${pts[pts.length - 1].x.toFixed(2)} ${baselineY.toFixed(2)} L ${pts[0].x.toFixed(2)} ${baselineY.toFixed(2)} Z`
            : '';

        const xLabels = n <= 7
            ? pts.map((p, idx) => {
                const anchor = idx === 0 && n > 2 ? 'start' : idx === n - 1 && n > 2 ? 'end' : 'middle';
                return `<text x="${p.x.toFixed(1)}" y="${height - 8}" text-anchor="${anchor}" font-size="10.5" font-weight="500" fill="#475569">${escapeAttr(shortLabel(p.n, n <= 3 ? 16 : 10))}</text>`;
            }).join('')
            : `
                <text x="${pts[0].x.toFixed(1)}" y="${height - 8}" text-anchor="start" font-size="10.5" font-weight="500" fill="#475569">${escapeAttr(shortLabel(pts[0].n, 14))}</text>
                <text x="${pts[pts.length - 1].x.toFixed(1)}" y="${height - 8}" text-anchor="end" font-size="10.5" font-weight="500" fill="#475569">${escapeAttr(shortLabel(pts[pts.length - 1].n, 14))}</text>
            `;

        const circles = pts
            .map((p, i) => {
                const tip = escapeAttr(`${p.n}: ${p.v.toLocaleString('id-ID')}`);
                const label = n <= 7
                    ? `<text x="${p.x.toFixed(1)}" y="${Math.max(12, p.y - 9).toFixed(1)}" text-anchor="middle" font-size="10.5" font-weight="600" fill="#0F2747" class="sd-chart-el" data-chart-idx="${i}">${escapeAttr(fmtCompact(p.v))}</text>`
                    : '';
                return `<circle cx="${p.x.toFixed(1)}" cy="${p.y.toFixed(1)}" r="3.5" fill="${pal[0]}" stroke="#FFFFFF" stroke-width="1.6" class="sd-chart-el cursor-pointer" data-chart-idx="${i}" data-chart-tip="${tip}"><title>${tip}</title></circle>${label}`;
            })
            .join('');

        return `
            <svg viewBox="0 0 ${width} ${height}" class="sd-chart-fade-up h-full w-full">
                ${isArea ? `<defs><linearGradient id="${gradId}" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="${pal[0]}" stop-opacity="0.16" /><stop offset="100%" stop-color="${pal[0]}" stop-opacity="0" /></linearGradient></defs>` : ''}
                ${gridLines}
                ${areaD ? `<path d="${areaD}" fill="url(#${gradId})" />` : ''}
                ${n > 1 ? `<path d="${curveD}" fill="none" stroke="${pal[0]}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />` : ''}
                ${circles}
                ${xLabels}
            </svg>
        `;
    }

    if (kind === 'radar') {
        const cx = width / 2;
        const cy = height / 2;
        const R = Math.max(28, Math.min(width, height) / 2 - 28);
        const vals = data.map((d) => Math.max(0, Number(d.v) || 0));
        const maxVal = Math.max(...vals, 1);
        const n = data.length;

        if (n < 3) {
            return renderSvg('bar', data, pal, width, height);
        }

        let grid = '';
        [0.33, 0.66, 1].forEach((frac) => {
            const r = R * frac;
            grid += `<circle cx="${cx.toFixed(1)}" cy="${cy.toFixed(1)}" r="${r.toFixed(1)}" fill="none" stroke="#E2E8F0" stroke-width="1" stroke-dasharray="${frac === 1 ? '' : '2 3'}" />`;
        });

        let axes = '';
        let dots = '';
        let axisLabels = '';
        const pts = data.map((d, i) => {
            const val = Math.max(0, Number(d.v) || 0);
            const r = (val / maxVal) * R;
            const angle = -Math.PI / 2 + (i / n) * 2 * Math.PI;
            const px = cx + r * Math.cos(angle);
            const py = cy + r * Math.sin(angle);
            const ax = cx + R * Math.cos(angle);
            const ay = cy + R * Math.sin(angle);
            const lx = cx + (R + 14) * Math.cos(angle);
            const ly = cy + (R + 14) * Math.sin(angle) + 3.5;
            const anchor = Math.cos(angle) > 0.2 ? 'start' : Math.cos(angle) < -0.2 ? 'end' : 'middle';
            axes += `<line x1="${cx}" y1="${cy}" x2="${ax.toFixed(1)}" y2="${ay.toFixed(1)}" stroke="#E2E8F0" stroke-width="1" />`;
            axisLabels += `<text x="${lx.toFixed(1)}" y="${ly.toFixed(1)}" text-anchor="${anchor}" font-size="10" font-weight="500" fill="#475569">${escapeAttr(shortLabel(d.n, 12))}</text>`;
            const tip = escapeAttr(`${d.n}: ${val.toLocaleString('id-ID')}`);
            dots += `<circle cx="${px.toFixed(1)}" cy="${py.toFixed(1)}" r="3.5" fill="${pal[0]}" stroke="#FFFFFF" stroke-width="1.5" class="sd-chart-el cursor-pointer" data-chart-idx="${i}" data-chart-tip="${tip}"><title>${tip}</title></circle>`;
            return `${px.toFixed(1)},${py.toFixed(1)}`;
        });

        return `
            <svg viewBox="0 0 ${width} ${height}" class="sd-chart-pop h-full w-full">
                ${grid}
                ${axes}
                <polygon points="${pts.join(' ')}" fill="${pal[0]}" fill-opacity="0.14" stroke="${pal[0]}" stroke-width="1.8" stroke-linejoin="round" />
                ${dots}
                ${axisLabels}
            </svg>
        `;
    }

    return '';
}

window.SatuDataCharts = {
    __v2: true,
    palettes,
    kinds,
    parseNum,
    isNaLike,
    numericCols,
    series,
    buildSeries,
    fmtPct,
    escapeHtml: escapeAttr,
    renderSvg,
};

window.SatuDataQuality = {
    normalizeValue(field, value, opts = {}) {
        const str = String(value ?? '');
        if (field.type === 'file') return str;
        const clean =
            field.type === 'textarea'
                ? str
                    .trim()
                    .split(/\r?\n/)
                    .map((line) => line.trim().replace(/[^\S\n]+/g, ' '))
                    .join('\n')
                : str.trim().replace(/\s+/g, ' ');
        if (field.type === 'number' && opts.normalizeNumbers && clean) {
            let numStr = clean.replace(/rp|\s|%/gi, '');
            if (/^-?\d{1,3}(\.\d{3})+(,\d+)?$/.test(numStr)) {
                numStr = numStr.replace(/\./g, '').replace(',', '.');
            } else if (/^-?\d+,\d+$/.test(numStr)) {
                numStr = numStr.replace(',', '.');
            }
            if (/^-?\d+(\.\d+)?$/.test(numStr)) return numStr;
        }
        if ((field.type === 'select' || field.type === 'radio') && Array.isArray(field.options)) {
            const matched = field.options.find(
                (o) => String(o).toLowerCase() === clean.toLowerCase()
            );
            return matched !== undefined ? String(matched) : clean;
        }
        if (field.type === 'checkbox') {
            if (!clean) return '';
            const optsList = Array.isArray(field.options) ? field.options : [];
            const seen = new Set();
            const out = [];
            clean.split(',').forEach((part) => {
                const tok = part.trim().replace(/\s+/g, ' ');
                if (!tok) return;
                const matched = optsList.find((o) => String(o).toLowerCase() === tok.toLowerCase());
                const val = matched !== undefined ? String(matched) : tok;
                const key = val.toLowerCase();
                if (!seen.has(key)) {
                    seen.add(key);
                    out.push(val);
                }
            });
            return out.join(', ');
        }
        return clean;
    },
};

window.initDataScene = function initDataScene(el) {
    if (!el || el.dataset.sceneMounted) return;
    el.dataset.sceneMounted = '1';

    const variant = el.getAttribute('data-scene') || 'orbit';
    const isWaliVariant = variant === 'walidata-pipeline' || variant === 'walidata-header';
    const load = () => {
        if (variant === 'login-actors') {
            import('./login-stage.js')
                .then(({ mountLoginStage }) => mountLoginStage(el))
                .catch(() => { });
        } else if (isWaliVariant) {
            import('./walidata-stage.js')
                .then(({ mountWaliDataScene }) => mountWaliDataScene(el, variant))
                .catch(() => { });
        } else {
            import('./three-scenes.js')
                .then(({ mountThreeScene }) => mountThreeScene(el, variant))
                .catch(() => { });
        }
    };

    if ('IntersectionObserver' in window) {
        const gate = new IntersectionObserver((entries) => {
            if (!entries.some((e) => e.isIntersecting && e.boundingClientRect.width > 0)) return;
            gate.disconnect();
            load();
        });
        gate.observe(el);
    } else {
        load();
    }
};

window.initLucide = function initLucide() {
    if (window.lucide) {
        window.lucide.createIcons();
    }
};

function initTooltips() {
    if (document.getElementById('sd-chart-tooltip')) return;
    const tip = document.createElement('div');
    tip.id = 'sd-chart-tooltip';
    tip.className = 'pointer-events-none fixed z-[80] hidden rounded-md bg-[#0F2747] px-2.5 py-1 text-[11.5px] font-medium tabular-nums text-white shadow-sm';
    document.body.appendChild(tip);

    const setCardSpotlight = (card, activeIdx) => {
        if (!card) return;
        const chartEls = card.querySelectorAll('[data-chart-idx]');
        const legendEls = card.querySelectorAll('[data-legend-idx]');
        if (activeIdx === null) {
            card.removeAttribute('data-spotlight-active');
            chartEls.forEach((el) => el.classList.remove('is-dimmed', 'is-focused'));
            legendEls.forEach((el) => el.classList.remove('is-dimmed', 'is-focused'));
            return;
        }
        card.setAttribute('data-spotlight-active', 'true');
        chartEls.forEach((el) => {
            const match = el.getAttribute('data-chart-idx') === activeIdx;
            el.classList.toggle('is-focused', match);
            el.classList.toggle('is-dimmed', !match);
        });
        legendEls.forEach((el) => {
            const match = el.getAttribute('data-legend-idx') === activeIdx;
            el.classList.toggle('is-focused', match);
            el.classList.toggle('is-dimmed', !match);
        });
    };

    const restoreDonutCenter = (donutCard) => {
        if (!donutCard) return;
        const totalEl = donutCard.querySelector('[data-donut-total]');
        const subEl = donutCard.querySelector('[data-donut-sub]');
        if (totalEl && donutCard.dataset.defaultTotal !== undefined) {
            totalEl.textContent = donutCard.dataset.defaultTotal;
        }
        if (subEl && donutCard.dataset.defaultSub !== undefined) {
            subEl.textContent = donutCard.dataset.defaultSub;
        }
    };

    document.addEventListener('mouseover', (e) => {
        const target = e.target?.closest?.('[data-chart-tip]');
        if (!target) {
            tip.classList.add('hidden');
        } else {
            tip.textContent = target.getAttribute('data-chart-tip') || '';
            tip.classList.remove('hidden');
        }

        const chartEl = e.target?.closest?.('[data-chart-idx]');
        const legendEl = e.target?.closest?.('[data-legend-idx]');
        const activeTrigger = chartEl || legendEl;
        const card = activeTrigger?.closest?.('[data-donut-card]');
        if (activeTrigger && card) {
            const idx = activeTrigger.getAttribute('data-chart-idx') ?? activeTrigger.getAttribute('data-legend-idx');
            setCardSpotlight(card, idx);
            const donutSource = activeTrigger.hasAttribute('data-donut-val')
                ? activeTrigger
                : card.querySelector(`[data-chart-idx="${idx}"][data-donut-val]`);
            if (donutSource) {
                const totalEl = card.querySelector('[data-donut-total]');
                const subEl = card.querySelector('[data-donut-sub]');
                if (totalEl) totalEl.textContent = donutSource.getAttribute('data-donut-val') || '';
                if (subEl) subEl.textContent = donutSource.getAttribute('data-donut-label') || '';
            }
        }
    });

    document.addEventListener('mousemove', (e) => {
        if (tip.classList.contains('hidden')) return;
        const rect = tip.getBoundingClientRect();
        const maxLeft = Math.max(8, window.innerWidth - rect.width - 12);
        const left = Math.min(e.clientX + 12, maxLeft);
        const top = Math.max(8, e.clientY - rect.height - 12);
        tip.style.left = `${left}px`;
        tip.style.top = `${top}px`;
    });

    document.addEventListener('click', (e) => {
        const activeTrigger = e.target?.closest?.('[data-chart-idx], [data-legend-idx]');
        if (!activeTrigger) {
            tip.classList.add('hidden');
            return;
        }
        const card = activeTrigger.closest?.('[data-donut-card]');
        const idx = activeTrigger.getAttribute('data-chart-idx') ?? activeTrigger.getAttribute('data-legend-idx');
        if (card) {
            setCardSpotlight(card, idx);
            const donutSource = activeTrigger.hasAttribute('data-donut-val')
                ? activeTrigger
                : card.querySelector(`[data-chart-idx="${idx}"][data-donut-val]`);
            if (donutSource) {
                const totalEl = card.querySelector('[data-donut-total]');
                const subEl = card.querySelector('[data-donut-sub]');
                if (totalEl) totalEl.textContent = donutSource.getAttribute('data-donut-val') || '';
                if (subEl) subEl.textContent = donutSource.getAttribute('data-donut-label') || '';
            }
        }
        const tipText = activeTrigger.getAttribute('data-chart-tip');
        if (tipText) {
            tip.textContent = tipText;
            tip.classList.remove('hidden');
            const rect = activeTrigger.getBoundingClientRect();
            const tipRect = tip.getBoundingClientRect();
            const left = Math.min(Math.max(8, rect.left + rect.width / 2 - tipRect.width / 2), window.innerWidth - tipRect.width - 12);
            const top = Math.max(8, rect.top - tipRect.height - 8);
            tip.style.left = `${left}px`;
            tip.style.top = `${top}px`;
        }
    });

    document.addEventListener('mouseout', (e) => {
        if (e.target?.closest?.('[data-chart-tip]')) {
            tip.classList.add('hidden');
        }

        const activeTrigger = e.target?.closest?.('[data-chart-idx], [data-legend-idx]');
        const card = activeTrigger?.closest?.('[data-donut-card]');
        if (activeTrigger && card) {
            const nextTrigger = e.relatedTarget?.closest?.('[data-chart-idx], [data-legend-idx]');
            if (!nextTrigger || !card.contains(nextTrigger)) {
                setCardSpotlight(card, null);
                restoreDonutCenter(card);
            }
        }
    });
}

function initRevealAndCountUp() {
    const reduced = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    const reveals = document.querySelectorAll('.reveal, .reveal-stagger');

    const animateCounter = (el) => {
        if (el.dataset.counted) return;
        el.dataset.counted = '1';
        const target = Number(el.dataset.countup);
        if (!Number.isFinite(target)) return;
        if (reduced) {
            el.textContent = target.toLocaleString('id-ID');
            return;
        }
        const start = performance.now();
        const duration = 1100;
        const step = (now) => {
            const p = Math.min(1, (now - start) / duration);
            const current = Math.round(target * (1 - (1 - p) ** 3));
            el.textContent = current.toLocaleString('id-ID');
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };

    const counters = document.querySelectorAll('[data-countup]');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-in');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08 }
        );
        reveals.forEach((el) => observer.observe(el));

        const counterObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        counterObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.15 }
        );
        counters.forEach((el) => counterObserver.observe(el));
    } else {
        reveals.forEach((el) => el.classList.add('is-in'));
        counters.forEach(animateCounter);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.initLucide();
    initRevealAndCountUp();
    initTooltips();
    document.querySelectorAll('[data-scene]').forEach((el) => window.initDataScene(el));
    const reactScrollMount = document.getElementById('sd-react-scroll-root');
    if (reactScrollMount) {
        import('./react/mountScrollAnimations.jsx')
            .then((mod) => mod.mountReactScrollAnimations(reactScrollMount))
            .catch(() => { });
    }

    const berandaBlogsMount = document.getElementById('sd-beranda-blogs-root');
    if (berandaBlogsMount) {
        import('./react/mountBerandaBlogs.tsx')
            .then((mod) => mod.mountBerandaBlogs(berandaBlogsMount))
            .catch(() => {});
    }

    const navbarProximityMount = document.getElementById('sd-navbar-proximity-root');
    if (navbarProximityMount) {
        import('./react/mountNavbarProximity.tsx')
            .then((mod) => mod.mountNavbarProximity(navbarProximityMount))
            .catch(() => {});
    }

    const waliGreetingMount = document.getElementById('sd-wali-greeting-root');
    if (waliGreetingMount) {
        import('./react/mountWaliGreeting.tsx')
            .then((mod) => mod.mountWaliGreeting(waliGreetingMount))
            .catch(() => {});
    }

    const berandaHeroMount = document.getElementById('sd-beranda-hero-root');
    if (berandaHeroMount) {
        import('./react/mountBerandaHero.tsx')
            .then((mod) => mod.mountBerandaHero(berandaHeroMount))
            .catch(() => {});
    }

    const loginPdhMount = document.getElementById('sd-login-pdh-root');
    if (loginPdhMount) {
        import('./react/mountLoginPdhStage.tsx')
            .then((mod) => mod.mountLoginPdhStage(loginPdhMount))
            .catch(() => {});
    }

    const siteFooterMount = document.getElementById('sd-site-footer-root');
    if (siteFooterMount) {
        import('./react/mountSiteFooter.tsx')
            .then((mod) => mod.mountSiteFooter(siteFooterMount))
            .catch(() => {});
    }
});
