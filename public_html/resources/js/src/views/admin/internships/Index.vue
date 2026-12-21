<template>
  <div id="ag-grid-demo">
    <!-- Filters -->
    <vx-card class="user-list-filters mb-4">
      <div class="vx-row">
        <div class="vx-col md:w-1/4 sm:w-1/2 w-full">
          <vs-select
            v-model="statusFilter"
            class="w-full select-large"
            placeholder="Filter by Status"
            autocomplete
          >
            <vs-select-item
              v-for="(s, i) in statusOptions"
              :key="i"
              :value="s.value"
              :text="s.label"
            />
          </vs-select>
        </div>
        <div class="vx-col md:w-1/4 sm:w-1/2 w-full">
          <vs-select
            v-model="departmentFilter"
            class="w-full select-large"
            placeholder="Filter by Department"
            autocomplete
          >
            <vs-select-item v-for="(d, i) in departments" :key="i" :value="d" :text="d" />
          </vs-select>
        </div>
        <div class="vx-col md:w-1/4 sm:w-1/2 w-full mt-2 md:mt-0">
          <vs-button color="primary" type="border" @click="resetFilters">Reset</vs-button>
        </div>
      </div>
    </vx-card>

    <!-- Table -->
    <vx-card v-permission="'internships_view'">
      <div class="flex flex-wrap justify-between items-center mb-4">
        <!-- Pagination info + per-page -->
        <div class="mb-4 md:mb-0 mr-4 ag-grid-table-actions-left">
          <vs-dropdown vs-trigger-click class="cursor-pointer">
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2">
                {{ currentPage * paginationPageSize - (paginationPageSize - 1) }}
                -
                {{
                  applications.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : applications.length
                }}
                of {{ applications.length }}
              </span>
              <feather-icon icon="ChevronDownIcon" svg-classes="h-4 w-4" />
            </div>
            <vs-dropdown-menu>
              <vs-dropdown-item @click="gridApi.paginationSetPageSize(10)"
                ><span>10</span></vs-dropdown-item
              >
              <vs-dropdown-item @click="gridApi.paginationSetPageSize(20)"
                ><span>20</span></vs-dropdown-item
              >
              <vs-dropdown-item @click="gridApi.paginationSetPageSize(25)"
                ><span>25</span></vs-dropdown-item
              >
              <vs-dropdown-item @click="gridApi.paginationSetPageSize(50)"
                ><span>50</span></vs-dropdown-item
              >
            </vs-dropdown-menu>
          </vs-dropdown>
        </div>

        <!-- Search -->
        <div class="flex flex-wrap items-center ag-grid-table-actions-right">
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
        :row-data="applications"
        col-resize-default="shift"
        :animate-rows="true"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />

      <vs-pagination v-model="currentPage" :total="totalPages" />
    </vx-card>

    <!-- Detail popup -->
    <view-dialog ref="viewDialog" @status-updated="fetchApplications" />
    <not-authorized v-permission:unless="'internships_view'" />
  </div>
</template>

<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import CellRendererActions from "./cell-renderer/CellRendererActions.vue";
import ViewDialog from "./ViewDialog.vue";

export default {
  components: {
    AgGridVue,
    ViewDialog,
  },

  data() {
    return {
      applications: [],
      searchQuery: "",
      statusFilter: null,
      departmentFilter: null,

      statusOptions: [
        { label: "All", value: null },
        { label: "Pending", value: "pending" },
        { label: "Shortlisted", value: "shortlisted" },
        { label: "Rejected", value: "rejected" },
      ],

      departments: [
        "Student Counselling",
        "Marketing & Social Media",
        "Operations & Administration",
        "Finance",
        "Graphic Design",
        "Open to any department",
      ],

      gridOptions: {
        rowHeight: 42,
        headerHeight: 42,
        onGridReady(params) {
          this.gridApi = params.api;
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
        { headerName: "#", field: "int_id", width: 70 },
        { headerName: "First Name", field: "first_name", width: 120 },
        { headerName: "Last Name", field: "last_name", width: 120 },
        { headerName: "Email", field: "email", width: 200 },
        { headerName: "Phone", field: "mobile_number", width: 150 },
        { headerName: "City", field: "city", width: 110 },
        { headerName: "University", field: "university", width: 180 },
        { headerName: "Program", field: "degree_program", width: 160 },
        { headerName: "Department", field: "department", width: 180 },
        { headerName: "Days/Week", field: "days_per_week", width: 110 },
        {
          headerName: "Experience",
          field: "has_experience",
          width: 110,
          cellRenderer: (p) => (p.value === "yes" ? "✅ Yes" : "❌ No"),
        },
        {
          headerName: "Status",
          field: "status",
          width: 120,
          cellRenderer(params) {
            const colors = {
              pending: "#FF9F43",
              shortlisted: "#28C76F",
              rejected: "#EA5455",
            };
            const color = colors[params.value] || "#888";
            const label = params.value
              ? params.value.charAt(0).toUpperCase() + params.value.slice(1)
              : "—";
            return `<span style="background:${color};color:#fff;padding:2px 10px;border-radius:20px;font-size:12px">${label}</span>`;
          },
        },
        { headerName: "Applied At", field: "created_at", width: 150 },
        {
          headerName: "Actions",
          field: "actions",
          width: 100,
          pinned: "right",
          cellRendererFramework: Vue.extend(CellRendererActions),
        },
      ],
      components: { CellRendererActions },
    };
  },

  computed: {
    paginationPageSize() {
      return this.gridApi ? this.gridApi.paginationGetPageSize() : 25;
    },
    totalPages() {
      return this.gridApi ? this.gridApi.paginationGetTotalPages() : 0;
    },
    currentPage: {
      get() {
        return this.gridApi ? this.gridApi.paginationGetCurrentPage() + 1 : 1;
      },
      set(val) {
        this.gridApi.paginationGoToPage(val - 1);
      },
    },
  },

  watch: {
    statusFilter() {
      this.fetchApplications();
    },
    departmentFilter() {
      this.fetchApplications();
    },
  },

  mounted() {
    this.gridApi = this.gridOptions.api;
    this.fetchApplications();
    this.$root.$on("internship-status-updated", this.fetchApplications);
  },

  beforeDestroy() {
    this.$root.$off("internship-status-updated", this.fetchApplications);
  },

  methods: {
    fetchApplications() {
      this.$vs.loading({ scale: 0.9 });

      const params = {};
      if (this.statusFilter) params.status = this.statusFilter;
      if (this.departmentFilter) params.department = this.departmentFilter;

      const qs = new URLSearchParams(params).toString();

      axios
        .get(`/api/admin/internships${qs ? "?" + qs : ""}`)
        .then((response) => {
          this.applications = response.data.data || response.data;
        })
        .finally(() => this.$vs.loading.close());
    },

    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },

    resetFilters() {
      this.statusFilter = null;
      this.departmentFilter = null;
      this.searchQuery = "";
      this.fetchApplications();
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
