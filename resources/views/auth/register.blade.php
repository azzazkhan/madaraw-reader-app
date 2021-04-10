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
  <div class="flex-col w-full min-h-screen bg-gray-100 flex-center bg-danger">
    <div class="flex-1 w-full p-8 px-4 md:px-8 bg-white shadow-lg sm:w-2/3 sm:flex-grow-0 sm:rounded-lg md:w-1/2 lg:w-5/12 xl:w-[29%] 2xl:max-w-[400px]">
      <form method="POST" action="{{ route('login') }}">
        <div class="mb-5 space-y-4">
          <?php
            $fields = array(
              array('key' => 'fullname', 'name' => 'name', 'label' => 'Full name'),
              array('key' => 'email', 'name' => 'email', 'label' => 'Email address', 'type' => 'email'),
              array('key' => 'username', 'name' => 'name', 'label' => 'Username'),
              array('key' => 'password', 'name' => 'pass', 'label' => 'Password', 'type' => 'password'),
            );
            $error_classes = 'border-2 border-red-500 stateful-input warning-red'
          ?>
          @foreach ($fields as $field)
          <fieldset>
            <label for="login_{{ $field['key'] }}" class="font-semibold text-gray-600">{{ $field['label'] }}</label>
            <input type="{{ $field['type'] ?? 'text' }}" name="{{ $field['name'] }}" class="block w-full px-4 mt-1 transition-colors @error($field['key']) {{ $error_classes }} @else border border-gray-300 focus:border-2 focus:border-indigo-500 @enderror rounded-md h-9" id="login_{{ $field['key'] }}" value="{{ @old($field['key']) }}" required>
            @error($field['key'])
              <span class="text-sm font-semibold text-red-500">
                {{ $messages }}
              </span>
            @enderror
          </fieldset>
          @endforeach
        </div>
        @csrf
        <div class="flex justify-between space-x-2">
          <fieldset class="flex items-center">
            <input type="checkbox" name="remember" tabindex="3" class="primary" id="login_remember" {{ old('remember') ? 'checked' : '' }}>
            <label for="login_remember" class="inline-block pl-1 font-semibold text-gray-600">
              Sign me up for weekly newsletter
            </label>
          </fieldset>
        </div>
        <button type="submit" class="w-full h-10 mt-6 font-semibold text-gray-200 transition-colors bg-indigo-600 rounded-md cursor-pointer hover:bg-indigo-500 flex-center" tabindex="5">Sign up</button>
        @if (Route::has('login'))
          <a href="{{ route('login') }}" class="w-full h-10 mt-2 font-semibold text-indigo-500 transition-colors rounded-md cursor-pointer flex-center" tabindex="5">Already have an account?</a>
        @endif
        <div class="flex items-center justify-between my-6">
          <div class="flex-1 h-px bg-gray-300"></div>
          <span class="px-2 text-gray-400 -mt-0.5">or continue with</span>
          <div class="flex-1 h-px bg-gray-300"></div>
        </div>
        <div class="flex justify-between space-x-4">
          <?php $providers = array(
            array( 'name' => 'facebook', 'color' => '3B5998' ),
            array( 'name' => 'twitter', 'color' => '1DA1F2' ),
            array( 'name' => 'apple', 'color' => '000000' ),
            array( 'name' => 'github', 'color' => '333333' ),
          ); ?>
          @foreach ($providers as $provider)
            <button class="flex-1 text-xl text-gray-500 border border-gray-300 rounded hover:bg-gray-200 h-9 flex-center"
              {!! isset( $provider['color'] ) ? sprintf('style="color: #%s;"', $provider['color']) : '' !!}>
              <i class="fab fa-{{ $provider['name'] }}" aria-hidden="true"></i>
            </button>
          @endforeach
        </div>
      </form>
    </div>
  </div>
@endsection
