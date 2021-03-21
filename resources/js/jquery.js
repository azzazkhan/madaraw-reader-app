const jQuery = require("jquery");

jQuery(function($) {
  $("header nav .menu-item.has-children > a, header .settings-icon > a").on(
    "click",
    function(e) {
      e.preventDefault();
      $(this)
        .parent()
        .toggleClass("opened")
        .find("> .zadeable")
        .toggleClass("opened");
    }
  );
  $("#featured_home_slider").owlCarousel({
    items: 1,
    loop: true,
    autoplay: true,
    autoplayHoverPause: true
  });
});
