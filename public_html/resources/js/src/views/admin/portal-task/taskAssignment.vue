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
        :label="!isSmallerScreen ? 'Remaining Task' : ''"
      >
        <new-applications />
      </vs-tab>
      <vs-tab
        active="true"
        icon-pack="feather"
        icon="icon-star"
        :label="!isSmallerScreen ? 'Completed Task' : ''"
      >
        <completed-applications />
      </vs-tab>
      <!-- <vs-tab
        icon-pack="feather"
        icon="icon-alert-circle"
        :label="!isSmallerScreen ? 'Hold' : ''"
      >
        <hold-applications /> -->
      <!-- </vs-tab> -->
    </vs-tabs>
  </div>
</template>

<script>
import NewApplications from './tabs/NewApplications.vue'
import CompletedApplications from './tabs/CompletedApplications.vue'
import HoldApplications from './tabs/HoldApplications.vue'
export default {
  components: {
    NewApplications,
    CompletedApplications,
    HoldApplications
  },
  computed: {
        
    isSmallerScreen () {
      return this.$store.state.windowWidth < 768
    },
    isTabActive () {
      if (this.$route.query.status == 'New') {
        return 0   
      }
      if (this.$route.query.status == 'Completed') {
        return 1   
      }
      if (this.$route.query.status == 'Hold') {
        return 2   
      }
    }
  }
}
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
