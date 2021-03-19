<?php
  $nav_links = array(
    "Home" => route("root"),
    "About" => "/about",
    "Mangas" => array()
  );
  foreach ($categories as $category)
    $nav_links["Mangas"][$category] = strtolower(str_replace(" ", "-", $category))
?>
<div class="relative z-10 flex items-center justify-between h-16 px-8 bg-white header">
  @include("layouts.header.nav")
  <div class="flex-center abs-center">
    <a href="{{ route("root") }}">
      <img src="{{ asset("assets/img/logo-gradient.svg") }}" class="h-7" alt="{{ config("app.name") }}" />
    </a>
  </div>
  @include("layouts.header.features")
</div>
