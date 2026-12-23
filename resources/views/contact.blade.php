@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="/css/rk-pages.css">
@endpush

@section('content')
<script>document.documentElement.classList.add('rk-js')</script>
<div class="rk-progress" id="rkProg" aria-hidden="true"></div>

<main class="rk-wrap">
  {{-- ============ Intro ============ --}}
  <header class="rk-intro">
    <span class="rk-ghost" id="rkGhost" aria-hidden="true">Hello</span>
    <span class="rk-eye" data-reveal>Hire me · DevGlim</span>
    <h1 class="rk-title" data-reveal style="--i:1">Let's build <span>something.</span></h1>
    <p class="rk-lead" data-reveal style="--i:2">Tell me what you need built. I read every enquiry myself and reply by email.</p>

    <ul class="rk-stats" data-reveal style="--i:3" aria-label="At a glance">
      <li><b><span data-count="5">5</span></b><small>Disciplines</small></li>
      <li><b><span data-count="4">4</span></b><small>Case studies</small></li>
      <li><b>$<span data-count="500">500</span></b><small>Starting budget</small></li>
    </ul>
  </header>

  <div class="rk-band" aria-hidden="true">
    <div class="rk-band__track">
      <span>Code</span><i></i><span>Design</span><i></i><span>SEO</span><i></i><span>Motion</span><i></i>
      <span>Code</span><i></i><span>Design</span><i></i><span>SEO</span><i></i><span>Motion</span><i></i>
      <span>Code</span><i></i><span>Design</span><i></i><span>SEO</span><i></i><span>Motion</span><i></i>
      <span>Code</span><i></i><span>Design</span><i></i><span>SEO</span><i></i><span>Motion</span><i></i>
    </div>
  </div>

  {{-- ============ Form + side ============ --}}
  <div class="rk-contact" id="form">
    <section class="rk-box rk-contact__form" aria-labelledby="cfTitle" data-reveal>
      <h2 id="cfTitle" class="sr-only">Project enquiry</h2>

      <form id="cf" novalidate>
        <p class="rk-hp" aria-hidden="true"><label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>

        <fieldset class="rk-pick">
          <legend>What do you need?</legend>
          <div class="rk-chips" id="cf-chips">
            <button type="button" class="rk-chip" aria-pressed="false">Website or web app</button>
            <button type="button" class="rk-chip" aria-pressed="false">iOS or mobile app</button>
            <button type="button" class="rk-chip" aria-pressed="false">UI/UX design</button>
            <button type="button" class="rk-chip" aria-pressed="false">Brand or graphic design</button>
            <button type="button" class="rk-chip" aria-pressed="false">Photography</button>
            <button type="button" class="rk-chip" aria-pressed="false">A question about this website</button>
          </div>
          <select id="cf-service" name="service" class="sr-only" tabindex="-1" aria-hidden="true">
            <option value="">Choose one</option>
            <option>Website or web app</option>
            <option>iOS or mobile app</option>
            <option>UI/UX design</option>
            <option>Brand or graphic design</option>
            <option>Photography</option>
            <option>A question about this website</option>
          </select>
          <small class="rk-err" id="cf-service-e" role="alert"></small>
        </fieldset>

        <div class="rk-row">
          <div class="rk-field">
            <label for="cf-name">Name <abbr title="required">*</abbr></label>
            <input id="cf-name" name="name" type="text" required maxlength="160" autocomplete="name" placeholder="Your name">
            <small class="rk-err" id="cf-name-e" role="alert"></small>
          </div>
          <div class="rk-field">
            <label for="cf-email">Email <abbr title="required">*</abbr></label>
            <input id="cf-email" name="email" type="email" required maxlength="200" autocomplete="email" placeholder="you@company.com">
            <small class="rk-err" id="cf-email-e" role="alert"></small>
          </div>
        </div>

        <div class="rk-row">
          <div class="rk-field">
            <label for="cf-company">Company <span class="rk-opt">optional</span></label>
            <input id="cf-company" name="company" type="text" maxlength="160" autocomplete="organization" placeholder="Where you work">
            <small class="rk-err" id="cf-company-e" role="alert"></small>
          </div>
          <div class="rk-field">
            <label for="cf-phone">Phone <span class="rk-opt">optional</span></label>
            <input id="cf-phone" name="phone" type="tel" maxlength="60" autocomplete="tel" placeholder="+1 555 0100">
            <small class="rk-err" id="cf-phone-e" role="alert"></small>
          </div>
        </div>

        <div class="rk-row rk-row--3">
          <div class="rk-field">
            <label for="cf-currency">Currency</label>
            <select id="cf-currency" name="currency">
              <option value="USD">USD $</option>
              <option value="GBP">GBP £</option>
              <option value="INR">INR ₹</option>
            </select>
          </div>
          <div class="rk-field">
            <label for="cf-budget">Budget</label>
            <select id="cf-budget" name="budget"></select>
            <small class="rk-err" id="cf-budget-e" role="alert"></small>
          </div>
          <div class="rk-field">
            <label for="cf-timeline">Start</label>
            <select id="cf-timeline" name="timeline">
              <option value="">When?</option>
              <option>Within a month</option>
              <option>In 1 to 3 months</option>
              <option>I'm flexible</option>
              <option>Just exploring</option>
            </select>
            <small class="rk-err" id="cf-timeline-e" role="alert"></small>
          </div>
        </div>

        <div class="rk-field">
          <label for="cf-project">About the project <abbr title="required">*</abbr></label>
          <div class="rk-helpers" id="cf-helpers" aria-label="Add a prompt to your message">
            <span>Add:</span>
            <button type="button" data-add="Who it's for: ">Who it's for</button>
            <button type="button" data-add="Deadline: ">A deadline</button>
            <button type="button" data-add="My current site: ">Current site link</button>
            <button type="button" data-add="Must-have features: ">Must-haves</button>
          </div>
          <textarea id="cf-project" name="project" rows="7" required maxlength="4000" placeholder="What are you building, who is it for, and what does a good result look like?"></textarea>
          <small class="rk-count"><span id="cf-count">0</span> / 4000</small>
          <small class="rk-err" id="cf-project-e" role="alert"></small>
        </div>

        <div class="rk-actions">
          <button type="submit" class="rk-btn rk-magnet" id="cf-send">Send enquiry →</button>
          <p class="rk-status" id="cf-status" role="status" aria-live="polite"></p>
        </div>
      </form>

      <div class="rk-done" id="cf-done" hidden tabindex="-1">
        <span class="rk-meta">Sent</span>
        <h2>Thanks, I've got it.</h2>
        <p>Your enquiry is in and I'll reply by email. In the meantime you can look through the work.</p>
        <div class="rk-actions">
          <a href="/projects" class="rk-btn">See case studies →</a>
          <a href="/" class="rk-btn rk-btn--ghost">Back home</a>
        </div>
      </div>
    </section>

    <aside class="rk-contact__side">
      <article class="rk-box" data-reveal style="--i:1">
        <span class="rk-meta">What happens next</span>
        <ol class="rk-steps">
          <li><b>1</b><span>I read your enquiry and reply by email.</span></li>
          <li><b>2</b><span>We agree the scope, timeline and price.</span></li>
          <li><b>3</b><span>I build it, sharing progress as I go.</span></li>
        </ol>
      </article>

      <article class="rk-box" data-reveal style="--i:2">
        <span class="rk-meta">Good to know</span>
        <ul class="rk-list">
          <li>Projects start at <b>$500</b> (or the equivalent).</li>
          <li>Remote-first, working with clients in the US, UK and worldwide.</li>
          <li>Prefer to look first? See the <a class="rk-link" href="/services">services</a> and <a class="rk-link" href="/projects">case studies</a>.</li>
        </ul>
      </article>

      <article class="rk-box" data-reveal style="--i:3">
        <span class="rk-meta">Elsewhere</span>
        <ul class="rk-list">
          <li><a class="rk-link" href="https://github.com/reikuro404" target="_blank" rel="noopener">GitHub · reikuro404</a></li>
        </ul>
      </article>
    </aside>
  </div>

  {{-- ============ Map ============ --}}
  <section class="rk-sec" aria-labelledby="mapTitle">
    <span class="rk-eye" data-reveal>Remote-first</span>
    <h2 class="rk-h2" id="mapTitle" data-reveal style="--i:1">Where I <span>work.</span></h2>
    <p class="rk-lead" data-reveal style="--i:2">Clients in the US, UK and worldwide. Pick a region to light it up.</p>

    <div class="rk-box rk-map" data-reveal style="--i:3" data-active="all" id="rkMap">
      <div class="rk-map__stage">
        @include('partials.world-dots')
        <button type="button" class="rk-pin rk-pin--us" data-region="us" aria-label="United States" style="left:22.8%;top:29.7%"><i></i><span>United States</span></button>
        <button type="button" class="rk-pin rk-pin--uk" data-region="uk" aria-label="United Kingdom" style="left:49.4%;top:18.8%"><i></i><span>United Kingdom</span></button>
      </div>

      <div class="rk-map__bar">
        <div class="rk-tabs" role="group" aria-label="Region">
          <button type="button" class="rk-tab" data-region="us" aria-pressed="false">United States</button>
          <button type="button" class="rk-tab" data-region="uk" aria-pressed="false">United Kingdom</button>
          <button type="button" class="rk-tab is-on" data-region="all" aria-pressed="true">Worldwide</button>
        </div>
        <p class="rk-map__note" id="rkMapNote" aria-live="polite">Fully remote, so wherever you are works.</p>
        <p class="rk-map__time"><span class="rk-meta">Your local time</span> <b id="rkTime">--:--</b> <small id="rkZone"></small></p>
      </div>
    </div>
  </section>

  {{-- ============ FAQ ============ --}}
  <section class="rk-sec" aria-labelledby="faqTitle">
    <span class="rk-eye" data-reveal>Before you ask</span>
    <h2 class="rk-h2" id="faqTitle" data-reveal style="--i:1">Quick <span>answers.</span></h2>

    <div class="rk-tabs rk-tabs--faq" role="group" aria-label="FAQ topic" data-reveal style="--i:2" id="faqTabs">
      <button type="button" class="rk-tab is-on" data-cat="All" aria-pressed="true">All</button>
      <button type="button" class="rk-tab" data-cat="Process" aria-pressed="false">Process</button>
      <button type="button" class="rk-tab" data-cat="Pricing" aria-pressed="false">Pricing</button>
      <button type="button" class="rk-tab" data-cat="Tech Stack" aria-pressed="false">Tech Stack</button>
    </div>

    <div class="rk-faq" id="faqList">
      @php
        $faq = [
          ['Process', 'What is your typical project turnaround?', 'Focused landing pages and interactive UI sprints ship in 5–10 days. Full-stack Laravel + React platforms, custom WebGL/motion sites, or native iOS and Rust desktop builds typically run 2–5 weeks depending on scope and integrations.'],
          ['Process', 'Do you handle both design and development?', 'Yes — every engagement can go from wireframes, art direction, and typography systems straight into production Laravel/React code, 60fps motion tuning, and technical SEO with zero handoff friction.'],
          ['Pricing', 'How do you structure pricing and milestones?', 'Most projects run on a clear fixed-scope quote split into 40% kickoff, 40% staging review, and 20% launch. For ongoing product teams, I also offer weekly sprint retainers with async updates and daily commits.'],
          ['Tech Stack', 'What stack do you use for web and native builds?', 'For web: Laravel, React, Vite, Tailwind, GSAP, and custom WebGL2 shaders. For native & desktop: Swift/SwiftUI on iOS, and Rust + D3D11/Tauri for ultra-lightweight Windows utilities like Vela.'],
          ['Tech Stack', 'Are performance and technical SEO included?', 'Always. Every site ships with local self-hosted fonts, optimized .webp media, semantic landmarks, JSON-LD structured data, OpenGraph tags, and Core Web Vitals tuned for instant first paint.'],
          ['Pricing', 'How do we start working together?', 'Send the form above to share your goals and timeline. I reply within 5 hours with a practical scope breakdown and fixed estimate.'],
        ];
      @endphp
      @foreach($faq as $n => [$cat, $q, $a])
        <details class="rk-q" data-cat="{{ $cat }}" name="faq" data-reveal style="--i:{{ $n % 3 }}" @if($n === 0) open @endif>
          <summary><span class="rk-q__n">{{ sprintf('%02d', $n + 1) }}</span><span class="rk-q__t">{{ $q }}</span><i class="rk-q__i" aria-hidden="true"></i></summary>
          <p>{{ $a }}</p>
        </details>
      @endforeach
    </div>
  </section>

  {{-- ============ Closing call to action ============ --}}
  <section class="rk-cta" data-reveal>
    <h2>Got an idea? <span>Let's talk.</span></h2>
    <a href="#form" class="rk-btn rk-magnet" id="rkTop">Start your enquiry ↑</a>
  </section>
</main>

<button type="button" class="rk-up" id="rkUp" aria-label="Back to top" hidden>↑</button>
@endsection

@push('scripts')
<script>
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- form ---------- */
  const form = $('#cf'), send = $('#cf-send'), status = $('#cf-status');
  const cur = $('#cf-currency'), bud = $('#cf-budget'), proj = $('#cf-project'), count = $('#cf-count');
  const svc = $('#cf-service'), chips = $$('.rk-chip');

  const BANDS = {
    USD: ['$500 – $1,500', '$1,500 – $5,000', '$5,000 or more'],
    GBP: ['£400 – £1,200', '£1,200 – £4,000', '£4,000 or more'],
    INR: ['₹40,000 – ₹1,20,000', '₹1,20,000 – ₹4,00,000', '₹4,00,000 or more'],
  };
  const fillBudget = () => { bud.innerHTML = '<option value="">Choose a range</option>' + BANDS[cur.value].map((t) => `<option>${t}</option>`).join(''); };
  fillBudget();
  cur.addEventListener('change', fillBudget);

  // The chips and the (visually hidden) select stay in sync, so the form still submits a plain value.
  const pick = (text) => {
    svc.value = text || '';
    chips.forEach((c) => c.setAttribute('aria-pressed', String(c.textContent === text)));
  };
  chips.forEach((c) => c.addEventListener('click', () => pick(c.getAttribute('aria-pressed') === 'true' ? '' : c.textContent)));
  const wanted = new URLSearchParams(location.search).get('service');
  if (wanted) { const m = chips.find((c) => c.textContent.toLowerCase() === wanted.toLowerCase()); if (m) pick(m.textContent); }

  // Prompt buttons add a starter line to the message.
  $('#cf-helpers').addEventListener('click', (e) => {
    const b = e.target.closest('button[data-add]');
    if (!b) return;
    const add = b.dataset.add;
    if (proj.value.includes(add)) { proj.focus(); return; }
    proj.value = (proj.value && !proj.value.endsWith('\n') ? proj.value + '\n' : proj.value) + add;
    proj.dispatchEvent(new Event('input'));
    proj.focus();
    proj.setSelectionRange(proj.value.length, proj.value.length);
  });
  proj.addEventListener('input', () => { count.textContent = proj.value.length; });

  const fields = ['name', 'email', 'company', 'phone', 'service', 'budget', 'timeline', 'project'];
  const setErr = (name, msg) => {
    const input = form.elements[name], out = $(`#cf-${name}-e`);
    if (!input || !out) return;
    out.textContent = msg || '';
    const el = name === 'service' ? $('#cf-chips') : input;
    if (msg) { el.setAttribute('aria-invalid', 'true'); el.setAttribute('aria-describedby', out.id); }
    else { el.removeAttribute('aria-invalid'); el.removeAttribute('aria-describedby'); }
  };
  const clear = () => fields.forEach((f) => setErr(f, ''));
  const check = () => {
    const errs = {};
    if (!form.name.value.trim()) errs.name = 'Please tell me your name.';
    if (!/^\S+@\S+\.\S+$/.test(form.email.value.trim())) errs.email = 'Please enter a valid email address.';
    if (!form.project.value.trim()) errs.project = 'Please tell me a little about the project.';
    return errs;
  };
  const focusFirstError = () => { const bad = form.querySelector('[aria-invalid="true"]'); if (bad) (bad.matches('input,select,textarea') ? bad : bad.querySelector('button')).focus(); };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    clear();
    status.textContent = ''; status.className = 'rk-status';
    const errs = check();
    if (Object.keys(errs).length) { Object.entries(errs).forEach(([k, v]) => setErr(k, v)); focusFirstError(); return; }
    send.disabled = true; send.textContent = 'Sending…';
    try {
      const res = await fetch('/contact', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': $('meta[name=csrf-token]').content },
        body: JSON.stringify(Object.fromEntries(new FormData(form))),
      });
      if (res.ok) {
        form.hidden = true;
        const done = $('#cf-done'); done.hidden = false; done.focus();
        done.closest('.rk-box').scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
        return;
      }
      if (res.status === 422) {
        const data = await res.json();
        Object.entries(data.errors || {}).forEach(([k, v]) => setErr(k, v[0]));
        status.textContent = 'Please check the highlighted fields.'; status.className = 'rk-status rk-status--bad';
        focusFirstError();
      } else if (res.status === 429) {
        status.textContent = 'Too many tries in a row. Please wait a minute and send it again.'; status.className = 'rk-status rk-status--bad';
      } else { throw new Error(res.status); }
    } catch (err) {
      status.textContent = 'Something went wrong and your enquiry was not sent. Please try again in a moment.'; status.className = 'rk-status rk-status--bad';
    } finally { send.disabled = false; send.textContent = 'Send enquiry →'; }
  });

  /* ---------- scroll: reveal, counters, progress bar, ghost word, back-to-top ---------- */
  const countUp = (el) => {
    const to = +el.dataset.count;
    if (reduce) { el.textContent = to.toLocaleString(); return; }
    const t0 = performance.now(), dur = 1100;
    const step = (t) => {
      const p = Math.min(1, (t - t0) / dur);
      el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))).toLocaleString();
      if (p < 1) requestAnimationFrame(step);
    };
    el.textContent = '0';
    requestAnimationFrame(step);
  };
  const io = new IntersectionObserver((entries) => {
    entries.forEach((en) => {
      if (!en.isIntersecting) return;
      en.target.classList.add('is-in');
      $$('[data-count]', en.target).forEach(countUp);
      io.unobserve(en.target);
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
  $$('[data-reveal]').forEach((el) => io.observe(el));

  const prog = $('#rkProg'), ghost = $('#rkGhost'), up = $('#rkUp');
  let ticking = false;
  const onScroll = () => {
    ticking = false;
    const y = scrollY, max = document.documentElement.scrollHeight - innerHeight;
    prog.style.transform = `scaleX(${max > 0 ? Math.min(1, y / max) : 0})`;
    if (!reduce) ghost.style.transform = `translate3d(${y * -0.12}px, ${y * 0.08}px, 0)`;
    up.hidden = y < 700;
  };
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  onScroll();
  up.addEventListener('click', () => scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }));
  $('#rkTop').addEventListener('click', (e) => {
    e.preventDefault();
    $('#form').scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
    setTimeout(() => (form.hidden ? $('#cf-done') : $('#cf-name')).focus({ preventScroll: true }), reduce ? 0 : 500);
  });

  /* magnetic buttons (pointer devices only) */
  if (!reduce && matchMedia('(hover:hover) and (pointer:fine)').matches) {
    $$('.rk-magnet').forEach((b) => {
      b.addEventListener('pointermove', (e) => {
        const r = b.getBoundingClientRect();
        b.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * 0.18}px, ${(e.clientY - r.top - r.height / 2) * 0.28}px)`;
      });
      b.addEventListener('pointerleave', () => { b.style.transform = ''; });
    });
  }

  /* ---------- map ---------- */
  const map = $('#rkMap'), note = $('#rkMapNote');
  const NOTES = {
    us: 'Clients in the United States.',
    uk: 'Clients in the United Kingdom.',
    all: 'Fully remote, so wherever you are works.',
  };
  const setRegion = (r) => {
    map.dataset.active = r;
    note.textContent = NOTES[r];
    $$('.rk-tab[data-region]').forEach((t) => { const on = t.dataset.region === r; t.classList.toggle('is-on', on); t.setAttribute('aria-pressed', String(on)); });
  };
  $$('[data-region]').forEach((b) => b.addEventListener('click', () => setRegion(map.dataset.active === b.dataset.region && b.dataset.region !== 'all' ? 'all' : b.dataset.region)));

  const time = $('#rkTime'), zone = $('#rkZone');
  const tick = () => { time.textContent = new Date().toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' }); };
  tick(); setInterval(tick, 15000);
  try { zone.textContent = Intl.DateTimeFormat().resolvedOptions().timeZone.replace(/_/g, ' '); } catch (e) {}

  /* ---------- FAQ filter ---------- */
  const tabs = $$('#faqTabs .rk-tab'), qs = $$('.rk-q');
  tabs.forEach((t) => t.addEventListener('click', () => {
    tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-on', on); x.setAttribute('aria-pressed', String(on)); });
    let first = true;
    qs.forEach((q) => {
      const show = t.dataset.cat === 'All' || q.dataset.cat === t.dataset.cat;
      q.hidden = !show;
      if (show && first) { q.open = true; first = false; } else if (!show) q.open = false;
    });
  }));
})();
</script>
@endpush
