<template>
  <vs-tabs
    id="target-tabs"
    :key="isSmallerScreen"
    alignment="fixed"
    :position="isSmallerScreen ? 'top' : 'top'"
    class="tabs-shadow-none md:ml-4 md:mt-0 mt-4 ml-0"
  >
    <vs-tab
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'KarachiDHA' : ''"
    >
      <KarachiDHA />
    </vs-tab>
    <vs-tab
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'KarachiGul' : ''"
    >
      <KarachiGul />
    </vs-tab>

    <vs-tab
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Lahore' : ''"
    >
      <Lahore />
    </vs-tab>
    <vs-tab
      icon-pack="feather"
      icon="icon-star"
      :label="!isSmallerScreen ? 'Islamabad' : ''"
    >
      <Islamabad />
    </vs-tab>
  </vs-tabs>
</template>

<script>
import Islamabad from "./tabs/Islamabad.vue";
import KarachiDHA from "./tabs/KarachiDHA.vue";
import KarachiGul from "./tabs/KarachiGul.vue";
import Lahore from "./tabs/Lahore.vue";
export default {
  components: {
    KarachiDHA,
    Islamabad,
    KarachiGul,
    Lahore,
  },
  computed: {
    isSmallerScreen() {
      return this.$store.state.windowWidth < 768;
    },
  },
};
</script>
