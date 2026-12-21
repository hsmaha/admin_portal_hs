<template>
  <div>
    <filters
      title="Completed Applications Filters"
      :status-disabled="false"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <edit-application-dialog @application-updated="fetchApplications" />
    <compose-email-dialog
      :application="composeApplication"
      subject="Completed Application"
      :is-compose-email-active="isComposeEmailActive"
      @close="closeEmailCompose()"
    />

    <!-- Filters and other components -->
    <vx-card v-permission="'completed_applications_view'">
      <!-- Table Action Row -->
      <div class="flex flex-wrap justify-between items-center">
        <!-- Items Per Page Dropdown -->
        <div class="mb-4 md:mb-0 mr-4 ag-grid-table-actions-left">
          <vs-dropdown vs-trigger-click class="cursor-pointer">
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2">
                {{ (currentPage - 1) * paginationPageSize + 1 }} -
                {{ Math.min(currentPage * paginationPageSize, totalRows) }}
                of {{ totalRows }}
                <!-- {{ currentPage * paginationPageSize - (paginationPageSize - 1) }} -
                {{
                  applications.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : applications.length
                }}
                of {{ this.totalRows }} -->
              </span>
              <feather-icon icon="ChevronDownIcon" svg-classes="h-4 w-4" />
            </div>
            <vs-dropdown-menu>
              <vs-dropdown-item @click="onPageSizeChanged(10)">
                <span>10</span>
              </vs-dropdown-item>
              <vs-dropdown-item @click="onPageSizeChanged(20)">
                <span>20</span>
              </vs-dropdown-item>
              <vs-dropdown-item @click="onPageSizeChanged(25)">
                <span>25</span>
              </vs-dropdown-item>
              <vs-dropdown-item @click="onPageSizeChanged(30)">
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
            :data="exportApp"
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
        :row-data="applications"
        col-resize-default="shift"
        :animate-rows="true"
        row-selection="multiple"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />

      <!-- Pagination Controls -->
      <vs-pagination :total="totalPages" :value="currentPage" @input="onPageChanged" />
      <!-- <vs-pagination :total="totalPages" :value="currentPage" @input="onPageChanged" /> -->
    </vx-card>
    <not-authorized v-permission:unless="'completed_applications_view'" />
  </div>
</template>

<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import CompletedCellRendererActions from "../cell-renderer/CompletedCellRendererActions";
import ExportExcel from "../../ExportExcel";
import EditApplicationDialog from "../dialogs/EditApplicationDialog";
import Filters from "../Filters.vue";
import ComposeEmailDialog from "../dialogs/ComposeEmailDialog.vue";
const regionGetter = function (params) {
  if (params.data.province_id) {
    return params.data.province.name;
  } else if (params.data.location) {
    return params.data.location;
  } else {
    return null;
  }
};
export default {
  components: {
    AgGridVue,
    ExportExcel,
    EditApplicationDialog,
    Filters,
    ComposeEmailDialog,
  },
  data() {
    return {
      headerTitle: [
        "App ID",
        "Uni ID",
        "Name",
        "University",
        "Counselor",
        "Agent",
        "Program",
        "Program Study",
        "Pathways",
        "Country",
        "Province",
        "Intake",
        "Assigned",
        "DateTime",
      ],
      headerVal: [
        "id",
        "external_uni_id",
        "enquiry.name",
        "university.title",
        "enquiry.user.name",
        "agent_details",
        "program",
        "program_study",
        "pathways",
        "country.name",
        "province.name",
        "intake",
        "operation.name",
        "created_at",
      ],
      filterInitial: {
        status: "Completed",
      },
      filter: { ...this.filterInitial },
      currentPage: 1,
      paginationPageSize: 30,
      totalRows: 0,
      totalPages: 0,
      isComposeEmailActive: false,
      composeApplication: {},
      applications: [],
      exportApp: [],
      // filter: {},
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
        resizable: true,
      },
      columnDefs: [
        {
          headerName: "Actions",
          field: "actions",
          width: 130,
          cellRendererFramework: Vue.extend(CompletedCellRendererActions),
        },
        { headerName: "ID", field: "enquiry_id", width: 100 },
        { headerName: "Student Name", field: "enquiry.name", width: 160, filter: true },
        {
          headerName: "University",
          field: "university.title",
          width: 320,
        },
        {
          headerName: "Program Study",
          field: "program_study",
          width: 250,
        },

        { headerName: "Program", field: "program", width: 150 },
        { headerName: "Pathways", field: "pathways", width: 150 },
        { headerName: "Country", field: "country.name", width: 100 },
        {
          headerName: "Counselor",
          field: "enquiry.user.name",
          width: 130,
        },
        { headerName: "Agent", field: "agent_details", width: 100 },
        {
          headerName: "Region",
          valueGetter: regionGetter,
        },
        { headerName: "Assigned", field: "operation.name", width: 130 },
        {
          headerName: "Student Mobile",
          field: "enquiry.mobile_number",
          width: 160,
          filter: true,
        },
        { headerName: "Student Email", field: "enquiry.email", width: 160, filter: true },
        { headerName: "App ID", field: "id", width: 80 },
        { headerName: "Uni ID", field: "external_uni_id", width: 130 },

        { headerName: "Created At", field: "created_at" },
        { headerName: "Intake", field: "intake", width: 100 },
        { headerName: "Date", field: "date" },
      ],
      components: {
        CompletedCellRendererActions,
      },
    };
  },
  // watch: {
  //   currentPage() {
  //     this.fetchApplications();
  //   },
  //   paginationPageSize() {
  //     this.fetchApplications();
  //   },
  // paginationPageSize() {
  //   if (this.gridApi) return this.gridApi.paginationGetPageSize();
  //   else return 30;
  // },
  // totalPages() {
  //   if (this.gridApi) return this.gridApi.paginationGetTotalPages();
  //   else return 0;
  // },
  // totalRows() {
  //   if (this.gridApi) {
  //     return this.gridApi.paginationGetRowCount();
  //   } else {
  //     return 0;
  //   }
  // },

  // currentPage: {
  //   get() {
  //     if (this.gridApi) return this.gridApi.paginationGetCurrentPage() + 1;
  //     else return 1;
  //   },
  //   set(val) {
  //     this.gridApi.paginationGoToPage(val - 1);
  //   },
  // },
  // },
  mounted() {
    this.$root.$on("email-compose-application", (obj) => {
      this.isComposeEmailActive = true;
      this.composeApplication = obj.application;
    });
    // this.gridApi = this.gridOptions.api;
    const userRaw = localStorage.getItem("admin_user");
    if (!userRaw) return;
    const user = JSON.parse(userRaw);
    this.someRole = user?.user ?? null;
  },
  created() {
    this.initialQueryString();
  },
  methods: {
    closeEmailCompose() {
      this.isComposeEmailActive = false;
    },
    filterUpdate(filterQuery) {
      this.filter = Object.assign({
        ...this.filterInitial,
        ...filterQuery,
      });
      this.fetchApplications();
    },
    fetchApplications() {
      // this.$vs.loading({ scale: 0.9 });

      // Generate the query string using your existing helper
      const queryString = this.$helpers.convertObjectToQueryString({
        ...this.filter,
        page: this.currentPage,
        per_page: this.paginationPageSize,
        search: this.searchQuery,
      });

      axios
        .get(`/api/admin/applications?${queryString}`)
        .then((response) => {
          console.log("hey", response);
          console.log("total:", response.data.total);
          console.log("last_page:", response.data.last_page);
          console.log("data length:", response.data.data.length);
          // this.exportApp = response.data.userapp;
          // this.applications = response.data.data;
          // this.totalRows = response.data.total;
          // this.totalPages = response.data.last_page;
          // this.gridApi.setRowData(this.applications);
          const paginated = response?.data;

          if (!paginated?.meta) {
            console.error("Unexpected response structure:", response.data);
            return;
          }

          this.applications = paginated.data ?? [];
          this.totalRows = paginated.meta.total;
          this.totalPages = paginated.meta.last_page;
          this.currentPage = paginated.meta.current_page;

          console.log("this.applications:", this.applications);
        })
        .finally(() => {
          // this.$vs.loading.close();
        });
      // this.$vs.loading({
      //   scale: 0.9,
      // });
      // const queryString = this.$helpers.convertObjectToQueryString(this.filter);

      // axios
      //   .get(`/api/admin/applications?${queryString}`)
      //   .then((response) => {
      //     this.applications = response.data;
      //   })
      //   .finally(() => {
      //     this.$vs.loading.close();
      //   });
    },
    updateSearchQuery(val) {
      // this.gridApi.setQuickFilter(val);
      this.searchQuery = val;
      this.currentPage = 1;
      this.fetchApplications();
    },
    resetColFilters() {
      // this.gridApi.onFilterChanged();
      // this.initialQueryString();
      this.filter = { ...this.filterInitial };
      this.currentPage = 1;
      this.fetchApplications();
    },
    onPageSizeChanged(newPageSize) {
      this.paginationPageSize = newPageSize;
      this.currentPage = 1;
      this.fetchApplications();
    },
    onPageChanged(newPage) {
      this.currentPage = newPage;
      this.fetchApplications();
    },
    initialQueryString() {
      this.filter = { ...this.filterInitial };
      const role = JSON.parse(localStorage.getItem("roles"))[0];
      const user = JSON.parse(localStorage.getItem("admin_user"));
      // if (userPermissions.includes("grand_leads_view")) {

      // } else if (userPermissions.includes("region_leads_view")) {
      //   this.filter.region = user.region;

      // } else if (userPermissions.includes("branch_leads_view")) {
      //   this.filter.region
      //   this.queryString = {
      //     branch: user.branch,
      //     user_id: user.id,
      //     grant_permission: "branch_leads_view",
      //     ...this.initialQuery,
      //   };
      // }
      if (["Administrator", "Senior Operations Manager"].includes(role)) {
        //    this.filter = this.fiter;
      } else if (["SubAdmin", "Branch Manager", "Operations Manager"].includes(role)) {
        this.filter.region = user.branch;
      } else if (["Counselor"].includes(role)) {
        this.filter.counselor_id = user.id;
      }
      this.fetchApplications();
    },
  },
};
</script>

<style lang="scss" scoped></style>
