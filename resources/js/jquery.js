const jQuery = require("jquery");

jQuery(function($) {
  $("header nav .menu-item.has-children > a, header .settings-icon > a").on(
    "click",
    function(e) {
      e.preventDefault();
      const parent = $(this).parent();
      parent
        .toggleClass("opened")
        .find("> .zadeable")
        .toggleClass("opened");
      if (parent.is(".menu-item.has-children")) {
        const normal_classes = "hover:bg-gray-200 hover:text-black";
        const active_classes =
          "bg-purple-700 hover:bg-purple-700 text-white hover:text-white";
        if (!parent.hasClass("opened"))
          parent
            .find(" > a")
            .removeClass(active_classes)
            .addClass(normal_classes);
        else
          parent
            .find(" > a")
            .removeClass(normal_classes)
            .addClass(active_classes);
      }
    }
  );
});
