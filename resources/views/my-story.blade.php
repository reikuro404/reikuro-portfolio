@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="/css/rk-pages.css">
@endpush

@php
  // Newest first, the same order as the story section on the home page.
  $chapters = [
    ['2026', 'Oct 2026 — Now', 'Reikuro404 · DevGlim', 'Working for myself, remote-first', [
      'Websites, iOS apps, interfaces and brand creatives, carried from the first sketch to launch.',
      'Working directly with clients, wherever they are.',
    ]],
    ['2026', 'Jul 2026 — Sep 2026', 'Graphic designer', 'DevGlim · Motion & UI Systems', [
      'Managed visual content across social media handles for real estate, luxury water bottle and clothing brands.',
      'Designed social media creatives, stories and carousels in Adobe Illustrator, keeping every brand consistent across platforms.',
    ]],
    ['2026', 'Jan 2026 — Jun 2026', 'UI/UX designer', 'Vela — Rust Live Wallpaper Engine', [
      'Designed website interfaces and user experiences in Figma, focused on usability, visual clarity and function.',
      'Built no-code web pages and interactive financial tools in Framer, turning designs into working products.',
    ]],
    ['2025', 'Jan 2025 — May 2025', 'Graphic designer intern', 'Snag — Browser Asset Downloader', [
      'Designed pitch decks and presentations that communicate ideas and business concepts clearly.',
      'Created social media creatives and visual assets for branding, marketing and digital communication.',
    ]],
    ['2022', 'Jul 2022 — May 2026', 'Studio Kinetix · Creative Web', 'Open-Source & Freelance Engineering', [
      'Four years of computer science: where it all started, with code in the classroom and design on the side.',
      'Graduated in May 2026, with internships and real projects already under way.',
    ]],
  ];
@endphp

@section('content')
<script>document.documentElement.classList.add('rk-js')</script>
<div class="rk-progress" id="rkProg" aria-hidden="true"></div>

<main class="rk-wrap">
  <div class="rk-story">
    <header class="rk-story__head">
      <div class="rk-story__sticky">
        <span class="rk-eye" data-reveal>My story</span>
        <h1 class="rk-title" data-reveal style="--i:1">Let's go <span>back in time.</span></h1>
        <p class="rk-lead" data-reveal style="--i:2">From a computer science classroom to working for myself, one chapter at a time.</p>

        <div class="rk-year" data-reveal style="--i:3" aria-hidden="true">
          <small>Now showing</small>
          <b id="rkYear">{{ $chapters[0][0] }}</b>
        </div>

        <div class="rk-actions" data-reveal style="--i:4">
          <a href="/projects" class="rk-btn">See the work →</a>
          <a href="/contact" class="rk-btn rk-btn--ghost">Get in touch</a>
        </div>
      </div>
    </header>

    <ol class="rk-tl" id="rkTl" aria-label="Timeline, newest first">
      <li class="rk-tl__rail" aria-hidden="true"><i id="rkTlFill"></i></li>
      @foreach($chapters as $n => [$year, $when, $title, $org, $points])
        <li class="rk-ch{{ $n === 0 ? ' is-now' : '' }}" data-year="{{ $year }}" data-reveal>
          <span class="rk-ch__dot" aria-hidden="true"></span>
          <article class="rk-box">
            <span class="rk-meta">{{ $when }}</span>
            <h2>{{ $title }}</h2>
            <p class="rk-ch__org">{{ $org }}</p>
            <ul class="rk-list">
              @foreach($points as $p)<li>{{ $p }}</li>@endforeach
            </ul>
          </article>
        </li>
      @endforeach
    </ol>
  </div>

  <section class="rk-cta" data-reveal>
    <h2>Want to write the <span>next chapter?</span></h2>
    <a href="/contact" class="rk-btn">Start your enquiry →</a>
  </section>
</main>
@endsection

@push('scripts')
<script>
(() => {
  const $ = (s) => document.querySelector(s);
  const $$ = (s) => [...document.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Fade sections in as they arrive.
  const io = new IntersectionObserver((es) => es.forEach((e) => {
    if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
  }), { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
  $$('[data-reveal]').forEach((el) => io.observe(el));

  // Page progress bar, and the timeline line that fills as you read down it.
  const prog = $('#rkProg'), tl = $('#rkTl'), fill = $('#rkTlFill'), chapters = $$('.rk-ch'), yearEl = $('#rkYear');
  let busy = false, shown = yearEl.textContent;
  const update = () => {
    busy = false;
    const max = document.documentElement.scrollHeight - innerHeight;
    prog.style.transform = `scaleX(${max > 0 ? Math.min(1, scrollY / max) : 0})`;

    const r = tl.getBoundingClientRect(), mid = innerHeight * 0.55;
    fill.style.height = `${Math.max(0, Math.min(r.height, mid - r.top))}px`;

    // The year follows whichever chapter is nearest the middle of the screen.
    let best = chapters[0], dist = Infinity;
    chapters.forEach((c) => {
      const b = c.getBoundingClientRect(), d = Math.abs((b.top + b.height / 2) - mid);
      c.classList.toggle('is-past', b.top + b.height / 2 < mid);
      if (d < dist) { dist = d; best = c; }
    });
    if (best.dataset.year !== shown) {
      shown = best.dataset.year;
      yearEl.textContent = shown;
      if (!reduce) { yearEl.classList.remove('is-tick'); void yearEl.offsetWidth; yearEl.classList.add('is-tick'); }
    }
  };
  addEventListener('scroll', () => { if (!busy) { busy = true; requestAnimationFrame(update); } }, { passive: true });
  addEventListener('resize', update);
  update();
})();
</script>
@endpush
