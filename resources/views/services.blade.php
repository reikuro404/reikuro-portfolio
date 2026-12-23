@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="/css/rk-pages.css">
@endpush

@section('content')
<main class="rk-wrap">
  <span class="rk-eye">Freelance Scope · DevGlim</span>
  <h1 class="rk-title">Services &amp; <span>Packages</span></h1>
  <p class="rk-lead">Transparent project scopes designed for founders, studios, and product teams. Direct collaboration, zero agency bloat.</p>

  <div class="rk-grid3">
    <article class="rk-box">
      <span class="rk-meta">01 · 5–10 Days</span>
      <h2>Launch &amp; Landing Page</h2>
      <p style="color:var(--rk-muted)">High-impact editorial landing page with custom motion, responsive layout, and technical SEO baked in.</p>
      <ul class="rk-list">
        <li>Custom UI &amp; typography system</li>
        <li>60–120 FPS motion choreography</li>
        <li>95+ Core Web Vitals &amp; JSON-LD schema</li>
      </ul>
      <a href="/#contact" class="rk-btn" style="margin-top:auto">Start a landing page →</a>
    </article>

    <article class="rk-box">
      <span class="rk-meta">02 · 2–5 Weeks</span>
      <h2>Full-Stack Web App</h2>
      <p style="color:var(--rk-muted)">End-to-end Laravel + React web application with authentication, database architecture, and interactive dashboards.</p>
      <ul class="rk-list">
        <li>Laravel backend &amp; REST/Blade APIs</li>
        <li>Interactive React front-end</li>
        <li>Deployment, caching &amp; monitoring</li>
      </ul>
      <a href="/#contact" class="rk-btn" style="margin-top:auto">Scope a web app →</a>
    </article>

    <article class="rk-box">
      <span class="rk-meta">03 · 1–3 Weeks</span>
      <h2>UI/UX &amp; SEO Overhaul</h2>
      <p style="color:var(--rk-muted)">Audit and redesign an existing product or site to sharpen conversion, visual hierarchy, and organic search rank.</p>
      <ul class="rk-list">
        <li>UX flow &amp; component redesign</li>
        <li>LCP, CLS &amp; bundle optimization</li>
        <li>Semantic HTML &amp; metadata pass</li>
      </ul>
      <a href="/#contact" class="rk-btn" style="margin-top:auto">Book an audit →</a>
    </article>
  </div>
</main>
@endsection
