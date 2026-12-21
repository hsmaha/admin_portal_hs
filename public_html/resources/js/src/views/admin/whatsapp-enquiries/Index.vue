<template>
  <div id="ag-grid-demo">
    <!-- <send-office-location />
    <move-to-target
      :is-target-active="isTargetActive"
      :enquiry="enquiry"
      @enquiries-refresh="fetchEnquiries"
      @close="closeMoveTarget()"
    />

    <move-to-visa-center
      :is-visa-center-active="isVisaCenterActive"
      :enquiry="enquiry"
      @enquiries-refresh="fetchEnquiries"
      @close="closeMoveVisaCenter()"
    /> -->

    <vx-card
      ref="filterCard"
      v-permission="'whatsapp_leads_view'"
      title="Filters"
      class="user-list-filters mb-4"
      action-buttons
      :filter-card="true"
      @refresh="resetColFilters"
      @remove="resetColFilters"
    >
      <div class="vx-row">
        <!-- <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <vs-select
            v-model="branchFilter"
            class="w-full select-large"
            placeholder="Select Event"
            autocomplete
          >
            <vs-select-item
              v-for="(event, index) in events"
              :key="index"
              :value="event.id"
              :text="event.name"
              class="w-full"
            />
          </vs-select>
        </div> -->

        <!-- <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <vs-select
            v-model="typeFilter"
            class="w-full select-large"
            placeholder="Select Type"
            autocomplete
          >
            <vs-select-item
              v-for="(type, index) in types"
              :key="index"
              :value="type"
              :text="type"
              class="w-full"
            />
          </vs-select>
        </div>
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <vs-select
            v-model="socialFilter"
            class="w-full select-large"
            placeholder="Select Social Source"
            autocomplete
          >
            <vs-select-item
              v-for="(social_source, index) in socialSources"
              :key="index"
              :value="social_source"
              :text="social_source"
              class="w-full"
            />
          </vs-select>
        </div>-->
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <vs-select
            v-model="regionFilter"
            class="w-full select-large"
            placeholder="Select Region"
            autocomplete
          >
            <vs-select-item
              v-for="(branch, index) in branches"
              :key="index"
              :value="branch.id"
              :text="branch.name"
              class="w-full"
            />
          </vs-select>
        </div>
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <vs-select
            v-model="counselorFilter"
            class="w-full select-large"
            placeholder="Select Counselor"
            autocomplete
          >
            <vs-select-item
              v-for="(counselor, index) in counselors"
              :key="index"
              :value="counselor.id"
              :text="counselor.name"
              class="w-full"
            />
          </vs-select>
        </div>
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <flat-pickr
            v-model="date"
            :config="pickerConfig"
            class="w-full"
            label="Date"
            placeholder="Date"
            @on-change="filterDateRangeEnquiries"
          />
        </div>
        <!--<div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-3">
          <vs-select
            v-model="statusFilter"
            class="w-full select-large"
            placeholder="Select Status"
            autocomplete
          >
            <vs-select-item
              v-for="(status, index) in statuses"
              :key="index"
              :value="status"
              :text="status"
              class="w-full"
            />
          </vs-select>
        </div>
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-3">
          <vs-select
            v-model="assignedFilter"
            class="w-full select-large"
            placeholder="Select Counselor Status"
            autocomplete
          >
            <vs-select-item
              v-for="(assign, index) in [
                { key: 'all', value: 'All' },
                { key: 'assigned', value: 'Assigned Leads' },
                { key: 'unassigned', value: 'UnAssigned Leads' },
              ]"
              :key="index"
              :value="assign.key"
              :text="assign.value"
              class="w-full"
            />
          </vs-select>
        </div>-->
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-3">
          <vs-button @click="resetColFilters()"> Reset </vs-button>
        </div>
      </div>
    </vx-card>
    <div v-permission="'whatsapp_leads_view'" class="vx-row">
      <div class="vx-col md:w-1/5 w-full mb-3 mt-4">
        <add-enquiry-dialog
          :branches="branches"
          process-status="None"
          @lead-added="fetchEnquiries"
        />
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4">
        <strong>Total Leads: {{ this.totalRows }}</strong>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4">
        <strong>Potential: {{ this.totalPotential }}</strong>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4">
        <strong>Average: {{ this.totalAverage }}</strong>
      </div>
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-4">
        <strong>Trash: {{ this.totalTrash }}</strong>
      </div>
    </div>
    <vx-card v-permission="'whatsapp_leads_view'">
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
          <!-- <export-excel
            v-permission="'leads_exports'"
            :data="enquiries"
            :header-val="headerVal"
            :header-title="headerTitle"
          /> -->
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
      <!-- <vs-pagination v-model="currentPage" :total="totalPages" /> -->
      <vs-pagination v-model="currentPage" :total="totalPages" @change="onPageChanged" />
    </vx-card>
    <not-authorized v-permission:unless="'whatsapp_leads_view'" />
  </div>
</template>

<script>
const regionGetter = function (params) {
  if (params.data.branch_id) {
    return params.data.branch ? params.data.branch.name : "";
  } else if (params.data.location) {
    return params.data.location;
  } else {
    return null;
  }
};
const counselorGetter = function (params) {
  return params.data.user ? params.data.user.name : "";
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
const nameGetter = function (params) {
  return params.data.first_name + " " + params.data.last_name;
};

import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import { AgGridVue } from "ag-grid-vue";
import "flatpickr/dist/flatpickr.css";
import moment from "moment";
import Vue from "vue";
import flatPickr from "vue-flatpickr-component";
import ExportExcel from "../ExportExcel";
import { Statuses } from "../includes/LeadStatuses.js";
import { SocialSources } from "../includes/SocialSources.js";
import AddEnquiryDialog from "./dialogs/AddEnquiryDialog.vue";
import ImportDialog from "./../enquiries/components/ImportDialog";
import CellRendererActions from "./cell-renderer/CellRendererActions";
import CellRendererSelection from "./cell-renderer/CellRendererSelection";
import CellRendererStatus from "./cell-renderer/CellRendererStatus";
import CellRendererStatusSelection from "./cell-renderer/CellRendererStatusSelection";
import CellRendererProccessStatus from "./cell-renderer/CellRendererProccessStatus.vue";
import MoveToTarget from "./dialogs/MoveToTarget";
import MoveToVisaCenter from "./dialogs/MoveToVisaCenter";
import SendOfficeLocation from "./SendOfficeLocation";
import ViewSummary from "./dialogs/ViewSummary";
import viewReason from "./dialogs/viewReason.vue";
import { permission } from "process";
export default {
  components: {
    AgGridVue,
    SendOfficeLocation,
    ExportExcel,
    flatPickr,
    AddEnquiryDialog,
    MoveToTarget,
    MoveToVisaCenter,
    ImportDialog,
    ViewSummary,
  },
  data() {
    return {
      enquiry: null,
      isVisaCenterActive: false,
      isTargetActive: false,
      socialFilter: null,
      regionFilter: null,
      counselorFilter: null,
      statusFilter: null,
      assignedFilter: null,
      typeFilter: null,
      branchFilter: null,
      counselorQuery: null,
      socialSources: SocialSources,
      statuses: Statuses,
      types: ["pages", "qrcode"],
      date: null,
      pickerConfig: {
        mode: "range",
        dateFormat: "Y-m-d",
      },
      headerTitle: [
        "ID",
        "Counselor",
        "Email",
        "Mobile",
        "Status",
        "Process Status",
        "Type",
        "Study Destination",
        "Last Qualification",
        "Year Of Completion",
        "Region",
        "Source of Visit",
        "Social Source",
        "DateTime",
      ],
      headerVal: [
        "id",
        "user.name",
        "email",
        "mobile_number",
        "status",
        "process_status",
        "type",
        "study_destination",
        "last_qualification",
        "year_completion",
        "province.name",
        "source_of_visit",
        "social_source",
        "created_at",
      ],
      initialQuery: {
        // process_status: "None",
      },
      totalPotential: null,
      totalAverage: null,
      totalTrash: null,
      branches: [],
      events: [],
      enquiries: [],
      counselors: [],
      userList: [],
      queryString: {},
      searchQuery: "",
      currentPage: 1,
      paginationPageSize: 30,
      totalRows: 0,
      totalPages: 0,
      gridOptions: {
        rowHeight: 40,
        headerHeight: 40,
        onGridReady(params) {
          this.gridApi = params.api;
          this.gridColumnApi = params.columnApi;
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
        { headerName: "ID", field: "w_id" },
        { headerName: "Name", valueGetter: nameGetter },
        { headerName: "Email", field: "email" },
        { headerName: "Mobile", field: "mobile_number" },
        { headerName: "Qualification", field: "last_qualification" },
        {
          headerName: "Study Destination",
          field: "study_destination",
        },
        {
          headerName: "Counselor",
          field: "select",
          valueGetter: counselorGetter,
        },
        {
          headerName: "Branch",
          valueGetter: regionGetter,
        },

        {
          headerName: "Status",
          field: "type",
          // cellRendererFramework: Vue.extend(CellRendererProccessStatus),
        },
        // { headerName: "Event", field: "event.name" },
        {
          headerName: "Reason",
          field: "reason",
          cellRendererFramework: Vue.extend(viewReason),
        },
        {
          headerName: "Social Source",
          field: "social_source",
          valueGetter: sourceGetter,
          filter: "agTextColumnFilter",
        },

        { headerName: "Date", field: "created_at" },

        {
          headerName: "Actions",
          field: "actions",
          width: 170,
          cellRendererFramework: Vue.extend(CellRendererActions),
        },
      ],
      components: {
        CellRendererActions,
      },
    };
  },
  computed: {
    currentPage(newPage) {
      this.fetchEnquiries();
    },
    paginationPageSize(newSize) {
      this.fetchEnquiries();
    },
  },
  watch: {
    socialFilter(social_source) {
      this.queryString = {
        ...this.queryString,
        social_source,
      };
      this.filterFetchEnquiries();
    },
    counselorFilter(counselorId) {
      this.queryString = {
        ...this.queryString,
        user_id: counselorId,
      };
      this.filterFetchEnquiries();
    },
    regionFilter(region) {
      this.queryString = {
        ...this.queryString,
        region,
      };
      this.filterFetchEnquiries();
    },
    statusFilter(status) {
      this.queryString = {
        ...this.queryString,
        lead_status: status,
      };
      this.filterFetchEnquiries();
    },
    typeFilter(type) {
      this.queryString = {
        ...this.queryString,
        type,
      };
      this.filterFetchEnquiries();
    },
    assignedFilter(status) {
      this.queryString = {
        ...this.queryString,
        counselor_status: status,
      };
      this.filterFetchEnquiries();
    },
    branchFilter(eventId) {
      this.queryString = {
        ...this.queryString,
        event_id: eventId,
      };
      this.filterFetchEnquiries();
    },
  },
  mounted() {
    this.getuserList();
    this.counselors = this.$store.state.activeCounselors;
    this.initialQueryString();

    this.$root.$on("lead-added", () => {
      this.initialQueryString();
    });

    this.$root.$on("target-move", (obj) => {
      this.isTargetActive = true;
      this.enquiry = obj;
    });
    this.$root.$on("assign-counselor", (obj) => {
      this.initialQueryString();
    });
    this.$root.$on("visa-center-move", (obj) => {
      this.isVisaCenterActive = true;
      this.enquiry = obj;
    });
    this.fetchevents();
    this.getBranches();
    this.gridApi = this.gridOptions.api;
  },
  methods: {
    getuserList() {
      axios
        .get(`/api/admin/getCounselorList`)
        .then((response) => {
          this.userList = response.data.data;
          // commit("setUserList", userList);
          this.$store.commit("setUserList", this.userList);
          console.log("now data", this.userList);
          console.log("active data test", this.$store.state.activeCounselors);
        })
        .catch((error) => {
          this.ToasterFailed(error);
        })
        .finally(() => {});
    },
    closeMoveTarget() {
      this.isTargetActive = false;
    },
    closeMoveVisaCenter() {
      this.isVisaCenterActive = false;
    },
    fetchEnquiries() {
      this.$vs.loading({
        scale: 0.9,
      });

      // const queryString = this.$helpers.convertObjectToQueryString(this.queryString);
      const queryString = this.$helpers.convertObjectToQueryString({
        ...this.queryString,
        page: this.currentPage,
        per_page: this.paginationPageSize,
        search: this.searchQuery,
      });
      axios
        .get(`/api/admin/whatsappLeads?${queryString}`)
        .then((response) => {
          console.log("whatsappLeads", response.data);

          // this.enquiries = response.data;
          this.enquiries = response.data.data;
          this.totalRows = response.data.meta.total_filtered;
          this.totalPages = response.data.meta.last_page;
          this.totalPotential = response.data.meta.type_counts.Potential;
          this.totalAverage = response.data.meta.type_counts.Average;
          this.totalTrash = response.data.meta.type_counts.Trash;
          this.gridApi.setRowData(this.enquiries);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchevents() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios.get(route("admin.events.index")).then((response) => {
        this.events = response.data;
        this.$vs.loading.close();
      });
    },
    // fetchProvince() {
    //   axios
    //     .get(route("admin.provinces"))
    //     .then((response) => {
    //       this.provinces = response.data;
    //     })
    //     .finally(() => {});
    // },
    getBranches() {
      axios
        .get(`/api/admin/getBranches`)
        .then((response) => {
          console.log(response.data.data);
          this.branches = response.data.data;
        })
        .catch((error) => {
          this.ToasterFailed(error);
        })
        .finally(() => {});
    },
    updateSearchQuery(val) {
      // this.gridApi.setQuickFilter(val);
      this.searchQuery = val;
      this.currentPage = 1;
      this.fetchEnquiries();
    },
    resetColFilters() {
      this.gridApi.onFilterChanged();
      this.$refs.filterCard.removeRefreshAnimation();

      this.regionFilter = null;
      this.counselorFilter = null;

      this.date = null;
      this.queryString = null;
      this.initialQueryString();
      this.fetchEnquiries();
      this.currentPage = 1;
    },

    onPageSizeChanged(newPageSize) {
      this.paginationPageSize = newPageSize;
      this.currentPage = 1;
      this.fetchEnquiries();
    },
    onPageChanged(newPage) {
      this.currentPage = newPage;
      this.fetchEnquiries();
    },
    filterDateRangeEnquiries(date) {
      if (date.length > 1) {
        console.log("this is date", date);
        const startDate = moment(date[0], "YYYY-MM-DD");
        const endDate = moment(date[1], "YYYY-MM-DD");

        // Format the dates as "Mar 5th, 2024" and "Mar 31st, 2024"
        const start_date = startDate.format("MMM Do, YYYY");
        const end_date = endDate.format("MMM Do, YYYY");
        this.queryString = {
          ...this.queryString,
          start_date,
          end_date,
        };
        this.filterFetchEnquiries();
      }
    },
    initialQueryString() {
      const userPermissions = JSON.parse(localStorage.getItem("permissions")) || [];
      const role = JSON.parse(localStorage.getItem("roles"))[0];
      const user = JSON.parse(localStorage.getItem("admin_user"));
      this.fetchEnquiries();
      // this.filterFetchEnquiries();
    },
    filterFetchEnquiries() {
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
