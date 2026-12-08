<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Force4Good')</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/common.css') }}?v={{ time() }}">
  @stack('page_css')
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>
  @if (session('region_notice'))
    <div class="region-notice" role="alert">{{ session('region_notice') }}</div>
  @endif

  @yield('content')
  <script src="{{ asset('js/social-share.js') }}"></script>
  @stack('page_js')
</body>
</html>
