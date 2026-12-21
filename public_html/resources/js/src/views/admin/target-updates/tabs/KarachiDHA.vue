<template>
  <div>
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
        :label="!isSmallerScreen ? 'Student List' : ''"
      >
        <vs-tabs
          v-if="countries.length > 0"
          id="target-tabs"
          :key="isSmallerScreen"
          alignment="fixed"
          :position="isSmallerScreen ? 'top' : 'left'"
          class="tabs-shadow-none m-4"
        >
          <vs-tab
            v-for="(country, index) in countries"
            :key="index"
            v-if="country.name != 'Other'"
            :label="!isSmallerScreen ? country.name : ''"
          >
            <target-country :country="country" :branch="3" />
          </vs-tab>
        </vs-tabs>

        <div v-else>Loading...</div>
      </vs-tab>
      <vs-tab
        icon-pack="feather"
        icon="icon-plus"
        :label="!isSmallerScreen ? 'Status Summary' : ''"
      >
        <target-summary :branch="3" />
      </vs-tab>
    </vs-tabs>
  </div>
</template>

<script>
import TargetCountry from "../sub-tabs/TargetCountry.vue";
import TargetSummary from "../sub-tabs/TargetSummary.vue";
import axios from "axios";

export default {
  components: {
    TargetCountry,
    TargetSummary,
  },
  data() {
    return {
      countries: [],
      apiData: [],
    };
  },
  computed: {
    isSmallerScreen() {
      return this.$store.state.windowWidth < 768;
    },
  },
  methods: {
    fetchCountries() {
      axios.get(route("admin.courses.countries")).then((response) => {
        this.countries = response.data;
      });
    },
  },
  created() {
    // this.fetchData();
    this.fetchCountries();
  },
};
</script>
