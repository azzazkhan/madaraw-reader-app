<div class="flex items-center justify-between my-6">
  <div class="flex-1 h-px bg-gray-300"></div>
  <span class="px-2 text-gray-400 -mt-0.5">or continue with</span>
  <div class="flex-1 h-px bg-gray-300"></div>
</div>
<div class="flex justify-between space-x-4">
  <?php $providers = array(
    array( 'name' => 'facebook', 'classes' => 'text-[#3B5998] hover:bg-[#3B5998]' ),
    array( 'name' => 'twitter', 'classes' => 'text-[#1DA1F2] hover:bg-[#1DA1F2]' ),
    array( 'name' => 'apple', 'classes' => 'text-[#000000] hover:bg-[#000000]' ),
    array( 'name' => 'github', 'classes' => 'text-[#333333] hover:bg-[#333333]' ),
  ); ?>
  @foreach ($providers as $provider)
    <button class="flex-1 text-xl rounded transition-colors h-9 flex-center hover:text-white {!! $provider['classes'] !!}">
      <i class="fab fa-{{ $provider['name'] }}" aria-hidden="true"></i>
    </button>
  @endforeach
</div>
