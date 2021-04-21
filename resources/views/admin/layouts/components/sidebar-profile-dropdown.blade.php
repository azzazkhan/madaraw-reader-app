<?php
  $dropdown_items = [
    // 'My Profile' => [ 'icon' => 'user-circle', 'url' => '' ],
    // 'Billing' => [ 'icon' => 'currency-dollar', 'url' => '' ],
    // 'Preference' => [ 'icon' => 'adjustments', 'url' => '' ],
  ];
?><div class="absolute z-10 flex-col w-3/5 right-2 space-y-1 transform -translate-y-2 bg-gray-100 border rounded-lg shadow min-h-[3rem] top-full p-2 hidden dropdown" id="sidebarProfileActionsDropdown">
  @foreach ($dropdown_items as $label => $props)
    <a class="flex items-center px-3 text-sm rounded-lg h-9 hover:bg-gray-200">
      <div class="mr-2 text-gray-600">
        {!! get_hero_icon( $props['icon'] ?? null, [ 'h-5 w-5' ] ) !!}
      </div>
      <span>{{ $label }}</span>
    </a>
  @endforeach
  <form action="{{ route('logout') }}" method="POST" class="flex items-stretch justify-stretch">
    @csrf
    <button type="submit" class="flex items-center w-full px-3 text-sm rounded-lg select-none h-9 hover:bg-gray-200">
      <div class="mr-2 text-gray-600">
        {!! get_hero_icon( 'logout', [ 'h-5 w-5' ] ) !!}
      </div>
      <span>Logout</span>
    </button>
  </form>
  {{-- <form action="{{ route('logout') }}" class="flex items-stretch justify-strech" method="post">
    <button type="submit" class="flex items-center px-3 text-sm rounded-lg select-none h-9 hover:bg-gray-200">
      <div class="mr-2">{{ get_hero_icon('') }}</div>
      {!! is_string($icon) ? sprintf('<div class="mr-2 text-gray-600"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">%s</svg></div>', $icon) : '' !!}
      <span>Logout</span>
    </button>
  </form> --}}
</div>
