<template>
  <div class="h-full owl-carousel" :id="id">
    <slot />
  </div>
</template>
<script>
require("owl.carousel/src/js/owl.carousel");

export default {
  name: "home-featured-slider",
  props: {
    loop: Boolean,
    autoplay: Boolean,
    autoplayHoverPause: Boolean,
  },
  data: () => ({
    id: null,
  }),
  created() {
    this.id = "owl_slider_" + Math.floor(Date.now() / 1000);
  },
  mounted() {
    const { loop, autoplay, autoplayHoverPause } = this;
    $(`#${this.id}`).owlCarousel({
      items: 1,
      loop,
      autoplay,
      autoplayHoverPause,
    });
  },
};
</script>
