<template>
  <div id="ag-grid-demo">
    <div
      class="vx-row"
    >
      <div
        v-if="$route.params.eventId > 0"
        class="vx-col md:w-1/3 w-full"
      >
        <!-- <h2 class="py-6">
          <span
            v-if="enquiries[0].event"
            style="text-transform: capitalize"
          >{{ enquiries[0].event.name }}</span>
        </h2> -->
          <vs-button
          class="mb-3 mt-4"
          icon-pack="feather"
          icon="icon-arrow-left"
          to="/admin/events"
        >Back to Events</vs-button>
      </div>
    </div>
    <vs-tabs
      v-if="$route.params.eventId > 0"
      id="visa-tabs"
      :key="isSmallerScreen"
      alignment="fixed"
      :position="isSmallerScreen ? 'left' : 'top'"
      class="tabs-shadow-none  md:mt-0 mt-4 ml-0"
      :value="isTabActive"
    >
      <!-- GENERAL -->

         <vs-tab
        icon-pack="feather"
        icon="icon-plus"
        :label="!isSmallerScreen ? 'All Leads' : ''"
      >
        <enquiries-tab />
      </vs-tab>
      <vs-tab
        icon-pack="feather"
        icon="icon-plus"
        :label="!isSmallerScreen ? 'Targets' : ''"
      >
        <target-tab />
      </vs-tab>
       <vs-tab
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Visit Visa' : ''"
    >
      <visit-visa-tab />
    </vs-tab>
    <vs-tab
      icon-pack="feather"
      icon="icon-star"
      :label="!isSmallerScreen ? 'Withdraw' : ''"
    >
      <withdraw-tab />
    </vs-tab>
    <vs-tab
      icon-pack="feather"
      icon="icon-star"
      :label="!isSmallerScreen ? 'Deferred' : ''"
    >
      <deferred-tab />
    </vs-tab>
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
        <visa-granted/>
      </vs-tab>
      <vs-tab
        icon-pack="feather"
        icon="icon-star"
        :label="!isSmallerScreen ? 'Visa Rejected' : ''"
      >
        <visa-rejected/>
      </vs-tab>
    </vs-tabs>
  </div>
</template>

<script>
import EnquiriesTab from './tabs/EnquiriesTab.vue'
import VisaGranted from '../visa-centers/tabs/VisaGranted.vue'
import VisaCenter from '../visa-centers/tabs/VisaCenter.vue'
import VisaRejected from '../visa-centers/tabs/VisaRejected.vue'
import TargetTab from '../targets/tabs/TargetTab.vue'
import WithdrawTab from '../targets/tabs/WithdrawTab.vue'
import DeferredTab from '../targets/tabs/DeferredTab.vue'
import VisitVisaTab from '../targets/tabs/VisitVisaTab.vue'
export default {
  components: {
    EnquiriesTab,
    VisaGranted,
    VisaCenter,
    VisaRejected,
    TargetTab,
    WithdrawTab,
    DeferredTab,
    VisitVisaTab
  },
  data () {
    return {
      eventId: Number(this.$route.params.eventId)
    }
  },
  computed: {
    isSmallerScreen () {
      return this.$store.state.windowWidth < 768
    },
    isTabActive () {
      if (this.$route.query.visa_status == 'Visa Center') {
        return 0   
      } else if (this.$route.query.visa_status == 'Visa Grant') {
        return 1   
      } else if (this.$route.query.visa_status == 'Visa Reject') {
        return 2   
      }
    }
  }
}
</script>
<style lang="scss">
.ag-unselectable {
    -webkit-user-select: auto !important;
    -moz-user-select: auto !important;
    -ms-user-select: auto !important;
    user-select: auto !important;
}
</style>