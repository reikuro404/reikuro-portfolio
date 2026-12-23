import React, { useEffect, useState } from 'react';
import './PreFooterShowcase.css';

const SCOPES = [
    { label: 'Web Platform', note: 'Laravel · React · Vite' },
    { label: 'UI/UX Sprint', note: 'Figma · Motion · Systems' },
    { label: 'iOS / Rust App', note: 'Swift · D3D11 · Tauri' },
    { label: 'SEO & Speed', note: 'Core Vitals · Schema' },
];

export default function PreFooterShowcase() {
    const [copied, setCopied] = useState(false);
    const [istTime, setIstTime] = useState('—');

    useEffect(() => {
        function updateClock() {
            try {
                const now = new Date();
                const formatted = new Intl.DateTimeFormat('en-IN', {
                    timeZone: 'Asia/Kolkata',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true,
                }).format(now);
                setIstTime(formatted);
            } catch {
                setIstTime('IST');
            }
        }
        updateClock();
        const timer = setInterval(updateClock, 30000);
        return () => clearInterval(timer);
    }, []);

    function openContactModal() {
        const trigger = document.querySelector('[data-contact], [data-open="contact"], a[href="#contact"]');
        if (trigger instanceof HTMLElement) {
            trigger.click();
            return;
        }
        window.location.href = '/#contact';
    }

    async function handleCopyEmail() {
        const email = 'hello@reikuro404.dev';
        try {
            await navigator.clipboard.writeText(email);
        } catch {
            const el = document.createElement('textarea');
            el.value = email;
            document.body.appendChild(el);
            el.select();
            document.execCommand('copy');
            el.remove();
        }
        setCopied(true);
        setTimeout(() => setCopied(false), 2200);
    }

    return (
        <section className="rk-pre-band" aria-labelledby="rkPreFooterTitle">
            <div className="shell">
                <div className="rk-pre-box">
                    <div className="rk-pre-glow" aria-hidden="true" />
                    <div className="rk-pre-top">
                        <span className="rk-pre-pill">
                            <span className="rk-pre-dot" aria-hidden="true" />
                            Available for Q1 / Q2 Projects
                        </span>
                        <div className="rk-pre-telemetry">
                            <span>Local time <strong>{istTime}</strong></span>
                            <span aria-hidden="true">·</span>
                            <span>Replies in <strong>~5 hrs</strong></span>
                        </div>
                    </div>

                    <div className="rk-pre-grid">
                        <div className="rk-pre-copy">
                            <h2 id="rkPreFooterTitle" className="rk-pre-h2">
                                HAVE AN IDEA? <span>LET&apos;S SHIP IT.</span>
                            </h2>
                            <p className="rk-pre-desc">
                                Pick a starting track to open a quick brief, or copy my direct studio email. Zero agency bloat — you work directly with Reikuro404.
                            </p>

                            <div className="rk-pre-actions">
                                <button type="button" className="rk-pre-btn" onClick={openContactModal}>
                                    Start a project
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <path d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </button>
                                <button type="button" className="rk-pre-copybtn" onClick={handleCopyEmail}>
                                    <span>{copied ? 'Copied hello@reikuro404.dev ✓' : 'Copy hello@reikuro404.dev'}</span>
                                </button>
                            </div>
                        </div>

                        <div className="rk-pre-scopes" aria-label="Quick project scopes">
                            {SCOPES.map((scope) => (
                                <button
                                    key={scope.label}
                                    type="button"
                                    className="rk-pre-scope"
                                    onClick={openContactModal}
                                >
                                    <span className="rk-pre-scope__top">
                                        <strong>{scope.label}</strong>
                                        <span className="rk-pre-scope__arr" aria-hidden="true">↗</span>
                                    </span>
                                    <small>{scope.note}</small>
                                </button>
                            ))}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}
