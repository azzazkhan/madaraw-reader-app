<form action="/results" method="get" class="relative flex-1">
  {{-- w-64 --}}
  <input type="text" name="search_query" class="w-full h-10 pl-3 pr-12 border-2 rounded-full focus:border-gray-400" id="header_search_box" value="{{ @old("search_query") }}" placeholder="Type manga title and press enter">
  <button type="submit" class="absolute top-0 right-0 w-10 h-10 rounded-full flex-center">
    <i class="fas fa-search" aria-hidden="true"></i>
  </button>
</form>
