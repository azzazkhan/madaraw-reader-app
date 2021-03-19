const jQuery = require("jquery");

jQuery(function($) {
  $("header nav .menu-item.has-children > a").on("click", function(e) {
    e.preventDefault();
    $(this)
      .parent()
      .addClass("opened");
  });
});
