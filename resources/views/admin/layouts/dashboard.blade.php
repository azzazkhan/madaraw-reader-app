<?php
  $title = "Admin Panel";
  $no_header = $no_footer = true;
  $body_classes = 'font-admin admin';
  $main_classes = 'flex justify-between items-stretch';
?>

@extends('layouts.app')

@section('styles')
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,600,700" />
@endsection

@section('header')
  @include('admin.layouts.sidebar')
@endsection
