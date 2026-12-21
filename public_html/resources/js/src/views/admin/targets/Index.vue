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
      :label="!isSmallerScreen ? 'Target' : ''"
    >
      <target-tab />
    </vs-tab>
    <vs-tab
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Agent' : ''"
    >
      <agent-tab />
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
  </vs-tabs>
</template>

<script>
import AgentTab from './tabs/AgentTab.vue'
import TargetTab from './tabs/TargetTab.vue'
import WithdrawTab from './tabs/WithdrawTab.vue'
import DeferredTab from './tabs/DeferredTab.vue'
import VisitVisaTab from './tabs/VisitVisaTab.vue'
export default {
  components: {
    TargetTab,
    AgentTab,
    WithdrawTab,
    DeferredTab,
    VisitVisaTab
  },
  computed: {
    isSmallerScreen () {
      return this.$store.state.windowWidth < 768
    }
  }
}
</script>
