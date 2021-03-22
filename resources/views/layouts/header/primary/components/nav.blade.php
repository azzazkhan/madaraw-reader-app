{{-- flex items-center space-x-2 --}}
<ul class="flex flex-col items-stretch justify-between mt-3 space-y-2">
  @foreach ($nav_links as $label => $link)
    <?php $item_link = is_array( $link ) ? "#" : $link ?>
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
        {{-- absolute py-3 space-y-3 bg-white border shadow-sm -left-4 w-44 rounded-xl --}}
        <div class="space-y-0.5 zadeable overflow-y-auto pt-2 px-3" style="top: calc(100% + 5px); max-height: 300px;">
          @if (count( $link ) == 0)
            <span class="block text-center text-gray-400">Nothing was found :(</span>
          @else
            @foreach (array_slice($link, 0, 7) as $sub_label => $sub_link)
              {{-- block px-3 font-bold hover:text-purple-700 --}}
              <a href="{{ $sub_link }}" class="block px-3 py-2 font-bold rounded-md hover:text-purple-700 hover:bg-gray-200">{{ $sub_label }}</a>
            @endforeach
          @endif
        </div>
      @endif
    </li>
  @endforeach
</ul>
