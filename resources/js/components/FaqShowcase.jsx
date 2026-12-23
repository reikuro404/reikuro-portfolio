import React, { useState } from 'react';
import './FaqShowcase.css';

const FAQ_CATEGORIES = ['All', 'Process', 'Pricing', 'Tech Stack'];

const FAQ_ITEMS = [
    {
        id: 'turnaround',
        num: '01',
        category: 'Process',
        tag: 'PROCESS',
        question: 'What is your typical project turnaround?',
        answer:
            'Focused landing pages and interactive UI sprints ship in 5–10 days. Full-stack Laravel + React platforms, custom WebGL/motion sites, or native iOS and Rust desktop builds typically run 2–5 weeks depending on scope and integrations.',
    },
    {
        id: 'design-and-code',
        num: '02',
        category: 'Process',
        tag: 'DESIGN + CODE',
        question: 'Do you handle both design and development?',
        answer:
            'Yes — every engagement can go from wireframes, art direction, and typography systems straight into production Laravel/React code, 60fps motion tuning, and technical SEO with zero handoff friction.',
    },
    {
        id: 'pricing-model',
        num: '03',
        category: 'Pricing',
        tag: 'PRICING',
        question: 'How do you structure pricing and milestones?',
        answer:
            'Most projects run on a clear fixed-scope quote split into 40% kickoff, 40% staging review, and 20% launch. For ongoing product teams, I also offer weekly sprint retainers with async updates and daily commits.',
    },
    {
        id: 'stack-choice',
        num: '04',
        category: 'Tech Stack',
        tag: 'TECH STACK',
        question: 'What stack do you use for web and native builds?',
        answer:
            'For web: Laravel, React, Vite, Tailwind, GSAP, and custom WebGL2 shaders. For native & desktop: Swift/SwiftUI on iOS, and Rust + D3D11/Tauri for ultra-lightweight Windows utilities like Vela.',
    },
    {
        id: 'seo-performance',
        num: '05',
        category: 'Tech Stack',
        tag: 'SEO + SPEED',
        question: 'Are performance and technical SEO included?',
        answer:
            'Always. Every site ships with local self-hosted fonts, optimized .webp media, semantic landmarks, JSON-LD structured data, OpenGraph tags, and Core Web Vitals tuned for instant first paint.',
    },
    {
        id: 'kickoff',
        num: '06',
        category: 'Pricing',
        tag: 'KICKOFF',
        question: 'How do we start working together?',
        answer:
            'Click "Start a conversation" (or press Ctrl+K anywhere on the site) to share your goals and timeline. I reply within 5 hours with a practical scope breakdown and fixed estimate.',
    },
];

export default function FaqShowcase() {
    const [activeCategory, setActiveCategory] = useState('All');
    const [openId, setOpenId] = useState('turnaround');

    const visibleItems =
        activeCategory === 'All'
            ? FAQ_ITEMS
            : FAQ_ITEMS.filter((item) => item.category === activeCategory);

    function handleCategoryChange(cat) {
        setActiveCategory(cat);
        const nextList = cat === 'All' ? FAQ_ITEMS : FAQ_ITEMS.filter((i) => i.category === cat);
        if (nextList.length && !nextList.some((i) => i.id === openId)) {
            setOpenId(nextList[0].id);
        }
    }

    function handleToggle(id) {
        setOpenId((prev) => (prev === id ? null : id));
    }

    function openContactModal() {
        const trigger = document.querySelector('[data-open="contact"], a[href="#contact"]');
        if (trigger instanceof HTMLElement) {
            trigger.click();
            return;
        }
        window.location.hash = '#contact';
    }

    return (
        <div className="rk-faq-studio">
            <aside className="rk-faq-aside">
                <div className="rk-faq-head">
                    <span className="rk-eye">04 · Questions &amp; Clarity</span>
                    <h2 id="rkFaqTitle" className="rk-h2 rk-faq-title">
                        Common <span>Answers</span>
                    </h2>
                    <p className="rk-faq-lead">
                        Everything founders and teams usually ask before kicking off a build, sprint, or redesign.
                    </p>
                </div>

                <div className="rk-faq-filters" role="tablist" aria-label="Filter FAQ by topic">
                    {FAQ_CATEGORIES.map((cat) => {
                        const isActive = cat === activeCategory;
                        return (
                            <button
                                key={cat}
                                type="button"
                                role="tab"
                                aria-selected={isActive}
                                className={`rk-faq-filter${isActive ? ' is-active' : ''}`}
                                onClick={() => handleCategoryChange(cat)}
                            >
                                {cat}
                            </button>
                        );
                    })}
                </div>

                <div className="rk-faq-card">
                    <div className="rk-faq-card__status">
                        <span className="rk-faq-pulse" aria-hidden="true" />
                        <span>Available for new work · Replies in ~5 hrs</span>
                    </div>
                    <p className="rk-faq-card__copy">
                        Have a specific scope, deadline, or technical constraint in mind?
                    </p>
                    <div className="rk-faq-card__actions">
                        <button type="button" className="rk-faq-cta" onClick={openContactModal}>
                            Start a conversation →
                        </button>
                        <span className="rk-faq-kbd">or press Ctrl+K</span>
                    </div>
                </div>
            </aside>

            <div className="rk-faq-list" role="region" aria-label="Frequently asked questions">
                {visibleItems.map((item) => {
                    const isOpen = openId === item.id;
                    const panelId = `rk-faq-panel-${item.id}`;
                    const btnId = `rk-faq-btn-${item.id}`;

                    return (
                        <article
                            key={item.id}
                            className={`rk-faq-item${isOpen ? ' is-open' : ''}`}
                        >
                            <h3 className="rk-faq-item__h3">
                                <button
                                    id={btnId}
                                    type="button"
                                    className="rk-faq-trigger"
                                    aria-expanded={isOpen}
                                    aria-controls={panelId}
                                    onClick={() => handleToggle(item.id)}
                                >
                                    <span className="rk-faq-num" aria-hidden="true">
                                        {item.num}
                                    </span>
                                    <span className="rk-faq-qwrap">
                                        <span className="rk-faq-tag">{item.tag}</span>
                                        <span className="rk-faq-q">{item.question}</span>
                                    </span>
                                    <span className="rk-faq-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round">
                                            <path d="M12 5v14M5 12h14" />
                                        </svg>
                                    </span>
                                </button>
                            </h3>
                            <div
                                id={panelId}
                                role="region"
                                aria-labelledby={btnId}
                                className="rk-faq-panel"
                            >
                                <div className="rk-faq-panel__inner">
                                    <p>{item.answer}</p>
                                </div>
                            </div>
                        </article>
                    );
                })}
            </div>
        </div>
    );
}
