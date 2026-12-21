<template>
  <div id="ag-grid-demo">
    <filters
      :counselor-filter="counselorFilter"
      title="Credit Card incentives Filters"
      :users="users"
      :countries="countries"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <EditIncentiveDialog
      v-permission="'incentives_edit'"
      :users="users"
      :countries="countries"
      :is-incentive-edit-active="isIncentiveEditActive"
      :edit-incentive-data="editIncentiveData"
      @close="closeIncentiveEdit()"
      @incentive-saved="fetchIncentives()"
    />
    <div class="vx-row">
      <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
        <AddIncentiveDialog
          v-permission="'incentives_add'"
          :users="users"
          :countries="countries"
          @incentive-saved="fetchIncentives()"
        />
      </div>
      <div
        v-permission="'total_incentive'"
        class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4"
      >
        <h3>Total : {{ totalIncentive | currency }}</h3>
      </div>
    </div>
    <vx-card class="mt-3">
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
                  incentives.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : incentives.length
                }}
                of {{ incentives.length }}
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
            v-permission="'incentives_exports'"
            :data="incentives"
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
        :row-data="incentives"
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
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../../ExportExcel";
import AddIncentiveDialog from "../dialogs/AddIncentiveDialog";
import EditIncentiveDialog from "../dialogs/EditIncentiveDialog";
import CellRendererActions from "../cell-renderer/CellRendererActions";
import CellRendererStatus from "../cell-renderer/CellRendererStatus";
import Filters from "./Filters.vue";
import IncentiveStatus from "../cell-renderer/IncentiveStatus.vue";
import RefundStatus from "../cell-renderer/RefundStatus";

// import ImagePopup from "./cell-renderer/ImagePopup.vue";
const assignedGetter = function (params) {
  if (params.data.enquiry && params.data.enquiry.is_agent_enquiry) {
    return params.data.enquiry.agent_details;
  } else if (
    params.data.enquiry &&
    !params.data.enquiry.is_agent_enquiry &&
    params.data.enquiry.user
  ) {
    return params.data.enquiry.user.name;
  }
};
const studentGetter = function (params) {
  if (params.data.enquiry) {
    return params.data.enquiry.name;
  } else {
    return "";
  }
};
export default {
  components: {
    AgGridVue,
    ExportExcel,
    AddIncentiveDialog,
    EditIncentiveDialog,
    Filters,
    RefundStatus,
  },
  data() {
    return {
      editIncentiveData: null,
      isIncentiveEditActive: false,
      counselorFilter: false,
      totalIncentive: 0,
      headerTitle: [
        "ID",
        "Requested By",
        "Amount",
        "Incentive Type",
        "Student ID",
        "Student Name",
        "Counselor",
        "Country",
        "Booking Amount",
        "Total Received",
        "Incentive MonthYear",
        "Purpose",
        "Created At",
      ],
      headerVal: [
        "id",
        "user.name",
        "amount",
        "type",
        "enquiry_id",
        "enquiry.name",
        "user.name",
        "payment.country.name",
        "enquiry.total_fees",
        "enquiry.payments_sum_amount",
        "incentive_month_year",
        "purpose",
        "created_at",
      ],
      countries: [],
      users: [],
      incentives: [],
      searchQuery: "",
      gridOptions: {
        rowHeight: 40,
        headerHeight: 40,
        onGridReady(params) {
          this.gridApi = params.api;
          this.gridColumnApi = params.columnApi;
          params.api.sizeColumnsToFit();
        },
      },
      filter: {},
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
          width: 120,
          cellRendererFramework: Vue.extend(CellRendererActions),
        },
        { headerName: "ID", field: "id", width: 90 },
        // {
        //   headerName: "Status",
        //   field: "img",
        //   width: 120,
        //   cellRendererFramework: Vue.extend(ImagePopup),
        // },
        { headerName: "Requested By", field: "user.name", width: 160 },
        { headerName: "Amount", field: "amount", width: 120 },
        {
          headerName: "Status",
          field: "status",
          cellRendererFramework: Vue.extend(IncentiveStatus),
        },
        { headerName: "Incentive Type", field: "type", width: 200 },
        { headerName: "Incentive Month Year", field: "incentive_month_year", width: 200 },
        { headerName: "Student ID", width: 120, field: "enquiry_id" },

        { headerName: "Student Name", width: 120, valueGetter: studentGetter },
        {
          headerName: "Counselor Assigned",
          field: "counselor",
          valueGetter: assignedGetter,
          width: 180,
        },
        { headerName: "Adjustement reason", field: "adjust_desc", width: 200 },
        { headerName: "Adjusted Amount", field: "adj_amt", width: 200 },
        {
          headerName: "Country",
          width: 120,
          field: "payment.country.name",
        },
        // {
        //   headerName: "Status",
        //   width: 120,
        //   cellRendererFramework: Vue.extend(CellRendererStatus),
        // },
        { headerName: "Purpose", field: "purpose", width: 280 },
        {
          headerName: "Refund Status",
          field: "refund_status",
          width: 280,
          cellRendererFramework: Vue.extend(RefundStatus),
        },
        { headerName: "Created At", field: "created_at", width: 150 },
      ],
      components: {
        CellRendererActions,
        CellRendererStatus,
      },
    };
  },
  computed: {
    paginationPageSize() {
      if (this.gridApi) return this.gridApi.paginationGetPageSize();
      else return 20;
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
    this.gridApi = this.gridOptions.api;
    // this.fetchIncentives()
    this.fetchCountries();
    this.fetchUsers();
    this.$root.$on("edit-incentive", (obj) => {
      this.isIncentiveEditActive = true;
      this.editIncentiveData = obj;
    });

    this.$root.$on("refund-claim", (obj) => {
      console.log("chala inc");
      this.initialQueryString();
    });
  },
  methods: {
    filterUpdate(filterQuery) {
      console.log("filter pehly", this.filter);

      this.filter = Object.assign({
        ...this.filter,
        ...filterQuery,
      });
      console.log("filter", this.filter);
      console.log("initialQuery", this.initialQuery);
      console.log("filterQuery", filterQuery);

      this.fetchIncentives();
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
    fetchUsers() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.users.index"), { 
          params: {
            status: 1,
          },
        })
        .then((response) => {
          this.users = response.data;
          this.$vs.loading.close();
        });
    },
    fetchIncentives() {
      this.$vs.loading({
        scale: 0.9,
      });
      const queryString = this.$helpers.convertObjectToQueryString(this.filter);
      axios
        .get(`/api/admin/incentive?${queryString}`)
        .then((response) => {
          this.incentives = response.data;
          this.calculateTotal(response.data);
          console.log("test inc", this.incentives);
          // this.calculateTotalProfit(response.data)
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
        });
    },
    initialQueryString() {
      const role = JSON.parse(localStorage.getItem("roles"))[0];
      const user = JSON.parse(localStorage.getItem("admin_user"));
      if (["Administrator", "SubAdmin", "Assistant Operations Manager"].includes(role)) {
        this.counselorFilter = true;
        this.filter = {
          ...this.initialQuery,
        };
      } else {
        this.filter = {
          user_id: user.id,
          ...this.initialQuery,
        };
      }
      this.fetchIncentives();
    },
    closeIncentiveEdit() {
      this.isIncentiveEditActive = false;
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    calculateTotal(incentives) {
      let totalIncentive = 0;
      incentives.forEach((incentive) => {
        totalIncentive += Number(incentive.amount);
      });
      this.totalIncentive = totalIncentive;
    },
    resetColFilters() {
      this.gridApi.onFilterChanged();
      this.filter = {};
      // this.fetchIncentives()
      this.initialQueryString();
      // this.removeQueryStrigs()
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
