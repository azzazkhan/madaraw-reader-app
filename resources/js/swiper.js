import Swiper from "swiper";

const nav_categories = new Swiper("#header_categories_slider", {
  slidesPerView: "auto",
  direction: "horizontal",
  loop: false,
  pagination: false,
  scrollbar: false,
  freeMode: true,
  longSwipes: false,
  spaceBetween: 5,
  simulateTouch: true,
  grabCursor: false
});
