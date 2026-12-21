<template>
  <div id="ag-grid-demo">
    <vs-tabs
      id="profile-tabs"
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
        :label="!isSmallerScreen ? 'Master Leads' : ''"
      >
        <my-enquiry />
      </vs-tab>
      <!-- <vs-tab
      
        active="true"
        icon-pack="feather"
        icon="icon-star"
        :label="!isSmallerScreen ? 'Other Leads' : ''"
      >
        <other-enquiry />
      </vs-tab> -->
    </vs-tabs>
  </div>
</template>

<script>
import MyEnquiry from "./MyEnquiry";
import OtherEnquiry from "./OtherEnquiry";
export default {
  components: {
    MyEnquiry,
    OtherEnquiry,
  },
  computed: {
    isSmallerScreen() {
      return this.$store.state.windowWidth < 768;
    },
    isTabActive() {
      if (this.$route.query.status == "New") {
        return 0;
      }
      if (this.$route.query.status == "Completed") {
        return 1;
      }
      if (this.$route.query.status == "Hold") {
        return 2;
      }
    },
  },
};
</script>
<style lang="scss">
@import "@sass/vuexy/apps/email.scss";
.ag-unselectable {
  -webkit-user-select: auto !important;
  -moz-user-select: auto !important;
  -ms-user-select: auto !important;
  user-select: auto !important;
}
</style>
