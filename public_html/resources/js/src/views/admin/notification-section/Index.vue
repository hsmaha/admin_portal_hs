<template>
  <vs-tabs
    id="incentive-tabs"
    :key="isSmallerScreen"
    alignment="fixed"
    :position="isSmallerScreen ? 'top' : 'top'"
    class="tabs-shadow-none md:ml-4 md:mt-0 mt-4 ml-0"
  >
    <!-- Tab 1 - Slider -->
    <vs-tab
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Create Slider' : ''"
    >
      <create-slider />
    </vs-tab>

    <!-- Tab 2 - Alert -->
    <vs-tab
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Create Target Alert' : ''"
    >
      <create-alert />
    </vs-tab>
  </vs-tabs>
</template>

<script>
import CreateSlider from "./tabs/createSlider.vue";
import CreateAlert from "./tabs/createAlert.vue";

export default {
  components: {
    CreateSlider,
    CreateAlert,
  },
  computed: {
    isSmallerScreen() {
      return this.$store.state.windowWidth < 768;
    },
  },
};
</script>
