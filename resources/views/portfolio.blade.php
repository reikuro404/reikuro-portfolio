@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="/css/{{ $pageData['slug'] }}.css">
@endpush

@section('content')
<div id="react-root"></div>
<script>
window.__PORTFOLIO_PAGE__ = @json($pageData);
</script>
@endsection
