<template>
  <div>
    <filters
      title="New Applications Filters"
      :status-disabled="false"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <compose-email-dialog
      :application="composeApplication"
      subject="New Application"
      :is-compose-email-active="isComposeEmailActive"
      @close="closeEmailCompose()"
    />

    <div v-permission="'new_applications_view'" class="vx-row">
      <div
        v-permission="'add_application_dialogue'"
        class="vx-col md:w-1/4 w-full mb-3 mt-4"
      >
        <add-application-dialog @application-added="fetchApplications" />
      </div>
      <div class="vx-col md:w-1/3 w-full mb-3 mt-4">
        <add-enquiry-dialog />
      </div>
    </div>
    <edit-application-dialog @application-updated="fetchApplications" />
    <vx-card v-permission="'new_applications_view'">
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
                  applications.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : applications.length
                }}
                of {{ this.totalRows }}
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
    <not-authorized v-permission:unless="'new_applications_view'" />
  </div>
</template>

<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import NewCellRendererActions from "../cell-renderer/NewCellRendererActions";
import CellRendererPiority from "../cell-renderer/CellRendererPiority";
import ExportExcel from "../../ExportExcel";
import AddApplicationDialog from "../dialogs/AddApplicationDialog";
import EditApplicationDialog from "../dialogs/EditApplicationDialog";
import AddEnquiryDialog from "../../targets/dialogs/AddEnquiryDialog";
import Filters from "../Filters.vue";
import ComposeEmailDialog from "../dialogs/ComposeEmailDialog.vue";

export default {
  components: {
    AgGridVue,
    ExportExcel,
    AddApplicationDialog,
    EditApplicationDialog,
    AddEnquiryDialog,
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
        "Piority",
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
        "piority",
        "intake",
        "operation.name",
        "created_at",
      ],
      isComposeEmailActive: false,
      composeApplication: {},
      filterInitial: {
        status: "New",
      },
      applications: [],
      searchQuery: "",
      currentPage: 1,
      paginationPageSize: 30,
      totalRows: 0,
      totalPages: 0,
      filter: {},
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
          width: 100,
          cellRendererFramework: Vue.extend(NewCellRendererActions),
        },
        { headerName: "ID", field: "enquiry_id", width: 100 },
        {
          headerName: "Piority",
          field: "piority",
          width: 120,
          cellRendererFramework: Vue.extend(CellRendererPiority),
        },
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
        {
          headerName: "Counselor",
          field: "enquiry.user.name",
          width: 130,
        },
        { headerName: "Assigned", field: "operation.name", width: 130 },
        { headerName: "Region", field: "province.name", width: 100 },
        { headerName: "Pathways", field: "pathways", width: 150 },
        { headerName: "Date", field: "date" },
        {
          headerName: "Country",
          field: "country.name",
          width: 100,
        },
        { headerName: "Agent", field: "agent_details", width: 100 },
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
        { headerName: "Program", field: "program", width: 150 },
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
    this.$root.$on("email-compose-application", (obj) => {
      this.isComposeEmailActive = true;
      this.composeApplication = obj.application;
    });
    this.gridApi = this.gridOptions.api;
  },
  created() {
    this.initialQueryString();
  },
  methods: {
    closeEmailCompose() {
      this.isComposeEmailActive = false;
    },
    filterUpdate(filterQuery) {
      console.log("filter", filterQuery);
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

      // const queryString = this.$helpers.convertObjectToQueryString(this.filter);
      const queryString = this.$helpers.convertObjectToQueryString({
        ...this.filter,
        page: this.currentPage,
        per_page: this.paginationPageSize,
        search: this.searchQuery,
      });
      axios
        .get(`/api/admin/applications?${queryString}`)
        .then((response) => {
          console.log("newApp", response);

          // this.applications = response.data;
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
      // this.gridApi.setQuickFilter(val);
      // this.gridApi.redrawRows();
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
      if (["Administrator", "Senior Operations Manager"].includes(role)) {
        //    this.filter = this.fiter;
      } else if (
        [
          "SubAdmin",
          "Branch Manager",
          "Operations Manager",
          "Assistant Operations Manager",
        ].includes(role)
      ) {
        this.filter.region = user.region;
      } else if (["Counselor"].includes(role)) { 
        this.filter.counselor_id = user.id;
      }
      this.fetchApplications();
    },
  },
};
</script>
