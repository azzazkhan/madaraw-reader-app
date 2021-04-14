<div class="sm:w-4/5 md:w-full">
  <h3 class="mb-5 text-2xl font-semibold tracking-wide uppercase 2xl:text-3xl">
    Useful Links
  </h3>
  <div class="flex flex-col space-y-1.5 2xl:space-y-2">
    <?php
      $links = array(
        'About Us', 'DCMA', 'Manga', 'Novels', 'Privacy Policy', 'Support Us'
      );
    ?>
    @foreach ($links as $text)
      <?php $link = str_replace(' ', '-', strtolower($text)); ?>
      <a href="/{{ $link }}" class="flex items-center justify-start px-4 font-medium tracking-wide truncate rounded-lg cursor-pointer select-none sm:w-5/6 md:w-full 2xl:text-lg 2xl:font-semibold h-11 {{ $link === 'manga' ? 'bg-indigo-600 font-bold' : 'hover:bg-gray-700' }}">{{ $text }}</a>
    @endforeach
  </div>
</div>
