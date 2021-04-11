<?php
  $title = 'Welcome back';
  $no_header = $no_footer = true;
  $body_classes = 'font-titillium';
?>
@extends('layouts.app')

@section('styles')
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Titillium+Web:400,600" />
@endsection

@section('content')
  <div class="flex-col w-full min-h-screen bg-gray-100 flex-center bg-danger">
    <div class="flex-1 w-full p-8 px-4 md:px-8 bg-white shadow-lg sm:w-2/3 sm:flex-grow-0 sm:rounded-lg md:w-1/2 lg:w-5/12 xl:w-[29%] 2xl:max-w-[400px]">
      <form method="POST" action="{{ route('login') }}">
        <div class="mb-5 space-y-4">
          <?php
            $fields = array(
              array('key' => 'email', 'name' => 'email', 'label' => 'Email address', 'type' => 'email'),
              array('key' => 'password', 'name' => 'password', 'label' => 'Password', 'type' => 'password'),
            );
            $error_classes = 'border-2 border-red-500 stateful-input warning-red'
          ?>
          @foreach ($fields as $field)
          <fieldset>
            <label for="login_{{ $field['key'] }}" class="font-semibold text-gray-600">{{ $field['label'] }}</label>
            <input
              type="{{ $field['type'] ?? 'text' }}"
              name="{{ $field['name'] ?? sprintf('undefined_field_%d', rand(1, 1000)) }}"
              class="block w-full px-4 mt-1 transition-colors @error($field['key']) {{ $error_classes }} @else border border-gray-300 focus:border-2 focus:border-indigo-500 @enderror rounded-md h-9 {{
                isset($field['classes']) ?
                  is_array($field['classes']) ? implode(' ', $field['classes']) : $field['classes']
                : ''
              }}"
              id="login_{{ $field['key'] }}"
              value="{{ @old($field['key']) }}"
              {!! isset( $field['min'] ) ? sprintf('minlength="%s"', (string) $field['min']) : '' !!}
              {!! isset( $field['max'] ) ? sprintf('maxlength="%s"', (string) $field['max']) : '' !!}
              {!! isset( $field['required'] ) ? 'required' : '' !!}
            >
            @error($field['key'])
              <span class="text-sm font-semibold text-red-500">
                {{ $message }}
              </span>
            @else
            @enderror
            @if ( isset($field['help_text']) )
              <span class="block mt-1 text-xs font-semibold text-gray-500">{!! $field['help_text'] !!}</span>
            @endif
          </fieldset>
          @endforeach
        </div>
        @csrf
        <div class="flex justify-between space-x-2">
          <fieldset class="flex items-center">
            <input type="checkbox" name="remember" tabindex="3" class="primary" id="login_remember" {{ old('remember') ? 'checked' : '' }}>
            <label for="login_remember" class="inline-block pl-1 font-semibold text-gray-600">
              Remember me
            </label>
          </fieldset>
          @if (Route::has('password.reset'))
            <a href="{{ route('password.request') }}" class="font-bold text-indigo-600" tabindex="4">Forgot your password?</a>
          @endif
        </div>
        <div class="flex items-center mt-6 space-x-4 justify-bewteen">
          <a href="{{ route('register') }}" class="w-full h-10 font-semibold text-indigo-500 transition-colors rounded-md cursor-pointer flex-center hover:bg-gray-200" tabindex="5">Join us</a>
          <button type="submit" class="w-full h-10 font-semibold text-gray-200 transition-colors bg-indigo-600 rounded-md cursor-pointer hover:bg-indigo-500 flex-center" tabindex="5">Sign in</button>
        </div>
        @include('auth.social-provider')
      </form>
    </div>
  </div>
@endsection
