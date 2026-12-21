<template>
  <vs-tabs
    id="target-tabs"
    :key="isSmallerScreen"
    alignment="fixed"
    :position="isSmallerScreen ? 'top' : 'top'"
    class="tabs-shadow-none md:ml-4 md:mt-0 mt-4 ml-0"
    :value="isTabActive"
  >
    <vs-tab
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Credit Card Logs' : ''"
    >
      <CreditCardLogsTab />
    </vs-tab>
    <vs-tab
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Marketting Payments Logs' : ''"
    >
      <MarketingPaymentsTab />
    </vs-tab>
  </vs-tabs>
</template>

<script>
import CreditCardLogsTab from './tabs/CreditCardLogsTab.vue'
import MarketingPaymentsTab from './tabs/MarketingPaymentsTab.vue'
export default {
  components: {
    CreditCardLogsTab,
    MarketingPaymentsTab
  },
  data () {
    return {}
  },
  computed: {
    isSmallerScreen () {
      return this.$store.state.windowWidth < 768
    }
   
  }
}
</script>
