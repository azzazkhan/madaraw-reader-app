<?php
  $full_title = sprintf(
    '%s%s', config('app.name'),
    config('app.description')
      ? sprintf(' &mdash; %s', config('app.description'))
      : ''
  );
  $no_header = $no_footer = true;
?>
@extends('layouts.app')
{{-- @section('styles')
  <link rel="stylesheet" href="{{ asset("assets/css/owl.carousel.css") }}" />
  <link rel="stylesheet" href="{{ asset("assets/css/owl.theme.default.css") }}" />
@endsection --}}
@section('content')
  {{-- <owl-carousel>
    @for ($i = 0; $i < 2; $i++)
    <owl-slide image="{{ asset("assets/img/intro-cover.jpg") }}" blur-background classes="text-2xl">
      Lorem Ipsum
    </owl-slide>
    @endfor
  </owl-carousel> --}}
@endsection
