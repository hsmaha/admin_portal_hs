<template>
  <div id="ag-grid-demo">
    <vs-tabs
      id="visa-tabs"
      :key="isSmallerScreen"
      alignment="fixed"
      :position="isSmallerScreen ? 'top' : 'top'"
      class="tabs-shadow-none md:ml-4 md:mt-0 mt-4 ml-0"
      :value="isTabActive"
    >
      <!-- GENERAL -->
      <vs-tab
        icon-pack="feather"
        icon="icon-plus"
        :label="!isSmallerScreen ? 'Visa Center' : ''"
      >
        <visa-center />
      </vs-tab>
      <vs-tab
        icon-pack="feather"
        icon="icon-star"
        :label="!isSmallerScreen ? 'Visa Granted' : ''"
      >
        <visa-granted />
      </vs-tab>
      <vs-tab
        icon-pack="feather"
        icon="icon-star"
        :label="!isSmallerScreen ? 'Visa Rejected' : ''"
      >
        <visa-rejected />
      </vs-tab>
      <vs-tab
        icon-pack="feather"
        icon="icon-star"
        :label="!isSmallerScreen ? 'Agent Visa Grant' : ''"
      >
        <agent-visa-grant />
      </vs-tab>
    </vs-tabs>
  </div>
</template>

<script>
import VisaGranted from "./tabs/VisaGranted.vue";
import VisaCenter from "./tabs/VisaCenter.vue";
import VisaRejected from "./tabs/VisaRejected.vue";
import AgentVisaGrant from "./tabs/AgentVisaGrant";
export default {
  components: {
    VisaGranted,
    VisaCenter,
    VisaRejected,
    AgentVisaGrant,
  },
  data() {
    return {};
  },
  computed: {
    isSmallerScreen() {
      return this.$store.state.windowWidth < 768;
    },
    isTabActive() {
      if (this.$route.query.visa_status == "Visa Center") {
        return 0;
      } else if (this.$route.query.visa_status == "Visa Grant") {
        return 1;
      } else if (this.$route.query.visa_status == "Visa Reject") {
        return 2;
      } else if (this.$route.query.user_id == 34) {
        return 3;
      }
    },
  },
};
</script>
<style lang="scss">
.ag-unselectable {
  -webkit-user-select: auto !important;
  -moz-user-select: auto !important;
  -ms-user-select: auto !important;
  user-select: auto !important;
}
</style>
