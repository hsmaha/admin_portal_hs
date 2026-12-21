<template>
  <div id="ag-grid-demo">
    <filters
      title="Visa Granted Filters"
      :status-disabled="true"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <move-to-target
      :is-target-active="isTargetActive"
      :enquiry="enquiry"
      @enquiries-refresh="fetchEnquiries"
      @close="closeMoveTarget()"
    />
    <edit-record-dialog @enquiries-refresh="fetchEnquiries" />
    <edit-visa-granted-dialog />
    <vx-card v-permission="'target_enqueries'">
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
            v-permission="'visacenter_leads'"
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
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import CellRendererVisaGrantedActions from "./../cell-renderer/CellRendererVisaGrantedActions";
import CellRendererCounselor from "./../cell-renderer/CellRendererCounselor";
import CellRendererVisaStatusSelection from "./../cell-renderer/CellRendererVisaStatusSelection";
import CellRendererVisaStatus from "./../cell-renderer/CellRendererVisaStatus";
import CellRendererComStatus from "../cell-renderer/CellRendererComStatus";
import EditVisaGrantedDialog from "../dialogs/EditVisaGrantedDialog.vue";
import EditRecordDialog from "../dialogs/EditRecordDialog";
import ExportExcel from "../../ExportExcel";
import Filters from "./../Filters.vue";
import MoveToTarget from "./../../all-enquiries/dialogs/MoveToTarget.vue";
const regionGetter = function (params) {
  if (params.data.province_id) {
    return params.data.province.name;
  } else if (params.data.location) {
    return params.data.location;
  } else {
    return null;
  }
};
const duePaymentGetter = function (params) {
  if (params.data.is_payment_cleared) {
    return "Cleared";
  } else {
    if (params.data.payments_sum_amount) {
      const remainingAmount = params.data.total_fees - params.data.payments_sum_amount;
      if (remainingAmount == 0) {
        return "Cleared";
      } else {
        return remainingAmount;
      }
    } else {
      return "No Payment";
    }
  }
};
const UniversityGetter = function (params) {
  if (params.data.university_id === 202) {
    return params.data.other_university;
  } else {
    return params.data.university.title;
  }
};
export default {
  components: {
    AgGridVue,
    ExportExcel,
    EditVisaGrantedDialog,
    Filters,
    MoveToTarget,
    EditRecordDialog,
  },
  data() {
    return {
      headerTitle: [
        "ID",
        "Name",
        "Counselor",
        "Email",
        "Mobile",
        "Due Payment",
        "Collected Fees",
        "Total Fees",
        "Target Name",
        "Intake Year",
        "Intake Month",
        "Visa Status",
        "Country",
        "Pathways",
        "Student ID",
        "Passport Number",
        "Date Of Birth",
        "Program",
        "Program Study",
        "Region",
        "Social Source",
        "DateTime",
      ],
      headerVal: [
        "id",
        "name",
        "user.name",
        "email",
        "mobile_number",
        "dues_status",
        "total_fees_collected",
        "total_fees",
        "target_enquiry.target.title",
        "target_enquiry.intake_year",
        "target_enquiry.intake_month_name",
        "visa_status",
        "country.name",
        "pathway",
        "student_id",
        "pasport_number",
        "date_of_birth",
        "program",
        "program_study",
        "province.name",
        "social_source",
        "created_at",
      ],
      enquiry: null,
      isTargetActive: false,
      filterInitial: {
        process_status: "visa-center",
        visa_status: "Visa Grant",
        user_id_not: 34,
      },
      filter: {},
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
          width: 80,
          cellRendererFramework: Vue.extend(CellRendererVisaGrantedActions),
        },
        { headerName: "ID", field: "id", width: 100 },
        { headerName: "Name", field: "name" },
        {
          headerName: "Counselor",
          field: "select",
          cellRendererFramework: Vue.extend(CellRendererCounselor),
          cellRendererParams: {
            counselors: JSON.parse(localStorage.getItem("counselors")),
          },
        },
        {
          headerName: "Counselor Commission",
          width: 120,
          cellRendererFramework: Vue.extend(CellRendererComStatus),
        },
        {
          headerName: "Commission Amount",
          width: 120,
          field: "commission_amount",
        },
        {
          headerName: "Due Payment",
          width: 150,
          field: "dues_status",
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

        {
          headerName: "Status",
          field: "visa_status",
          cellRendererFramework: Vue.extend(CellRendererVisaStatus),
        },
        { headerName: "Grant Date", field: "visa_date" },
        { headerName: "Created At", field: "created_at" },
        {
          headerName: "Region",
          width: 100,
          valueGetter: regionGetter,
        },
        { headerName: "Country", field: "country.name", width: 140 },
        { headerName: "Mobile", field: "mobile_number", width: 140 },
        { headerName: "Reference Number", field: "reference_number", width: 140 },
        { headerName: "University", valueGetter: UniversityGetter },
        { headerName: "Program", field: "program" },
        { headerName: "Program Study", field: "program_study" },
        { headerName: "Pathways", field: "pathway" },
        { headerName: "Student ID", field: "student_id" },
        { headerName: "Passport Number", field: "pasport_number" },
        { headerName: "Date Of Birth", field: "date_of_birth" },
        { headerName: "Collected Fees", field: "total_fees_collected" },
      ],
      components: {
        CellRendererComStatus,
      },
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
    this.$root.$on("visa-status", () => {
      this.initialQueryString();
    });
    this.$root.$on("target-move", (obj) => {
      this.isTargetActive = true;
      this.enquiry = obj;
    });
    this.gridApi = this.gridOptions.api;

    this.$root.$on("update-com", () => {
      this.fetchEnquiries();
      // this.initialQueryString();
    });
  },

  methods: {
    filterUpdate(filterQuery) {
      this.filter = { ...filterQuery, ...this.filterInitial };
      this.fetchEnquiries();
    },
    fetchEnquiries() {
      this.$vs.loading({
        scale: 0.9,
      });

      const queryString = this.$helpers.convertObjectToQueryString(this.filter);
      axios
        .get(`/api/admin/visa-center/enquiries?${queryString}`)
        .then((response) => {
          this.enquiries = response.data;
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
      // this.filter = { ...this.filterInitial };
      // const role = JSON.parse(localStorage.getItem("roles"))[0];
      // const user = JSON.parse(localStorage.getItem("admin_user"));
      // if (["SubAdmin", "Administrator", "Senior Operations Manager"].includes(role)) {
      //   //    this.filter = this.fiter;
      // } else if (["Branch Manager", "Operations Manager"].includes(role)) {
      //   this.filter.region = user.region;
      // } else {
      //   this.filter.user_id = user.id;
      // }
      // if (this.$route.params.eventId) {
      //   this.filter.event_id = this.$route.params.eventId;
      // }
      // this.fetchEnquiries();
      this.filter = { ...this.filterInitial };
      const userPermissions = JSON.parse(localStorage.getItem("permissions")) || [];

      const role = JSON.parse(localStorage.getItem("roles"))[0];
      const user = JSON.parse(localStorage.getItem("admin_user"));
      if (userPermissions.includes("grand_visa_leads_view")) {
        this.filter = {
          grant_permission: "grand_leads_view",
          ...this.filter,
        };
      } else if (userPermissions.includes("region_visa_leads_view")) {
        this.filter = {
          region: user.region,
          ...this.filter,
        };
      } else if (userPermissions.includes("branch_visa_leads_view")) {
        this.filter = {
          branch: user.branch,
          grant_permission: "branch_leads_view",
          ...this.filter,
        };
      } else if (userPermissions.includes("user_visa_leads_view")) {
        this.filter = {
          grant_permission: "user_leads_view",
          user_id: user.id,
          ...this.filter,
        };
      } else {
        this.filter = null;
      }
      if (this.filter) {
        this.fetchEnquiries();
      } else {
        console.log("No permissions available. Query string not generated.");
      }
    },
  },
};
</script>
