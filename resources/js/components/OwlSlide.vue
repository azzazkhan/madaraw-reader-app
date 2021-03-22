<template>
  <div
    class="relative w-full bg-cover h-96"
    :style="image ? `background-image: url(${image})` : null"
  >
    <div
      :class="[
        'absolute',
        'inset-0',
        'text-white',
        'flex-center',
        'text-shadow-light',
        blurBackground ? 'bg-blur-slight' : null,
        ...(Array.isArray(classes) ? classes : classes.split(' ')),
      ]"
    >
      <slot />
    </div>
  </div>
</template>
<script>
export default {
  name: "home-featured-slide",
  props: {
    image: String,
    classes: { type: [Array, String], default: () => [] },
    blurBackground: Boolean,
  },
};
</script>
