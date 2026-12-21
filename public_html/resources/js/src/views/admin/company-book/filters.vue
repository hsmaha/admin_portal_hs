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
      <div class="vx-col md:w-1/4 sm:w-1/2 w-full">
        <vs-select
          v-model="filter.region"
          class="w-full select-large"
          placeholder="Select Region"
          label-placeholder="Select Region"
          autocomplete
          @input="updateQuery"
        >
          <vs-select-item
            v-for="(branch, index) in branches"
            :key="index"
            :value="branch.id"
            :text="branch.name"
            class="w-full"
          />
        </vs-select>
      </div>
      <div class="vx-col md:w-1/4 sm:w-1/2 w-full">
        <v-select
          v-model="filter.head_name"
          class="w-full"
          placeholder="Select Head"
          label-placeholder="Select Head"
          label="name"
          :clearable="false"
          :reduce="(head) => head.name"
          :options="heads"
          multiple
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <flat-pickr
          v-model="dateRange"
          :config="pickerConfigDate"
          class="w-full"
          label="Created Date Range"
          placeholder="Created Date Range"
          @on-change="filterCreatedDateRange"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <flat-pickr
          v-model="postingDate"
          :config="pickerConfigDate"
          class="w-full"
          label="Posting Date Range"
          placeholder="Posting Date Range"
          @on-change="filterPostingDateRange"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-4">
        <vs-select
          v-model="filter.type"
          class="w-full select-large"
          placeholder="Select Type"
          @change="updateTypeQuery"
        >
          <vs-select-item value="Debit" text="Debit" class="w-full" />
          <vs-select-item value="Credit" text="Credit" class="w-full" />
        </vs-select>
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-4">
        <vs-button @click="resetColFilters()"> Reset </vs-button>
      </div>
    </div>
  </vx-card>
</template>
<script>
import moment from "moment";
import vSelect from "vue-select";
import monthSelectPlugin from "flatpickr/dist/plugins/monthSelect/index.js";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import "flatpickr/dist/plugins/monthSelect/style.css";
export default {
  components: {
    vSelect,
    flatPickr,
  },
  data() {
    return {
      type: "",
      filter: {},
      banks: [],
      bank_name: "",
      dateRange: null,
      postingDate: null,
      pickerConfigDate: {
        mode: "range",
        dateFormat: "Y-m-d",
      },
      heads: [],
      branches: [],
    };
  },
  mounted() {
    this.fetchBanks();
    this.fetchHeads();
    this.getBranches();
  },
  methods: {
    filterCreatedDateRange(date) {
      if (date.length > 1) {
        const start_date = moment(date[0]).format("MM/DD/YYYY");
        const end_date = moment(date[1]).format("MM/DD/YYYY");
        this.filter.start_date = start_date;
        this.filter.end_date = end_date;
        this.$emit("filter-change", this.filter);
      }
    },
    filterPostingDateRange(date) {
      if (date.length > 1) {
        const start_date = moment(date[0]).format("YYYY-MM-DD");
        const end_date = moment(date[1]).format("YYYY-MM-DD");
        console.log("posting date", start_date, end_date);
        this.filter.poststart_date = start_date;
        this.filter.postend_date = end_date;
        this.$emit("filter-change", this.filter);
      }
    },
    updateTypeQuery() {
      this.$emit("filter-change", this.filter);
    },
    updateQuery() {
      this.$emit("filter-change", this.filter);
    },
    fetchBanks() {
      axios
        .get(route("admin.banks.index"))
        .then((resp) => {
          this.banks = resp.data;
          console.log("banks api", this.banks);
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {});
    },
    fetchHeads() {
      axios
        .get(`/api/admin/getHead`)
        .then((resp) => {
          this.heads = resp.data.data;
          console.log("heads api", this.heads);
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {});
    },
    getBranches() {
      axios
        .get(`/api/admin/getBranches`)
        .then((response) => {
          console.log(response.data.data);
          this.branches = response.data.data;
        })
        .catch((error) => {
          this.ToasterFailed(error);
        })
        .finally(() => {});
    },
    resetColFilters() {
      this.filter = {};
      this.postingDate = null;
      this.dateRange = null;
      this.type = "";
      this.$refs.filterCard.removeRefreshAnimation();
      this.$emit("filter-reset");
    },
  },
};
</script>
