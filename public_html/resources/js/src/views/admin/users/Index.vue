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
      :label="!isSmallerScreen ? 'Active Users' : ''"
    >
      <ActiveUsers />
    </vs-tab>
    <vs-tab
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Deactive Users' : ''"
    >
      <DeactiveUsers />
    </vs-tab>
  </vs-tabs>
</template>

<script>
import ActiveUsers from './tabs/ActiveUsers.vue'
import DeactiveUsers from './tabs/DeactiveUsers.vue'
export default {
  components: {
    ActiveUsers,
    DeactiveUsers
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
