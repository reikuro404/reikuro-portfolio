@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="/css/rk-pages.css">
@endpush

@section('content')
<main class="rk-wrap">
  <div style="margin-bottom:1.5rem">
    <a href="/projects" class="rk-btn rk-btn--ghost">← All case studies</a>
  </div>
  <span class="rk-eye">{{ $study['tag'] }} · {{ $study['year'] }}</span>
  <h1 class="rk-title">{{ $study['title'] }}</h1>
  <p class="rk-lead">{{ $study['summary'] }}</p>

  <div style="display:flex;gap:.75rem;flex-wrap:wrap;margin-bottom:2.5rem">
    <a href="{{ $study['repo'] }}" target="_blank" rel="noopener" class="rk-btn">View on GitHub ↗</a>
    <a href="/#contact" class="rk-btn rk-btn--ghost">Hire for similar build</a>
  </div>

  <div class="rk-grid">
    <section class="rk-box">
      <span class="rk-meta">Architecture &amp; Highlights</span>
      <h2>What Makes It Work</h2>
      <ul class="rk-list">
        @foreach($study['highlights'] as $item)
        <li>{{ $item }}</li>
        @endforeach
      </ul>
    </section>
    <section class="rk-box">
      <span class="rk-meta">Stack</span>
      <h2>Core Technologies</h2>
      <ul class="rk-tags" style="margin-top:0">
        @foreach($study['stack'] as $tech)
        <li>{{ $tech }}</li>
        @endforeach
      </ul>
    </section>
  </div>

  <hr class="rk-sep">
  <span class="rk-eye">More Builds</span>
  <div class="rk-grid3" style="margin-top:1rem">
    @foreach($others as $other)
    <a href="/projects/{{ $other['slug'] }}" class="rk-box">
      <span class="rk-meta">{{ $other['tag'] }}</span>
      <h3>{{ $other['title'] }}</h3>
      <span style="color:var(--rk-accent);font-weight:600;font-size:.85rem">Explore →</span>
    </a>
    @endforeach
  </div>
</main>
@endsection
