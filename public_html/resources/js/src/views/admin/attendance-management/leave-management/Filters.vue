<template>
  <vx-card
    ref="filterCard"
    class="user-list-filters mb-4"
    :filter-card="true"
    action-buttons
    @refresh="resetColFilters"
    @remove="resetColFilters"
  >
    <div class="vx-row">
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <vs-select
          v-model="dateRange"
          class="w-full select-large"
          label="Select Year Completion"
          placeholder="Select Year Completion"
          autocomplete
        >
          <vs-select-item
            v-for="(year, index) in years"
            :key="index"
            :value="year"
            :text="year"
            class="w-full"
          />
        </vs-select>
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <vs-button @click="resetColFilters()"> Reset </vs-button>
      </div>
    </div>
  </vx-card>
</template>
<script>
import moment from "moment";
import vSelect from "vue-select";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

export default {
  components: {
    vSelect,
    flatPickr,
  },

  data() {
    return {
      refundTypes: [{ type: "true" }, { type: "false" }],
      applications: [],
      universities: [],
      filter: {},
      years: [],
      dateRange: null,
      pickerConfigDate: {
        mode: "range",
        dateFormat: "Y-m-d",
      },
    };
  },
  watch: {
    // this.generateYears();
  },
  methods: {
    updateQuery() {
      this.$emit("filter-change", this.filter);
    },
    filterDateRangeApplications(date) {
      console.log("date", date);
      if (date.length >= 1) {
        const start_date = moment(date[0]).format("YYYY-MM-DD");
        console.log("start date", start_date);
        const end_date = moment(date[1]).format("YYYY-MM-DD");
        this.filter.start_date = start_date;
        this.filter.end_date = end_date;
        this.$emit("filter-change", this.filter);
      }
    },
    resetColFilters() {
      this.filter = {};
      this.dateRange = null;
      this.$refs.filterCard.removeRefreshAnimation();
      this.$emit("filter-reset");
    },
    generateYears() {
      const yearsTemp = [];
      for (let i = new Date().getFullYear(); i >= new Date().getFullYear() - 10; i--) {
        yearsTemp.push(i);
      }
      this.years = yearsTemp;
    },
  },
};
</script>

<style lang="scss" scoped></style>
