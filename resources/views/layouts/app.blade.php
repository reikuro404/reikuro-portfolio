<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ html_entity_decode($pageData['title'] ?? 'Reikuro404', ENT_QUOTES, 'UTF-8') }}</title>
<link rel="preload" href="/fonts/onest-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/fonts/teko-hind.css">
<style>
@font-face{font-family:'Onest';font-style:normal;font-display:swap;font-weight:100 900;src:url(/fonts/onest-latin.woff2) format('woff2');unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:'Onest';font-style:normal;font-display:swap;font-weight:100 900;src:url(/fonts/onest-latin-ext.woff2) format('woff2');unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF}
</style>
@if(!empty($pageData['description']))
<meta name="description" content="{{ html_entity_decode($pageData['description'], ENT_QUOTES, 'UTF-8') }}">
@endif
<meta name="theme-color" content="#EEEAE6">
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" type="image/png" href="/icon-192.png" sizes="192x192">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<script>
if (/[?&]embed\b/.test(location.search)) document.documentElement.classList.add('embed');
@if(($pageData['slug'] ?? '') === 'photographer')
document.documentElement.classList.add('pre');
@endif
try {
  if (localStorage.getItem('reikuro-theme') === 'dark') {
    document.documentElement.dataset.mode = 'dark';
  }
} catch (e) {}
(function () {
  var n = navigator, d = document.documentElement, m = n.deviceMemory, c = n.hardwareConcurrency,
    cn = n.connection || {}, et = cn.effectiveType || '',
    slow = !!cn.saveData || /2g/.test(et) || et === '3g',
    coarse = !!(window.matchMedia && matchMedia('(hover: none), (pointer: coarse)').matches),
    weak = slow || (m !== undefined && m <= 4) || (c !== undefined && c <= 4);
  if (weak) d.classList.add('lite');
  window.__modest = weak || coarse;
  window.__slowNet = slow;
})();
</script>
@stack('styles')
@if(($pageData['slug'] ?? '') === 'home')
<link rel="stylesheet" href="/css/preloader.css">
@endif
<link rel="stylesheet" href="/css/pa-nav.css">
@viteReactRefresh
@vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body>
@yield('content')
@stack('scripts')
@if(($pageData['slug'] ?? '') === 'home')
<script src="/js/preloader.js" defer></script>
@endif
<script src="/js/pa-nav.js" defer></script>
</body>
</html>
