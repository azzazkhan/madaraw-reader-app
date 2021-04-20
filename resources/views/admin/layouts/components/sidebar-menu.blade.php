<?php
  $sidebar_links = [
    'Home' => [ 'icon' => 'home', 'url' => route('admin.dashboard') ],
    'Create Post' => [ 'icon' => 'document-add', 'url' => route('admin.posts.create') ],
    'Categories' => [ 'icon' => 'collection', 'url' => '' ],
    'Comments' => [ 'icon' => 'annotation', 'url' => '' ],
    'Inbox' => [ 'icon' => 'inbox', 'url' => '' ],
    'Trash Can' => [ 'icon' => 'trash', 'url' => '' ],
    'Edit Theme' => [ 'icon' => 'template', 'url' => '' ],
    'Account' => [ 'icon' => 'user-group', 'url' => '' ],
  ];
?>
<div class="flex flex-col items-stretch justify-between space-y-1">
  @foreach ($sidebar_links as $label => $params)
    <?php
      $url = isset( $params['url'] ) && !empty( $params['url'] ) ? url( $params['url'] ) : 'javascript:void(0)';
      $active = false;
      ?>
    <a href="{{ $url }}" class="flex items-center px-4 rounded-lg h-11 {{ $active ? 'bg-gray-300' : 'hover:bg-gray-200' }}">
      <div class="mr-3 {{ $active ? 'text-gray-600' : 'text-gray-400' }}">
          {{ get_hero_icon( $params['icon'], true ) }}
      </div>
      <div class="flex-1 text-base {{ $active ? 'font-semibold text-gray-500' : 'text-gray-600' }}">{{ $label }}</div>
    </a>
  @endforeach
</div>
