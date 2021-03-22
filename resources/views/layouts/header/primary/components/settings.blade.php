<!-- Site UI features -->
<div class="relative settings-icon">
  <a class="w-10 h-10 text-xl text-black transition-colors rounded-full hover:bg-gray-300 hover:text-black flex-center" role="button" title="Settings">
    <i class="fas fa-cog" aria-hidden="true"></i>
  </a>
  <div class="absolute right-0 px-2 py-3 space-y-1 text-base font-bold bg-white border shadow-sm zadeable w-44 rounded-xl" style="top: calc(100% + 2px);">
    <?php
      $features = array(
        array( "icon" => "moon", "text" => "Dark Mode", "active" => true ),
        array( "icon" => "font", "text" => "Adjust Size" ),
      );
      $activeClass = "bg-purple-700 text-white hover:bg-purple-700 dark:bg-white dark:text-black";
    ?>
    @foreach ($features as $feature)
      <div class="flex items-center justify-between py-2 px-3 mx-auto space-x-2.5 max-w-max hover:bg-gray-200 rounded-full transition-colors cursor-pointer {{ isset($feature["active"]) && $feature["active"] == true ? $activeClass : null }}">
        <i class="text-lg fas fa-{{ $feature["icon"] }}" aria-hidden="true"></i>
        <span>{{ $feature["text"] }}</span>
      </div>
    @endforeach
  </div>
</div>
