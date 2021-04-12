<?php
  $title = 'Join us';
  $auth_route_config = [
    'route' => route('register'),
    'fields' => [
      'name' => [ 'name' => 'name', 'label' => 'Full name', 'required' => true, 'min' => 3, 'max' => 20 ],
      'email' => [ 'name' => 'email', 'label' => 'Email address', 'type' => 'email', 'required' => true, 'min' => 6, 'max' => 100 ],
      'username' => [ 'name' => 'username', 'label' => 'Username', 'classes' => ['lowercase'], 'required' => true, 'min' => 1, 'max' => 15, 'help_text' => 'Usernames can only contain letters, numbers and underscores only, they can either  start with a letter or an underscore and must contain at least one letter.' ],
      'password' => [ 'name' => 'password', 'label' => 'Password', 'type' => 'password', 'required' => true, 'min' => 8, 'max' => 30 ]
    ],
  ];
?>
@extends('layouts.auth')

@section('auth_form')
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
@endsection
