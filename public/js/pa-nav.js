(() => {
  if (document.documentElement.classList.contains('embed')) return;
  if (document.getElementById('paHeader')) return;

  const CATEGORIES = [
    {
      id: 'web',
      label: 'Web Development',
      href: '/web-developer',
      cards: [
        { title: 'Studio Kinetix', tag: 'Web · Motion', href: '/web-developer', img: '/media/web-developer/thumbs/kinetix.webp' },
        { title: 'Snag Downloader', tag: 'Extension · Web', href: '/web-developer', img: '/media/web-developer/project-4.webp' },
        { title: 'Capital Gains Calc', tag: 'Interactive Tool', href: '/web-developer', img: '/media/web-developer/thumbs/capital-gains.webp' },
        { title: 'Tax P&L Report', tag: 'Web App', href: '/web-developer', img: '/media/web-developer/thumbs/tax-pnl.webp' },
      ],
    },
    {
      id: 'app',
      label: 'App Development',
      href: '/app-developer',
      cards: [
        { title: 'Vela Engine', tag: 'Rust · Windows', href: '/app-developer', img: '/media/app-developer/app-expense.webp', pos: 'center 22%' },
        { title: 'Snag Grabber', tag: 'Utility · Tool', href: '/app-developer', img: '/media/app-developer/app-vault.webp', pos: 'center 22%' },
        { title: 'Brick Breaker', tag: 'iOS · Game', href: '/app-developer', img: '/media/app-developer/app-brick.webp', pos: 'center 22%' },
        { title: 'Dice Studio', tag: 'iOS · App', href: '/app-developer', img: '/media/app-developer/app-dice.webp', pos: 'center 22%' },
      ],
    },
    {
      id: 'uiux',
      label: 'UI/UX Design',
      href: '/ui-ux-designer',
      cards: [
        { title: 'Cliq Dashboard', tag: 'Product UI', href: '/ui-ux-designer', img: '/media/ui-ux-designer/ux-cliq.webp' },
        { title: 'P&L Analytics', tag: 'Data UX', href: '/ui-ux-designer', img: '/media/ui-ux-designer/ux-pnl.webp', pos: 'center top' },
        { title: 'Design System 01', tag: 'Flow · UI', href: '/ui-ux-designer', img: '/media/ui-ux-designer/ux-1.webp' },
        { title: 'Mobile Flow 02', tag: 'Interaction', href: '/ui-ux-designer', img: '/media/ui-ux-designer/ux-2.webp' },
      ],
    },
    {
      id: 'graphic',
      label: 'Graphic Design',
      href: '/graphic-designer',
      cards: [
        { title: 'Qodoro Realty', tag: 'Identity', href: '/graphic-designer', img: '/media/graphic-designer/qod-1.webp' },
        { title: 'Kala Series', tag: 'Social Campaign', href: '/graphic-designer', img: '/media/graphic-designer/kal-post-1.webp' },
        { title: 'Himalaya Editorial', tag: 'Art Direction', href: '/graphic-designer', img: '/media/graphic-designer/him-27.webp' },
        { title: 'Club Showcase Poster', tag: 'Poster Design', href: '/graphic-designer', img: '/media/graphic-designer/pos-club-showcase.webp' },
      ],
    },
    {
      id: 'photo',
      label: 'Photography',
      href: '/photographer',
      cards: [
        { title: 'Architecture', tag: 'Series 01', href: '/photographer', img: '/media/photographer/p/01.webp' },
        { title: 'Nature & Mood', tag: 'Series 03', href: '/photographer', img: '/media/photographer/p/03.webp' },
        { title: 'Vertical Frames', tag: 'Series 06', href: '/photographer', img: '/media/photographer/p/06.webp' },
        { title: 'Street & Light', tag: 'Series 08', href: '/photographer', img: '/media/photographer/p/08.webp' },
      ],
    },
  ];

  const sunSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>';
  const moonSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';
  const dotsSvg = '<svg viewBox="0 0 19 8" fill="currentColor" aria-hidden="true"><circle cx="3.62" cy="4" r="3.2"/><circle cx="15.38" cy="4" r="3.2"/></svg>';
  const closeSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>';

  const header = document.createElement('header');
  header.className = 'pa-header';
  header.id = 'paHeader';
  header.innerHTML = `
    <div class="pa-header__bg" aria-hidden="true"></div>
    <button type="button" class="pa-circle" id="paTheme" aria-label="Toggle dark mode" title="Toggle theme">${moonSvg}</button>
    <a href="/" class="pa-brand" aria-label="Reikuro404 Home"><i aria-hidden="true"></i><span>REIKURO404</span></a>
    <div class="pa-right">
      <span class="pa-menu-lbl" id="paMenuLbl">Menu</span>
      <button type="button" class="pa-circle pa-dots" id="paBurger" aria-label="Main menu" aria-expanded="false" aria-controls="paModal">${dotsSvg}</button>
    </div>
  `;

  const modal = document.createElement('div');
  modal.className = 'pa-modal';
  modal.id = 'paModal';
  modal.setAttribute('role', 'dialog');
  modal.setAttribute('aria-modal', 'true');
  modal.setAttribute('aria-label', 'Main navigation');

  const catsHtml = CATEGORIES.map(c =>
    `<button type="button" class="pa-cat" data-cat="${c.id}" aria-expanded="false"><span>${c.label}</span><span class="pa-plus" aria-hidden="true">+</span></button>`
  ).join('');

  modal.innerHTML = `
    <div class="pa-modal__scrim" id="paScrim">
      <span class="pa-modal__mono" aria-hidden="true">R404</span>
    </div>
    <section class="pa-mega" id="paMega" aria-label="Category preview">
      <div class="pa-mega__head">
        <button type="button" class="pa-mega__back" id="paMegaBack">← Back</button>
        <h3 id="paMegaTitle">Work</h3>
        <a href="/web-developer" class="pa-mega__all" id="paMegaAll">Explore all →</a>
      </div>
      <div class="pa-mega__grid" id="paMegaGrid"></div>
    </section>
    <aside class="pa-drawer">
      <div class="pa-drawer__top">
        <span class="pa-close-lbl" id="paCloseLbl">Close</span>
        <button type="button" class="pa-circle pa-close" id="paClose" aria-label="Close menu">${closeSvg}</button>
      </div>
      <nav class="pa-cats" aria-label="Disciplines">${catsHtml}</nav>
      <div class="pa-sublinks">
        <a href="/">Home</a><a href="/projects">Case Studies</a><a href="/services">Services</a>
        <a href="/my-story">My Story</a>
        <a href="/contact">Contact</a>
        <a href="https://github.com/reikuro404" target="_blank" rel="noopener">GitHub</a>
        <a href="/legal">Privacy &amp; credits</a>
      </div>
      <div class="pa-drawer__foot">
        <span>REIKURO404 · DevGlim</span>
        <span id="paTime">—</span>
      </div>
    </aside>
  `;

  document.body.appendChild(header);
  document.body.appendChild(modal);

  // Render mega-panel image cards for selected category
  const megaTitle = document.getElementById('paMegaTitle');
  const megaAll = document.getElementById('paMegaAll');
  const megaGrid = document.getElementById('paMegaGrid');
  let activeCat = null;

  const showCategory = (id) => {
    const cat = CATEGORIES.find(c => c.id === id);
    if (!cat) return;
    activeCat = id;
    modal.classList.add('has-mega');
    megaTitle.classList.remove('is-swapping'); void megaTitle.offsetWidth; megaTitle.textContent = cat.label; megaTitle.classList.add('is-swapping');
    megaAll.href = cat.href;
    megaGrid.innerHTML = cat.cards.map(card => `
      <a href="${card.href}" class="pa-card is-entering">
        <img src="${card.img}" alt="" width="800" height="526"${card.pos ? ` style="object-position:${card.pos}"` : ''}>
        <div class="pa-card__meta">
          <div><small>${card.tag}</small><strong>${card.title}</strong></div>
          <span class="pa-card__arr" aria-hidden="true">→</span>
        </div>
      </a>
    `).join('');
    modal.querySelectorAll('.pa-cat').forEach(btn => {
      const on = btn.dataset.cat === id;
      btn.classList.toggle('is-active', on);
      btn.setAttribute('aria-expanded', String(on));
    });
  };

  const clearCategory = () => {
    activeCat = null;
    modal.classList.remove('has-mega');
    modal.querySelectorAll('.pa-cat').forEach(btn => {
      btn.classList.remove('is-active');
      btn.setAttribute('aria-expanded', 'false');
    });
  };

  modal.querySelectorAll('.pa-cat').forEach(btn => {
    btn.addEventListener('click', () => {
      if (activeCat === btn.dataset.cat && window.innerWidth >= 1024) {
        location.href = CATEGORIES.find(c => c.id === btn.dataset.cat).href;
      } else {
        showCategory(btn.dataset.cat);
      }
    });
    btn.addEventListener('mouseenter', () => {
      if (window.innerWidth >= 1024) showCategory(btn.dataset.cat);
    });
  });
  document.getElementById('paMegaBack').addEventListener('click', clearCategory);

  // Sync theme toggle icon
  const themeBtn = document.getElementById('paTheme');
  const syncTheme = () => {
    const dark = document.documentElement.dataset.mode === 'dark';
    themeBtn.innerHTML = dark ? sunSvg : moonSvg;
    themeBtn.setAttribute('aria-pressed', String(dark));
  };
  syncTheme();
  let themeBusy = false;
  themeBtn.addEventListener('click', () => {
    if (themeBusy) return;
    themeBusy = true;

    const toDark = document.documentElement.dataset.mode !== 'dark';
    const applyTheme = () => {
      if (toDark) document.documentElement.dataset.mode = 'dark';
      else delete document.documentElement.dataset.mode;
      try { localStorage.setItem('reikuro-theme', toDark ? 'dark' : 'light'); } catch (err) {}
      syncTheme();
    };

    const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce) {
      applyTheme();
      themeBusy = false;
      return;
    }

    // Build 6 alternating vertical shutter blades with etched index numbers & orange light seams
    const wrap = document.createElement('div');
    wrap.className = 'pa-shutters' + (toDark ? '' : ' pa-shutters--to-light');
    const blades = [];
    for (let i = 0; i < 6; i++) {
      const b = document.createElement('div');
      b.className = 'pa-blade';
      b.setAttribute('data-idx', '0' + (i + 1));
      const fromY = i % 2 === 0 ? '-106%' : '106%';
      b.style.transform = `translate3d(0, ${fromY}, 0) scaleY(1.06)`;
      wrap.appendChild(b);
      blades.push(b);
    }

    const center = document.createElement('div');
    center.className = 'pa-shutter-center';
    center.innerHTML = `
      <span class="pa-shutter-eye ${toDark ? '' : 'pa-shutter-eye--light'}">REIKURO404 · ${toDark ? 'NIGHT' : 'DAY'} MODE</span>
      <span class="pa-shutter-mark">${toDark ? 'DARK' : 'LIGHT'}</span>
      <span class="pa-shutter-bar"><i></i></span>
    `;
    const barFill = center.querySelector('.pa-shutter-bar i');

    document.documentElement.classList.add('pa-page-breath-in');
    document.body.appendChild(wrap);
    document.body.appendChild(center);

    // Phase 1: Close blades smoothly with stagger
    const closeAnims = blades.map((b, i) => {
      const fromY = i % 2 === 0 ? '-106%' : '106%';
      return b.animate(
        [
          { transform: `translate3d(0, ${fromY}, 0) scaleY(1.06)` },
          { transform: 'translate3d(0, 0%, 0) scaleY(1)' }
        ],
        {
          duration: 660,
          delay: i * 52,
          easing: 'cubic-bezier(0.83, 0, 0.17, 1)',
          fill: 'forwards'
        }
      );
    });

    // Center typography & hairline progress bar
    center.animate(
      [
        { opacity: 0, transform: 'translate(-50%, -44%) scale(0.94)' },
        { opacity: 1, transform: 'translate(-50%, -50%) scale(1)', offset: 0.35 },
        { opacity: 1, transform: 'translate(-50%, -50%) scale(1)', offset: 0.72 },
        { opacity: 0, transform: 'translate(-50%, -56%) scale(1.04)' }
      ],
      { duration: 1050, delay: 260, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'forwards' }
    );
    barFill.animate(
      [
        { transform: 'scaleX(0)' },
        { transform: 'scaleX(1)' }
      ],
      { duration: 760, delay: 360, easing: 'cubic-bezier(0.65, 0, 0.35, 1)', fill: 'forwards' }
    );

    // Switch theme behind locked blades, then part them in reverse
    Promise.all(closeAnims.map(a => a.finished)).then(() => {
      applyTheme();
      setTimeout(() => {
        document.documentElement.classList.remove('pa-page-breath-in');
        const openAnims = blades.map((b, i) => {
          const toY = i % 2 === 0 ? '106%' : '-106%';
          return b.animate(
            [
              { transform: 'translate3d(0, 0%, 0) scaleY(1)' },
              { transform: `translate3d(0, ${toY}, 0) scaleY(1.06)` }
            ],
            {
              duration: 720,
              delay: (5 - i) * 52,
              easing: 'cubic-bezier(0.83, 0, 0.17, 1)',
              fill: 'forwards'
            }
          );
        });
        Promise.all(openAnims.map(a => a.finished)).then(() => {
          wrap.remove();
          center.remove();
          themeBusy = false;
        });
      }, 280);
    });
  });
  new MutationObserver(syncTheme).observe(document.documentElement, { attributes: true, attributeFilter: ['data-mode'] });

  // Live clock
  const updateTime = () => {
    const d = new Date(), h = d.getHours();
    const el = document.getElementById('paTime');
    if (el) el.textContent = `Local time · ${h % 12 || 12}:${String(d.getMinutes()).padStart(2, '0')}${h < 12 ? 'am' : 'pm'}`;
  };
  updateTime(); setInterval(updateTime, 20000);

  // Open / close drawer
  const burger = document.getElementById('paBurger');
  const setOpen = (open) => {
    modal.classList.toggle('is-open', open);
    burger.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open ? 'hidden' : '';
    if (open && window.innerWidth >= 1024 && !activeCat) {
      showCategory('web'); // immediately show rich image stage on desktop
    }
    if (!open) clearCategory();
  };
  burger.addEventListener('click', () => setOpen(true));
  document.getElementById('paMenuLbl').addEventListener('click', () => setOpen(true));
  document.getElementById('paClose').addEventListener('click', () => setOpen(false));
  document.getElementById('paCloseLbl').addEventListener('click', () => setOpen(false));
  document.getElementById('paScrim').addEventListener('click', () => setOpen(false));
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal.classList.contains('is-open')) setOpen(false); });

  // Scroll behavior: fade center wordmark + Menu label on scroll down, show rounded inner bar on scroll up
  let lastY = window.scrollY;
  const onScroll = () => {
    const y = window.scrollY;
    if (y > 40) {
      header.classList.add('is-scrolled');
      if (y > lastY + 4) {
        header.classList.add('-scroll-down');
        header.classList.remove('-scroll-up');
      } else if (y < lastY - 4) {
        header.classList.add('-scroll-up');
        header.classList.remove('-scroll-down');
      }
    } else {
      header.classList.remove('is-scrolled', '-scroll-down', '-scroll-up');
    }
    lastY = y;
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Ctrl+K / Cmd+K Command Palette
  const cmdOverlay = document.createElement('div');
  cmdOverlay.className = 'pa-cmd';
  cmdOverlay.id = 'paCmd';
  cmdOverlay.innerHTML = '<div class="pa-cmd__box" role="dialog" aria-modal="true" aria-label="Command palette"><div class="pa-cmd__in"><input type="text" id="paCmdInput" placeholder="Jump to page, case study, or action... (Esc)" autocomplete="off"><kbd>ESC</kbd></div><div class="pa-cmd__list" id="paCmdList"></div></div>';
  document.body.appendChild(cmdOverlay);

  const CMD_ITEMS = [
    { label: 'Home', hint: '/', run: () => location.href = '/' },
    { label: 'Case Studies & GitHub Builds', hint: '/projects', run: () => location.href = '/projects' },
    { label: 'Services & Packages', hint: '/services', run: () => location.href = '/services' },
    { label: 'Vela — Rust Wallpaper Engine', hint: '/projects/vela', run: () => location.href = '/projects/vela' },
    { label: 'Snag — Asset Downloader', hint: '/projects/snag', run: () => location.href = '/projects/snag' },
    { label: 'Web Development', hint: '/web-developer', run: () => location.href = '/web-developer' },
    { label: 'App Development', hint: '/app-developer', run: () => location.href = '/app-developer' },
    { label: 'UI/UX Design', hint: '/ui-ux-designer', run: () => location.href = '/ui-ux-designer' },
    { label: 'Graphic Design', hint: '/graphic-designer', run: () => location.href = '/graphic-designer' },
    { label: 'Photography', hint: '/photographer', run: () => location.href = '/photographer' },
    { label: 'Client Enquiries (Admin)', hint: '/admin/enquiries', run: () => location.href = '/admin/enquiries' },
    { label: 'Toggle Light / Dark Theme', hint: 'Theme', run: () => themeBtn.click() },
    { label: 'Copy Email (reikuro404@gmail.com)', hint: 'Copy', run: () => navigator.clipboard?.writeText('reikuro404@gmail.com') },
    { label: 'Open GitHub (reikuro404)', hint: 'External', run: () => window.open('https://github.com/reikuro404', '_blank', 'noopener') },
  ];

  const cmdInput = document.getElementById('paCmdInput');
  const cmdList = document.getElementById('paCmdList');
  const renderCmd = (q = '') => {
    const term = q.trim().toLowerCase();
    const hits = CMD_ITEMS.filter(it => !term || it.label.toLowerCase().includes(term) || it.hint.toLowerCase().includes(term));
    cmdList.innerHTML = hits.map((it, idx) => '<button type="button" data-idx="' + idx + '"><span>' + it.label + '</span><small>' + it.hint + '</small></button>').join('');
    cmdList.querySelectorAll('button').forEach((b, idx) => b.addEventListener('click', () => { closeCmd(); hits[idx].run(); }));
  };
  const openCmd = () => { cmdOverlay.classList.add('is-open'); cmdInput.value = ''; renderCmd(); setTimeout(() => cmdInput.focus(), 20); };
  const closeCmd = () => cmdOverlay.classList.remove('is-open');

  cmdInput.addEventListener('input', () => renderCmd(cmdInput.value));
  cmdOverlay.addEventListener('click', (e) => { if (e.target === cmdOverlay) closeCmd(); });
  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      if (cmdOverlay.classList.contains('is-open')) closeCmd(); else openCmd();
    } else if (e.key === 'Escape' && cmdOverlay.classList.contains('is-open')) {
      closeCmd();
    }
  });
})();