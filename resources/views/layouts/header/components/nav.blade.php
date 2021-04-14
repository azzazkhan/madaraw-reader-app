<ul class="flex flex-col items-stretch justify-between space-y-2 overflow-y-auto lg:overflow-hidden lg:max-w-max lg:flex-row lg:items-center lg:mt-0 lg:space-y-0 lg:space-x-2">
  <div class="w-full h-3 lg:w-0 lg:h-0"></div>
  @foreach ($nav_links as $label => $link)
    <?php $item_link = is_array( $link ) ? '#' : $link ?>
    <li class="menu-item inline-block @if (is_array( $link )) relative has-children @endif">
      <a href="{{ $item_link }}" class="h-10 px-2.5 text-base font-bold rounded-lg flex justify-between items-center hover:bg-gray-200 hover:text-black">
        {{ $label }}
        @if (is_array( $link ))
          <span class="flex-center relative ml-1.5 top-0.5">
            <i class="text-sm transition-all chevron fas fa-chevron-down" aria-hidden="true"></i>
          </span>
        @endif
      </a>
      @if ( is_array( $link ) )
        <div class="static space-y-0.5 lg:overflow-y-auto pt-2 px-3 dropdown-menu lg:absolute lg:py-3 lg:space-y-3 zadeable-lg lg:bg-white lg:border lg:shadow-sm lg:-left-4 lg:w-44 lg:rounded-xl">
          @if (count( $link ) == 0)
            <span class="block text-center text-gray-400">Nothing was found :(</span>
          @else
            @foreach (array_slice($link, 0, 7) as $sub_label => $sub_link)
              <a href="{{ $sub_link }}" class="block px-3 py-2 font-bold rounded-md hover:text-purple-700 hover:bg-gray-200">{{ $sub_label }}</a>
            @endforeach
          @endif
        </div>
      @endif
    </li>
  @endforeach
</ul>
