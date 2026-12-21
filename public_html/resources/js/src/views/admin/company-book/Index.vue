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
        :label="!isSmallerScreen ? 'Dubai Islamic Bank' : ''"
      >
        <Bank1 />
      </vs-tab>
      <vs-tab
        active="true"
        icon-pack="feather"
        icon="icon-plus"
        :label="!isSmallerScreen ? 'Faysal Bank' : ''"
      >
        <Bank2 />
      </vs-tab>
    </vs-tabs>
  </div>
</template>

<script>
import Bank1 from "./tabs/Bank1";
import Bank2 from "./tabs/Bank2";

export default {
  components: {
    Bank1,
    Bank2,
  },
  computed: {
    isSmallerScreen() {
      return this.$store.state.windowWidth < 768;
    },
    isTabActive() {
      if (this.$route.query.status == "Bank1") {
        return 0;
      }
      if (this.$route.query.status == "Bank2") {
        return 1;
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
