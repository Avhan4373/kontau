<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', \App\Models\Setting::get('site_title', 'Kontau Publishing'))</title>
  <meta name="description" content="@yield('description', \App\Models\Setting::get('site_description', ''))">
  <meta name="theme-color" content="#F6F3EC">
  @hasSection('canonical')<link rel="canonical" href="@yield('canonical')">@endif

  <meta property="og:type" content="website">
  <meta property="og:title" content="@yield('title', \App\Models\Setting::get('site_title', 'Kontau Publishing'))">
  <meta property="og:description" content="@yield('description', \App\Models\Setting::get('site_description', ''))">
  <meta property="og:image" content="{{ url(asset_v(ltrim(\App\Models\Setting::get('og_image', '/assets/img/og-image.svg'), '/'))) }}">
  <meta property="og:url" content="{{ url()->current() }}">

  <link rel="icon" href="{{ asset_v('assets/img/favicon.svg') }}" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..700&family=Instrument+Sans:ital,wght@0,400..600;1,400..600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset_v('assets/css/style.css') }}">

  <script>document.documentElement.classList.add('js');</script>
  @yield('head')
</head>
<body class="@yield('body-class')">
  <a class="skip-link" href="#main">Langsung ke konten</a>

  @include('partials.header')

  <main id="main">
    @yield('content')
  </main>

  @include('partials.footer')

  <script src="{{ asset_v('assets/js/main.js') }}"></script>
  @stack('scripts')
</body>
</html>
