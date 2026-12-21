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
      :label="!isSmallerScreen ? 'Active Agents' : ''"
    >
      <ActiveAgents />
    </vs-tab>
    <vs-tab
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Deactive Agents' : ''"
    >
      <DeactiveAgents />
    </vs-tab>
  </vs-tabs>
</template>

<script>
import ActiveAgents from "./tabs/ActiveAgents.vue";
import DeactiveAgents from "./tabs/DeactiveAgents.vue";
export default {
  components: {
    ActiveAgents,
    DeactiveAgents,
  },
  data() {
    return {};
  },
  computed: {
    isSmallerScreen() {
      return this.$store.state.windowWidth < 768;
    },
  },
};
</script>
