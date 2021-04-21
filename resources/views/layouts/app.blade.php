<?php
  $page_title = isset( $title ) ?
                sprintf("%s &mdash; %s", $title, config("app.name")) :
                config("app.name");
  $page_title = isset( $full_title ) && is_string( $full_title ) &&
                !empty( $full_title ) ? $full_title : $page_title;
  $has_header = ! (isset($no_header) && (bool) $no_header == true);
  $has_secondary_header = ! (isset($no_header_sec) && (bool) $no_header_sec == true);
  $has_footer = ! (isset($no_footer) && (bool) $no_footer == true);
  // $has_loginb = ! Auth::check() && ! (isset($no_login_banner) && (bool) $no_login_banner == true);
  $body_class = isset($body_classes) ?
                  is_array($body_classes) ? $body_classes : explode(' ', $body_classes)
                : array();
  $categories = array(
    "Action", "Adult", "Adventure", "Comedy", "Cooking", "Doujinshi", "Drama", "Ecchi", "Fantasy", "Harem", "Historical", "Horror", "Isekai", "Josie", "Ladies", "Manhua", "Manhwa", "Mecha", "Medical", "Mystery", "One Shot", "Psychological", "Romance", "School Life", "Sci Fi", "Seinen", "Shoujo", "Shoujo AI", "Shounen", "Shounen AI", "Slice of Life", "Smut", "Sports", "Supernatural", "Tragedy", "Webtoons", "Yaoi", "Yuri"
  );
  $main_element_classes = isset($main_classes) &&
                          (is_array($main_classes) || is_string($main_classes)) ?
                            is_string($main_classes) ? explode(' ', $main_classes)
                            : $main_classes
                          : [];
  $root_element_classes = isset($root_classes) &&
                          (is_array($root_classes) || is_string($root_classes)) ?
                            is_string($root_classes) ? explode(' ', $root_classes)
                            : $root_classes
                          : [];
?>
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.head')
<body {!!
  count( $body_class) > 0 ? printf( 'class="%s"', implode( ' ', $body_class ) ) : ''
!!}>
  <div id="app" {!!
        count($root_element_classes) > 0 ?
          sprintf(
            'class="%s"',
            is_array($root_element_classes) ? implode(' ', $root_element_classes)
            : $root_element_classes
          )
        : ''
      !!}>
    @if ( $has_header )
      <header>
        @include('layouts.header.primary')
        @if ($has_secondary_header)
          @include('layouts.header.secondary')
        @endif
      </header>
    @else
      @yield('header')
    @endif
      <main {!!
        count($main_element_classes) > 0 ?
          sprintf(
            'class="%s"',
            is_array($main_element_classes) ? implode(' ', $main_element_classes)
            : $main_element_classes
          )
        : ''
      !!}>
        @yield('content')
      </main>
    @if ( $has_footer )
      <footer class="pt-10 text-white bg-[#191F28]">
        <div class="grid grid-cols-1 gap-10 mx-10 lg:gap-5 lg:mx-5 2xl:mx-10 2xl:gap-10 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
          @include('layouts.footer.widget-about')
          @include('layouts.footer.widget-links')
          @include('layouts.footer.widget-posts')
          @include('layouts.footer.widget-social')
        </div>
        <div class="px-5 py-3 mt-10 text-center text-gray-400 bg-[#10171F]">
          {{ config("app.name") }} &copy; {{ date('Y') }} &mdash; All rights under copyrights reserved
        </div>
      </footer>
    @else
      @yield('footer')
    @endif
  </div>
  <script src="{{ asset('assets/js/app.js') }}" defer></script>
  @yield('scripts')
</body>
</html>
