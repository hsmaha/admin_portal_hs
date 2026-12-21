<template>
  <div id="ag-grid-demo">
    <move-to-target
      :is-target-active="isTargetActive"
      :enquiry="enquiry"
      @enquiries-refresh="fetchEnquiries"
      @close="closeMoveTarget()"
    />
    <vx-card
      ref="filterCard"
      v-permission="'enqueries_leads_view'"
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
            v-model="socialFilter"
            class="w-full select-large"
            placeholder="Select Social Source"
            autocomplete
          >
            <vs-select-item
              v-for="(social_source, index) in socialSources"
              :key="index"
              :value="social_source.value"
              :text="social_source.key"
              class="w-full"
            />
          </vs-select>
        </div>
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <vs-select
            v-model="regionFilter"
            class="w-full select-large"
            placeholder="Select Region"
            autocomplete
          >
            <vs-select-item
              v-for="(province, index) in provinces"
              :key="index"
              :value="province.name"
              :text="province.name"
              class="w-full"
            />
          </vs-select>
        </div>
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
            v-model="date"
            :config="pickerConfig"
            class="w-full"
            label="Date"
            placeholder="Date"
            @on-change="filterDateRangeEnquiries"
          />
        </div>
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <vs-select
            v-model="statusFilter"
            class="w-full select-large"
            placeholder="Select Status"
            autocomplete
          >
            <vs-select-item
              v-for="(status, index) in statuses"
              :key="index"
              :value="status"
              :text="status"
              class="w-full"
            />
          </vs-select>
        </div>
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <vs-button @click="resetColFilters()"> Reset </vs-button>
        </div>
      </div>
    </vx-card>
    <div v-permission="'enqueries_leads_view'" class="vx-row">
      <div class="vx-col md:w-1/3 w-full mb-3 mt-4">
        <add-enquiry-dialog
          :provinces="provinces"
          process-status="None"
          @enquiry-added="fetchEnquiries"
        />
      </div>
    </div>
    <vx-card v-permission="'enqueries_leads_view'">
      <!-- TABLE ACTION ROW -->
      <div class="flex flex-wrap justify-between items-center">
        <!-- ITEMS PER PAGE -->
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
                of {{ totalRows }}
              </span>

              <feather-icon icon="ChevronDownIcon" svg-classes="h-4 w-4" />
            </div>
            <vs-dropdown-menu>
              <vs-dropdown-item @click="setPageSize(10)">
                <span>10</span>
              </vs-dropdown-item>
              <vs-dropdown-item @click="setPageSize(20)">
                <span>20</span>
              </vs-dropdown-item>
              <vs-dropdown-item @click="setPageSize(25)">
                <span>25</span>
              </vs-dropdown-item>
              <vs-dropdown-item @click="setPageSize(30)">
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
            :data="enquiries"
            :header-val="headerVal"
            :header-title="headerTitle"
          />
        </div>
      </div>
      <ag-grid-vue
        ref="agGridTable"
        @first-data-rendered="onFirstDataRendered"
        :components="components"
        :grid-options="gridOptions"
        class="ag-theme-material w-100 my-4 ag-grid-table"
        :column-defs="columnDefs"
        :default-col-def="defaultColDef"
        :row-data="enquiries"
        col-resize-default="shift"
        :animate-rows="true"
        :row-selection="rowSelection"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />
      <vs-pagination v-model="currentPage" :total="totalPages" @change="onPageChanged" />
    </vx-card>
    <not-authorized v-permission:unless="'enqueries_leads_view'" />
  </div>
</template>

<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import TrashCellRendererActions from "./cell-renderer/TrashCellRendererActions";
import CellRendererSelection from "./cell-renderer/CellRendererSelection";
import CellRendererStatusSelection from "./cell-renderer/CellRendererStatusSelection";
import CellRendererStatus from "./cell-renderer/CellRendererStatus";
import ExportExcel from "../ExportExcel";
import MoveToTarget from "./dialogs/MoveToTarget.vue";
import AddEnquiryDialog from "./../enquiries/AddEnquiryDialog";
import moment from "moment";
import { Statuses } from "../includes/LeadStatuses.js";
import { SocialSources } from "../includes/SocialSources.js";

export default {
  components: {
    AgGridVue,
    TrashCellRendererActions,
    CellRendererSelection,
    CellRendererStatusSelection,
    CellRendererStatus,
    ExportExcel,
    flatPickr,
    AddEnquiryDialog,
    MoveToTarget,
  },
  data() {
    return {
      isTargetActive: false,
      enquiry: null,
      socialFilter: {},
      regionFilter: {},
      counselorFilter: {},
      statusFilter: {},
      socialSources: SocialSources,
      statuses: Statuses,
      rowSelection: null,
      provinces: [],
      date: null,
      pickerConfig: {
        mode: "range",
        dateFormat: "Y-m-d",
      },
      headerTitle: [
        "ID",
        "First Name",
        "Last Name",
        "Counselor",
        "Email",
        "Mobile",
        "Study Destination",
        "Last Qualification",
        "Year Of Completion",
        "IELTS",
        "Sponsor",
        "Region",
        "Source of Visit",
        "Social Source",
        "DateTime",
      ],
      headerVal: [
        "id",
        "first_name",
        "last_name",
        "user.name",
        "email",
        "mobile_number",
        "study_destination",
        "last_qualification",
        "year_completion",
        "is_done_ielts",
        "study_sponsor",
        "province.name",
        "source_of_visit",
        "social_source",
        "created_at",
      ],
      initialQuery: {
        process_status: "trashed",
      },
      counselorQuery: null,
      enquiries: [],
      counselors: [],
      queryString: null,
      searchQuery: "",
      currentPage: 1,
      paginationPageSize: 30,
      totalRows: 0,
      totalPages: 0,
      gridOptions: {
        rowHeight: 40,
        headerHeight: 40,
        onGridReady(params) {
          this.gridApi = params.api;
          this.gridColumnApi = params.columnApi;
          params.api.sizeColumnsToFit();
        },
      },
      gridApi: null,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true,
      },
      columnDefs: [
        { headerName: "ID", field: "id" },
        { headerName: "First Name", field: "first_name" },
        { headerName: "Last Name", field: "last_name" },
        { headerName: "Region", field: "province.name" },
        { headerName: "Social Source", field: "social_source" },
        { headerName: "Mobile", field: "mobile_number" },
        { headerName: "DateTime", field: "created_at" },
        {
          headerName: "Counselor",
          field: "select",
          cellRendererFramework: Vue.extend(CellRendererSelection),
        },
        {
          headerName: "Select Status",
          field: "status",
          cellRendererFramework: Vue.extend(CellRendererStatusSelection),
        },
        {
          headerName: "Status",
          field: "status",
          width: 130,
          cellRendererFramework: Vue.extend(CellRendererStatus),
        },
        {
          headerName: "Actions",
          field: "actions",
          cellRendererFramework: Vue.extend(TrashCellRendererActions),
        },
      ],
      components: {},
    };
  },
  computed: {},
  watch: {
    socialFilter(social_source) {
      this.queryString = { ...this.queryString, social_source };
      this.filterFetchEnquiries();
    },
    counselorFilter(counselorId) {
      this.queryString = { ...this.queryString, user_id: counselorId };
      this.filterFetchEnquiries();
    },
    regionFilter(region) {
      this.queryString = { ...this.queryString, region };
      this.filterFetchEnquiries();
    },
    statusFilter(status) {
      this.queryString = { ...this.queryString, lead_status: status };
      this.filterFetchEnquiries();
    },
  },
  mounted() {
    this.rowSelection = "multiple";
    this.initialQueryString();

    this.$root.$on("status", () => {
      if (!this.queryString) {
        this.initialQueryString();
      }
      this.fetchEnquiries();
    });

    this.fetchProvinces();
    this.counselors = this.$store.state.activeCounselors;
    this.gridApi = this.gridOptions.api;

    this.$root.$on("target-move", (obj) => {
      this.isTargetActive = true;
      this.enquiry = obj;
    });
  },
  methods: {
    closeMoveTarget() {
      this.isTargetActive = false;
    },
    filterFetchEnquiries() {
      this.fetchEnquiries();
    },
    setPageSize(size) {
      this.paginationPageSize = size;
      this.currentPage = 1;
      this.fetchEnquiries();
    },
    onPageChanged(newPage) {
      this.currentPage = newPage;
      this.fetchEnquiries();
    },
    onFirstDataRendered(params) {
      this.gridApi.refreshCells();
    },
    fetchEnquiries() {
      this.$vs.loading({
        scale: 0.9,
      });
      const queryString = this.$helpers.convertObjectToQueryString({
        ...this.queryString,
        page: this.currentPage,
        per_page: this.paginationPageSize,
        search: this.searchQuery,
      });
      axios
        .get(`/api/admin/enquires?${queryString}`)
        .then((response) => {
          // this.enquiries = response.data;
          this.enquiries = response.data.data;
          this.totalRows = response.data.total;
          this.totalPages = response.data.last_page;

          this.gridApi.setRowData(this.enquiries);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchProvinces() {
      axios
        .get(route("admin.provinces"))
        .then((response) => {
          this.provinces = response.data;
        })
        .finally(() => {});
    },

    updateSearchQuery(val) {
      this.searchQuery = val;
      this.currentPage = 1;
      this.fetchEnquiries();
    },
    setColumnFilter(column, val) {
      const filter = this.gridApi.getFilterInstance(column);
      let modelObj = null;
      if (val !== "all" || val != "") {
        modelObj = { type: "equals", filter: val };
      }
      filter.setModel(modelObj);
      this.gridApi.onFilterChanged();
    },
    resetColFilters() {
      this.$refs.filterCard.removeRefreshAnimation();
      this.socialFilter = null;
      this.regionFilter = null;
      this.counselorFilter = null;
      this.statusFilter = null;
      this.date = null;
      this.queryString = null;
      this.currentPage = 1;
      this.initialQueryString();
    },
    filterDateRangeEnquiries(date) {
      if (date.length > 1) {
        const start_date = moment(date[0]).format("MM/DD/YYYY");
        const end_date = moment(date[1]).format("MM/DD/YYYY");
        this.queryString = this.$helpers.convertObjectToQueryString({
          start_date,
          end_date,
        });
        this.fetchEnquiries();
      }
    },
    initialQueryString() {
      const userPermissions = JSON.parse(localStorage.getItem("permissions")) || [];
      // $grand_permission = userPermissions.includes("grand_leads_view");
      // console.log(userPermissions, "user");

      // console.log(userPermissions.includes("grand_leads_view"), "vieww");

      const role = JSON.parse(localStorage.getItem("roles"))[0];
      const user = JSON.parse(localStorage.getItem("admin_user"));
      // if (["SubAdmin", "Administrator", "Senior Operations Manager"].includes(role)) {
      if (userPermissions.includes("grand_leads_view")) {
        this.queryString = {
          grant_permission: "grand_leads_view",
          ...this.initialQuery,
          ...this.queryString,
        };
      } else if (userPermissions.includes("region_leads_view")) {
        this.queryString = {
          region: user.region,
          ...this.initialQuery,
          ...this.queryString,
        };
      } else if (userPermissions.includes("branch_leads_view")) {
        this.queryString = {
          branch: user.branch,
          // user_id: user.id,
          grant_permission: "branch_leads_view",
          ...this.initialQuery,
          ...this.queryString,
        };
        // } else if (["Call Representative"].includes(role)) {
        //   this.queryString = {
        //     ...this.initialQuery,
        //     lead_status: "Open",
        //   };
        // } else if (user.id == 16) {
        //   console.log("user chala");
        //   const startDate = moment("2024-03-01"); // Start date is June 1, 2024
        //   const start_date = startDate.format("MMM Do, YYYY");

        //   const currentDate = moment(); // Current date
        //   const end_date = currentDate.format("MMM Do, YYYY");
        //   this.queryString = {
        //     ...this.initialQuery,
        //     start_date,
        //     end_date,
        //   };
      } else if (userPermissions.includes("user_leads_view")) {
        this.queryString = {
          user_id: user.id,
          ...this.initialQuery,
          ...this.queryString,
        };
      } else {
        // If no permissions match, ensure no query string is generated
        this.queryString = null;
      }

      // Proceed to fetch enquiries if queryString is not null
      if (this.queryString) {
        this.filterFetchEnquiries();
      } else {
        console.log("No permissions available. Query string not generated.");
      }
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
