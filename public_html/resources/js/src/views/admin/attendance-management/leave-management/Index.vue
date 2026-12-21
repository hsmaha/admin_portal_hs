<template>
  <div>
    <add-leave-app />
    <!-- <vx-card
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
            v-model="dateRange"
            class="w-full select-large"
            label="Select Year Completion"
            placeholder="Select Year Completion"
            autocomplete
          >
            <vs-select-item
              v-for="(year, index) in years"
              :key="index"
              :value="year"
              :text="year"
              class="w-full"
            />
          </vs-select>
        </div>
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-3">
          <vs-button @click="resetColFilters()"> Reset </vs-button>
        </div>
      </div>
    </vx-card> -->
    <vx-card v-permission="'completed_applications_view'">
      <!-- Table Action Row -->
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
                  leaves.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : leaves.length
                }}
                of {{ leaves.length }}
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

        <!-- Search Input -->
        <div
          class="flex flex-wrap items-center justify-between ag-grid-table-actions-right"
        >
          <vs-input
            v-model="searchQuery"
            class="mb-4 md:mb-0 mr-4"
            placeholder="Search..."
            @input="updateSearchQuery"
          />
          <!-- Export Excel Component -->
          <export-excel
            v-permission="'application_exports'"
            :data="leaves"
            :header-val="headerVal"
            :header-title="headerTitle"
          />
        </div>
      </div>

      <!-- AG Grid Table -->
      <ag-grid-vue
        ref="agGridTable"
        :components="components"
        :grid-options="gridOptions"
        class="ag-theme-material w-100 my-4 ag-grid-table"
        :column-defs="columnDefs"
        :default-col-def="defaultColDef"
        :row-data="leaves"
        col-resize-default="shift"
        :animate-rows="true"
        row-selection="multiple"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />

      <!-- Pagination Controls -->
      <vs-pagination v-model="currentPage" :total="totalPages" />
    </vx-card>
    <not-authorized v-permission:unless="'completed_applications_view'" />
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import Filters from "./Filters.vue";
import ExportExcel from "../../ExportExcel.vue";
import AddLeaveApp from "./AddLeaveApp.vue";
export default {
  components: {
    AgGridVue,
    ExportExcel,
    Filters,
    AddLeaveApp,
  },
  data() {
    return {
      years: [],
      headerTitle: [],
      headerVal: [],
      // currentPage: 1,
      // paginationPageSize: 30,
      // totalRows: 0,
      // totalPages: 0,
      searchQuery: "",
      leaves: [],
      queryString: null,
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
        resizable: true,
      },
      filter: {},

      columnDefs: [
        { headerName: "ID", field: "user.id", width: 100 },
        { headerName: "Employee Name", field: "user.name", width: 100 },
        { headerName: "Total", field: "total_leaves", width: 100 },
        { headerName: "Remaining", field: "remaining_leaves", width: 100 },
        { headerName: "Taken", field: "leaves_taken", width: 100 },
        { headerName: "Year", field: "year", width: 100 },
        { headerName: "Jan", field: "Jan", width: 100 },
        { headerName: "Feb", field: "Feb", width: 100 },
        { headerName: "Mar", field: "Mar", width: 100 },
        { headerName: "Apr", field: "Apr", width: 100 },
        { headerName: "May", field: "May", width: 100 },
        { headerName: "Jun", field: "Jun", width: 100 },
        { headerName: "Jul", field: "Jul", width: 100 },
        { headerName: "Aug", field: "Aug", width: 100 },
        { headerName: "Sep", field: "Sep", width: 100 },
        { headerName: "Oct", field: "Oct", width: 100 },
        { headerName: "Nov", field: "Nov", width: 100 },
        { headerName: "Dece", field: "Dece", width: 100 },
        { headerName: "Created At", field: "created_at", width: 100 },
      ],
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
    totalRows() {
      if (this.gridApi) {
        return this.gridApi.paginationGetRowCount();
      } else {
        return 0;
      }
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
    this.gridApi = this.gridOptions.api;
    this.initialQueryString();
    this.generateYears();
  },

  methods: {
    getLeave() {
      const queryString = this.$helpers.convertObjectToQueryString({
        ...this.queryString,
      });
      axios
        .get(`/api/admin/getLeave?${queryString}`)
        .then((response) => {
          console.log(response.data.data, "update attendance");
          this.leaves = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
          this.$vs.loading.close();
        });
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
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    resetColFilters() {
      this.gridApi.onFilterChanged();
      this.filter = {};
      // this.fetchattendance()
      this.initialQueryString();
      // this.removeQueryStrigs()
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
    generateYears() {
      const yearsTemp = [];
      for (let i = new Date().getFullYear(); i >= new Date().getFullYear() - 10; i--) {
        yearsTemp.push(i);
      }
      this.years = yearsTemp;
    },
    initialQueryString() {
      const userPermissions = JSON.parse(localStorage.getItem("permissions")) || [];

      const role = JSON.parse(localStorage.getItem("roles"))[0];
      const user = JSON.parse(localStorage.getItem("admin_user"));
      if (userPermissions.includes("grand_leaves_view")) {
        this.queryString = {
          grant_permission: "grand_leaves_view",
          ...this.queryString,
        };
      } else {
        this.queryString = {
          user_id: user.id,
          ...this.queryString,
        };
      }
      //  else {
      //   this.queryString = null;
      // }

      if (this.queryString) {
        this.getLeave();
      } else {
        console.log("No permissions available. Query string not generated.");
      }
    },
  },
};
</script>
