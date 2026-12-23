import React from 'react';
import { createRoot } from 'react-dom/client';
import PortfolioShell from './components/PortfolioShell';

const rootEl = document.getElementById('react-root');
const pageData = window.__PORTFOLIO_PAGE__;

if (rootEl && pageData) {
    createRoot(rootEl).render(<PortfolioShell page={pageData} />);
}
