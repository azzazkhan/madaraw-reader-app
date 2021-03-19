<?php
  $categories = array(
    "Action", "Adventure", "Manhua", "Manhwa", "Sci Fi", "Suspense"
  );
?>
<div class="flex items-center justify-start px-4 space-x-2 text-white h-14 sub-header">
  @foreach ($categories as $category)
    <a href="/category/{{ strtolower(str_replace(" ", "-", $category)) }}" class="h-8 px-2.5 font-bold hover:bg-opacity-30 hover:text-white rounded-md flex-center hover:bg-white transition-colors">{{ $category }}</a>
  @endforeach
</div>
