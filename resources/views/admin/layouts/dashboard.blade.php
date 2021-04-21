<?php
  $admin_title = isset( $admin_title ) ? $admin_title : "Dashboard";
  $title =  sprintf('%s &raquo; %s', $admin_title, "Admin");
  $no_header = $no_footer = true;
  $body_classes = 'font-admin admin';
  $root_classes = 'flex justify-between items-stretch';
  $main_classes = 'flex-1'
?>

@extends('layouts.app')

@section('styles')
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,600,700" />
@endsection

@section('header')
  @include('admin.layouts.sidebar')
@endsection
