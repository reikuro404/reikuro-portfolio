import React, { useState } from 'react';
import LiquidDrag from './LiquidDrag';

const FEATURED_BUILDS = [
    {
        title: 'Vela',
        image: '/images/pillar-coding.webp',
        background: '#f3e1d2',
        color: '#141212',
        imageScale: 1.08,
        alt: 'Vela — Live Video Wallpaper Engine',
        eyebrow: 'Rust · Windows · github.com/reikuro404/vela',
        description:
            'Weightless D3D11VA hardware-decoded wallpaper engine (~15 MB RAM), smart auto-pause, multi-monitor support, and drag & drop.',
        href: '/projects/vela',
    },
    {
        title: 'Snag',
        image: '/media/web-developer/project-4.webp',
        background: '#1c1917',
        color: '#f5efe9',
        imageScale: 1.08,
        alt: 'Snag — Hover-to-Grab Asset Downloader',
        eyebrow: 'JavaScript · Browser Extension · github.com/reikuro404/snag',
        description:
            'Fast hover-to-grab and bulk browser asset extractor for images, videos, 3D models, fonts, SVGs, and Lottie animations.',
        href: '/projects/snag',
    },
    {
        title: 'Studio Kinetix',
        image: '/images/pillar-designing.webp',
        background: '#e9d8cc',
        color: '#141212',
        imageScale: 1.08,
        alt: 'Studio Kinetix — Motion & Editorial Web',
        eyebrow: 'Web · Motion · github.com/reikuro404/studio-kinetix',
        description:
            'Kinetic web experience built around smooth GPU-composited scroll choreography, bold display type, and editorial rhythm.',
        href: '/projects/studio-kinetix',
    },
    {
        title: 'DevGlim',
        image: '/images/pillar-seo.webp',
        background: '#221c19',
        color: '#f5efe9',
        imageScale: 1.08,
        alt: 'DevGlim — Client & Product Studio',
        eyebrow: 'Laravel · React · Studio · DevGlim',
        description:
            'End-to-end engineering, brand identity, and technical SEO for remote-first founders and creative teams worldwide.',
        href: '/projects/devglim',
    },
];

export default function BuildsLiquidShowcase() {
    const [activeIndex, setActiveIndex] = useState(0);
    const active = FEATURED_BUILDS[activeIndex] ?? FEATURED_BUILDS[0];

    return (
        <div className="rk-liquid-wrap">
            <div className="rk-liquid-stage">
                <LiquidDrag
                    items={FEATURED_BUILDS}
                    initialIndex={0}
                    duration={0.85}
                    dragSensitivity={1}
                    distortion={1}
                    dispersion={1}
                    shine={1}
                    titleSize={0.92}
                    imageSize={0.92}
                    rotateImages={false}
                    fontFamily="Teko, sans-serif"
                    fontWeight={600}
                    maxDpr={2}
                    draggable
                    keyboard
                    showArrows
                    loop
                    ariaLabel="Featured builds liquid carousel"
                    onIndexChange={setActiveIndex}
                />
            </div>

            <div className="rk-liquid-meta">
                <div className="rk-liquid-meta__copy">
                    <span className="rk-liquid-meta__eyebrow">{active.eyebrow}</span>
                    <p className="rk-liquid-meta__desc">{active.description}</p>
                </div>
                <div className="rk-liquid-meta__actions">
                    <div className="rk-liquid-dots" aria-hidden="true">
                        {FEATURED_BUILDS.map((item, idx) => (
                            <span
                                key={item.title}
                                className={`rk-liquid-dot${idx === activeIndex ? ' is-active' : ''}`}
                            />
                        ))}
                    </div>
                    <a href={active.href} className="rk-liquid-cta">
                        Read case study →
                    </a>
                </div>
            </div>
        </div>
    );
}
