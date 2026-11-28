import * as THREE from 'three';
import { SVGLoader } from 'three/addons/loaders/SVGLoader.js';

/**
 * Login stage — illustrated 2.5D scene rendered with Three.js.
 *
 * Characters are flat vector "paper cut" rigs (SVG paths -> ShapeGeometry) with
 * jointed limbs driven by 2-bone IK, grain-textured gradients, blinking eyes and
 * mood reactions to the login form. The analytics dashboard is a live canvas
 * texture (counting KPIs, sweeping pie, animated bars) that receives data cards
 * thrown by the right actor.
 */

const S = 0.0088; // px -> world units for illustrated parts
const FONT = "'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif";

const C = {
    navy: 0x0f2747,
    navySoft: 0x1d3b6e,
    royal: 0x0069a8,
    royalLow: 0x075c95,
    royalDeep: 0x164988,
    royalDeepLow: 0x123d73,
    sky: 0x38bdf8,
    skyMid: 0x0ea5e9,
    skyDeep: 0x0284c7,
    sky300: 0x7dd3fc,
    ice: 0xe0f2fe,
    mist: 0xbae6fd,
    pale: 0xdbeafe,
    paler: 0xeff6ff,
    cloud: 0x93c5fd,
    cloudSoft: 0xbfdbfe,
    blue400: 0x60a5fa,
    white: 0xffffff,
    snow: 0xf8fbff,
    skin: 0xfadcc8,
    skinLow: 0xf3cdb5,
    skinShade: 0xecbc9e,
    blush: 0xf5ad9a,
    lip: 0xd8766a,
};

const VERT = /* glsl */ `
varying vec2 vPos;
varying vec2 vUv;
void main() {
    vPos = position.xy;
    vUv = uv;
    gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
}
`;

const FLAT_FRAG = /* glsl */ `
uniform vec3 uTop;
uniform vec3 uBottom;
uniform float uMinY;
uniform float uMaxY;
uniform float uGrain;
uniform float uOpacity;
varying vec2 vPos;
float hash(vec2 p) { return fract(sin(dot(p, vec2(12.9898, 78.233))) * 43758.5453); }
void main() {
    float t = clamp((vPos.y - uMinY) / max(uMaxY - uMinY, 0.0001), 0.0, 1.0);
    vec3 col = mix(uBottom, uTop, t);
    col += (hash(floor(gl_FragCoord.xy * 0.7)) - 0.5) * uGrain;
    gl_FragColor = vec4(col, uOpacity);
}
`;

const TEX_FRAG = /* glsl */ `
uniform sampler2D uMap;
uniform float uGrain;
uniform float uOpacity;
varying vec2 vUv;
float hash(vec2 p) { return fract(sin(dot(p, vec2(12.9898, 78.233))) * 43758.5453); }
void main() {
    vec4 c = texture2D(uMap, vUv);
    c.rgb += (hash(floor(gl_FragCoord.xy * 0.7)) - 0.5) * uGrain;
    gl_FragColor = vec4(c.rgb, c.a * uOpacity);
}
`;

const clamp01 = (v) => Math.min(1, Math.max(0, v));
const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
const lerp = (a, b, t) => a + (b - a) * t;
const damp = (cur, target, k, dt) => cur + (target - cur) * (1 - Math.exp(-k * dt));
const span = (t, a, b) => clamp01((t - a) / (b - a));
const easeOutCubic = (t) => 1 - (1 - t) ** 3;
const easeInOut = (t) => (t < 0.5 ? 4 * t * t * t : 1 - (-2 * t + 2) ** 3 / 2);
const easeOutBack = (t) => {
    if (t <= 0) return 0;
    if (t >= 1) return 1;
    const c1 = 1.55;
    const c3 = c1 + 1;
    return 1 + c3 * (t - 1) ** 3 + c1 * (t - 1) ** 2;
};

const hexVec = (hex) => new THREE.Vector3(((hex >> 16) & 255) / 255, ((hex >> 8) & 255) / 255, (hex & 255) / 255);
const ellipseD = (cx, cy, rx, ry = rx) =>
    `M${cx - rx},${cy} a${rx},${ry} 0 1,0 ${rx * 2},0 a${rx},${ry} 0 1,0 ${-rx * 2},0 Z`;
const rrectD = (x, y, w, h, r) =>
    `M${x + r},${y} H${x + w - r} Q${x + w},${y} ${x + w},${y + r} V${y + h - r} Q${x + w},${y + h} ${x + w - r},${y + h} H${x + r} Q${x},${y + h} ${x},${y + h - r} V${y + r} Q${x},${y} ${x + r},${y} Z`;

const rr = (ctx, x, y, w, h, r) => {
    const rad = Math.min(r, w / 2, h / 2);
    ctx.beginPath();
    ctx.moveTo(x + rad, y);
    ctx.arcTo(x + w, y, x + w, y + h, rad);
    ctx.arcTo(x + w, y + h, x, y + h, rad);
    ctx.arcTo(x, y + h, x, y, rad);
    ctx.arcTo(x, y, x + w, y, rad);
    ctx.closePath();
};

const rrTop = (ctx, x, y, w, h, r) => {
    const rad = Math.max(0, Math.min(r, h, w / 2));
    ctx.beginPath();
    ctx.moveTo(x, y + h);
    ctx.lineTo(x, y + rad);
    ctx.quadraticCurveTo(x, y, x + rad, y);
    ctx.lineTo(x + w - rad, y);
    ctx.quadraticCurveTo(x + w, y, x + w, y + rad);
    ctx.lineTo(x + w, y + h);
    ctx.closePath();
};

const mixCss = (a, b, t) => {
    const pa = [(a >> 16) & 255, (a >> 8) & 255, a & 255];
    const pb = [(b >> 16) & 255, (b >> 8) & 255, b & 255];
    return `rgb(${pa.map((v, i) => Math.round(lerp(v, pb[i], t))).join(',')})`;
};

export function mountLoginStage(el) {
    if (!el) return () => {};

    const disposables = [];
    const track = (o) => {
        if (o) disposables.push(o);
        return o;
    };
    const reduced = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches ?? false;

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setClearColor(0x000000, 0);
    renderer.outputColorSpace = THREE.LinearSRGBColorSpace; // colors are authored as raw sRGB values
    renderer.domElement.className = 'block h-full w-full opacity-0 transition-opacity duration-700 select-none';
    el.appendChild(renderer.domElement);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(28, 1, 0.1, 80);
    const VIEW = { cx: 0.32, cy: 2.1, w: 9.0, h: 4.95 };
    let camDist = 18;

    /* ------------------------------------------------------------------ */
    /* Builders                                                            */
    /* ------------------------------------------------------------------ */
    const svgLoader = new SVGLoader();
    const pathGeo = (d, ox = 0, oy = 0, scale = S) => {
        const data = svgLoader.parse(`<svg xmlns="http://www.w3.org/2000/svg"><path d="${d}"/></svg>`);
        const shapes = [];
        data.paths.forEach((p) => shapes.push(...SVGLoader.createShapes(p)));
        const geo = new THREE.ShapeGeometry(shapes, 18);
        geo.translate(-ox, -oy, 0);
        geo.scale(scale, -scale, 1);
        geo.computeBoundingBox();
        return track(geo);
    };

    let order = 0;
    const addFlat = (parent, geo, top, bottom = top, { grain = 0.035, opacity = 1 } = {}) => {
        const mat = track(
            new THREE.ShaderMaterial({
                uniforms: {
                    uTop: { value: hexVec(top) },
                    uBottom: { value: hexVec(bottom) },
                    uMinY: { value: geo.boundingBox ? geo.boundingBox.min.y : 0 },
                    uMaxY: { value: geo.boundingBox ? geo.boundingBox.max.y : 1 },
                    uGrain: { value: grain },
                    uOpacity: { value: opacity },
                },
                vertexShader: VERT,
                fragmentShader: FLAT_FRAG,
                transparent: true,
                depthTest: false,
                depthWrite: false,
                side: THREE.DoubleSide,
            })
        );
        const mesh = new THREE.Mesh(geo, mat);
        mesh.renderOrder = order++;
        mesh.frustumCulled = false;
        mesh.userData.baseOpacity = opacity;
        parent.add(mesh);
        return mesh;
    };

    const addTex = (parent, geo, tex, { grain = 0.014, opacity = 1 } = {}) => {
        const mat = track(
            new THREE.ShaderMaterial({
                uniforms: { uMap: { value: tex }, uGrain: { value: grain }, uOpacity: { value: opacity } },
                vertexShader: VERT,
                fragmentShader: TEX_FRAG,
                transparent: true,
                depthTest: false,
                depthWrite: false,
            })
        );
        const mesh = new THREE.Mesh(track(geo), mat);
        mesh.renderOrder = order++;
        mesh.frustumCulled = false;
        mesh.userData.baseOpacity = opacity;
        parent.add(mesh);
        return mesh;
    };

    const canvasTex = (w, h, draw) => {
        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');
        if (ctx && draw) draw(ctx, w, h);
        const tex = track(new THREE.CanvasTexture(canvas));
        tex.colorSpace = THREE.NoColorSpace;
        tex.anisotropy = 8;
        return { tex, ctx, canvas };
    };

    // Group whose children are authored in its own local px space (origin = group position)
    const group = (parent, x = 0, y = 0, z = 0) => {
        const g = new THREE.Group();
        g.position.set(x, y, z);
        g.userData.abs = [0, 0];
        parent.add(g);
        return g;
    };
    // Pivot whose children are authored in the parent's absolute px coordinates
    const pivot = (parent, abs) => {
        const pa = parent.userData.abs || [0, 0];
        const g = new THREE.Group();
        g.position.set((abs[0] - pa[0]) * S, -(abs[1] - pa[1]) * S, 0);
        g.userData.abs = abs;
        parent.add(g);
        return g;
    };
    const part = (g, d, top, bottom = top, opts) => addFlat(g, pathGeo(d, g.userData.abs[0], g.userData.abs[1]), top, bottom, opts);
    const setOpacity = (meshes, f) => meshes.forEach((m) => {
        m.material.uniforms.uOpacity.value = m.userData.baseOpacity * f;
    });

    const quadGeo = () => {
        const g = new THREE.BufferGeometry();
        g.setAttribute('position', new THREE.BufferAttribute(new Float32Array(12), 3));
        g.setAttribute('uv', new THREE.BufferAttribute(new Float32Array([0, 0, 1, 0, 1, 1, 0, 1]), 2));
        g.setIndex([0, 1, 2, 0, 2, 3]);
        g.boundingBox = new THREE.Box3(new THREE.Vector3(0, 0, 0), new THREE.Vector3(1, 1, 0));
        return track(g);
    };
    const setQuad = (mesh, pts) => {
        const arr = mesh.geometry.attributes.position.array;
        let minY = Infinity;
        let maxY = -Infinity;
        pts.forEach((p, i) => {
            arr[i * 3] = p[0];
            arr[i * 3 + 1] = p[1];
            arr[i * 3 + 2] = 0;
            minY = Math.min(minY, p[1]);
            maxY = Math.max(maxY, p[1]);
        });
        mesh.geometry.attributes.position.needsUpdate = true;
        mesh.material.uniforms.uMinY.value = minY;
        mesh.material.uniforms.uMaxY.value = maxY;
    };

    /* ------------------------------------------------------------------ */
    /* Layers (built strictly back-to-front, painter's order)              */
    /* ------------------------------------------------------------------ */
    const world = group(scene);
    const L = {
        bg: group(world, 0, 0, -2.2),
        leaves: group(world, 0, 0, -1.5),
        floor: group(world, 0, 0, 0.05),
        dash: group(world, 0, 0, -0.7),
        sphere: group(world, 0, 0, -1.0),
        coin: group(world, 0, 0, -0.25),
        shadows: group(world, 0, 0, 0.3),
        woman: group(world, 0, 0, 0.35),
        bars: group(world, 0, 0, 0.9),
        man: group(world, 0, 0, 0.45),
        fly: group(world, 0, 0, 0),
        fx: group(world, 0, 0, 0.8),
    };

    // 1. Background: soft trees + grainy organic blob
    const bgMeshes = [
        part(L.bg, ellipseD(-338, -336, 30, 94), C.cloudSoft, C.pale, { opacity: 0.95 }),
        part(L.bg, rrectD(-340, -252, 4, 66, 2), C.cloud),
        part(L.bg, ellipseD(-266, -380, 22, 72), C.cloudSoft, C.ice, { opacity: 0.9 }),
        part(L.bg, rrectD(-267.5, -314, 3, 58, 1.5), C.cloud),
        part(
            L.bg,
            'M-430,-20 C-472,-150 -404,-272 -300,-300 C-262,-392 -150,-442 -40,-420 C42,-502 204,-500 272,-430 C384,-442 482,-360 472,-250 C542,-180 522,-60 470,-20 Z',
            C.cloud,
            C.pale,
            { grain: 0.08 }
        ),
        part(
            L.bg,
            'M-300,-20 C-332,-122 -262,-222 -160,-232 C-120,-302 0,-322 82,-282 C172,-302 282,-252 292,-160 C342,-110 332,-50 300,-20 Z',
            C.cloudSoft,
            C.paler,
            { grain: 0.05, opacity: 0.6 }
        ),
    ];

    // 2. Swaying leaves framing the blob
    const LEAF_D = 'M0,0 C-30,-40 -38,-118 0,-186 C38,-118 30,-40 0,0 Z';
    const RIB_D = 'M-1.3,-6 C-1,-60 -0.8,-120 0,-172 C0.8,-120 1,-60 1.3,-6 Z';
    const leaves = [
        [-404, -6, 0.55, 1.0, C.sky, C.skyDeep],
        [-396, -6, 0.2, 0.82, C.cloud, C.blue400],
        [-380, -6, -0.08, 0.6, C.sky300, C.skyMid],
        [462, -6, -0.5, 0.95, C.sky, C.skyDeep],
        [452, -6, -0.16, 0.78, C.sky300, C.skyMid],
        [436, -6, 0.12, 0.58, C.cloud, C.blue400],
    ].map(([x, y, rot, sc, top, bottom], i) => {
        const g = group(L.leaves, x * S, -y * S, 0);
        g.rotation.z = rot;
        part(g, LEAF_D, top, bottom, { grain: 0.05 });
        part(g, RIB_D, C.white, C.white, { opacity: 0.35, grain: 0 });
        return { g, rot, sc, phase: i * 1.37 };
    });

    // 3. Floor glow + ground line
    const floorGlow = canvasTex(512, 128, (ctx, w, h) => {
        const grad = ctx.createRadialGradient(w / 2, h / 2, 4, w / 2, h / 2, w / 2);
        grad.addColorStop(0, 'rgba(186,230,253,0.85)');
        grad.addColorStop(0.55, 'rgba(219,234,254,0.45)');
        grad.addColorStop(1, 'rgba(239,246,255,0)');
        ctx.save();
        ctx.scale(1, h / w);
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, w, w);
        ctx.restore();
    });
    const groundLine = canvasTex(512, 4, (ctx, w, h) => {
        const grad = ctx.createLinearGradient(0, 0, w, 0);
        grad.addColorStop(0, 'rgba(148,163,184,0)');
        grad.addColorStop(0.2, 'rgba(148,163,184,0.55)');
        grad.addColorStop(0.8, 'rgba(148,163,184,0.55)');
        grad.addColorStop(1, 'rgba(148,163,184,0)');
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, w, h);
    });
    const floorMeshes = [
        addTex(L.floor, new THREE.PlaneGeometry(9.2, 1.1), floorGlow.tex, { grain: 0 }),
        addTex(L.floor, new THREE.PlaneGeometry(8.4, 0.014), groundLine.tex, { grain: 0 }),
    ];
    floorMeshes[0].position.set(0.35, 0.02, 0);
    floorMeshes[1].position.set(0.35, 0.0, 0);

    // 4. Live analytics dashboard
    const DW = 4.9;
    const DH = 2.95;
    const dashBase = new THREE.Vector3(0.35, 2.12, 0);
    const dashG = group(L.dash, dashBase.x, dashBase.y, 0);

    const dashShadow = canvasTex(256, 160, (ctx, w, h) => {
        ctx.shadowColor = 'rgba(15,39,71,0.6)';
        ctx.shadowBlur = 26;
        ctx.shadowOffsetX = 1000;
        ctx.fillStyle = '#000';
        rr(ctx, 34 - 1000, 30, w - 68, h - 60, 18);
        ctx.fill();
    });
    const dashMeshes = [
        addTex(dashG, new THREE.PlaneGeometry(DW * 1.2, DH * 1.32), dashShadow.tex, { grain: 0, opacity: 0.32 }),
        addFlat(dashG, pathGeo(rrectD(-DW / 2, -DH / 2, DW, DH, 0.17), 0, 0, 1), C.mist, C.cloud, { grain: 0.04 }),
    ];
    dashMeshes[0].position.set(0.12, -0.22, 0);
    dashMeshes[1].position.set(0, -0.075, 0);

    const DASH = canvasTex(1024, 616);
    const boardMesh = addTex(dashG, new THREE.PlaneGeometry(DW, DH), DASH.tex, { grain: 0.012 });
    dashMeshes.push(boardMesh);

    const kpis = [
        { label: 'Dataset Terbit', value: 24, shown: 0, color: '#0069A8', flash: 0, delta: '+4' },
        { label: 'Responden', value: 1248, shown: 0, color: '#38BDF8', flash: 0, delta: '+12%' },
        { label: 'Arsip Data', value: 36, shown: 0, color: '#164988', flash: 0, delta: '+3' },
    ];
    const rings = [];
    const kpiAnchor = (i) => [120 + i * 186 + 35, 112 + 37];
    const canvasToWorld = (cx, cy) => [
        dashG.position.x + (cx / 1024 - 0.5) * DW,
        dashG.position.y + (0.5 - cy / 616) * DH,
    ];

    const drawDashboard = (t, intro) => {
        const ctx = DASH.ctx;
        if (!ctx) return;
        const W = 1024;
        const H = 616;
        ctx.clearRect(0, 0, W, H);
        ctx.textAlign = 'left';
        ctx.textBaseline = 'alphabetic';

        rr(ctx, 4, 4, W - 8, H - 8, 34);
        ctx.fillStyle = '#FFFFFF';
        ctx.fill();
        ctx.lineWidth = 4;
        ctx.strokeStyle = '#BFDBFE';
        ctx.stroke();

        // Rail
        rr(ctx, 22, 22, 72, H - 44, 24);
        ctx.fillStyle = '#EFF6FF';
        ctx.fill();
        rr(ctx, 38, 40, 40, 40, 12);
        ctx.fillStyle = '#0069A8';
        ctx.fill();
        ctx.fillStyle = '#FFFFFF';
        [0, 9, 18].forEach((o) => {
            rr(ctx, 48, 49 + o, 20, 6, 3);
            ctx.fill();
        });
        const active = Math.floor(t / 2.6) % 5;
        for (let i = 0; i < 5; i++) {
            const cy = 134 + i * 78;
            ctx.beginPath();
            ctx.arc(58, cy, 15, 0, Math.PI * 2);
            ctx.fillStyle = i === active ? '#0069A8' : '#DBEAFE';
            ctx.fill();
            if (i === active) {
                ctx.fillStyle = '#FFFFFF';
                rr(ctx, 52, cy - 6, 12, 12, 3);
                ctx.fill();
            }
        }

        // Header
        ctx.fillStyle = '#0F2747';
        ctx.font = `800 26px ${FONT}`;
        ctx.fillText('Ringkasan Satu Data', 120, 62);
        ctx.fillStyle = '#64748B';
        ctx.font = `500 15px ${FONT}`;
        ctx.fillText('Program Studi Sistem Informasi · UNUSA', 120, 88);

        const pulse = 0.5 + 0.5 * Math.sin(t * 3.2);
        rr(ctx, W - 178, 36, 142, 38, 19);
        ctx.fillStyle = '#E0F2FE';
        ctx.fill();
        ctx.beginPath();
        ctx.arc(W - 156, 55, 7 + pulse * 4, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(0,105,168,${0.08 + 0.18 * (1 - pulse)})`;
        ctx.fill();
        ctx.beginPath();
        ctx.arc(W - 156, 55, 5, 0, Math.PI * 2);
        ctx.fillStyle = '#0069A8';
        ctx.fill();
        ctx.fillStyle = '#0069A8';
        ctx.font = `800 13px ${FONT}`;
        ctx.fillText('DATA LIVE', W - 142, 60);

        // KPI cards
        kpis.forEach((k, i) => {
            const x = 120 + i * 186;
            const y = 112;
            const f = k.flash;
            rr(ctx, x, y, 172, 100, 18);
            ctx.fillStyle = f > 0.01 ? mixCss(0xf8fbff, 0xe0f2fe, f) : '#F8FBFF';
            ctx.fill();
            ctx.lineWidth = 2 + f * 2;
            ctx.strokeStyle = f > 0.01 ? `rgba(56,189,248,${0.35 + 0.65 * f})` : '#DBEAFE';
            ctx.stroke();

            rr(ctx, x + 16, y + 18, 38, 38, 11);
            ctx.fillStyle = k.color;
            ctx.fill();
            ctx.fillStyle = '#FFFFFF';
            [[24, 12], [32, 18], [40, 9]].forEach(([bx, bh]) => {
                rr(ctx, x + bx - 2, y + 46 - bh, 5, bh, 2);
                ctx.fill();
            });

            ctx.fillStyle = '#64748B';
            ctx.font = `600 13px ${FONT}`;
            ctx.fillText(k.label, x + 66, y + 36);
            ctx.fillStyle = f > 0.05 ? '#0069A8' : '#0F2747';
            ctx.font = `800 28px ${FONT}`;
            ctx.fillText(Math.round(k.shown).toLocaleString('id-ID'), x + 66, y + 70);

            rr(ctx, x + 16, y + 68, 40, 18, 9);
            ctx.fillStyle = '#E0F2FE';
            ctx.fill();
            ctx.fillStyle = '#0069A8';
            ctx.font = `800 10px ${FONT}`;
            ctx.textAlign = 'center';
            ctx.fillText(k.delta, x + 36, y + 81);
            ctx.textAlign = 'left';
        });

        // Landing rings
        rings.forEach((r) => {
            const [ax, ay] = kpiAnchor(r.i);
            ctx.beginPath();
            ctx.arc(ax, ay, 22 + 70 * r.t, 0, Math.PI * 2);
            ctx.lineWidth = 1 + 4 * (1 - r.t);
            ctx.strokeStyle = `rgba(56,189,248,${1 - r.t})`;
            ctx.stroke();
        });

        // Bar chart
        rr(ctx, 120, 228, 330, 256, 18);
        ctx.fillStyle = '#F8FBFF';
        ctx.fill();
        ctx.lineWidth = 2;
        ctx.strokeStyle = '#E2ECF8';
        ctx.stroke();
        ctx.fillStyle = '#0F2747';
        ctx.font = `700 15px ${FONT}`;
        ctx.fillText('Pengisian Formulir', 140, 258);
        ctx.fillStyle = '#94A3B8';
        ctx.font = `500 12px ${FONT}`;
        ctx.textAlign = 'right';
        ctx.fillText('Jan – Jul', 430, 258);
        ctx.textAlign = 'center';
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'];
        const base = [0.42, 0.6, 0.5, 0.74, 0.62, 0.9, 0.78];
        const by = 446;
        const bw = 28;
        const gap = (330 - 52 - 7 * bw) / 6;
        base.forEach((b, i) => {
            const g = easeOutCubic(span(intro, 0.4 + i * 0.07, 1.1 + i * 0.07));
            const h = 150 * b * (0.9 + 0.1 * Math.sin(t * 1.5 + i * 0.9)) * g;
            const x = 146 + i * (bw + gap);
            const grad = ctx.createLinearGradient(0, by - h, 0, by);
            if (i === 5) {
                grad.addColorStop(0, '#0069A8');
                grad.addColorStop(1, '#38BDF8');
            } else {
                grad.addColorStop(0, '#7DD3FC');
                grad.addColorStop(1, '#BAE6FD');
            }
            ctx.fillStyle = grad;
            rrTop(ctx, x, by - h, bw, h, 8);
            ctx.fill();
            ctx.fillStyle = '#94A3B8';
            ctx.font = `600 11px ${FONT}`;
            ctx.fillText(months[i], x + bw / 2, by + 20);
            if (i === 5 && g > 0.6) {
                rr(ctx, x - 8, by - h - 30, bw + 16, 22, 8);
                ctx.fillStyle = '#0F2747';
                ctx.fill();
                ctx.fillStyle = '#FFFFFF';
                ctx.font = `800 11px ${FONT}`;
                ctx.fillText(String(Math.round(86 * g)), x + bw / 2, by - h - 15);
            }
        });
        ctx.textAlign = 'left';
        ctx.fillStyle = '#E2E8F0';
        ctx.fillRect(140, by, 290, 2);

        // Line chart
        rr(ctx, 464, 228, 214, 256, 18);
        ctx.fillStyle = '#F8FBFF';
        ctx.fill();
        ctx.strokeStyle = '#E2ECF8';
        ctx.lineWidth = 2;
        ctx.stroke();
        ctx.fillStyle = '#0F2747';
        ctx.font = `700 15px ${FONT}`;
        ctx.fillText('Tren Arsip Data', 482, 258);
        const lg = easeOutCubic(span(intro, 0.6, 1.4));
        const pts = [];
        for (let i = 0; i < 8; i++) {
            const v = 0.3 + 0.075 * i + 0.09 * Math.sin(t * 0.9 + i * 1.2);
            pts.push([484 + i * (176 / 7), 446 - v * 140 * lg]);
        }
        const curve = () => {
            ctx.moveTo(pts[0][0], pts[0][1]);
            for (let i = 1; i < pts.length; i++) {
                const mx = (pts[i - 1][0] + pts[i][0]) / 2;
                const my = (pts[i - 1][1] + pts[i][1]) / 2;
                ctx.quadraticCurveTo(pts[i - 1][0], pts[i - 1][1], mx, my);
            }
            ctx.lineTo(pts[pts.length - 1][0], pts[pts.length - 1][1]);
        };
        ctx.beginPath();
        curve();
        ctx.lineTo(660, 446);
        ctx.lineTo(484, 446);
        ctx.closePath();
        const area = ctx.createLinearGradient(0, 290, 0, 446);
        area.addColorStop(0, 'rgba(56,189,248,0.34)');
        area.addColorStop(1, 'rgba(56,189,248,0)');
        ctx.fillStyle = area;
        ctx.fill();
        ctx.beginPath();
        curve();
        ctx.lineWidth = 3.5;
        ctx.lineJoin = 'round';
        ctx.lineCap = 'round';
        ctx.strokeStyle = '#0069A8';
        ctx.stroke();
        const end = pts[pts.length - 1];
        ctx.beginPath();
        ctx.arc(end[0], end[1], 7 + pulse * 6, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(0,105,168,${0.12 + 0.14 * (1 - pulse)})`;
        ctx.fill();
        ctx.beginPath();
        ctx.arc(end[0], end[1], 5.5, 0, Math.PI * 2);
        ctx.fillStyle = '#0069A8';
        ctx.fill();
        ctx.lineWidth = 2.5;
        ctx.strokeStyle = '#FFFFFF';
        ctx.stroke();

        // Pie panel
        rr(ctx, 694, 112, 306, 372, 20);
        ctx.fillStyle = '#F8FBFF';
        ctx.fill();
        ctx.strokeStyle = '#E2ECF8';
        ctx.lineWidth = 2;
        ctx.stroke();
        ctx.fillStyle = '#0F2747';
        ctx.font = `700 15px ${FONT}`;
        ctx.fillText('Kategori Data', 714, 142);
        ctx.fillStyle = '#94A3B8';
        ctx.font = `500 12px ${FONT}`;
        ctx.textAlign = 'right';
        ctx.fillText('4 kelompok', 980, 142);
        ctx.textAlign = 'left';

        const pcx = 847;
        const pcy = 258;
        const pr = 86;
        ctx.beginPath();
        ctx.ellipse(pcx, pcy + pr + 14, pr * 0.82, 11, 0, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(15,39,71,0.07)';
        ctx.fill();
        const values = [38, 27, 20, 15];
        const colors = ['#0069A8', '#38BDF8', '#93C5FD', '#164988'];
        const sweepEnd = Math.PI * 2 * easeOutCubic(span(intro, 0.45, 1.35));
        const start = -Math.PI / 2 + t * 0.1;
        let a = start;
        let firstMid = 0;
        values.forEach((v, i) => {
            const a1 = a + (v / 100) * Math.PI * 2;
            const stop = Math.min(a1, start + sweepEnd);
            if (stop > a) {
                const mid = (a + a1) / 2;
                const off = i === 0 ? 10 + 5 * Math.sin(t * 2.1) : 0;
                const ox = Math.cos(mid) * off;
                const oy = Math.sin(mid) * off;
                if (i === 0) firstMid = mid;
                ctx.beginPath();
                ctx.moveTo(pcx + ox, pcy + oy);
                ctx.arc(pcx + ox, pcy + oy, pr, a, stop);
                ctx.closePath();
                ctx.fillStyle = colors[i];
                ctx.fill();
                ctx.lineWidth = 3;
                ctx.strokeStyle = '#F8FBFF';
                ctx.stroke();
            }
            a = a1;
        });
        if (sweepEnd > Math.PI * 1.9) {
            const off = 10 + 5 * Math.sin(t * 2.1);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = `800 17px ${FONT}`;
            ctx.textAlign = 'center';
            ctx.fillText('38%', pcx + Math.cos(firstMid) * (pr * 0.58 + off), pcy + Math.sin(firstMid) * (pr * 0.58 + off) + 6);
            ctx.textAlign = 'left';
        }
        const legend = ['Akademik', 'Penelitian', 'Pengabdian', 'Kemahasiswaan'];
        legend.forEach((label, i) => {
            const lx = 714 + (i % 2) * 146;
            const ly = 380 + Math.floor(i / 2) * 48;
            rr(ctx, lx, ly, 14, 14, 4);
            ctx.fillStyle = colors[i];
            ctx.fill();
            ctx.fillStyle = '#334155';
            ctx.font = `600 13px ${FONT}`;
            ctx.fillText(label, lx + 22, ly + 12);
            ctx.fillStyle = '#0F2747';
            ctx.font = `800 13px ${FONT}`;
            ctx.fillText(`${values[i]}%`, lx + 22, ly + 30);
        });

        // Bottom status strip
        rr(ctx, 120, 500, 880, 92, 20);
        ctx.fillStyle = '#F0F7FF';
        ctx.fill();
        ['#0069A8', '#38BDF8', '#164988'].forEach((col, i) => {
            const x = 140 + i * 292;
            ctx.beginPath();
            ctx.arc(x + 20, 546, 19, 0, Math.PI * 2);
            ctx.fillStyle = col;
            ctx.fill();
            ctx.beginPath();
            ctx.moveTo(x + 12, 546);
            ctx.lineTo(x + 18, 552);
            ctx.lineTo(x + 28, 540);
            ctx.lineWidth = 3.5;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.strokeStyle = '#FFFFFF';
            ctx.stroke();
            rr(ctx, x + 52, 528, 128, 10, 5);
            ctx.fillStyle = '#93C5FD';
            ctx.fill();
            rr(ctx, x + 52, 546, 84, 8, 4);
            ctx.fillStyle = '#BFDBFE';
            ctx.fill();
            rr(ctx, x + 52, 564, 200, 7, 3.5);
            ctx.fillStyle = '#DBEAFE';
            ctx.fill();
            const prog = easeInOut((t * 0.16 + i * 0.31) % 1);
            rr(ctx, x + 52, 564, Math.max(7, 200 * prog), 7, 3.5);
            ctx.fillStyle = col;
            ctx.fill();
        });

        DASH.tex.needsUpdate = true;
    };

    // 5. Floating sphere (top-right)
    const sphereG = group(L.sphere, 3.1, 3.95, 0);
    const sphereMeshes = [
        addFlat(sphereG, pathGeo(ellipseD(0, 0, 0.17), 0, 0, 1), C.sky300, C.skyDeep, { grain: 0.05 }),
        addFlat(sphereG, pathGeo(ellipseD(-0.05, -0.06, 0.05), 0, 0, 1), C.white, C.white, { grain: 0, opacity: 0.55 }),
    ];

    // 6. Floating pie coin (top-left)
    const coinG = group(L.coin, -3.35, 3.92, 0);
    coinG.rotation.z = 0.18;
    const WEDGE_D = 'M0,0 L40.9,-10.5 A48,20 0 0,1 43.2,8.7 Z';
    part(coinG, ellipseD(0, 7, 48, 20), C.royalDeep, C.navy, { grain: 0.05 });
    part(coinG, 'M0,0 L43.2,8.7 A48,20 0 1,1 40.9,-10.5 Z', C.mist, C.cloud, { grain: 0.06 });
    const coinSlice = group(coinG);
    const coinSliceEdge = part(coinSlice, WEDGE_D, C.navy, C.navy, { grain: 0.04 });
    coinSliceEdge.position.y = -6 * S;
    part(coinSlice, WEDGE_D, C.royal, C.royalLow, { grain: 0.05 });

    // 7. Contact shadows
    const shadowGeo = pathGeo(ellipseD(0, 0, 74, 10));
    const womanShadow = addFlat(L.shadows, shadowGeo, C.navy, C.navy, { grain: 0, opacity: 0.12 });
    const manShadow = addFlat(L.shadows, shadowGeo, C.navy, C.navy, { grain: 0, opacity: 0.12 });

    /* ------------------------------------------------------------------ */
    /* Character rigs                                                      */
    /* ------------------------------------------------------------------ */
    const L1 = 58;
    const L2 = 52;
    const UPPER_D = 'M-11,-4 C-13,18 -12,42 -10,60 L10,60 C12,42 13,18 11,-4 C6,-11 -6,-11 -11,-4 Z';
    const FORE_D = 'M-10,-2 C-10,18 -9,38 -8,52 L8,52 C9,38 10,18 10,-2 C6,-8 -6,-8 -10,-2 Z';

    const buildCard = (parent) => {
        const g = group(parent);
        g.userData.meshes = [
            part(g, rrectD(-8, -58, 86, 54, 9), C.sky, C.skyMid),
            part(g, rrectD(-5, -55, 80, 48, 7), C.white, C.snow, { grain: 0.015 }),
            part(g, rrectD(1, -49, 18, 18, 5), C.royal, C.royalDeep),
            part(g, 'M5,-35 H8 V-41 H5 Z M9.5,-35 H12.5 V-45 H9.5 Z M14,-35 H17 V-39 H14 Z', C.white),
            part(g, rrectD(26, -47, 42, 5, 2.5), C.cloud),
            part(g, rrectD(26, -38, 30, 4, 2), C.mist),
            part(g, rrectD(1, -22, 68, 8, 4), C.ice),
            part(g, rrectD(1, -22, 40, 8, 4), C.sky300),
        ];
        return g;
    };

    const buildArm = (root, top, bottom, cuff) => {
        const shoulder = group(root);
        part(shoulder, UPPER_D, top, bottom);
        const elbow = group(shoulder, 0, -L1 * S, 0);
        part(elbow, FORE_D, top, bottom);
        part(elbow, rrectD(-8.5, 44, 17, 9, 4), cuff);
        return { shoulder, elbow, sign: 0 };
    };

    const buildCharacter = (layer, cfg) => {
        const isW = cfg.kind === 'woman';
        const root = group(layer, cfg.x, 0, 0);
        const pal = isW
            ? {
                  shirt: C.sky, shirtLow: C.skyMid, shade: C.skyDeep, hem: C.skyDeep,
                  sleeveF: C.sky, sleeveFLow: C.skyMid, sleeveB: C.skyMid, sleeveBLow: C.skyDeep,
                  legF: C.royal, legFLow: C.royalLow, legB: C.royalDeep, legBLow: C.royalDeepLow,
                  collar: C.ice, cuff: C.skyDeep,
              }
            : {
                  shirt: C.royal, shirtLow: C.royalLow, shade: C.royalDeep, hem: C.royalDeep,
                  sleeveF: C.royal, sleeveFLow: C.royalLow, sleeveB: C.royalDeep, sleeveBLow: C.royalDeepLow,
                  legF: C.royalDeep, legFLow: C.royalDeepLow, legB: C.navy, legBLow: C.navy,
                  collar: C.royalDeep, cuff: C.royalDeep,
              };

        // Legs (back first)
        const backLeg = pivot(root, isW ? [-18, -198] : [-16, -200]);
        part(backLeg, isW ? rrectD(-35, -22, 12, 14, 4) : rrectD(-27, -20, 12, 12, 4), C.skinShade);
        part(
            backLeg,
            isW
                ? 'M-36,-200 C-38,-130 -46,-70 -50,-16 L-8,-16 C-6,-70 -4,-130 -2,-200 Z'
                : 'M-30,-202 C-31,-130 -34,-70 -36,-14 L-6,-14 C-5,-70 -3,-130 -2,-202 Z',
            pal.legB,
            pal.legBLow
        );
        if (isW) {
            part(backLeg, 'M-45,-8 C-45,-15 -24,-16 -18,-10 C-14,-7 -11,-4 -11,0 L-47,0 C-47,-3 -46,-6 -45,-8 Z', C.navy, C.navySoft);
        } else {
            const heel = pivot(backLeg, [-4, -1]);
            heel.rotation.z = -0.3;
            part(heel, 'M-38,-8 C-38,-15 -16,-16 -10,-10 C-6,-7 -3,-4 -3,0 L-40,0 C-40,-3 -39,-6 -38,-8 Z', C.navy, C.navySoft);
            backLeg.rotation.z = -0.08;
        }

        const frontLeg = pivot(root, isW ? [18, -198] : [16, -200]);
        part(frontLeg, isW ? rrectD(24, -22, 12, 14, 4) : rrectD(15, -20, 12, 12, 4), C.skinShade);
        part(
            frontLeg,
            isW
                ? 'M-4,-200 C-2,-130 4,-70 8,-16 L52,-16 C48,-70 42,-130 38,-200 Z'
                : 'M-2,-202 C0,-130 4,-70 6,-14 L36,-14 C34,-70 32,-130 30,-202 Z',
            pal.legF,
            pal.legFLow
        );
        part(
            frontLeg,
            isW
                ? 'M16,-8 C16,-15 38,-16 44,-10 C48,-7 52,-4 52,0 L14,0 C14,-3 15,-6 16,-8 Z'
                : 'M8,-8 C8,-15 30,-16 36,-10 C40,-7 44,-4 44,0 L6,0 C6,-3 7,-6 8,-8 Z',
            C.navy,
            C.navySoft
        );

        if (isW) {
            part(root, 'M-41,-210 C-20,-214 22,-214 42,-210 L40,-188 L-40,-188 Z', C.royal, C.royalLow);
        }

        // Far arm (behind torso)
        const backArm = buildArm(root, pal.sleeveB, pal.sleeveBLow, pal.cuff);

        // Torso + head
        const torso = pivot(root, [0, -196]);
        part(
            torso,
            isW
                ? 'M-30,-300 C-16,-308 18,-308 32,-300 C44,-294 47,-272 46,-248 L41,-190 C20,-184 -22,-184 -41,-190 L-44,-248 C-45,-272 -42,-294 -30,-300 Z'
                : 'M-36,-304 C-18,-312 20,-312 38,-304 C50,-298 52,-274 51,-248 L47,-184 C24,-178 -26,-178 -47,-184 L-50,-248 C-51,-274 -48,-298 -36,-304 Z',
            pal.shirt,
            pal.shirtLow
        );
        part(
            torso,
            isW
                ? 'M-30,-300 C-42,-294 -45,-272 -44,-248 L-41,-190 C-35,-188 -29,-187 -22,-186 C-27,-228 -27,-268 -16,-305 Z'
                : 'M-36,-304 C-48,-298 -51,-274 -50,-248 L-47,-184 C-40,-182 -33,-181 -26,-180 C-31,-226 -31,-268 -20,-310 Z',
            pal.shade,
            pal.shade,
            { opacity: 0.75 }
        );
        part(torso, isW ? rrectD(-41, -198, 82, 10, 5) : rrectD(-47, -192, 94, 10, 5), pal.hem);
        if (!isW) {
            // lanyard + campus ID badge
            part(torso, 'M-9,-303 L3,-266 L5.5,-267 L-6,-304 Z M11,-303 L7,-266 L9.5,-265.5 L13.5,-302 Z', C.ice, C.ice, { opacity: 0.9 });
            part(torso, rrectD(-4, -268, 18, 22, 3), C.white, C.snow);
            part(torso, rrectD(-4, -268, 18, 7, 3), C.sky, C.sky);
        }

        const headBack = isW ? pivot(torso, [0, -320]) : null;
        if (headBack) {
            part(
                headBack,
                'M-34,-352 C-38,-398 40,-402 40,-352 C41,-336 42,-322 40,-312 C26,-305 -22,-305 -36,-312 C-38,-324 -36,-340 -34,-352 Z',
                C.navySoft,
                C.navy
            );
        }

        part(torso, rrectD(-9, -330, 18, 34, 7), C.skinShade);
        part(
            torso,
            isW
                ? 'M-17,-304 C-9,-294 9,-294 17,-304 C11,-290 -11,-290 -17,-304 Z'
                : 'M-16,-306 C-8,-298 8,-298 16,-306 C12,-296 -12,-296 -16,-306 Z',
            pal.collar
        );

        const head = pivot(torso, [0, -320]);
        part(head, ellipseD(3, -352, 27, 31), C.skin, C.skinLow, { grain: 0.03 });
        if (isW) {
            part(head, 'M-30,-356 C-30,-392 36,-396 36,-358 C34,-352 32,-346 30,-342 C26,-356 14,-366 -2,-364 C-14,-362 -24,-360 -30,-356 Z', C.navySoft, C.navy);
            part(head, 'M-30,-358 C-35,-340 -34,-322 -28,-312 L-20,-314 C-24,-328 -24,-344 -20,-360 Z', C.navy);
            part(head, 'M-6,-386 C6,-391 18,-388 25,-381 C14,-384 4,-385 -6,-382 Z', 0x2a4a80, 0x2a4a80, { opacity: 0.9 });
        } else {
            part(head, ellipseD(-21, -350, 6, 8.5), C.skinShade);
            part(head, 'M-26,-352 C-30,-392 34,-398 36,-360 C36,-354 34,-350 32,-346 C30,-358 20,-366 6,-366 C-6,-366 -16,-362 -20,-354 C-22,-350 -24,-346 -24,-342 C-26,-345 -26,-349 -26,-352 Z', C.navySoft, C.navy);
            part(head, `${ellipseD(-6, -384, 14, 10)} ${ellipseD(12, -388, 13, 9)} ${ellipseD(26, -378, 10, 8)}`, C.navySoft, C.navy);
            part(head, 'M-25,-352 L-18,-352 L-18,-336 L-24,-338 Z', C.navy);
        }
        part(head, 'M28,-347 Q33.5,-341 28,-338.5 Z', C.skinShade);
        part(head, ellipseD(21, -339, 5.5, 3.2), C.blush, C.blush, { opacity: 0.55, grain: 0 });

        const eyes = pivot(head, [12, -350]);
        part(eyes, `${ellipseD(4, -350, 2.9, 3.9)} ${ellipseD(19, -350, 2.9, 3.9)}`, C.navy);
        eyes.userData.base = eyes.position.clone();

        const eyesClosed = part(
            head,
            'M0,-351 Q4,-345 8,-351 L8,-349.4 Q4,-346.6 0,-349.4 Z M15,-351 Q19,-345 23,-351 L23,-349.4 Q19,-346.6 15,-349.4 Z',
            C.navy,
            C.navy,
            { opacity: 0, grain: 0 }
        );

        const brows = pivot(head, [12, -360]);
        part(brows, 'M-1,-359 Q4,-362.5 9,-359.5 L9,-358 Q4,-360.6 -1,-357.6 Z M14,-359.5 Q19,-362.5 24,-359 L24,-357.6 Q19,-360.6 14,-358 Z', isW ? 0x2a4a80 : C.navy, isW ? 0x2a4a80 : C.navy, { grain: 0 });
        brows.userData.base = brows.position.clone();

        const mouth = pivot(head, [14, -334]);
        part(mouth, 'M8,-335 Q14,-328 20,-335 Q14,-331.5 8,-335 Z', C.lip, C.lip, { grain: 0 });

        // Prop (tablet for the analyst, data card for the engineer)
        let tablet = null;
        let tabletBars = [];
        let card = null;
        if (isW) {
            tablet = group(root);
            part(tablet, rrectD(-50, -36, 100, 72, 9), C.royal, C.royalDeep);
            part(tablet, rrectD(-44, -30, 88, 60, 6), C.white, C.ice, { grain: 0.015 });
            part(tablet, rrectD(-36, -24, 40, 5, 2.5), C.cloud);
            part(tablet, rrectD(24, -24, 12, 5, 2.5), C.mist);
            part(tablet, 'M-38,22 H38 V24 H-38 Z', C.mist);
            const barCols = [C.royal, C.sky, C.royalDeep, C.skyMid, C.cloud];
            tabletBars = barCols.map((col, i) => {
                const bg = group(tablet, (-30 + i * 15) * S, -22 * S, 0);
                part(bg, 'M-5,0 H5 V-30 H-5 Z', col, col, { grain: 0.02 });
                return { g: bg, base: [0.62, 0.95, 0.75, 1.1, 0.5][i], phase: i * 1.1 };
            });
        } else {
            card = buildCard(root);
        }

        // Near arm
        const frontArm = buildArm(root, pal.sleeveF, pal.sleeveFLow, pal.cuff);
        const handGeo = pathGeo(ellipseD(0, 0, 8.6, 8.2));
        const backHand = addFlat(root, handGeo, C.skin, C.skinShade);
        const frontHand = addFlat(root, handGeo, C.skin, C.skinShade);

        return {
            isW, root, torso, head, headBack, eyes, eyesClosed, brows, mouth,
            backArm, frontArm, backHand, frontHand, tablet, tabletBars, card,
            shoulderB: isW ? [-31, -290] : [-37, -294],
            shoulderF: isW ? [33, -290] : [39, -294],
            baseScale: cfg.scale,
            mirror: cfg.mirror,
            phase: cfg.phase,
            introA: cfg.introA,
            blinkT: 1.2 + Math.random() * 2.4,
            dyn: {
                tilt: 0, gx: 0, gy: 0, closed: 0, smile: 1, brow: 0,
                tabX: 24, tabY: -232, tabR: -0.07,
                handX: 46, handY: -248, backX: -58, backY: -196, cardRot: 0.14,
            },
        };
    };

    const woman = buildCharacter(L.woman, { kind: 'woman', x: -2.85, scale: 1, mirror: false, phase: 0, introA: 0.35 });

    // 8. Rising isometric bars from a portal (front centre)
    const barsG = group(L.bars, 0.84, 0.03, 0);
    const barsMeshes = [
        addFlat(barsG, pathGeo(ellipseD(0, 0, 0.5, 0.135), 0, 0, 1), C.cloudSoft, C.pale, { grain: 0.04 }),
        addFlat(barsG, pathGeo(ellipseD(0, 0, 0.42, 0.105), 0, 0, 1), C.navySoft, C.navy, { grain: 0.04 }),
        addFlat(barsG, pathGeo(ellipseD(0.74, 0, 0.075, 0.026), 0, 0, 1), C.navy, C.navy, { grain: 0 }),
    ];
    const prisms = [
        { x: -0.25, w: 0.16, d: 0.12, base: 0.5, cols: [C.royal, C.royalDeep, C.sky300] },
        { x: -0.06, w: 0.17, d: 0.12, base: 0.84, cols: [C.sky, C.skyDeep, C.ice] },
        { x: 0.14, w: 0.15, d: 0.11, base: 0.42, cols: [C.royalDeep, C.navy, C.cloud] },
    ].map((p) => ({
        ...p,
        front: addFlat(barsG, quadGeo(), p.cols[0], p.cols[0], { grain: 0.05 }),
        side: addFlat(barsG, quadGeo(), p.cols[1], p.cols[1], { grain: 0.05 }),
        top: addFlat(barsG, quadGeo(), p.cols[2], p.cols[2], { grain: 0.04 }),
    }));
    prisms.forEach((p) => {
        p.front.material.uniforms.uTop.value = hexVec(p.cols[0]).lerp(hexVec(C.white), 0.18);
    });
    const holeY = (x) => -0.105 * Math.sqrt(Math.max(0, 1 - (x / 0.42) ** 2)) * 0.55;

    const man = buildCharacter(L.man, { kind: 'man', x: 3.32, scale: 1.06, mirror: true, phase: 1.7, introA: 0.5 });

    // 9. Flying data card
    const flyCard = buildCard(L.fly);
    flyCard.visible = false;

    // 10. Ambient particles + sparks
    const dotGeo = pathGeo(ellipseD(0, 0, 1), 0, 0, 1);
    const confettiGeo = pathGeo(rrectD(-1, -0.6, 2, 1.2, 0.3), 0, 0, 1);
    const ambient = Array.from({ length: 12 }, (_, i) => {
        const m = addFlat(L.fx, dotGeo, i % 2 ? C.sky300 : C.cloudSoft, i % 2 ? C.sky300 : C.cloudSoft, { grain: 0, opacity: 0.35 });
        const size = 0.018 + Math.random() * 0.03;
        m.scale.set(size, size, 1);
        return {
            m,
            x: -3.6 + Math.random() * 8,
            y: 0.3 + Math.random() * 4.1,
            z: -1.2 + Math.random() * 1.4,
            speed: 0.06 + Math.random() * 0.09,
            phase: Math.random() * Math.PI * 2,
            base: 0.2 + Math.random() * 0.3,
        };
    });
    const sparkCols = [C.royal, C.sky, C.sky300, C.cloud, C.royalDeep];
    const sparks = Array.from({ length: 30 }, (_, i) => {
        const col = sparkCols[i % sparkCols.length];
        const m = addFlat(L.fx, i % 2 ? confettiGeo : dotGeo, col, col, { grain: 0, opacity: 0 });
        m.visible = false;
        return { m, vx: 0, vy: 0, vr: 0, age: 0, life: 0, size: 0.03 };
    });
    const burst = (x, y, z, count, power = 1) => {
        let n = 0;
        for (const s of sparks) {
            if (s.life > 0) continue;
            const ang = Math.random() * Math.PI * 2;
            const sp = (0.8 + Math.random() * 1.6) * power;
            s.vx = Math.cos(ang) * sp;
            s.vy = Math.sin(ang) * sp * 0.8 + 1.1 * power;
            s.vr = (Math.random() - 0.5) * 12;
            s.age = 0;
            s.life = 0.8 + Math.random() * 0.7;
            s.size = 0.022 + Math.random() * 0.03;
            s.m.position.set(x, y, z - L.fx.position.z);
            s.m.rotation.z = Math.random() * Math.PI;
            s.m.visible = true;
            n += 1;
            if (n >= count) break;
        }
    };

    /* ------------------------------------------------------------------ */
    /* Animation state                                                     */
    /* ------------------------------------------------------------------ */
    const initialMood = el.dataset.initialMood || 'idle';
    const state = {
        mood: initialMood === 'error' ? 'idle' : initialMood,
        errorT: initialMood === 'error' ? 0 : 99,
        nodT: 99,
        jumpT: 99,
        reactT: 99,
        surge: 0,
    };
    const cardLoop = { phase: 'hold', t: 0, popT: 1, idx: 0 };
    const flight = { active: false, t: 0, p0: [0, 0, 0], p2: [0, 0, 0], rot0: 0, idx: 0 };
    const pointer = { x: 0, y: 0 };
    const sp = { x: 0, y: 0 };
    let elapsed = 0;
    let introT = reduced ? 10 : 0;
    let dashAcc = 1;

    const U = (v) => v * S;

    const solveArm = (arm, sx, sy, tx, ty) => {
        const l1 = L1 * S;
        const l2 = L2 * S;
        const dx = tx - sx;
        const dy = ty - sy;
        const dist = clamp(Math.hypot(dx, dy), Math.abs(l1 - l2) + 0.001, (l1 + l2) * 0.999);
        const base = Math.atan2(dy, dx);
        const a = Math.acos(clamp((l1 * l1 + dist * dist - l2 * l2) / (2 * l1 * dist), -1, 1));
        const eyA = Math.sin(base + a);
        const eyB = Math.sin(base - a);
        if (arm.sign === 0) arm.sign = eyA < eyB ? 1 : -1;
        else if (arm.sign === 1 && eyB < eyA - 0.35) arm.sign = -1;
        else if (arm.sign === -1 && eyA < eyB - 0.35) arm.sign = 1;
        const ang = base + arm.sign * a;
        const ex = sx + Math.cos(ang) * l1;
        const ey = sy + Math.sin(ang) * l1;
        const fore = Math.atan2(ty - ey, tx - ex);
        arm.shoulder.position.set(sx, sy, 0);
        arm.shoulder.rotation.z = ang + Math.PI / 2;
        arm.elbow.rotation.z = fore - ang;
        return [ex + Math.cos(fore) * l2, ey + Math.sin(fore) * l2];
    };

    const shoulderPos = (rig, abs) => {
        const ox = abs[0] * S;
        const oy = -(abs[1] + 196) * S * rig.torso.scale.y;
        const r = rig.torso.rotation.z;
        const c = Math.cos(r);
        const s = Math.sin(r);
        return [rig.torso.position.x + ox * c - oy * s, rig.torso.position.y + ox * s + oy * c];
    };

    const poseFace = (rig, P, dt) => {
        const d = rig.dyn;
        d.tilt = damp(d.tilt, P.tilt, 7, dt);
        d.gx = damp(d.gx, P.gx, 10, dt);
        d.gy = damp(d.gy, P.gy, 10, dt);
        d.closed = damp(d.closed, P.closed, 15, dt);
        d.smile = damp(d.smile, P.smile, 9, dt);
        d.brow = damp(d.brow, P.brow, 10, dt);

        rig.torso.scale.y = 1 + Math.sin(elapsed * 2.2 + rig.phase) * 0.011;
        rig.torso.rotation.z = Math.sin(elapsed * 0.9 + rig.phase) * 0.014;
        rig.head.rotation.z = d.tilt + Math.sin(elapsed * 1.3 + rig.phase) * 0.018;
        if (rig.headBack) rig.headBack.rotation.z = rig.head.rotation.z * 0.9;

        rig.blinkT -= dt;
        let blink = 1;
        if (rig.blinkT < 0) {
            const k = -rig.blinkT / 0.16;
            if (k >= 1) rig.blinkT = 2.4 + Math.random() * 2.8;
            else blink = Math.abs(1 - 2 * k);
        }
        rig.eyes.scale.y = Math.max(0.06, blink * (1 - d.closed));
        rig.eyes.position.x = rig.eyes.userData.base.x + d.gx * 2.6 * S;
        rig.eyes.position.y = rig.eyes.userData.base.y - d.gy * 1.7 * S;
        rig.eyesClosed.material.uniforms.uOpacity.value = clamp01((d.closed - 0.35) / 0.5);
        rig.brows.position.x = rig.brows.userData.base.x + d.gx * 1.2 * S;
        rig.brows.position.y = rig.brows.userData.base.y + d.brow * 1.6 * S;
        rig.mouth.scale.set(1 + (Math.abs(d.smile) - 1) * 0.3, d.smile, 1);
    };

    const placeRoot = (rig, shadow, hopY) => {
        const s = rig.baseScale * easeOutBack(span(introT, rig.introA, rig.introA + 0.75));
        rig.root.scale.set(s * (rig.mirror ? -1 : 1), s, 1);
        rig.root.position.y = hopY;
        const shrink = Math.max(0.45, 1 - hopY * 1.8);
        shadow.position.x = rig.root.position.x;
        shadow.scale.set(shrink * (s / rig.baseScale), 1, 1);
        shadow.material.uniforms.uOpacity.value = 0.12 * shrink * clamp01(s);
    };

    const launchCard = () => {
        const c = man.card;
        flight.active = true;
        flight.t = 0;
        flight.idx = cardLoop.idx % 3;
        cardLoop.idx += 1;
        const sx = man.root.scale.x;
        const sy = man.root.scale.y;
        flight.p0 = [man.root.position.x + c.position.x * sx, man.root.position.y + c.position.y * sy, L.man.position.z];
        const [ax, ay] = kpiAnchor(flight.idx);
        const [tx, ty] = canvasToWorld(ax, ay);
        const endScale = 0.44;
        flight.p2 = [tx + 10 * S * endScale, ty - 40 * S * endScale, L.dash.position.z + 0.05];
        flight.rot0 = -c.rotation.z;
        flight.scale0 = Math.abs(sx);
        flight.endScale = endScale;
        flyCard.visible = true;
    };

    const landCard = () => {
        const k = kpis[flight.idx];
        k.value += flight.idx === 1 ? 9 + Math.round(Math.random() * 14) : 1;
        k.flash = 1;
        rings.push({ i: flight.idx, t: 0 });
        const [ax, ay] = kpiAnchor(flight.idx);
        const [tx, ty] = canvasToWorld(ax, ay);
        burst(tx, ty, L.dash.position.z + 0.1, 7, 0.55);
        state.reactT = 0;
        state.surge = 1;
    };

    const celebrate = (big = false) => {
        state.jumpT = 0;
        state.surge = 1;
        state.reactT = 0;
        burst(dashG.position.x, dashG.position.y + 0.4, L.dash.position.z + 0.2, big ? 24 : 12, big ? 1.25 : 0.85);
    };

    const update = (dt) => {
        elapsed += dt;
        introT += dt;
        state.errorT += dt;
        state.nodT += dt;
        state.jumpT += dt;
        state.reactT += dt;
        state.surge = Math.max(0, state.surge - dt * 1.1);

        sp.x = damp(sp.x, pointer.x, 4, dt);
        sp.y = damp(sp.y, pointer.y, 4, dt);

        const mood = state.mood;
        const t = elapsed;

        // Intro reveals
        const bgE = easeOutCubic(span(introT, 0, 0.9));
        setOpacity(bgMeshes, bgE);
        L.bg.position.y = -0.25 * (1 - bgE);
        setOpacity(floorMeshes, bgE);
        leaves.forEach((lf, i) => {
            const s = lf.sc * easeOutBack(span(introT, 0.25 + i * 0.06, 1.0 + i * 0.06));
            lf.g.scale.set(s, s, 1);
            lf.g.rotation.z = lf.rot + Math.sin(t * 1.1 + lf.phase) * 0.045 + sp.x * 0.02;
        });

        const dashE = easeOutCubic(span(introT, 0.1, 0.95));
        setOpacity(dashMeshes, dashE);
        dashG.position.y = dashBase.y - 0.45 * (1 - dashE) + Math.sin(t * 0.9) * 0.03;
        const ds = 0.94 + 0.06 * dashE;
        dashG.scale.set(ds, ds, 1);
        dashG.rotation.y = sp.x * 0.05;
        dashG.rotation.x = sp.y * 0.03;

        const floatE = easeOutBack(span(introT, 0.7, 1.35));
        sphereG.scale.set(floatE, floatE, 1);
        sphereG.position.y = 3.95 + Math.cos(t * 1.4) * 0.08;
        setOpacity(sphereMeshes, 1);
        coinG.scale.set(floatE, floatE, 1);
        coinG.position.y = 3.92 + Math.sin(t * 1.25) * 0.09;
        coinG.rotation.z = 0.18 + Math.sin(t * 0.8) * 0.06;
        const sliceOff = 7 + Math.max(0, Math.sin(t * 1.6)) * 6 + state.surge * 5;
        coinSlice.position.set(U(sliceOff), U(sliceOff * 0.25), 0);

        // KPI counters & dashboard texture
        kpis.forEach((k, i) => {
            const g = easeOutCubic(span(introT, 0.5 + i * 0.12, 1.6 + i * 0.12));
            k.shown = damp(k.shown, k.value * g, 5, dt);
            k.flash = Math.max(0, k.flash - dt * 1.1);
        });
        for (let i = rings.length - 1; i >= 0; i--) {
            rings[i].t += dt * 1.1;
            if (rings[i].t >= 1) rings.splice(i, 1);
        }
        dashAcc += dt;
        if (dashAcc >= 1 / 30) {
            dashAcc = 0;
            drawDashboard(t, introT);
        }

        // Front iso bars
        const barsE = easeOutCubic(span(introT, 0.85, 1.7));
        setOpacity(barsMeshes, barsE);
        prisms.forEach((p, i) => {
            const h = Math.max(0.02, p.base * (0.85 + 0.15 * Math.sin(t * 1.6 + i * 1.3)) * barsE + state.surge * 0.22);
            const dx = p.d * 0.75;
            const dy = p.d * 0.45;
            const x0 = p.x;
            const x1 = p.x + p.w;
            const b0 = holeY(x0);
            const b1 = holeY(x1);
            setQuad(p.front, [[x0, b0], [x1, b1], [x1, h], [x0, h]]);
            setQuad(p.side, [[x1, b1], [x1 + dx, b1 + dy], [x1 + dx, h + dy], [x1, h]]);
            setQuad(p.top, [[x0, h], [x1, h], [x1 + dx, h + dy], [x0 + dx, h + dy]]);
            [p.front, p.side, p.top].forEach((m) => {
                m.material.uniforms.uOpacity.value = barsE;
            });
        });

        // Card loop (engineer)
        const loopMood = mood === 'idle' || mood === 'nim' || mood === 'ready';
        cardLoop.t += dt;
        cardLoop.popT += dt;
        if ((mood === 'password' || mood === 'peek') && cardLoop.phase === 'cool') {
            cardLoop.phase = 'hold';
            cardLoop.t = 0;
            cardLoop.popT = 0;
        }
        if (cardLoop.phase === 'hold' && loopMood && cardLoop.t > (mood === 'ready' ? 1.3 : 2.4) && introT > 1.6) {
            cardLoop.phase = 'reach';
            cardLoop.t = 0;
        } else if (cardLoop.phase === 'reach') {
            if (!loopMood) {
                cardLoop.phase = 'hold';
                cardLoop.t = 0;
            } else if (cardLoop.t > 0.7) {
                launchCard();
                cardLoop.phase = 'fly';
                cardLoop.t = 0;
            }
        } else if (cardLoop.phase === 'fly' && !flight.active) {
            cardLoop.phase = 'cool';
            cardLoop.t = 0;
        } else if (cardLoop.phase === 'cool' && cardLoop.t > 0.7) {
            cardLoop.phase = 'hold';
            cardLoop.t = 0;
            cardLoop.popT = 0;
        }

        if (flight.active) {
            flight.t += dt / 0.95;
            const p = easeInOut(clamp01(flight.t));
            const mx = (flight.p0[0] + flight.p2[0]) / 2;
            const my = Math.max(flight.p0[1], flight.p2[1]) + 0.9;
            const bx = (1 - p) * (1 - p) * flight.p0[0] + 2 * (1 - p) * p * mx + p * p * flight.p2[0];
            const by = (1 - p) * (1 - p) * flight.p0[1] + 2 * (1 - p) * p * my + p * p * flight.p2[1];
            const sc = lerp(flight.scale0, flight.endScale, p);
            flyCard.position.set(bx, by, lerp(flight.p0[2], flight.p2[2], p));
            flyCard.scale.set(-sc, sc, 1);
            flyCard.rotation.z = lerp(flight.rot0, 0, p) + Math.sin(p * Math.PI) * 0.35;
            setOpacity(flyCard.userData.meshes, 1 - span(p, 0.82, 1));
            if (flight.t >= 1) {
                flight.active = false;
                flyCard.visible = false;
                landCard();
            }
        }

        // ---------------- Woman targets ----------------
        const cyc = t % 10;
        const lookDown = cyc < 4.8;
        const W = {
            tilt: lookDown ? -0.1 : 0.07,
            gx: lookDown ? 0.4 : 1,
            gy: lookDown ? 0.9 : -0.6,
            closed: 0,
            smile: 1,
            brow: 0,
            tab: [24, -232, -0.07],
            tap: cyc > 4.0 && cyc < 4.75 ? Math.sin(span(cyc, 4.0, 4.75) * Math.PI) : 0,
        };
        // ---------------- Man targets ----------------
        const M = {
            tilt: -0.05,
            gx: 0.7,
            gy: 0.6,
            closed: 0,
            smile: 1,
            brow: 0,
            hand: [46, -248 + Math.sin(t * 1.8) * 2],
            back: [-58, -196 + Math.sin(t * 1.3) * 2],
            cardRot: 0.14,
        };
        if (cardLoop.phase === 'reach') {
            const k = easeInOut(clamp01(cardLoop.t / 0.7));
            M.hand = [lerp(46, 104, k), lerp(-248, -302, k)];
            M.cardRot = lerp(0.14, -0.06, k);
            M.tilt = 0.08;
            M.gx = 1;
            M.gy = -0.6;
        } else if (cardLoop.phase === 'fly' || cardLoop.phase === 'cool') {
            M.hand = [40, -232];
            M.tilt = 0.08;
            M.gx = 1;
            M.gy = -0.7;
        }

        if (state.reactT < 1.6) {
            W.tilt = 0.09;
            W.gx = 1;
            W.gy = -0.7;
            W.smile = 1.7;
            M.smile = 1.6;
        }

        // Idle gaze follows the pointer a little
        if (mood === 'idle') {
            W.gx = clamp(W.gx + sp.x * 0.5, -1, 1);
            M.gx = clamp(M.gx - sp.x * 0.5, -1, 1);
        }

        let hopAmp = 0;
        switch (mood) {
            case 'nim':
                Object.assign(W, { tilt: 0.05, gx: -1, gy: 0, brow: 1, tap: 0 });
                Object.assign(M, { tilt: 0.05, gx: 1, gy: 0, brow: 1 });
                break;
            case 'password':
                Object.assign(W, { closed: 1, tab: [16, -352, 0], tap: 0, tilt: 0, smile: 1.25 });
                Object.assign(M, { closed: 1, hand: [-12, -328], cardRot: 0.02, tilt: 0, smile: 1.25 });
                break;
            case 'peek':
                Object.assign(W, { tab: [20, -306, 0.05], tap: 0, gx: -1, gy: 0.2, brow: 2.2, tilt: 0.04, smile: 1.4 });
                Object.assign(M, { hand: [-12, -286], cardRot: 0.05, gx: 1, gy: 0.2, brow: 2.2, smile: 1.4 });
                break;
            case 'ready':
                Object.assign(W, { smile: 1.85, gx: -0.6, gy: -0.2, tilt: 0.06, tab: [24, -246, -0.04] });
                Object.assign(M, { smile: 1.85, gx: 0.6, gy: -0.2, tilt: 0.05, back: [-70 + Math.sin(t * 9) * 7, -332] });
                hopAmp = 1;
                break;
            default:
                break;
        }

        if (state.errorT < 1.6) {
            const shake = Math.sin(state.errorT * 22) * 0.09 * (1 - state.errorT / 1.6);
            W.tilt += shake;
            M.tilt += shake;
            W.smile = -0.9;
            M.smile = -0.9;
            W.gy = 0.6;
            M.gy = 0.6;
        }
        if (state.nodT < 0.32) {
            const nod = Math.sin((state.nodT / 0.32) * Math.PI) * 0.07;
            W.tilt -= nod;
            M.tilt -= nod;
        }

        // Hops
        const hopWave = Math.max(0, Math.sin(t * 7));
        const jumpW = Math.sin(span(state.jumpT, 0, 0.6) * Math.PI) * 0.26;
        const jumpM = Math.sin(span(state.jumpT, 0.1, 0.7) * Math.PI) * 0.26;
        placeRoot(woman, womanShadow, hopWave * hopWave * 0.05 * hopAmp + jumpW);
        placeRoot(man, manShadow, Math.max(0, Math.sin(t * 7 - 0.8)) ** 2 * 0.05 * hopAmp + jumpM);

        // Woman pose
        poseFace(woman, W, dt);
        const wd = woman.dyn;
        wd.tabX = damp(wd.tabX, W.tab[0], 8, dt);
        wd.tabY = damp(wd.tabY, W.tab[1], 8, dt);
        wd.tabR = damp(wd.tabR, W.tab[2], 8, dt);
        const tx = U(wd.tabX);
        const ty = -U(wd.tabY) + Math.sin(t * 2.2) * U(1.4);
        const tr = wd.tabR + Math.sin(t * 1.1) * 0.015;
        woman.tablet.position.set(tx, ty, 0);
        woman.tablet.rotation.z = tr;
        const grip = (gx, gy) => {
            const lx = U(gx);
            const ly = -U(gy);
            return [tx + lx * Math.cos(tr) - ly * Math.sin(tr), ty + lx * Math.sin(tr) + ly * Math.cos(tr)];
        };
        const gB = grip(-50, 4);
        const gF0 = grip(50, 8);
        const gTap = grip(4, -2);
        const tapK = W.tap;
        const gF = [lerp(gF0[0], gTap[0], tapK), lerp(gF0[1], gTap[1], tapK)];
        const sBw = shoulderPos(woman, woman.shoulderB);
        const sFw = shoulderPos(woman, woman.shoulderF);
        const hB = solveArm(woman.backArm, sBw[0], sBw[1], gB[0], gB[1]);
        const hF = solveArm(woman.frontArm, sFw[0], sFw[1], gF[0], gF[1]);
        woman.backHand.position.set(hB[0], hB[1], 0);
        woman.frontHand.position.set(hF[0], hF[1], 0);
        woman.tabletBars.forEach((b) => {
            const h = b.base * (0.7 + 0.3 * Math.sin(t * 2.2 + b.phase)) + tapK * 0.35 + state.surge * 0.3;
            b.g.scale.set(1, Math.max(0.08, h), 1);
        });

        // Man pose
        poseFace(man, M, dt);
        const md = man.dyn;
        md.handX = damp(md.handX, M.hand[0], 10, dt);
        md.handY = damp(md.handY, M.hand[1], 10, dt);
        md.backX = damp(md.backX, M.back[0], 9, dt);
        md.backY = damp(md.backY, M.back[1], 9, dt);
        md.cardRot = damp(md.cardRot, M.cardRot, 9, dt);
        const sBm = shoulderPos(man, man.shoulderB);
        const sFm = shoulderPos(man, man.shoulderF);
        const mHB = solveArm(man.backArm, sBm[0], sBm[1], U(md.backX), -U(md.backY));
        const mHF = solveArm(man.frontArm, sFm[0], sFm[1], U(md.handX), -U(md.handY));
        man.backHand.position.set(mHB[0], mHB[1], 0);
        man.frontHand.position.set(mHF[0], mHF[1], 0);
        const holding = cardLoop.phase === 'hold' || cardLoop.phase === 'reach';
        man.card.visible = holding;
        const pop = easeOutBack(clamp01(cardLoop.popT / 0.4));
        man.card.position.set(mHF[0], mHF[1], 0);
        man.card.rotation.z = md.cardRot + Math.sin(t * 1.7) * 0.03;
        man.card.scale.set(pop, pop, 1);

        // Ambient particles
        ambient.forEach((a) => {
            a.y += a.speed * dt;
            if (a.y > 4.6) a.y = 0.2;
            a.m.position.set(a.x + Math.sin(t * 0.6 + a.phase) * 0.12, a.y, a.z);
            a.m.material.uniforms.uOpacity.value = a.base * (0.6 + 0.4 * Math.sin(t * 1.4 + a.phase)) * bgE;
        });
        sparks.forEach((s) => {
            if (s.life <= 0) return;
            s.age += dt;
            if (s.age >= s.life) {
                s.life = 0;
                s.m.visible = false;
                return;
            }
            s.vy -= 3.2 * dt;
            s.m.position.x += s.vx * dt;
            s.m.position.y += s.vy * dt;
            s.m.rotation.z += s.vr * dt;
            s.m.scale.set(s.size, s.size, 1);
            s.m.material.uniforms.uOpacity.value = 1 - (s.age / s.life) ** 2;
        });

        // Camera framing + gentle parallax
        camera.position.set(VIEW.cx + sp.x * 0.22, VIEW.cy - sp.y * 0.12, camDist);
        camera.lookAt(VIEW.cx, VIEW.cy, 0);
    };

    /* ------------------------------------------------------------------ */
    /* Lifecycle                                                           */
    /* ------------------------------------------------------------------ */
    let revealed = false;
    const render = () => {
        renderer.render(scene, camera);
        if (!revealed) {
            revealed = true;
            requestAnimationFrame(() => renderer.domElement.classList.remove('opacity-0'));
        }
    };

    let frame = 0;
    let visible = true;
    let lastTime = 0;
    const tick = (now) => {
        const dt = lastTime > 0 ? Math.min((now - lastTime) / 1000, 0.05) : 0.016;
        lastTime = now;
        update(dt);
        render();
        frame = requestAnimationFrame(tick);
    };
    const start = () => {
        if (reduced || frame || !visible || document.hidden) return;
        lastTime = performance.now();
        frame = requestAnimationFrame(tick);
    };
    const stop = () => {
        cancelAnimationFrame(frame);
        frame = 0;
    };

    const resize = () => {
        const w = Math.max(1, el.clientWidth);
        const h = Math.max(1, el.clientHeight);
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        const tanH = Math.tan(THREE.MathUtils.degToRad(camera.fov) / 2);
        camDist = Math.max(VIEW.h / 2 / tanH, VIEW.w / 2 / (tanH * camera.aspect)) * 1.02;
        camera.position.set(VIEW.cx, VIEW.cy, camDist);
        camera.lookAt(VIEW.cx, VIEW.cy, 0);
        camera.updateProjectionMatrix();
        if (!frame) render();
    };

    const onPointer = (e) => {
        const r = el.getBoundingClientRect();
        if (!r.width || !r.height) return;
        pointer.x = clamp(((e.clientX - r.left) / r.width) * 2 - 1, -1, 1);
        pointer.y = clamp(((e.clientY - r.top) / r.height) * 2 - 1, -1, 1);
    };
    const onMood = (e) => {
        const next = e?.detail?.mood;
        if (typeof next !== 'string' || !next) return;
        if (next === 'submit') {
            state.mood = 'ready';
            celebrate(true);
            if (cardLoop.phase === 'hold') {
                cardLoop.phase = 'reach';
                cardLoop.t = 0.35;
            }
        } else if (next === 'error') {
            state.errorT = 0;
        } else {
            state.mood = next;
        }
        if (reduced) {
            update(0.5);
            render();
        }
    };
    const onType = () => {
        state.nodT = 0;
    };
    const onClickStage = () => celebrate(false);

    const sizeObserver = new ResizeObserver(resize);
    sizeObserver.observe(el);
    const viewObserver = new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        if (visible) start();
        else stop();
    });
    viewObserver.observe(el);
    const onVisibility = () => (document.hidden ? stop() : start());
    document.addEventListener('visibilitychange', onVisibility);
    window.addEventListener('login-scene:mood', onMood);
    window.addEventListener('login-scene:type', onType);
    if (!reduced) {
        window.addEventListener('pointermove', onPointer);
        el.addEventListener('click', onClickStage);
    }

    update(reduced ? 0.016 : 0);
    if (reduced) {
        kpis.forEach((k) => {
            k.shown = k.value;
        });
        drawDashboard(4, 10);
    }
    resize();
    start();

    // Fonts may finish loading after first paint: refresh the dashboard text.
    document.fonts?.ready?.then(() => {
        drawDashboard(elapsed, introT);
        if (!frame) render();
    });

    const cleanup = () => {
        stop();
        sizeObserver.disconnect();
        viewObserver.disconnect();
        document.removeEventListener('visibilitychange', onVisibility);
        window.removeEventListener('login-scene:mood', onMood);
        window.removeEventListener('login-scene:type', onType);
        window.removeEventListener('pointermove', onPointer);
        el.removeEventListener('click', onClickStage);
        disposables.forEach((d) => d.dispose?.());
        renderer.dispose();
        renderer.forceContextLoss?.();
        renderer.domElement.remove();
    };
    window.addEventListener('pagehide', cleanup, { once: true });

    return cleanup;
}
