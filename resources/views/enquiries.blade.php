@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="/css/rk-pages.css">
@endpush

@section('content')
<main class="rk-wrap">
  <span class="rk-eye">Admin · Leads</span>
  <h1 class="rk-title">Client <span>Enquiries</span></h1>
  <p class="rk-lead">Submissions received from the Hire Me drawer (`POST /contact`), stored in `storage/app/enquiries.jsonl`.</p>

  @if(empty($enquiries))
  <div class="rk-box">
    <h2>No enquiries yet</h2>
    <p style="color:var(--rk-muted)">Submit the Hire Me form on the home page to see entries appear here.</p>
    <a href="/#contact" class="rk-btn">Open Hire Me form →</a>
  </div>
  @else
  <div class="rk-grid">
    @foreach($enquiries as $item)
    <article class="rk-box">
      <span class="rk-meta">{{ $item['submitted_at'] ?? '' }} · {{ $item['service'] ?? 'Project' }}</span>
      <h2>{{ $item['name'] ?? 'Anonymous' }}</h2>
      <p style="color:var(--rk-muted)"><strong>Email:</strong> {{ $item['email'] ?? '' }} @if(!empty($item['phone'])) · <strong>Phone:</strong> {{ $item['phone'] }} @endif</p>
      @if(!empty($item['budget']) || !empty($item['timeline']))
      <p style="color:var(--rk-muted)"><strong>Scope:</strong> {{ $item['budget'] ?? '—' }} · {{ $item['timeline'] ?? '—' }}</p>
      @endif
      <p>{{ $item['project'] ?? '' }}</p>
    </article>
    @endforeach
  </div>
  @endif
</main>
@endsection
