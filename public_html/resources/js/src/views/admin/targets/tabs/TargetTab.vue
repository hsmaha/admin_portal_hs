<template>
  <div id="ag-grid-demo">
    <send-office-location />
    <move-to-visa-center-dialog
      :is-move-visa-center-active="isMoveVisaCenterActive"
      :enquiry-id="enquiryId"
      @close="closeMoveVisaCenter()"
      @enquiries-refresh="fetchEnquiries"
    />
    <filters
      :status-disabled="false"
      title="Target Filters"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <edit-target
      :is-target-active="isEditTargetActive"
      :target="targetData"
      :enquiry="enquiryData"
      @enquiries-refresh="fetchEnquiries"
      @close="isEditTargetActive = false"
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
const sourceGetter = function (params) {
  if (params.data.social_source) {
    return params.data.social_source;
  } else if (params.data.source_of_visit) {
    return params.data.source_of_visit;
  } else {
    return null;
  }
};
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import ExportExcel from "../../ExportExcel";
import CellRendererActions from "./../cell-renderer/CellRendererActions";
import CellRendererCounselor from "./../cell-renderer/CellRendererCounselor";
import CellRendererTargetStatus from "./../cell-renderer/CellRendererTargetStatus";
import SendOfficeLocation from "./../../all-enquiries/SendOfficeLocation";
import AddEnquiryDialog from "./../dialogs/AddEnquiryDialog";
import MoveToVisaCenterDialog from "./../dialogs/MoveToVisaCenterDialog";
import CellRendererTargetStatusSelection from "../cell-renderer/CellRendererTargetStatusSelection.vue";
import Filters from "./../Filters.vue";
import EditTarget from "../dialogs/EditTarget.vue";
import CellRendererTargetUpdate from "../cell-renderer/CellRendererTargetUpdate.vue";
import CellRendererUpdate from "../cell-renderer/CellRendererUpdate";
import InterviewPrepCellRenderer from "../cell-renderer/InterviewPrepCellRenderer";
export default {
  components: {
    AgGridVue,
    ExportExcel,
    EditTarget,
    AddEnquiryDialog,
    SendOfficeLocation,
    MoveToVisaCenterDialog,
    Filters,
  },
  data() {
    return {
      enquiryId: null,
      targetData: null,
      enquiryData: null,
      isMoveVisaCenterActive: false,
      isEditTargetActive: false,
      headerTitle: [
        "ID",
        "Name",
        "Counselor",
        "Mobile",
        "Target Name",
        "Intake Year",
        "Intake Month",
        "Status",
        "Region",
        "Fees Collected",
        "Total Fees",
        "Social Source",
        "DateTime",
      ],
      headerVal: [
        "id",
        "name",
        "user.name",
        "mobile_number",
        "target_enquiry.target.title",
        "target_enquiry.intake_year",
        "target_enquiry.intake_month_name",
        "target_status",
        "province.name",
        "payments_sum_amount",
        "total_fees",
        "social_source",
        "created_at",
      ],
      filterInitial: {
        process_status: "target",
        is_target_leads: true,
      },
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
          headerName: "Status",
          width: 160,
          cellRendererFramework: Vue.extend(CellRendererTargetStatus),
        },
        {
          headerName: "Region",
          width: 150,
          valueGetter: regionGetter,
        },
        {
          headerName: "Counselor",
          cellRendererFramework: Vue.extend(CellRendererCounselor),
          width: 200,
        },
        {
          headerName: "Updates",
          width: 140,
          cellRendererFramework: Vue.extend(CellRendererUpdate),
        },
        {
          headerName: "Social Source",
          field: "social_source",
          valueGetter: sourceGetter,
          width: 160,
        },

        { headerName: "Date", field: "created_at" },
        {
          headerName: "Payment Date",
          width: 140,
          field: "payment_date",
        },
        {
          headerName: "Attachment",
          width: 140,
          cellRendererFramework: Vue.extend(CellRendererTargetUpdate),
        },
        {
          headerName: "Select Status",
          cellRendererFramework: Vue.extend(CellRendererTargetStatusSelection),
        },
        { headerName: "Mobile", field: "mobile_number", width: 160 },
        {
          headerName: "Target Name",
          field: "target_enquiry.target.title",
          width: 100,
        },
        {
          headerName: "Fees Collected",
          field: "payments_sum_amount",
          width: 120,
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
          headerName: "Interview Prep",
          width: 200,
          cellRendererFramework: Vue.extend(InterviewPrepCellRenderer),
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
    this.$root.$on("target-fil", () => {
      this.filterUpdate();
    });
    this.$root.$on("targettab-status", () => {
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
    filterUpdate(filterQuery) {
      console.log("fil chala");
      this.filter = Object.assign({
        ...this.filterInitial,
        ...filterQuery,
      });
      this.fetchEnquiries();
    },
    closeMoveVisaCenter() {
      this.isMoveVisaCenterActive = false;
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
          console.log("response is here", response.data);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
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
      const userPermissions = JSON.parse(localStorage.getItem("permissions")) || [];

      const user = JSON.parse(localStorage.getItem("admin_user"));
      if (userPermissions.includes("grand_target_leads_view")) {
        this.filter = {
          grant_permission: "grand_leads_view",
          ...this.filter,
        };
      } else if (userPermissions.includes("region_target_leads_view")) {
        this.filter = {
          region: user.region,
          ...this.filter,
        };
      } else if (userPermissions.includes("branch_target_leads_view")) {
        this.filter = {
          branch: user.branch,
          grant_permission: "branch_leads_view",
          ...this.filter,
        };
      } else if (userPermissions.includes("user_target_leads_view")) {
        this.filter = {
          grant_permission: "user_leads_view",
          user_id: user.id,
          ...this.filter,
        };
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
