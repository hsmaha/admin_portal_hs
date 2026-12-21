<template>
  <div>
    <filters
      title="Hold Applications Filters"
      :status-disabled="false"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <edit-application-dialog @application-updated="fetchApplications" />
    <vx-card v-permission="'completed_applications_view'">
      <!-- TABLE ACTION ROW -->
      <div class="flex flex-wrap justify-between items-center">
        <!-- ITEMS PER PAGE -->
        <div class="mb-4 md:mb-0 mr-4 ag-grid-table-actions-left">
          <vs-dropdown vs-trigger-click class="cursor-pointer">
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2">
                {{ currentPage * paginationPageSize - (paginationPageSize - 1) }} -
                {{
                  applications.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : applications.length
                }}
                of {{ this.totalRows }}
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
            v-permission="'application_exports'"
            :data="applications"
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
        :row-data="applications"
        col-resize-default="shift"
        :animate-rows="true"
        row-selection="multiple"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />
      <vs-pagination v-model="currentPage" :total="totalPages" @change="onPageChanged" />
    </vx-card>
    <not-authorized v-permission:unless="'completed_applications_view'" />
  </div>
</template>

<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import HoldCellRendererActions from "../cell-renderer/HoldCellRendererActions";
import ExportExcel from "../../ExportExcel";
import EditApplicationDialog from "../dialogs/EditApplicationDialog";
import Filters from "../Filters.vue";

export default {
  components: {
    AgGridVue,
    ExportExcel,
    EditApplicationDialog,
    Filters,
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
      applications: [],
      filterInitial: {
        status: "Hold",
      },
      filter: {},
      currentPage: 1,
      paginationPageSize: 30,
      totalRows: 0,
      totalPages: 0,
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
        resizable: true,
      },
      columnDefs: [
        {
          headerName: "Actions",
          field: "actions",
          width: 130,
          cellRendererFramework: Vue.extend(HoldCellRendererActions),
        },
        { headerName: "Enquiry ID", field: "enquiry_id", width: 100 },
        { headerName: "App ID", field: "id", width: 80 },
        { headerName: "Uni ID", field: "external_uni_id", width: 130 },
        { headerName: "Name", field: "enquiry.name", width: 160 },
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
        { headerName: "Created At", field: "created_at" },
        {
          headerName: "Counselor",
          field: "enquiry.user.name",
          width: 130,
        },
        { headerName: "Agent", field: "agent_details", width: 100 },
        { headerName: "Country", field: "country.name", width: 100 },
        { headerName: "Region", field: "province.name", width: 100 },
        { headerName: "Intake", field: "intake", width: 100 },
        { headerName: "Program", field: "program", width: 150 },
        { headerName: "Pathways", field: "pathways", width: 150 },
        {
          headerName: "Student Mobile",
          field: "enquiry.mobile_number",
          width: 160,
          filter: true,
        },
        { headerName: "Student Email", field: "enquiry.email", width: 160, filter: true },
        { headerName: "Assigned", field: "operation.name", width: 130 },
        { headerName: "Date", field: "date" },
      ],
      components: {},
    };
  },
  computed: {
    currentPage(newPage) {
      this.fetchApplications();
    },
    paginationPageSize(newSize) {
      this.fetchApplications();
    },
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
  },
  mounted() {
    this.gridApi = this.gridOptions.api;
  },
  created() {
    this.initialQueryString();
  },
  methods: {
    filterUpdate(filterQuery) {
      this.filter = Object.assign({
        ...this.filterInitial,
        ...filterQuery,
      });
      this.fetchApplications();
    },
    fetchApplications() {
      this.$vs.loading({
        scale: 0.9,
      });
      const queryString = this.$helpers.convertObjectToQueryString({
        ...this.filter,
        page: this.currentPage,
        per_page: this.paginationPageSize,
        search: this.searchQuery,
      });
      axios
        .get(`/api/admin/applications?${queryString}`)
        .then((response) => {
          console.log("holdApp", response.data.data);
          console.log("holdApp total", response.data.meta.total);
          console.log("holdApp last_page", response.data.meta.last_page);

          this.applications = response.data.data;
          this.totalRows = response.data.meta.total;
          this.totalPages = response.data.meta.last_page;
          this.gridApi.setRowData(this.applications);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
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
      } else if (["Counselor"].includes(role)) {
        this.filter.counselor_id = user.id;
      }
      this.fetchApplications();
    },
  },
};
</script>

<style lang="scss" scoped></style>
