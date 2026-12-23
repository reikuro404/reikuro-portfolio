import React from 'react';
import './StudioFooter.css';

export default function StudioFooter() {
    function openContactModal() {
        const trigger = document.querySelector('[data-contact], [data-open="contact"], a[href="#contact"]');
        if (trigger instanceof HTMLElement) {
            trigger.click();
            return;
        }
        window.location.href = '/#contact';
    }

    function openCommandPalette() {
        window.dispatchEvent(
            new KeyboardEvent('keydown', { key: 'k', ctrlKey: true, bubbles: true })
        );
    }

    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    return (
        <footer className="rk-footer" id="contact-footer" aria-label="Site footer">
            <div className="shell rk-footer__in">
                <div className="rk-footer__grid">
                    <div className="rk-footer__brand">
                        <div className="rk-footer__logo">
                            <span className="rk-footer__dot" aria-hidden="true" />
                            <span>REIKURO404 · DEVGLIM</span>
                        </div>
                        <p className="rk-footer__bio">
                            Independent developer &amp; product designer crafting fast Laravel/React platforms, native iOS &amp; Rust utilities, and editorial interfaces.
                        </p>
                        <button type="button" className="rk-footer__hire" onClick={openContactModal}>
                            Hire me →
                        </button>
                    </div>

                    <div className="rk-footer__col">
                        <h3>Disciplines</h3>
                        <ul>
                            <li><a href="/web-developer">Web Development</a></li>
                            <li><a href="/app-developer">App Development</a></li>
                            <li><a href="/ui-ux-designer">UI/UX Design</a></li>
                            <li><a href="/graphic-designer">Graphic Design</a></li>
                            <li><a href="/photographer">Photography</a></li>
                        </ul>
                    </div>

                    <div className="rk-footer__col">
                        <h3>Explore</h3>
                        <ul>
                            <li><a href="/">Home</a></li>
                            <li><a href="/projects">Case Studies</a></li>
                            <li><a href="/services">Services &amp; Process</a></li>
                            <li><a href="/#about">My Story</a></li>
                            <li><a href="/#faq">FAQs</a></li>
                        </ul>
                    </div>

                    <div className="rk-footer__col">
                        <h3>Connect</h3>
                        <ul>
                            <li><button type="button" onClick={openContactModal}>Start a project</button></li>
                            <li><a href="https://github.com/reikuro404" target="_blank" rel="noopener noreferrer">GitHub ↗</a></li>
                            <li><button type="button" onClick={openCommandPalette}>Command Palette (Ctrl+K)</button></li>
                            <li className="rk-footer__status">Remote-first · Worldwide</li>
                        </ul>
                    </div>
                </div>

                <div className="rk-footer__wordmark" aria-hidden="true">
                    <span>REIKURO<span>404</span></span>
                </div>

                <div className="rk-footer__bot">
                    <span>© {new Date().getFullYear()} REIKURO404 · Designed &amp; built by Reikuro404 (DevGlim).</span>
                    <div className="rk-footer__bot-right">
                        <a href="/legal">Privacy &amp; credits</a>
                        <button type="button" className="rk-footer__top" onClick={scrollToTop}>
                            Back to top ↑
                        </button>
                    </div>
                </div>
            </div>
        </footer>
    );
}
