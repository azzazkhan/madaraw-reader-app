<?php
  $page_title = isset( $title ) ?
                sprintf("%s &mdash; %s", $title, config("app.name")) :
                config("app.name");
  $has_header = ! (isset($no_header) && (bool) $no_header == true);
  $has_secondary_header = ! (isset($no_header_sec) && (bool) $no_header_sec == true);
  $has_footer = ! (isset($no_footer) && (bool) $no_footer == true);
  $has_loginb = ! Auth::check() && ! (isset($no_login_banner) && (bool) $no_login_banner == true);
  $margins = "px-" . ( isset( $marginx ) ?
                     (int) $marginx : "52");
  $categories = array(
    "Action", "Adult", "Adventure", "Comedy", "Cooking", "Doujinshi", "Drama", "Ecchi", "Fantasy", "Gender Bender", "Harem", "Historical", "Horror", "Isekai", "Josie", "Ladies", "Manhua", "Manhwa", "Martial Arts", "Mecha", "Medical", "Mystery", "One Shot", "Psychological", "Romance", "School Life", "Sci Fi", "Seinen", "Shoujo", "Shoujo AI", "Shounen", "Shounen AI", "Slice of Life", "Smut", "Sports", "Supernatural", "Tragedy", "Webtoons", "Yaoi", "Yuri"
  );
?><!doctype html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
@include("layouts.head")
<body>
  <div id="app">
    @if ( $has_header )
      <header>
        @include("layouts.header.primary")
        @if ($has_secondary_header)
          @include("layouts.header.secondary")
        @endif
      </header>
    @endif
    <main>
      @yield("content")
    </main>
    @if ( $has_footer ) @include("layouts.footer") @endif
  </div>
  <script src="{{ asset("assets/js/app.js") }}" defer></script>
  @yield("scripts")
</body>
</html>
