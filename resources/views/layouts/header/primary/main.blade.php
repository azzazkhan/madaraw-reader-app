<?php
  $nav_links = array(
    "Home" => route("root"),
    "About" => "/about",
    "Mangas" => array()
  );
  foreach ($categories as $category)
    $nav_links["Mangas"][$category] = strtolower(str_replace(" ", "-", $category))
?>
<div class="relative z-10 h-16 px-8 bg-white header">
  <div class="flex-center abs-center">
    <a href="{{ route("root") }}">
      <img src="{{ asset("assets/img/logo-gradient.svg") }}" class="h-7" alt="{{ config("app.name") }}" />
    </a>
  </div>
  {{-- flex items-center justify-between h-full --}}
  <nav class="fixed right-0 flex flex-col-reverse justify-end w-full h-full p-4 overflow-y-auto bg-white border-l shadow">
    @include("layouts.header.primary.components.nav")
    {{-- flex flex-wrap items-center justify-end --}}
    <div class="flex flex-wrap items-center justify-between">
      <div class="flex items-center justify-between flex-1 space-x-1">
        @include("layouts.header.primary.components.search")
        @include("layouts.header.primary.components.settings")
      </div>
      @include("layouts.header.primary.components.auth")
    </div>
  </nav>
</div>
