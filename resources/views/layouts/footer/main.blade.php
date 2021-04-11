<footer class="pt-10 text-white bg-[#191F28]">
  <div class="grid grid-cols-1 gap-10 mx-10 lg:gap-5 lg:mx-5 2xl:mx-10 2xl:gap-10 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    @include('layouts.footer.widgets.about')
    @include('layouts.footer.widgets.links')
    @include('layouts.footer.widgets.posts')
    @include('layouts.footer.widgets.social')
  </div>
  <div class="px-5 py-3 mt-10 text-center text-gray-400 bg-[#10171F]">
    {{ config("app.name") }} &copy; {{ date('Y') }} &mdash; All rights under copyrights reserved
  </div>
</footer>
