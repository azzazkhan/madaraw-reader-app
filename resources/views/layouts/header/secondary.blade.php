<div class="flex items-center justify-start px-4 overflow-hidden text-white bg-purple-700 shadow h-14 sub-header">
  <div class="relative swiper-container" id="header_categories_slider">
    <div class="flex flex-nowrap swiper-wrapper">
      @foreach ($categories as $category)
        <a href="/category/{{ strtolower(str_replace(" ", "-", $category)) }}" class="swiper-slide select-none whitespace-nowrap h-8 px-2.5 font-bold max-w-max hover:bg-opacity-30 hover:text-white rounded-md inline-flex-center hover:bg-white transition-colors">{{ $category }}</a>
        <a href="/category/{{ strtolower(str_replace(" ", "-", $category)) }}" class="swiper-slide select-none whitespace-nowrap h-8 px-2.5 font-bold max-w-max hover:bg-opacity-30 hover:text-white rounded-md inline-flex-center hover:bg-white transition-colors">{{ $category }}</a>
      @endforeach
    </div>
  </div>
</div>
