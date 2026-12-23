(() => {
  // The scenes are pure CSS (see preloader.css, timed by --d / --l). This script only
  // starts the clock, scales the stage to the screen, drives the counter and plays the exit.
  const TOTAL_MS = 3300;            // 3 scenes of about a second each, no dead time
  const REDUCED = matchMedia('(prefers-reduced-motion: reduce)').matches;

  function initPreloader() {
    const pre = document.getElementById('rtPreloader');
    if (!pre || pre.dataset.rtInit) return Boolean(pre);
    pre.dataset.rtInit = '1';

    if (['#works', '#about', '#contact'].includes(location.hash)) {
      pre.remove();
      document.body.classList.add('ready');
      window.dispatchEvent(new Event('intro:ready'));
      return true;
    }

    const stage = document.getElementById('rtStage');
    const countEl = document.getElementById('rtPreCount');
    const bar = pre.querySelector('.rt-pre__bar i');
    const blades = [...pre.querySelectorAll('.rt-pre__blade')];
    const total = REDUCED ? 700 : TOTAL_MS;
    let done = false;
    let rafId = 0;

    // The stage has a fixed design size in CSS; scale it to fit between the top and bottom bars.
    const fit = () => {
      if (!stage) return;
      const s = Math.min((innerWidth - 32) / stage.offsetWidth, (innerHeight - 150) / stage.offsetHeight, 0.95);
      stage.style.setProperty('--s', Math.max(0.3, s).toFixed(3));
    };
    fit();
    addEventListener('resize', fit);

    const finish = () => {
      if (done) return;
      done = true;
      cancelAnimationFrame(rafId);
      removeEventListener('resize', fit);
      if (countEl) countEl.textContent = '100';
      if (bar) bar.style.transform = 'scaleX(1)';
      pre.classList.add('is-leaving');
      document.body.classList.add('ready');
      window.dispatchEvent(new Event('intro:ready'));

      const anims = blades.map((b, i) =>
        b.animate(
          [{ transform: 'translate3d(0,0,0)' }, { transform: `translate3d(0,${i % 2 ? '106%' : '-106%'},0)` }],
          { duration: 640, delay: i * 45, easing: 'cubic-bezier(0.83, 0, 0.17, 1)', fill: 'forwards' }
        )
      );
      Promise.all(anims.map((a) => a.finished)).then(() => pre.remove()).catch(() => pre.remove());
    };

    const skip = document.getElementById('rtPreSkip');
    if (skip) skip.addEventListener('click', finish);

    if (REDUCED) pre.classList.add('is-reduced');
    requestAnimationFrame(() => pre.classList.add('is-live'));

    const start = performance.now();
    const tick = (now) => {
      if (done) return;
      const p = Math.min(1, (now - start) / total);
      if (countEl) countEl.textContent = String(Math.round(p * 100)).padStart(3, '0');
      if (bar) bar.style.transform = `scaleX(${p.toFixed(4)})`;
      if (p >= 1) finish();
      else rafId = requestAnimationFrame(tick);
    };
    rafId = requestAnimationFrame(tick);
    setTimeout(finish, total + 400); // backup if rAF is throttled (background tab)
    return true;
  }

  if (!initPreloader()) {
    const obs = new MutationObserver(() => {
      if (initPreloader()) obs.disconnect();
    });
    obs.observe(document.documentElement, { childList: true, subtree: true });
    setTimeout(() => obs.disconnect(), 4000);
  }
})();
