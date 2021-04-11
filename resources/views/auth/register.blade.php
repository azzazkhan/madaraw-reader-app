<?php
  $title = 'Join us';
  $no_header = $no_footer = true;
  $body_classes = 'font-titillium';
?>
@extends('layouts.app')

@section('styles')
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Titillium+Web:400,600" />
@endsection

@section('content')
  <div class="w-full min-h-screen bg-gray-100 bg-danger md:py-8">
    <div class="w-full min-h-screen p-8 px-4 md:px-8 bg-white shadow-lg sm:w-2/3 sm:min-h-0 sm:rounded-lg md:w-1/2 lg:w-5/12 xl:w-[29%] 2xl:max-w-[400px] mx-auto">
      <form method="POST" action="{{ route('register') }}">
        <div class="mb-5 space-y-4">
          <?php
            $fields = array(
              array(
                'key' => 'name', 'name' => 'name', 'label' => 'Full name', 'required' => true, 'value' => 'Azzaz Khan Siddiqui',
                'min' => 3, 'max' => 20
              ),
              array(
                'key' => 'email', 'name' => 'email', 'label' => 'Email address', 'type' => 'email', 'value' => 'students.mails9@gmail.com',
                'required' => true, 'min' => 6, 'max' => 100
              ),
              array(
                'key' => 'username', 'name' => 'username', 'label' => 'Username', 'classes' => ['lowercase'], 'value' => 'azzaz_khan',
                'required' => true, 'min' => 1, 'max' => 15,
                'help_text' => 'Usernames can only contain letters, numbers and underscores only, they can either  start with a letter or an underscore and must contain at least one letter.'
              ),
              array(
                'key' => 'password', 'name' => 'password', 'label' => 'Password', 'type' => 'password', 'value' => '$Azzazkhan2003',
                'required' => true, 'min' => 8, 'max' => 30
              ),
            );
            $error_classes = 'border-2 border-red-500 stateful-input warning-red'
          ?>
          <?php var_dump($errors) ?>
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
              value="{{ $field['value'] ?? @old($field['key']) }}"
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
            <input type="checkbox" name="newsletter" tabindex="3" class="primary" id="join_newsletter" value="1" {{ old('newsletter') ? 'checked' : '' }}>
            <label for="join_newsletter" class="inline-block pl-1 font-semibold text-gray-600">
              Sign me up for weekly newsletter
            </label>
          </fieldset>
        </div>
        <button type="submit" class="w-full h-10 mt-6 font-semibold text-gray-200 transition-colors bg-indigo-600 rounded-md cursor-pointer hover:bg-indigo-500 flex-center" tabindex="5">Sign up</button>
        @if (Route::has('login'))
          <a href="{{ route('login') }}" class="w-full h-10 mt-2 font-semibold text-indigo-500 transition-colors rounded-md cursor-pointer flex-center" tabindex="5">Already have an account?</a>
        @endif
        @include('auth.social-provider')
      </form>
    </div>
  </div>
@endsection
