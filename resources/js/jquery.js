const jQuery = require("jquery");

jQuery(function($) {
  $("header nav .menu-item.has-children > a, header .settings-icon > a").on(
    "click",
    function(e) {
      e.preventDefault();
      $(this)
        .parent()
        .find("> .zadeable")
        .toggleClass("opened");
    }
  );
});
