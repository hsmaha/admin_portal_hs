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
      <!-- <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
          <v-select
            v-model="filter.university_id"
            class="w-full"
            placeholder="Select University"
            label-placeholder="Select University"
            label="title"
            :clearable="false"
            :reduce="university => university.id"
            :options="universities"
            @input="updateQuery"
          />
        </div>-->
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <v-select
          v-model="filter.ag_name"
          class="w-full"
          placeholder="Select Agent"
          label-placeholder="Select Agent"
          label="agent_name"
          :clearable="false"
          :reduce="(agent) => agent.agent_name"
          :options="agents"
          @input="updateQuery"
        />
      </div>
      <!--  <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
          <v-select
            v-model="filter.country_id"
            class="w-full"
            placeholder="Select Country"
            label-placeholder="Select Country"
            label="name"
            :clearable="false"
            :reduce="country => country.id"
            :options="countries"
            @input="updateQuery"
          />
        </div>
        <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
          <v-select
            v-model="filter.program"
            class="w-full"
            placeholder="Select Program"
            label-placeholder="Select Program"
            :clearable="false"
            :options="programs"
            @input="updateQuery"
          />
        </div> -->
      <!-- <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
          <v-select
            v-model="filter.pathways"
            class="w-full"
            placeholder="Select Pathway"
            label-placeholder="Select Pathway"
            :clearable="false"
            :options="pathways"
            @input="updateQuery"
          />
        </div> -->
      <!-- <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
          <v-select
            v-model="filter.piority"
            class="w-full"
            placeholder="Select Piority"
            label-placeholder="Select Piority"
            :clearable="false"
            :options="piorities"
            @input="updateQuery"
          />
        </div> -->
      <!-- <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
          <v-select
            v-model="filter.operation_manager_id"
            class="w-full"
            placeholder="Select Assigned"
            label-placeholder="Select Assigned"
            label="name"
            :clearable="false"
            :reduce="counselor => counselor.id"
            :options="counselors"
            @input="updateQuery"
          />
        </div> -->
      <!-- <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
          <flat-pickr
            v-model="intakeMonth"
            :config="pickerConfig"
            class="w-full"
            label="Intake"
            placeholder="Intake"
            @on-change="filterMonthlyIntake"
          />
        </div> -->
      <!-- <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
          <flat-pickr
            v-model="dateRange"
            :config="pickerConfigDate"
            class="w-full"
            label="Date Range"
            placeholder="Date Range"
            @on-change="filterDateRangeApplications"
          />
        </div> -->
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
        <vs-button @click="resetColFilters()"> Reset </vs-button>
      </div>
    </div>
  </vx-card>
</template>
<script>
import moment from "moment";
import vSelect from "vue-select";
import { pathways } from "../../includes/Pathways";
import { programs } from "../../includes/Programs";
import monthSelectPlugin from "flatpickr/dist/plugins/monthSelect/index.js";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import "flatpickr/dist/plugins/monthSelect/style.css";
export default {
  components: {
    vSelect,
    flatPickr,
  },
  props: ["title", "statusDisabled"],
  data() {
    return {
      agents: [],
      programs,
      pathways,
      intakeMonth: null,
      dateRange: null,
      provinces: [],
      applications: [],
      countries: [],
      counselors: [],
      universities: [],
      filter: {},
      piorities: ["Normal", "Urgent", "Most Urgent"],
      pickerConfigDate: {
        mode: "range",
        dateFormat: "Y-m-d",
      },
      pickerConfig: {
        plugins: [
          new monthSelectPlugin({
            shorthand: false,
            dateFormat: "m/Y",
            altFormat: "M Y",
          }),
        ],
      },
    };
  },
  watch: {
    "filter.country_id"(newValue, oldValue) {
      this.fetchUniversities();
    },
  },
  created() {
    this.fetchCountries();
    this.fetchUniversities();
    this.fetchProvinces();
  },
  mounted() {
    this.counselors = this.$store.state.activeCounselors;
    this.fetchAgents();
  },
  methods: {
    fetchAgents() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/allAgents`)
        .then((response) => {
          this.agents = response.data.data;
          console.log("agents", this.agents);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    closeEmailCompose() {
      this.isComposeEmailActive = false;
    },
    updateQuery() {
      this.$emit("filter-change", this.filter);
    },
    fetchProvinces() {
      axios
        .get(route("admin.provinces"))
        .then((response) => {
          this.provinces = response.data;
        })
        .finally(() => {});
    },
    fetchUniversities() {
      axios
        .get(route("admin.application.universities"), {
          params: {
            country_id: this.filter.country_id,
          },
        })
        .then((response) => {
          this.universities = response.data;
        });
    },
    fetchCountries() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.courses.countries"))
        .then((response) => {
          this.countries = response.data;
          console.log("count", this.countries);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },

    filterMonthlyIntake(date) {
      if (date.length > 0) {
        const intake = moment(date[0]).format("MM/YYYY");
        this.filter.intake = intake;
        this.$emit("filter-change", this.filter);
      }
    },
    filterDateRangeApplications(date) {
      if (date.length > 1) {
        const start_date = moment(date[0]).format("MM/DD/YYYY");
        const end_date = moment(date[1]).format("MM/DD/YYYY");
        this.filter.start_date = start_date;
        this.filter.end_date = end_date;
        this.$emit("filter-change", this.filter);
      }
    },
    resetColFilters() {
      this.filter = {};
      this.$refs.filterCard.removeRefreshAnimation();
      this.$emit("filter-reset");
    },
  },
};
</script>

<style lang="scss" scoped></style>
