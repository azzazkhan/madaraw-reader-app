<div class="relative -mb-2 select-none profile-tile">
  @include('admin.layouts.components.sidebar-profile-dropdown')
  <div class="flex items-center px-3 py-2 rounded-lg cursor-pointer hover:bg-gray-200" data-toggle="dropdown" data-target="#sidebarProfileActionsDropdown">
    <!-- Avatar Wrapper -->
    <div class="relative w-12 h-12 overflow-hidden rounded-full flex-center group">
      <div class="absolute inset-0 text-white transition-opacity duration-100 bg-black opacity-0 group-hover:opacity-100 bg-opacity-40 flex-center">
        {{ get_hero_icon( 'camera', true ) }}
      </div>
      <img src="{{ asset('assets/img/avatar.jpg') }}" class="w-12 h-12" alt="{{ Auth::user()->name }}" />
    </div>
    <!-- /Avatar Wrapper -->
    <!-- User details -->
    <div class="flex flex-col ml-2.5 -space-y-0.5">
      <span class="flex items-center font-semibold">
        {{ Auth::user()->name }}
        <span class="ml-1 text-green-500" title="Verified">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
            {{ get_hero_icon( 'check-badge-filled', 1 ) }}
          </svg>
        </span>
      </span>
      <span class="text-gray-500 text">{{ sprintf('@%s', Auth::user()->username) }}</span>
    </div>
    <!-- /User details -->
    <div class="flex items-center justify-end flex-1 text-sm text-gray-400">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
      </svg>
    </div>
  </div>
</div>
