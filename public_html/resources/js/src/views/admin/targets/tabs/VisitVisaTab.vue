<template>
  <div id="ag-grid-demo">
    <send-office-location />
    <filters
      title="Visit Visa Filters"
      :status-disabled="true"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <move-to-visa-center-dialog
      :is-move-visa-center-active="isMoveVisaCenterActive"
      :enquiry-id="enquiryId"
      @close="closeMoveVisaCenter()"
      @enquiries-refresh="fetchEnquiries"
    />
    <div v-permission="'enqueries_leads_view'" class="vx-row">
      <div class="vx-col md:w-1/3 w-full mb-3 mt-4">
        <add-enquiry-dialog @target-enquiry-added="fetchEnquiries" />
      </div>
    </div>
    <vx-card v-permission="'target_enqueries'">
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
    <not-authorized v-permission:unless="'target_enqueries'" />
  </div>
</template>

<script>
const regionGetter = function (params) {
  if (params.data.province_id && params.data.province) {
    return params.data.province.name;
  } else if (params.data.location) {
    return params.data.location;
  } else {
    return null;
  }
};
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import CellRendererActions from "./../cell-renderer/CellRendererActions";
import CellRendererCounselor from "./../cell-renderer/CellRendererCounselor";
import CellRendererTargetStatusSelection from "./../cell-renderer/CellRendererTargetStatusSelection";
import CellRendererTargetStatus from "./../cell-renderer/CellRendererTargetStatus";
import ExportExcel from "../../ExportExcel";
import SendOfficeLocation from "./../../all-enquiries/SendOfficeLocation";
import AddEnquiryDialog from "./../dialogs/AddEnquiryDialog";
import Filters from "./../Filters.vue";
import MoveToVisaCenterDialog from "./../dialogs/MoveToVisaCenterDialog";

export default {
  components: {
    AgGridVue,
    ExportExcel,
    SendOfficeLocation,
    AddEnquiryDialog,
    Filters,
    MoveToVisaCenterDialog,
  },
  data() {
    return {
      enquiryId: null,
      isMoveVisaCenterActive: false,
      headerTitle: [
        "Name",
        "Counselor",
        "Email",
        "Mobile",
        "Fees Collected",
        "Target Name",
        "Intake Year",
        "Intake Month",
        "Status",
        "Study Destination",
        "Last Qualification",
        "Year Of Completion",
        "IELTS",
        "Sponsor",
        "Region",
        "Source of Visit",
        "Social Source",
        "Total Fees",
        "DateTime",
      ],
      headerVal: [
        "name",
        "user.name",
        "email",
        "mobile_number",
        "payments_sum_amount",
        "target_enquiry.target.title",
        "target_enquiry.intake_year",
        "target_enquiry.intake_month_name",
        "target_status",
        "study_destination",
        "last_qualification",
        "year_completion",
        "is_done_ielts",
        "study_sponsor",
        "province.name",
        "source_of_visit",
        "social_source",
        "total_fees",
        "created_at",
      ],
      filterInitial: {
        process_status: "target",
        target_status: "Visit Visa",
      },
      filter: {},
      enquiries: [],
      searchQuery: "",
      gridOptions: {
        rowHeight: 40,
        headerHeight: 40,
        onGridReady: (params) => {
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
          width: 80,
          cellRendererFramework: Vue.extend(CellRendererActions),
        },
        { headerName: "ID", field: "id", width: 110 },
        { headerName: "Name", field: "name", width: 160 },
        {
          headerName: "Region",
          width: 100,
          valueGetter: regionGetter,
        },
        { headerName: "Mobile", field: "mobile_number", width: 160 },
        {
          headerName: "Fees Collected",
          field: "payments_sum_amount",
          width: 120,
        },
        {
          headerName: "Agent Name",
          field: "latest_application.agent_details",
          width: 160,
        },
        {
          headerName: "Counselor",
          cellRendererFramework: Vue.extend(CellRendererCounselor),
          width: 140,
          cellRendererParams: {
            counselors: JSON.parse(localStorage.getItem("counselors")),
          },
        },
        {
          headerName: "Status",
          width: 160,
          cellRendererFramework: Vue.extend(CellRendererTargetStatus),
        },
        {
          headerName: "Target Name",
          field: "target_enquiry.target.title",
          width: 100,
        },
        {
          headerName: "Intake Year",
          field: "target_enquiry.intake_year",
          width: 100,
        },
        {
          headerName: "Intake Month",
          width: 140,
          field: "target_enquiry.intake_month_name",
        },
        { headerName: "Email", width: 140, field: "email" },
        {
          headerName: "Select Status",
          cellRendererFramework: Vue.extend(CellRendererTargetStatusSelection),
        },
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
  mounted() {
    this.initialQueryString();
    this.$root.$on("target-status", () => {
      this.initialQueryString();
    });
    this.$root.$on("enquiry-move-center", (obj) => {
      this.isMoveVisaCenterActive = true;
      this.enquiryId = obj;
    });
    this.gridApi = this.gridOptions.api;
  },
  methods: {
    filterUpdate(filterQuery) {
      this.filter = Object.assign({
        ...this.filterInitial,
        ...filterQuery,
      });
      this.fetchEnquiries();
    },
    fetchEnquiries() {
      this.$vs.loading({
        scale: 0.9,
      });

      const queryString = this.$helpers.convertObjectToQueryString(this.filter);
      axios
        .get(`/api/admin/target-enquiries?${queryString}`)
        .then((response) => {
          this.enquiries = response.data;
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    closeMoveVisaCenter() {
      this.isMoveVisaCenterActive = false;
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    resetColFilters() {
      this.gridApi.onFilterChanged();
      this.initialQueryString();
    },
    initialQueryString() {
      this.filter = { ...this.filterInitial };
      const role = JSON.parse(localStorage.getItem("roles"))[0];
      const user = JSON.parse(localStorage.getItem("admin_user"));
      if (["Administrator", "Senior Operations Manager"].includes(role)) {
        //    this.filter = this.fiter;
      } else if (["SubAdmin", "Branch Manager", "Operations Manager"].includes(role)) {
        this.filter.region = user.region;
      } else {
        this.filter.user_id = user.id;
      }
      if (this.$route.params.eventId) {
        this.filter.event_id = this.$route.params.eventId;
      }
      this.fetchEnquiries();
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
