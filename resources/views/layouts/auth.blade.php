<?php
  $no_header = $no_footer = true;
  $body_classes = 'font-titillium';
  $auth_input_error_class = 'border-2 border-red-500 stateful-input warning-red';
  $config = isset( $auth_route_config ) && is_array( $auth_route_config ) ? $auth_route_config : [];
?>
@extends('layouts.app')

@section('styles')
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Titillium+Web:400,600" />
@endsection

@section('content')
  <div class="w-full min-h-screen bg-gray-100 bg-danger md:py-8">
    <div class="w-full min-h-screen p-8 px-4 md:px-8 bg-white shadow-lg sm:w-2/3 sm:min-h-0 sm:rounded-lg md:w-1/2 lg:w-5/12 xl:w-[29%] 2xl:max-w-[400px] mx-auto">
      <form method="POST" action="{{ $config['route'] ?? '' }}">
        <div class="mb-5 space-y-4">
          @foreach ($config['fields'] ?? [] as $field_name => $field_data)
            <fieldset>
              <label for="login_{{ $field_name }}" class="font-semibold text-gray-600">{{ $field_data['label'] }}</label>
              <input
                type="{{ $field_data['type'] ?? 'text' }}"
                name="{{ $field_data['name'] ?? sprintf('undefined_field_%d', xrand(1, 1000)) }}"
                class="block w-full px-4 mt-1 transition-colors @error($field_name) {{ $auth_input_error_class }} @else border border-gray-300 focus:border-2 focus:border-indigo-500 @enderror rounded-md h-9 {{
                  isset($field_data['classes']) ?
                    is_array($field_data['classes']) ? implode(' ', $field_data['classes']) : $field_data['classes']
                  : ''
                }}"
                id="login_{{ $field_name }}"
                value="{{ $field_data['value'] ?? @old($field_name) }}"
                {!! isset( $field_data['min'] ) ? sprintf('minlength="%s"', (string) $field_data['min']) : '' !!}
                {!! isset( $field_data['max'] ) ? sprintf('maxlength="%s"', (string) $field_data['max']) : '' !!}
                {!! isset( $field_data['required'] ) ? 'required' : '' !!}
              >
              @error($field_name)
                <span class="text-sm font-semibold text-red-500">
                  {{ $message }}
                </span>
              @else
              @enderror
              @if ( isset($field_data['help_text']) )
                <span class="block mt-1 text-xs font-semibold text-gray-500">{!! $field_data['help_text'] !!}</span>
              @endif
            </fieldset>
          @endforeach
        </div>
        @csrf
        @yield('auth_form')
      </form>
      @if (config('app.social_login'))
        @include('auth.social-provider')
      @endif
    </div>
  </div>
@endsection
