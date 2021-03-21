@extends("layouts.app")
@section("styles")
  <link rel="stylesheet" href="{{ asset("assets/css/owl.carousel.css") }}" />
  <link rel="stylesheet" href="{{ asset("assets/css/owl.theme.default.css") }}" />
@endsection
@section("scripts")
  <script src="{{ asset("assets/js/owl.carousel.min.js") }}" defer></script>
@endsection
@section("content")
      <div class="h-full owl-carousel" id="featured_home_slider">
        @for ($i = 0; $i < 2; $i++)
          <div class="relative w-full bg-cover h-96" style="background-image: url('{{ asset("assets/img/intro-cover.jpg") }}');">
            <div class="absolute inset-0 text-xl text-white bg-blur-slight flex-center text-shadow-light">
                Lorem ipsum dolor sit amet consectetur.
            </div>
          </div>
        @endfor
      </div>
@endsection
