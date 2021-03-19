<nav>
  <ul class="flex items-center space-x-2">
    @foreach ($nav_links as $label => $link)
      <?php $item_link = is_array( $link ) ? "#" : $link ?>
      <li class="menu-item inline-block @if (is_array( $link )) relative has-children @endif">
        <a href="{{ $item_link }}" class="h-10 px-2.5 text-base font-bold rounded-lg hover:bg-gray-200 flex-center">
          {{ $label }}
          @if (is_array( $link ))
            <span class="flex-center relative ml-1.5 top-0.5">
              <i class="text-sm transition-all chevron fas fa-chevron-down" aria-hidden="true"></i>
            </span>
          @endif
        </a>
        @if ( is_array( $link ) )
          <div class="absolute py-3 space-y-2.5 overflow-y-auto bg-white border shadow-sm -left-4 zadeable w-44 rounded-xl" style="top: calc(100% + 5px); max-height: 300px;">
            @if (count( $link ) == 0)
              <span class="block text-center text-gray-400">Nothing was found :(</span>
            @else
              @foreach (array_slice($link, 0, 5) as $sub_label => $sub_link)
                <a href="{{ $sub_link }}" class="block px-3 font-bold transition-colors hover:text-indigo-700">{{ $sub_label }}</a>
              @endforeach
            @endif
          </div>
        @endif
      </li>
    @endforeach
  </ul>
</nav>
