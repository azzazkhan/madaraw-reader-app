<?php
  $nav_links = array(
    "Home" => route('home'),
    "About" => '/about',
    "Mangas" => array()
  );
  foreach ($categories as $category)
    $nav_links["Mangas"][$category] = strtolower(str_replace(' ', '-', $category))
?>
<div class="relative z-10 h-16 px-8 bg-white lg:px-0 header">
  <div class="z-20 flex-center abs-center">
    <a href="{{ route('home') }}">
      <img src="{{ asset('assets/img/logo-gradient.svg') }}" class="h-7" alt="{{ config('app.name') }}" />
    </a>
  </div>
  <nav class="fixed right-0 z-20 flex flex-col-reverse justify-end w-full h-full p-4 bg-white border-l shadow lg:p-0 lg:bg-transparent sm:w-8/12 md:w-1/2 lg:static lg:w-full lg:border-0 lg:flex-row lg:justify-between lg:items-center">
    @include('layouts.header.primary.components.nav')
    {{-- flex flex-wrap items-center justify-end --}}
    <div class="flex flex-wrap items-center justify-between lg:justify-end lg:space-x-3 lg:invisible">
      <div class="flex items-center justify-between flex-1 space-x-1 lg:flex-grow-0 lg:space-x-3">
        @include('layouts.header.primary.components.search')
        @include('layouts.header.primary.components.settings')
      </div>
      @include('layouts.header.primary.components.auth')
    </div>
  </nav>
</div>
