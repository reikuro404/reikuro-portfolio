import React, { useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import BuildsLiquidShowcase from './BuildsLiquidShowcase';
import FaqShowcase from './FaqShowcase';
import PreFooterShowcase from './PreFooterShowcase';
import StudioFooter from './StudioFooter';

function loadExternalScript(src, type) {
    return new Promise((resolve) => {
        const el = document.createElement('script');
        if (type && type !== 'text/javascript') el.type = type;
        el.src = src;
        el.async = false;
        el.onload = () => resolve();
        el.onerror = () => resolve();
        document.body.appendChild(el);
    });
}

function runInlineScript(code, type) {
    const el = document.createElement('script');
    if (type && type !== 'text/javascript') el.type = type;
    el.textContent = code;
    document.body.appendChild(el);
}

export default function PortfolioShell({ page }) {
    const hostRef = useRef(null);
    const initializedRef = useRef(false);
    const [liquidTarget, setLiquidTarget] = useState(null);
    const [faqTarget, setFaqTarget] = useState(null);
    const [preFooterTarget, setPreFooterTarget] = useState(null);
    const [footerTarget, setFooterTarget] = useState(null);

    useEffect(() => {
        if (page.slug === 'home') {
            const mount = document.getElementById('liquid-drag-builds');
            if (mount) setLiquidTarget(mount);
            const faqMount = document.getElementById('faq-react-mount');
            if (faqMount) setFaqTarget(faqMount);
        }
        const preMount = document.getElementById('prefooter-react-mount');
        if (preMount) setPreFooterTarget(preMount);
        const footMount = document.getElementById('footer-react-mount');
        if (footMount) setFooterTarget(footMount);
        if (initializedRef.current) return;
        initializedRef.current = true;

        let cancelled = false;

        // Preloader 6s safety fallback so the ~3.3s motion-graphics preloader plays in full,
        // while guaranteeing the page can never freeze on the loader curtain
        const preloaderTimer = setTimeout(() => {
            const loader = document.getElementById('rtPreloader') || document.getElementById('loader');
            if (loader && !loader.classList.contains('is-leaving')) {
                loader.classList.add('is-leaving');
                setTimeout(() => loader.remove(), 450);
            }
            if (!document.body.classList.contains('ready')) {
                document.body.classList.add('ready');
                window.dispatchEvent(new Event('intro:ready'));
            }
        }, 6000);

        async function bootScripts() {
            const scripts = Array.isArray(page.scripts) ? page.scripts : [];
            for (const item of scripts) {
                if (cancelled) break;
                if (item.src) {
                    await loadExternalScript(item.src, item.type);
                } else if (item.code) {
                    runInlineScript(item.code, item.type);
                }
            }
        }

        bootScripts();

        return () => {
            cancelled = true;
            clearTimeout(preloaderTimer);
        };
    }, [page]);

    return (
        <>
            <div
                ref={hostRef}
                className="portfolio-react-host"
                data-page={page.slug}
                dangerouslySetInnerHTML={{ __html: page.bodyHtml }}
            />
            {liquidTarget ? createPortal(<BuildsLiquidShowcase />, liquidTarget) : null}
            {faqTarget ? createPortal(<FaqShowcase />, faqTarget) : null}
            {preFooterTarget ? createPortal(<PreFooterShowcase />, preFooterTarget) : null}
            {footerTarget ? createPortal(<StudioFooter />, footerTarget) : null}
        </>
    );
}
