<?php
  $nav_links = array(
    "Home" => route("root"),
    "About" => "/about",
    "Mangas" => array()
  );
  foreach ($categories as $category)
    $nav_links["Mangas"][$category] = strtolower(str_replace(" ", "-", $category))
?>
<div class="flex items-center justify-between h-20 px-8 py-2 bg-white header">
  <nav>
    <ul class="flex items-center space-x-5">
      @foreach ($nav_links as $label => $link)
        <?php $item_link = is_array( $link ) ? "#" : $link ?>
        <li class="menu-item inline-block @if (is_array( $link )) relative has-children @endif">
          <a href="{{ $item_link }}" class="text-base">{{ $label }}</a>
          @if ( is_array( $link ) )
            <div class="absolute py-2 space-y-1 overflow-y-auto bg-white border shadow-sm -left-4 zadeable w-44 rounded-xl" style="top: calc(100% + 5px); max-height: 300px;">
              @if (count( $link ) == 0)
                <span class="block text-center text-gray-400">Nothing was found :(</span>
              @else
                @foreach ($link as $sub_label => $sub_link)
                  <a href="{{ $sub_link }}" class="block px-3 hover:text-indigo-700">{{ $sub_label }}</a>
                @endforeach
              @endif
            </div>
          @endif
        </li>
      @endforeach
    </ul>
  </nav>
  <div class="flex-center">
    <a href="{{ route("root") }}">
      <img src="{{ asset("assets/img/logo-gradient.svg") }}" class="h-7" alt="{{ config("app.name") }}" />
    </a>
  </div>
  <div class="flex items-center justify-end space-x-3">
    <form action="/results" method="get" class="relative">
      <input type="text" name="search_query" class="w-64 h-10 pl-3 pr-12 border-t border-b border-l border-r rounded-full focus:border-gray-400 focus:outline-none" id="header_search_box" value="{{ @old("search_query") }}" placeholder="Type manga title and press enter">
      <button type="submit" class="absolute top-0 right-0 w-10 h-10 rounded-full flex-center hover:bg-black hover:bg-opacity-30">
        <i class="fas fa-search" aria-hidden="true"></i>
      </button>
    </form>
    <!-- Site UI features -->
    <div class="relative">
      <a class="w-10 h-10 text-xl text-black rounded-full hover:bg-gray-300 hover:text-black flex-center" role="button" title="Settings">
        <i class="fas fa-cog" aria-hidden="true"></i>
      </a>
      <div class="absolute right-0 p-2 pb-3 space-y-1 text-base font-bold bg-white border d-none w-44 rounded-xl" style="top: calc(100% + 2px);">
        <?php
          $features = array(
            array( "icon" => "moon", "text" => "Dark Mode" ),
            array( "icon" => "font", "text" => "Adjust Size" ),
          );
          $activeClass = "bg-indigo-900 text-white dark:bg-white dark:text-black";
        ?>
        @foreach ($features as $feature)
          <div class="flex items-center justify-between py-2 px-3 mx-auto space-x-2.5 max-w-max hover:bg-gray-200 rounded-full transition-colors cursor-pointer {{ isset($feature["active"]) ? $activeClass : null }}">
            <i class="text-lg fas fa-{{ $feature["icon"] }}" aria-hidden="true"></i>
            <span>{{ $feature["text"] }}</span>
          </div>
        @endforeach
      </div>
    </div>
    <a href="{{ route("register") }}" role="button" class="h-10 px-3 font-bold text-indigo-700 transition-colors border-2 border-indigo-500 rounded-md flex-center hover:bg-indigo-500 hover:text-white">Join Us</a>
  </div>
</div>
