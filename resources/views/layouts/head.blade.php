<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
  <title>{!! $page_title !!}</title>
  <meta name="robots" content="/robots.txt"> {{-- Index options for bots & crawlers --}}
  <meta name="theme-color" content="#5C26CF" /> {{-- Site theme and color scheme --}}
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-status-bar-style" content="translucent" />
  <link rel="manifest" href="/manifest.json" /> {{-- Manifest for PWAs --}}
  <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon" />
  {{-- <link rel="apple-touch-icon" sizes="180x180" href="/touch-icon.png" /> --}}
  {{-- <link rel="apple-touch-icon-precomposed" sizes="180x180" href="/touch-icon.png" /> --}}
  <link rel="dns-prefetch" href="//fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css?family=Titillium+Web:400,600|Lato:400,bold" rel="stylesheet" media="all" />
  <link href="{{ asset("assets/css/bootstrap.css") }}" rel="stylesheet" media="all" />
  <link href="{{ asset("assets/css/tailwind.css") }}" rel="stylesheet" media="all" />
  <link href="{{ asset("assets/css/fontawesome.css") }}" rel="stylesheet" media="all" />
  <link href="{{ asset("assets/css/animate.css") }}" rel="stylesheet" media="all" />
  <link href="{{ asset("assets/css/app.css") }}" rel="stylesheet" media="all" />
@yield("styles")
</head>
