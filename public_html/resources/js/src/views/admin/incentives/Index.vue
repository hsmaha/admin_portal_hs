<template>
  <vs-tabs
    id="incentive-tabs"
    :key="isSmallerScreen"
    alignment="fixed"
    :position="isSmallerScreen ? 'top' : 'top'"
    class="tabs-shadow-none md:ml-4 md:mt-0 mt-4 ml-0"
  >
    <vs-tab
      v-if="incentiveTab"
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Incentive' : ''"
    >
      <incentives />
    </vs-tab>

    <vs-tab
      v-if="visaIncentiveTab"
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Visa Bonus' : ''"
    >
      <visa-incentive />
    </vs-tab>

    <vs-tab
      v-if="floorIncentiveTab"
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Floor Incentive' : ''"
    >
      <floor-incentives />
    </vs-tab>

    <vs-tab
      v-if="studentRefundTab"
      icon-pack="feather"
      icon="icon-plus"
      :label="!isSmallerScreen ? 'Registration Refund' : ''"
    >
      <student-refund />
    </vs-tab>
  </vs-tabs>
</template>

<script>
import Incentives from "./tabs/Incentives.vue";
import FloorIncentives from "./tabs/FloorIncentives.vue";
import StudentRefund from "./tabs/StudentRefund";
import VisaIncentive from "./tabs/VisaIncentive.vue";
export default {
  components: {
    FloorIncentives,
    Incentives,
    StudentRefund,
    VisaIncentive,
  },
  data() {
    return {
      karachiTab: false,
      incentiveTab: false,
      floorIncentiveTab: false,
      studentRefundTab: false,
      visaIncentiveTab: false,
    };
  },
  computed: {
    isSmallerScreen() {
      return this.$store.state.windowWidth < 768;
    },
  },
  beforeMount() {
    const user = JSON.parse(localStorage.getItem("admin_user"));
    const role = JSON.parse(localStorage.getItem("roles"))[0];
    if (!["SubAdmin", "Administrator", "Assistant Operations Manager"].includes(role)) {
      if (user.id === 75 || user.id === 14 || user.id === 23 || user.id === 18) {
        this.floorIncentiveTab = true;
        this.incentiveTab = true;
        this.studentRefundTab = true;
        this.visaIncentiveTab = true;
      } else {
        this.incentiveTab = true;
        this.studentRefundTab = true;
        // this.visaIncentiveTab = true;
      }
    } else {
      this.floorIncentiveTab = true;
      this.incentiveTab = true;
      this.studentRefundTab = true;
      this.visaIncentiveTab = true;
    }
  },
};
</script>
