<?php
  $admin_title = "Create Manga";
  $fields = [
    'title' => [ 'name' => 'title', 'label' => 'Manga Title', 'required' => true ],
    'slug' => [ 'name' => 'slug', 'label' => 'URL Friendly Name (slug)', 'required' => true ],
    'description' => [ 'name' => 'description', 'type' => 'textarea', 'label' => 'Description', 'required' => true ],
    'summery' => [ 'name' => 'summary', 'type' => 'textarea', 'label' => 'Summary', 'required' => true ],
  ];
?>
@extends('admin.layouts.dashboard')

@section('content')
  <div class="w-full h-full p-10">
    <h1 class="mb-5 text-2xl">Create New Manga</h1>
    <form action="{{ route('admin.mangas.save') }}" method="POST" class="w-7/12">
      @csrf
      <div class="space-y-4">
        @foreach ($fields as $key => $props)
          <fieldset>
            <label for="login_{{ $key }}" class="mr-3 text-base font-semibold text-gray-600">{{ $props['label'] }}</label>
            @if ( isset($props['type']) && $props['type'] === 'textarea' )
              <textarea
                name="{{ $props['name'] ?? sprintf('undefined_field_%d', rand(1, 1000)) }}"
                class="block w-full px-4 py-2 mt-1 transition-colors @error($key) {{ $auth_input_error_class }} @else border border-gray-300 focus:border-2 focus:border-indigo-500 @enderror rounded-md h-28 {{
                  isset($props['classes']) ?
                    is_array($props['classes']) ? implode(' ', $props['classes']) : $props['classes']
                  : ''
                }}"
                id="login_{{ $key }}"
                {!! isset( $props['min'] ) ? sprintf('minlength="%s"', (string) $props['min']) : '' !!}
                {!! isset( $props['max'] ) ? sprintf('maxlength="%s"', (string) $props['max']) : '' !!}
                {!! isset( $props['required'] ) ? 'required' : '' !!}
              >{!! $props['value'] ?? @old($key) !!}</textarea>
            @else
              <input
                type="{{ $props['type'] ?? 'text' }}"
                name="{{ $props['name'] ?? sprintf('undefined_field_%d', rand(1, 1000)) }}"
                class="block w-full px-4 mt-1 transition-colors @error($key) {{ $auth_input_error_class }} @else border border-gray-300 focus:border-2 focus:border-indigo-500 @enderror rounded-md h-9 {{
                  isset($props['classes']) ?
                    is_array($props['classes']) ? implode(' ', $props['classes']) : $props['classes']
                  : ''
                }}"
                id="login_{{ $key }}"
                value="{!! $props['value'] ?? @old($key) !!}"
                {!! isset( $props['min'] ) ? sprintf('minlength="%s"', (string) $props['min']) : '' !!}
                {!! isset( $props['max'] ) ? sprintf('maxlength="%s"', (string) $props['max']) : '' !!}
                {!! isset( $props['required'] ) ? 'required' : '' !!}
              >
            @endif
            @error($key)
              <span class="text-sm font-semibold text-red-500">
                {{ $message }}
              </span>
            @else
            @enderror
            @if ( isset($props['help_text']) )
              <span class="block mt-1 text-xs font-semibold text-gray-500">{!! $props['help_text'] !!}</span>
            @endif
          </fieldset>
        @endforeach
      </div>
    </form>
  </div>
@endsection
