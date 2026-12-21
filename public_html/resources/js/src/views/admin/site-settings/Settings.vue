<template>
  <vs-tabs
    id="profile-tabs"
    :key="isSmallerScreen"
    :position="isSmallerScreen ? 'top' : 'left'"
    class="tabs-shadow-none"
  >
    <vs-tab
      icon-pack="feather"
      icon="icon-user"
      :label="!isSmallerScreen ? 'Counselors Target' : ''"
    >
      <div class="tab-general md:ml-4 md:mt-0 mt-4 ml-0">
        <CounselorsTarget />
      </div>
    </vs-tab>

    <vs-tab
      icon-pack="feather"
      icon="icon-dollar-sign"
      :label="!isSmallerScreen ? 'Petty Cash' : ''"
    >
      <div class="tab-general md:ml-4 md:mt-0 mt-4 ml-0">
        <PettyCash />
      </div>
    </vs-tab>

    <vs-tab
      icon-pack="feather"
      icon="icon-briefcase"
      :label="!isSmallerScreen ? 'Banks' : ''"
    >
      <div class="tab-general md:ml-4 md:mt-0 mt-4 ml-0">
        <Banks />
      </div>
    </vs-tab>
    <vs-tab
      icon-pack="feather"
      icon="icon-layers"
      :label="!isSmallerScreen ? 'Utilities' : ''"
    >
      <div class="tab-general md:ml-4 md:mt-0 mt-4 ml-0">
        <Utilities />
      </div>
    </vs-tab>
    <vs-tab
      icon-pack="feather"
      icon="icon-sliders"
      :label="!isSmallerScreen ? 'Slides' : ''"
    >
      <div class="tab-general md:ml-4 md:mt-0 mt-4 ml-0">
        <Slides />
      </div>
    </vs-tab>
  </vs-tabs>
</template>

<script>
import CounselorsTarget from './targets/CounselorsTarget.vue'
import PettyCash from './petty-cash/PettyCash.vue'
import Banks from './banks/index.vue'
import Slides from './slides/index.vue'
import Utilities from './utilities/index.vue'

export default {
  components: {
    CounselorsTarget,
    PettyCash,
    Utilities,
    Banks,
    Slides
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

<style lang="scss">
#profile-tabs {
    .vs-tabs--content {
        padding: 0;
    }
}
</style>
