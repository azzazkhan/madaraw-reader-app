<?php

  $posts = array(
    array('title' => 'I don\'t know if it\'s love or magic', 'slug' => 'i-dont-know-if-its-love-or-magic', 'chapter' => '3 in English', 'updated' => '15 hours'),
    array('title' => 'I\'ve been killing smiles for 300 years and maxed out my lavel', 'slug' => 'ive-been-killing-smiles-for-300-years-and-maxed-out-my-level', 'chapter' => '28 in English', 'updated' => '16 hours'),
    array('title' => 'Villainess Maker', 'slug' => 'villainess-maker', 'chapter' => '5 in English and Raw', 'updated' => '3 hours')
  );
?>

<div class="lg:col-span-2 xl:col-span-1">
  <h3 class="mb-5 text-2xl font-semibold tracking-wide uppercase 2xl:text-3xl">Recent Posts</h3>
  <div class="flex flex-col space-y-1">
    @foreach ($posts as $post)
      <article class="relative flex p-3 space-x-3 overflow-hidden cursor-pointer select-none rounded-xl hover:bg-gray-700 max-w-[420px] z-[2]">
        <!-- .thumbnail -->
        <div class="flex-grow-0 flex-shrink-0 object-cover rounded-lg h-[75px] w-[75px] bg-white"></div>
        <!-- /,thumbnail -->
        <div class="flex flex-col items-stretch justify-between">
          <div>
            <h4 class="text-lg font-medium max-w-[240px] xl:max-w-[200px] truncate">{{ $post['title'] }}</h4>
            <span class="block text-sm text-yellow-500 max-w-[240px] xl:max-w-[200px] truncate">Chapter {{ $post['chapter'] }}</span>
          </div>
          <span class="text-xs text-gray-400">Updated {{ $post['updated'] }} ago</span>
        </div>
      </article>
    @endforeach
  </div>
</div>
