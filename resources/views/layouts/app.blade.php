<?php
  $page_title = isset( $title ) ?
                sprintf("%s &mdash; %s", $title, config("app.name")) :
                config("app.name");
  $page_title = isset( $full_title ) && is_string( $full_title ) &&
                !empty( $full_title ) ? $full_title : $page_title;
  $has_header = ! (isset($no_header) && (bool) $no_header == true);
  $has_secondary_header = ! (isset($no_header_sec) && (bool) $no_header_sec == true);
  $has_footer = ! (isset($no_footer) && (bool) $no_footer == true);
  $has_loginb = ! Auth::check() && ! (isset($no_login_banner) && (bool) $no_login_banner == true);
  $margins = "px-" . ( isset( $marginx ) ?
                     (int) $marginx : "52");
  $body_class = isset( $body_classes ) ?
                is_array( $body_classes ) ? $body_classes : explode( ' ', $body_classes )
                : array();
  $categories = array(
    "Action", "Adult", "Adventure", "Comedy", "Cooking", "Doujinshi", "Drama", "Ecchi", "Fantasy", "Harem", "Historical", "Horror", "Isekai", "Josie", "Ladies", "Manhua", "Manhwa", "Mecha", "Medical", "Mystery", "One Shot", "Psychological", "Romance", "School Life", "Sci Fi", "Seinen", "Shoujo", "Shoujo AI", "Shounen", "Shounen AI", "Slice of Life", "Smut", "Sports", "Supernatural", "Tragedy", "Webtoons", "Yaoi", "Yuri"
  );
?>
<!doctype html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
@include("layouts.head")
<body {!! count( $body_class ) > 0 ? sprintf( 'class="%s"', implode( ' ', $body_class ) ) : '' !!}>
  <div id="app">
    @if ( $has_header ) @include("layouts.header.header") @endif
      <main>
        @yield("content")
      </main>
    @if ( $has_footer ) @include("layouts.footer.main") @endif
  </div>
  <script src="{{ asset("assets/js/app.js") }}" defer></script>
  @yield("scripts")
</body>
</html>
