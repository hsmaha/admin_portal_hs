<template>
  <div id="ag-grid-demo">
    <filters
      title="Credit Card attendance Filters"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <div class="vx-row">
      <div class="vx-col md:w-1/6 mt-4">
        <import-dialog
          v-permission="'attendance_import'"
          @import-success="fetchattendance"
        />
      </div>

      <div class="vx-col md:w-1/6 mt-4">
        <manage-holidays-popup v-permission="'manage_holidays'" />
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
                  attendance.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : attendance.length
                }}
                of {{ attendance.length }}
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
        </div>
      </div>
      <ag-grid-vue
        ref="agGridTable"
        :components="components"
        :grid-options="gridOptions"
        class="ag-theme-material w-100 my-4 ag-grid-table"
        :column-defs="columnDefs"
        :default-col-def="defaultColDef"
        :row-data="attendance"
        :getRowClass="getRowClass"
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
import Filters from "./Filters.vue";
import ImageCellRenderer from "./ImageCellRenderer.vue";
import AbsentCellRenderer from "./AbsentCellRenderer.vue";
import ImportDialog from "./ImportDialog.vue";
import ManageHolidaysPopup from "./ManageHolidaysPopup.vue";
import ActionCellrenderer from "./cell-renderer/ActionCellrenderer";
import moment from "moment";
export default {
  components: {
    AgGridVue,
    Filters,
    ManageHolidaysPopup,
    ImportDialog,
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
        "Student Name",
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
        "enquiry.name",
        "payment.country.name",
        "enquiry.total_fees",
        "enquiry.payments_sum_amount",
        "incentive_month_year",
        "purpose",
        "created_at",
      ],
      countries: [],
      users: [],
      attendance: [],
      searchQuery: "",
      gridOptions: {
        rowHeight: 40,
        headerHeight: 40,
        onGridReady(params) {
          this.gridApi = params.api;
          this.gridColumnApi = params.columnApi;
          //   params.api.sizeColumnsToFit();
          //   this.$nextTick(() => {
          // this.columnApi.autoSizeAllColumns();
          // });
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
          cellRendererFramework: Vue.extend(ActionCellrenderer),
          width: 100,
        },
        {
          headerName: "Avatar",
          field: "user.avatar",
          cellRendererFramework: Vue.extend(ImageCellRenderer),
          width: 100,
        },

        { headerName: "ID", field: "attendance_machine_id", width: 100 },

        { headerName: "Name", field: "name", width: 150 },
        { headerName: "Date", field: "date", width: 200 },

        { headerName: "Day", field: "day", width: 150 },
        { headerName: "Check In", field: "check_in", width: 150 },

        { headerName: "Check Out", field: "check_out", width: 150 },
        { headerName: "Late", field: "late", width: 100 },
        {
          headerName: "Penalty",
          field: "penalty",
          width: 100,
        },
        { headerName: "Half Day", field: "half_days", width: 100 },

        { headerName: "Holiday", field: "holiday", width: 150 },
        {
          headerName: "Absent",
          field: "is_absent",
          cellRendererFramework: Vue.extend(AbsentCellRenderer),
          width: 100,
        },
        { headerName: "Justification", field: "justify_reason", width: 200 },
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
    this.gridApi = this.gridOptions.api;
    // this.fetchattendance()
    this.$root.$on("attendance-update", (obj) => {
      this.fetchattendance();
    });
  },
  methods: {
    getRowClass(params) {
      if (params.data.is_absent == 1) {
        return "highlight-row";
      } else if (params.data.late != null && params.data.late != "") {
        return "highlight-row1";
      }
      return null;
    },
    filterUpdate(filterQuery) {
      console.log("filter pehly", this.filter);

      this.filter = Object.assign({
        ...this.filter,
        ...filterQuery,
      });
      console.log("filter", this.filter);
      console.log("initialQuery", this.initialQuery);
      console.log("filterQuery", filterQuery);

      this.fetchattendance();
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
    fetchattendance() {
      this.$vs.loading({
        scale: 0.9,
      });
      const queryString = this.$helpers.convertObjectToQueryString(this.filter);
      axios
        .get(`/api/admin/attendance/logs?${queryString}`)
        .then((response) => {
          this.attendance = response.data.logs;
          // this.calculateTotal(response.data);
          console.log("test inc", this.attendance);
          // this.calculateTotalProfit(response.data)
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
        });
    },
    initialQueryString() {
      const userPermissions = JSON.parse(localStorage.getItem("permissions")) || [];

      // const date = moment().format("YYYY-MM-DD");
      const start_date = moment().startOf("month").format("YYYY-MM-DD");
      const end_date = moment().endOf("month").format("YYYY-MM-DD");
      const role = JSON.parse(localStorage.getItem("roles"))[0];
      const user = JSON.parse(localStorage.getItem("admin_user"));
      if (
        userPermissions.includes("attendance_view_all") ||
        ["Administrator", "SubAdmin", "Assistant Operations Manager"].includes(role)
      ) {
        this.counselorFilter = true;
        this.filter = {
          start_date,
          end_date,
          ...this.initialQuery,
        };
      } else {
        this.filter = {
          user_id: user.id,
          start_date,
          end_date,
          ...this.initialQuery,
        };
      }
      this.fetchattendance();
    },
    closeIncentiveEdit() {
      this.isIncentiveEditActive = false;
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    calculateTotal(attendance) {
      let totalIncentive = 0;
      attendance.forEach((incentive) => {
        totalIncentive += Number(incentive.amount);
      });
      this.totalIncentive = totalIncentive;
    },
    resetColFilters() {
      this.gridApi.onFilterChanged();
      this.filter = {};
      // this.fetchattendance()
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
.highlight-row {
  background-color: rgb(249, 147, 147);
}
.highlight-row1 {
  background-color: rgb(233, 233, 127);
}
</style>
