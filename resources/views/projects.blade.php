@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="/css/rk-pages.css">
@endpush

@section('content')
<main class="rk-wrap">
  <span class="rk-eye">Case Studies &amp; Open Source</span>
  <h1 class="rk-title">Built by <span>REIKURO404</span></h1>
  <p class="rk-lead">Flagship engineering, motion, and product builds across Rust, Laravel, React, and iOS.</p>

  <div class="rk-grid">
    @foreach($studies as $study)
    <a href="/projects/{{ $study['slug'] }}" class="rk-box">
      <span class="rk-meta">{{ $study['tag'] }} · {{ $study['year'] }}</span>
      <h2>{{ $study['title'] }}</h2>
      <p style="color:var(--rk-muted)">{{ $study['summary'] }}</p>
      <ul class="rk-tags">
        @foreach($study['stack'] as $tech)
        <li>{{ $tech }}</li>
        @endforeach
      </ul>
      <span style="color:var(--rk-accent);font-weight:600;font-size:.9rem">Read case study →</span>
    </a>
    @endforeach
  </div>

  @if(!empty($repos))
  <hr class="rk-sep">
  <span class="rk-eye">Live GitHub Feed · github.com/reikuro404</span>
  <h2 class="rk-title" style="font-size:clamp(2.2rem,5vw,3.6rem)">Public <span>Repositories</span></h2>
  <div class="rk-grid" style="margin-top:1.5rem">
    @foreach($repos as $repo)
    <a href="{{ $repo['html_url'] ?? '#' }}" target="_blank" rel="noopener" class="rk-box">
      <span class="rk-meta">{{ $repo['language'] ?? 'Code' }} · ★ {{ $repo['stargazers_count'] ?? 0 }}</span>
      <h3>{{ $repo['name'] }}</h3>
      <p style="color:var(--rk-muted)">{{ $repo['description'] ?: 'Repository by Reikuro404.' }}</p>
      <span style="color:var(--rk-accent);font-weight:600;font-size:.85rem">View on GitHub ↗</span>
    </a>
    @endforeach
  </div>
  @endif
</main>
@endsection
