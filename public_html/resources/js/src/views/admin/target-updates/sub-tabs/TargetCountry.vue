<template>
  <div id="ag-grid-demo">
    <vs-button @click="exportToExcel" class="mt-4 mb-4"
      >Export Combined Updates</vs-button
    >
    <vx-card
      ref="filterCard"
      title="Filters"
      class="user-list-filters mb-4"
      action-buttons
      :filter-card="true"
      @refresh="resetColFilters"
      @remove="resetColFilters"
    >
      <div class="vx-row">
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <vs-select
            v-model="counselorFilter"
            class="w-full select-large"
            placeholder="Select Counselor"
            autocomplete
          >
            <vs-select-item
              v-for="(counselor, index) in counselors"
              :key="index"
              :value="counselor.id"
              :text="counselor.name"
              class="w-full"
            />
          </vs-select>
        </div>
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <flat-pickr
            v-model="ttdate"
            :config="pickerConfig"
            class="w-full"
            label="TT Date"
            placeholder="TT Date"
          />
        </div>

        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <v-select
            v-model="university_id"
            class="w-full"
            placeholder="Select University"
            label-placeholder="Select University"
            label="title"
            :clearable="false"
            :reduce="(university) => university.id"
            :options="universities"
            @input="updateQuery"
          />
        </div>

        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <flat-pickr
            v-model="date"
            :config="pickerConfig"
            class="w-full"
            label="Created Date"
            placeholder="Created Date"
            @on-change="filterDateRangeEnquiries"
          />
        </div>
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <v-select
            v-model="etarget_status"
            class="w-full"
            placeholder="Select Target"
            label-placeholder="Select Target"
            label="title"
            :clearable="false"
            :reduce="(status) => status.title"
            :options="statuses"
            @input="updateQuery"
          />
        </div>
        <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
          <vs-button @click="resetColFilters()"> Reset </vs-button>
        </div>
      </div>
    </vx-card>
    <vx-card>
      <!-- TABLE ACTION ROW -->
      <div class="flex flex-wrap justify-between items-center">
        <div class="mb-4 md:mb-0 mr-4 ag-grid-table-actions-left">
          <vs-dropdown vs-trigger-click class="cursor-pointer">
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2">
                {{ currentPage * paginationPageSize - (paginationPageSize - 1) }}
                -
                {{
                  enquiries.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : enquiries.length
                }}
                of {{ enquiries.length }}
              </span>
              <feather-icon icon="ChevronDownIcon" svg-classes="h-4 w-4" />
            </div>
            <vs-dropdown-menu>
              <vs-dropdown-item @click="gridApi.paginationSetPageSize(10)">
                <span>10</span>
              </vs-dropdown-item>
              <vs-dropdown-item @click="gridApi.paginationSetPageSize(20)">
                <span>20</span>
              </vs-dropdown-item>
              <vs-dropdown-item @click="gridApi.paginationSetPageSize(25)">
                <span>25</span>
              </vs-dropdown-item>
              <vs-dropdown-item @click="gridApi.paginationSetPageSize(30)">
                <span>30</span>
              </vs-dropdown-item>
            </vs-dropdown-menu>
          </vs-dropdown>
        </div>
        <!-- TABLE ACTION COL-2: SEARCH & EXPORT AS CSV -->
        <div
          class="flex flex-wrap items-center justify-between ag-grid-table-actions-right"
        >
          <vs-input
            v-model="searchQuery"
            class="mb-4 md:mb-0 mr-4"
            placeholder="Search..."
            @input="updateSearchQuery"
          />
          <export-excel
            v-permission="'target_exports'"
            :data="enquiries"
            :header-val="headerVal"
            :header-title="headerTitle"
          />
        </div>
      </div>
      <ag-grid-vue
        ref="agGridTable"
        :components="components"
        :grid-options="gridOptions"
        class="ag-theme-material w-100 my-4 ag-grid-table"
        :column-defs="columnDefs"
        :default-col-def="defaultColDef"
        :row-data="enquiries"
        col-resize-default="shift"
        :animate-rows="true"
        row-selection="multiple"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />
      <vs-pagination v-model="currentPage" :total="totalPages" />
    </vx-card>
  </div>
</template>

<script>
const counselorGetter = function (params) {
  return params.data.user?.name;
};
import * as XLSX from "xlsx";
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../../ExportExcel";
import ActionsCellRenderer from "../cellrenderer/ActionsCellRenderer";
import StatusPop from "../cellrenderer/StatusPop";
import vSelect from "vue-select";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import moment from "moment";
import SwiftCellrenderer from "../../targets/cell-renderer/CellRendererTargetUpdate";

export default {
  components: {
    AgGridVue,
    ExportExcel,
    vSelect,
    XLSX,
    flatPickr,
  },
  props: {
    country: {
      type: Object,
      required: true,
    },
    branch: {
      type: Object,
      required: true,
    },
  },
  data() {
    return {
      etarget_status: "",
      pickerConfig: {
        mode: "range",
        dateFormat: "Y-m-d",
        minDate: "", // Set dynamically
        maxDate: "", // Set dynamically
      },
      statuses: [],
      date: "",
      countries: "",
      ttdate: "",
      university_id: "",
      export_data: [],
      universities: [],
      counselorFilter: null,
      filter: {},
      enquiryId: null,
      targetData: null,
      enquiryData: null,
      isMoveVisaCenterActive: false,
      isEditTargetActive: false,
      branch_name: "",
      headerTitle: [
        "ID",
        "Student Name",
        "University",
        "Counselor",
        "TT Date",
        "Updates",
        "Status",
        "DateTime",
      ],
      headerVal: [
        "id",
        "name",
        "university.title",
        "user.name",
        "payment_date",
        "target_update",
        "target_status",
        "created_at",
      ],
      filterInitial: {
        branch_id: this.branch,
      },
      enquiries: [],
      searchQuery: "",
      gridOptions: {
        rowHeight: 40,
        headerHeight: 40,
        onGridReady(params) {
          this.gridApi = params.api;
          this.gridColumnApi = params.columnApi;
        },
      },
      gridApi: null,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true,
      },
      columnDefs: [
        {
          headerName: "Actions",
          field: "actions",
          width: 100,
          cellRendererFramework: Vue.extend(ActionsCellRenderer),
        },
        {
          headerName: "Status",
          field: "target_status",
          width: 200,
        },
        { headerName: "ID", field: "id", width: 110 },
        { headerName: "Name", field: "name", width: 200 },

        {
          headerName: "University",
          field: "university",
          cellRenderer: (params) => {
            return params.data.university ? params.data.university.title : "N/A";
          },
          width: 260,
        },
        {
          headerName: "Counselor",
          field: "user",
          valueGetter: counselorGetter,
          width: 200,
        },

        {
          headerName: "TT Date",
          field: "payment_date",
          width: 140,
        },
        {
          headerName: "Swift Copy",
          cellRendererFramework: Vue.extend(SwiftCellrenderer),
          width: 200,
        },

        {
          headerName: "Updates",
          field: "target_update",
          cellRendererFramework: Vue.extend(StatusPop),
          width: 400,
        },
        {
          headerName: "Process Status",
          field: "process_status",
          width: 140,
        },
        { headerName: "Created at", field: "created_at" },
      ],
      components: {},
    };
  },
  computed: {
    paginationPageSize() {
      if (this.gridApi) return this.gridApi.paginationGetPageSize();
      else return 30;
    },
    totalPages() {
      if (this.gridApi) return this.gridApi.paginationGetTotalPages();
      else return 0;
    },
    currentPage: {
      get() {
        if (this.gridApi) return this.gridApi.paginationGetCurrentPage() + 1;
        else return 1;
      },
      set(val) {
        this.gridApi.paginationGoToPage(val - 1);
      },
    },
  },
  created() {
    this.setFiscalYearLimits();
  },
  watch: {
    counselorFilter(counselorId) {
      // console.log("hello", counselorId);

      this.filter = Object.assign({
        ...this.filter,
        user_id: counselorId,
      });
      this.filterFetchEnquiries();
    },
    university_id(uniId) {
      console.log("hello", uniId);
      this.filter = Object.assign({
        ...this.filter,
        university_id: uniId,
      });
      this.filterFetchEnquiries();
    },
    date(newDate) {
      console.log("Date received:", newDate);

      if (typeof newDate === "string" && newDate.includes(" to ")) {
        newDate = newDate.split(" to "); // Convert "2025-02-13 to 2025-02-19" into an array
      }

      if (!Array.isArray(newDate) || newDate.length < 2) {
        console.error("Invalid date range:", newDate);
        return;
      }

      const startDate = moment(newDate[0]); // Let Moment auto-detect format
      const endDate = moment(newDate[1]);

      if (!startDate.isValid() || !endDate.isValid()) {
        console.error("Invalid Moment.js dates:", startDate, endDate);
        return;
      }

      const updated_start_date = startDate.format("MMM Do, YYYY");
      const updated_end_date = endDate.format("MMM Do, YYYY");

      console.log("Formatted Dates:", updated_start_date, updated_end_date);

      this.filter = {
        ...this.filter,
        start_date: updated_start_date,
        end_date: updated_end_date,
      };
      this.filterFetchEnquiries();
    },

    ttdate(newDate) {
      console.log("Date received:", newDate);

      if (typeof newDate === "string" && newDate.includes(" to ")) {
        newDate = newDate.split(" to "); // Convert "2025-02-13 to 2025-02-19" into an array
      }

      if (!Array.isArray(newDate) || newDate.length < 2) {
        console.error("Invalid date range:", newDate);
        return;
      }

      const startDate = moment(newDate[0]); // Let Moment auto-detect format
      const endDate = moment(newDate[1]);

      if (!startDate.isValid() || !endDate.isValid()) {
        console.error("Invalid Moment.js dates:", startDate, endDate);
        return;
      }

      const updated_start_date = startDate.format("YYYY-MM-DD");
      const updated_end_date = endDate.format("YYYY-MM-DD");

      console.log("Formatted Dates TT:", updated_start_date, updated_end_date);

      this.filter = {
        ...this.filter,
        start_ttdate: updated_start_date,
        end_ttdate: updated_end_date,
      };
      this.filterFetchEnquiries();
    },
    etarget_status(newValue) {
      console.log("etarget", newValue);
      this.filter = Object.assign({
        ...this.filter,
        target_status: newValue,
      });
      this.filterFetchEnquiries();
    },
  },
  mounted() {
    this.initialQueryString();
    this.fetchUniversities();
    this.fetchTargetStatus();
    this.fetchCountries();
    if (this.branch == 1) {
      this.branch_name = "Islamabad Branch";
    } else if (this.branch == 2) {
      this.branch_name = "Lahore Branch";
    } else if (this.branch == 3) {
      this.branch_name = "DHA Karachi Branch";
    } else if (this.branch == 4) {
      this.branch_name = "Karachi Gulshan Branch";
    }
    this.counselors = this.$store.state.userList.filter(
      (counselor) => counselor.branch_id == this.branch
    );
    // this.counselors = this.$store.state.activeCounselors;
    console.log("coun", this.counselors);

    // this.$root.$on("target-fil", () => {
    //   this.filterUpdate();
    // });
    this.$root.$on("target-status", () => {
      this.initialQueryString();
    });
    this.$root.$on("target-edit", (obj) => {
      this.isEditTargetActive = true;
      this.targetData = obj.target;
      this.enquiryData = obj.enquiry;
    });
    this.$root.$on("enquiry-move-center", (enquiryId) => {
      this.isMoveVisaCenterActive = true;
      this.enquiryId = enquiryId;
    });
    this.gridApi = this.gridOptions.api;
  },
  methods: {
    setFiscalYearLimits() {
      let today = moment();
      let startFiscalYear, endFiscalYear;

      if (today.month() + 1 >= 4) {
        // If April or later, current fiscal year
        startFiscalYear = moment([today.year(), 3, 1]); // April 1st
        endFiscalYear = moment([today.year() + 1, 2, 31]); // March 31st next year
      } else {
        // If before April, previous fiscal year
        startFiscalYear = moment([today.year() - 1, 3, 1]); // April 1st last year
        endFiscalYear = moment([today.year(), 2, 31]); // March 31st this year
      }

      // **Update Picker Config Dynamically**
      this.pickerConfig.minDate = startFiscalYear.format("YYYY-MM-DD");
      this.pickerConfig.maxDate = endFiscalYear.format("YYYY-MM-DD");
    },
    closeMoveVisaCenter() {
      this.isMoveVisaCenterActive = false;
    },
    fetchEnquiries() {
      this.$vs.loading({
        scale: 0.9,
      });
      const queryParam = [{ country: this.country, branch: this.branch }];
      console.log(this.country, " ", this.branch);
      const queryString = this.$helpers.convertObjectToQueryString(this.filter);

      axios
        .get(`/api/admin/annual-target?${queryString}`, {
          country: this.country,
          branch: this.branch,
        })
        .then((response) => {
          console.log("now id", this.country.id);
          console.log("dataaay", response.data);
          this.export_data = response.data;
          this.enquiries = response.data.filter((row) =>
            row.payments.some((payment) => payment.country_id === this.country.id)
          );
          console.log("response is here", this.enquiries);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchUniversities() {
      axios
        .get(route("admin.application.universities"), {
          params: {
            country_id: this.country.id,
          },
        })
        .then((response) => {
          console.log("uni response", response.data, this.country.id);
          this.universities = response.data;
        });
    },

    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    resetColFilters() {
      this.filter = {};
      this.date = "";
      this.university_id = "";
      this.counselorFilter = null;
      this.ttdate = "";
      this.$refs.filterCard.removeRefreshAnimation();
      this.initialQueryString();
    },
    initialQueryString() {
      this.filter = Object.assign({
        branch_id: this.branch,
      });
      this.filterFetchEnquiries();
    },
    filterFetchEnquiries() {
      this.fetchEnquiries();
    },
    ToasterSuccess(message) {
      this.$vs.notify({
        title: "Success",
        text: message,
        color: "success",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-check-circle",
      });
    },
    ToasterFailed(message) {
      this.$vs.notify({
        title: "Failed",
        text: message,
        color: "danger",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-alert-circle",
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
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchTargetStatus() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios.get(`/api/admin/target-status`).then((response) => {
        this.statuses = response.data;
        console.log("status agaye", this.statuses);
      });
    },
    exportToExcel() {
      if (this.export_data.length === 0) {
        alert("No data available for export!");
        return;
      }

      // Helper function to get country name from ID
      const getCountryName = (id) => {
        const country = this.countries.find((c) => c.id === id);
        return country ? country?.name : "Unknown";
      };

      // Sort data by the first payment's country_id
      let sortedData = [...this.export_data].sort((a, b) => {
        const countryA =
          a.payments.length > 0 ? a.payments[0].country_id : Number.MAX_VALUE;
        const countryB =
          b.payments.length > 0 ? b.payments[0].country_id : Number.MAX_VALUE;
        return countryA - countryB; // Numeric sort
      });

      // Format the sorted data
      let formattedData = sortedData.map((item) => ({
        Country: item.payments.map((p) => getCountryName(p.country_id)).join(", "), // Convert country IDs to names
        Enquiry_ID: item.id,
        Student_Name: item?.name,
        University: item.university ? item.university.title : "N/A",
        Counselor: item.user?.name,
        Status: item.target_status,
        TT_Date: item.payment_date,
        Update: item.target_update,
        Created_at: item.created_at,
      }));

      const worksheet = XLSX.utils.json_to_sheet(formattedData);
      const workbook = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(workbook, worksheet, "Sorted Data");

      XLSX.writeFile(workbook, "Target_Updates_.xlsx");
    },
  },
};
</script>
<style lang="scss">
.ag-unselectable {
  -webkit-user-select: auto !important;
  -moz-user-select: auto !important;
  -ms-user-select: auto !important;
  user-select: auto !important;
}
</style>
