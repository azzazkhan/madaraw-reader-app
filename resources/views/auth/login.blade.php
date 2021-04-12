<?php
  $title = 'Welcome back';
  $auth_route_config = [
    'route' => route('login'),
    'fields' => [
      'email' => [ 'name' => 'email', 'label' => 'Email address', 'type' => 'email', 'required' => true ],
      'password' => [ 'name' => 'password', 'label' => 'Password', 'type' => 'password', 'required' => true ],
    ]
  ];
?>
@extends('layouts.auth')

@section('auth_form')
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
@endsection
