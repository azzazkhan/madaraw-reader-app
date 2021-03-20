<div class="flex items-center justify-start px-4 text-white shadow h-14 sub-header">
  <div class="relative swiper-container" id="header_categories_slider">
    <div class="flex flex-nowrap swiper-wrapper">
      @foreach ($categories as $category)
        <a href="/category/{{ strtolower(str_replace(" ", "-", $category)) }}" class="swiper-slide whitespace-nowrap h-8 px-2.5 font-bold max-w-max hover:bg-opacity-30 hover:text-white rounded-md inline-flex-center hover:bg-white transition-colors">{{ $category }}</a>
      @endforeach
    </div>
    <div class="swiper-button-prev"></div>
    <div class="absolute right-0 z-20 w-10 h-10 bg-white swiper-button-next">
      asdads
    </div>
  </div>
</div>
