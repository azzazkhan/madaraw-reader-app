<?php
  $dropdown_items = [
    'My Profile' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />',
    'Billing' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />',
    'Preference' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />',
    'Logout' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />',
  ];
?>
<div class="flex flex-col items-stretch justify-start w-[23%] h-screen overflow-y-auto px-4 py-2 space-y-6 bg-gray-100 border-r sidebar">
  <!-- Profile Card -->
  <div class="relative -mb-2 profile-tile">
    <!-- Dropdown -->
    <div class="absolute z-10 flex-col w-3/5 right-2 space-y-1 transform -translate-y-2 bg-gray-100 border rounded-lg shadow min-h-[3rem] top-full p-2 hidden dropdown" id="sidebarProfileActionsDropdown">
      @foreach ($dropdown_items as $label => $icon)
      <a class="flex items-center px-3 text-sm rounded-lg select-none h-9 hover:bg-gray-200">
        {!! is_string($icon) ? sprintf('<div class="mr-2 text-gray-600"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">%s</svg></div>', $icon) : '' !!}
        <span>{{ $label }}</span>
      </a>
      @endforeach
    </div>
    <!-- /Dropdown -->
    <div class="flex items-center px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-200" data-toggle="dropdown" data-target="#sidebarProfileActionsDropdown">
      <div class="relative w-12 h-12 overflow-hidden rounded-full flex-center group">
        <div class="absolute inset-0 text-white transition-opacity duration-100 bg-black opacity-0 group-hover:opacity-100 bg-opacity-40 flex-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
        </div>
        <img src="{{ asset('assets/img/avatar.jpg') }}" class="w-12 h-12" alt="{{ Auth::user()->name }}" />
      </div>
      <div class="flex flex-col ml-2.5 -space-y-0.5 select-none">
        <span class="flex items-center font-semibold">
          {{ Auth::user()->name }}
          <span class="ml-1 text-green-500" title="Verified">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
            </svg>
          </span>
        </span>
        <span class="text-gray-500 text">{{ sprintf('@%s', Auth::user()->username) }}</span>
      </div>
      <div class="flex items-center justify-end flex-1 text-sm text-gray-400">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
        </svg>
      </div>
    </div>
  </div>
  <!-- /Profile Card -->
  @include('admin.layouts.components.sidebar-search')
  @include('admin.layouts.components.sidebar-menu')
  {{-- <form method="POST" action="{{ route('logout') }}" class="flex items-end flex-1">
    @csrf
    <button type="submit" class="w-full h-10 text-white bg-indigo-600 rounded-lg flex-center">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
      </svg>
      <span class="ml-1 5">Logout</span>
    </button>
  </form> --}}
</div>

