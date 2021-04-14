const jQuery = require('jquery')

jQuery(function($) {
  /* function toggleConditionalAnchorClass(
    elem,
    { is, normal = "", active = "" }
  ) {
    if (!elem.is(is)) return;
    if (!elem.hasClass("opened")) [normal, active] = [active, normal];
    elem
      .find(">a")
      .removeClass(normal)
      .addClass(active);
  }
  $("header nav .menu-item.has-children > a, header .settings-icon > a").on(
    "click",
    function(e) {
      e.preventDefault();
      const parent = $(this).parent();
      parent
        .toggleClass("opened")
        .find("> .zadeable, > .zadeable-xl")
        .toggleClass("opened");

      toggleConditionalAnchorClass(parent, {
        is: ".menu-item.has-children",
        normal: "hover:bg-gray-200 hover:text-black",
        active: "bg-purple-700 hover:bg-purple-700 text-white hover:text-white"
      });

      toggleConditionalAnchorClass(parent, {
        is: ".settings-icon",
        normal: "",
        active: "bg-gray-300"
      });
    }
  ); */
  $('[data-toggle="dropdown"]').on('click', function(e) {
    const target = $($(this).attr('data-target')).eq(0)
    // Self call function (if target is valid element)
    target && (() => target.toggleClass('opened'))(e.preventDefault())
  })
})
