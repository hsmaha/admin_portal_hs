<template>
  <vs-tabs
    id="target-tabs"
    :key="isSmallerScreen"
    alignment="fixed"
    :position="isSmallerScreen ? 'top' : 'top'"
    class="tabs-shadow-none md:ml-4 md:mt-0 mt-4 ml-0"
  >
    <vs-tab
      v-if="karachiTab"
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Karachi' : ''"
    >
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
          :label="!isSmallerScreen ? 'DHA Branch' : ''"
          ><karachi-tab
        /></vs-tab>
        <vs-tab
          icon-pack="feather"
          icon="icon-plus"
          :label="!isSmallerScreen ? 'Gulshan Branch' : ''"
          ><karachi-gulshan-tab
        /></vs-tab>
      </vs-tabs>
    </vs-tab>
    <vs-tab
      v-if="lahoreTab"
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Lahore' : ''"
    >
      <lahore-tab />
    </vs-tab>

    <vs-tab
      v-if="islamabadTab"
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Islamabad' : ''"
    >
      <islamabad-tab />
    </vs-tab>
  </vs-tabs>
</template>

<script>
import KarachiTab from "./tabs/KarachiTab.vue";
import LahoreTab from "./tabs/LahoreTab.vue";
import IslamabadTab from "./tabs/IslamabadTab.vue";
import KarachiGulshanTab from "./tabs/KarachiGulshanTab.vue";
export default {
  components: {
    LahoreTab,
    KarachiTab,
    IslamabadTab,
    KarachiGulshanTab,
  },
  data() {
    return {
      karachiTab: false,
      lahoreTab: false,
      islamabadTab: false,
    };
  },
  computed: {
    isSmallerScreen() {
      return this.$store.state.windowWidth < 768;
    },
  },
  beforeMount() {
    const user = JSON.parse(Ls.get("admin_user"));
    const role = JSON.parse(localStorage.getItem("roles"))[0];
    if (!["SubAdmin", "Administrator", "Assistant Operations Manager"].includes(role)) {
      if (user.region[0] === 1) {
        this.islamabadTab = true;
      } else if (user.region[0] === 2) {
        this.lahoreTab = true;
      } else if (user.region[0] === 3) {
        this.karachiTab = true;
      }
    } else {
      this.islamabadTab = true;
      this.lahoreTab = true;
      this.karachiTab = true;
    }
  },
};
</script>
