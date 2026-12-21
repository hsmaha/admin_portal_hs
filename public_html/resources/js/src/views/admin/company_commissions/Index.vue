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
    <!-- <EditIncentiveDialog
      v-permission="'incentives_edit'"
      :users="users"
      :countries="countries"
      :is-incentive-edit-active="isIncentiveEditActive"
      :edit-incentive-data="editIncentiveData"
      @close="closeIncentiveEdit()"
      @incentive-saved="fetchStaffCom()"
    /> -->
    <!-- <AddIncentiveDialog
      v-permission="'incentives_add'"
      :users="users"
      :countries="countries"
      @incentive-saved="fetchStaffCom()"
    /> -->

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
import ExportExcel from "../ExportExcel";
// import AddIncentiveDialog from "./dialogs/AddIncentiveDialog";
// import EditIncentiveDialog from "./dialogs/EditIncentiveDialog";
import CellRendererActions from "./cell-renderer/CellRendererActions";
import CellRendererStatus from "./cell-renderer/CellRendererStatus";
import Filters from "./Filters";
import CellRendererVisaStatus from "./cell-renderer/CellRendererVisaStatus";
import CellRendererCom from "./cell-renderer/CellRendererCom";
// import ImagePopup from "./cell-renderer/ImagePopup.vue";

export default {
  components: {
    CellRendererVisaStatus,
    AgGridVue,
    ExportExcel,
    Filters,
  },
  data() {
    return {
      editIncentiveData: null,
      isIncentiveEditActive: false,
      counselorFilter: false,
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
        "country.name",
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
        { headerName: "ID", field: "id", width: 100 },
        { headerName: "Name", field: "name" },
        {
          headerName: "Counselor",
          field: "user.name",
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
          headerName: "Commission",
          field: "commission_amount",
          cellRendererFramework: Vue.extend(CellRendererCom),
          width: 280,
        },
        {
          headerName: "Status",
          field: "visa_status",
          cellRendererFramework: Vue.extend(CellRendererVisaStatus),
        },
        { headerName: "Created At", field: "created_at" },

        { headerName: "Country", field: "country.name", width: 140 },
        { headerName: "University", field: "university.title" },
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
    // this.fetchStaffCom()
    this.fetchCountries();
    this.fetchUsers();
    this.$root.$on("updated-commission", (obj) => {
      console.log("chalgayafinaly");
      this.fetchStaffCom();
    });
  },
  methods: {
    filterUpdate(filterQuery) {
      this.filter = Object.assign({
        ...filterQuery,
      });
      this.fetchStaffCom();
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
    fetchStaffCom() {
      this.$vs.loading({
        scale: 0.9,
      });
      const queryString = this.$helpers.convertObjectToQueryString(this.filter);
      axios
        .get(`/api/admin/staff_commission?${queryString}`)
        .then((response) => {
          this.incentives = response.data;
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
      if (["Administrator", "SubAdmin"].includes(role)) {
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
      this.fetchStaffCom();
    },
    closeIncentiveEdit() {
      this.isIncentiveEditActive = false;
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    resetColFilters() {
      this.gridApi.onFilterChanged();
      this.filter = {};
      // this.fetchStaffCom()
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
