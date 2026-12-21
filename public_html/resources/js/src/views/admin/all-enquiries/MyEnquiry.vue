<template>
  <div id="ag-grid-demo">
    <send-office-location />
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
    />
    <vx-card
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
            v-model="eventFilter"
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
        </div>
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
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
        </div>
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <vs-select
            v-model="regionFilter"
            class="w-full select-large"
            placeholder="Select Region"
            autocomplete
          >
            <vs-select-item
              v-for="(province, index) in provinces"
              :key="index"
              :value="province.id"
              :text="province.name"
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
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-3">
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
        </div>
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-3">
          <vs-button @click="resetColFilters()"> Reset </vs-button>
        </div>
      </div>
    </vx-card>
    <div v-permission="'enqueries_leads_view'" class="vx-row">
      <div class="vx-col md:w-1/5 w-full mb-3 mt-4">
        <add-enquiry-dialog
          :provinces="provinces"
          process-status="None"
          @enquiry-added="fetchEnquiries"
        />
      </div>
      <!-- <div class="vx-col md:w-1/5 w-full mb-3 mt-4">
        <ImportDialog />
      </div> -->
      <div class="vx-col md:w-1/5 w-full mb-3 mt-4">
        <export-excel
          v-permission="'insta_leads_exports'"
          :data="instaLeads"
          :header-val="headerVal"
          :header-title="headerTitle"
        />
      </div>
      <!-- <div
        v-permission="'enqueries_summary_view'"
        class="vx-col md:w-1/5 w-full mb-3 mt-4"
      >
        <view-summary :rowData="enquiries" />
      </div> -->
    </div>
    <vx-card v-permission="'enqueries_leads_view'">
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
              <vs-dropdown-item @click="setPageSize(10)">
                <span>10</span>
              </vs-dropdown-item>
              <vs-dropdown-item @click="setPageSize(20)">
                <span>20</span>
              </vs-dropdown-item>
              <vs-dropdown-item @click="setPageSize(25)">
                <span>25</span>
              </vs-dropdown-item>
              <vs-dropdown-item @click="setPageSize(30)">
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
            v-if="this.expEnq != ''"
            v-permission="'leads_exports'"
            :data="expEnq"
            :header-val="headerVal"
            :header-title="headerTitle"
          />
        </div>
      </div>
      <ag-grid-vue
        ref="agGridTable"
        @first-data-rendered="onFirstDataRendered"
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
    <not-authorized v-permission:unless="'enqueries_leads_view'" />
    
  </div>
</template>

<script>
const regionGetter = function (params) {
  if (params.data.branch_id) {
    return params.data.branch ? params.data.branch.name : "";
  } else if (params.data.location) {
    return params.data.location ? params.data.location : "";
  } else {
    return null;
  }
};

const sourceGetter = function (params) {
  if (params.data.social_source) {
    return params.data.social_source ? params.data.social_source : "";
  } else if (params.data.source_of_visit) {
    return params.data.source_of_visit ? params.data.source_of_visit : "";
  } else {
    return null;
  }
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
import AddEnquiryDialog from "./../enquiries/AddEnquiryDialog";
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
      eventFilter: null,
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
        "Name",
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
        "name",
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
        process_status: "None",
      },
      instaLeads: [],
      provinces: [],
      events: [],
      enquiries: [],
      expEnq: [],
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
        { headerName: "ID", field: "id" },
        { headerName: "Name", field: "name" },
        {
          headerName: "Branch",
          valueGetter: regionGetter,
        },

        { headerName: "Qualification", field: "last_qualification" },

        {
          headerName: "Social Source",
          field: "social_source",
          valueGetter: sourceGetter,
          filter: "agTextColumnFilter",
        },
        { headerName: "Mobile", field: "mobile_number" },
        { headerName: "Date", field: "created_at" },
        {
          headerName: "Status",
          field: "status",
          cellRendererFramework: Vue.extend(CellRendererStatus),
        },
        {
          headerName: "Counselor",
          field: "select",
          cellRendererFramework: Vue.extend(CellRendererSelection),
        },
        {
          headerName: "Select Status",
          field: "status",
          cellRendererFramework: Vue.extend(CellRendererStatusSelection),
        },
        {
          headerName: "Process Status",
          field: "process_status",
          // cellRendererFramework: Vue.extend(CellRendererProccessStatus),
        },
        // { headerName: "Event", field: "event.name" },
        // { headerName: "Type", field: "type" },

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
    // userList() {
    //   return this.$store.getters.getUserList;
    // },
    // paginationPageSize() {
    //   if (this.gridApi) return this.gridApi.paginationGetPageSize();
    //   else return 30;
    // },
    // totalPages() {
    //   if (this.gridApi) return this.gridApi.paginationGetTotalPages();
    //   else return 0;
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
    eventFilter(eventId) {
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

    this.$root.$on("master-status", () => {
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
    this.fetchProvinces();
    this.gridApi = this.gridOptions.api;
    this.fetchEntry();
  },
  methods: {
    onFirstDataRendered(params) {
      this.gridApi.refreshCells(); // or refreshView() or redrawRows() → safe here
    },
    setPageSize(size) {
      setTimeout(() => {
        this.gridApi.paginationSetPageSize(size);
      }, 0);
    },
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
      axios.get(`/api/admin/enquires?${queryString}`).then((response) => {
        // this.enquiries = response.data;
        this.enquiries = response.data.data;
        this.totalRows = response.data.total;
        this.totalPages = response.data.last_page; 

        this.gridApi.setRowData(this.enquiries);
        axios
          .get(`/api/admin/exportEnq?${queryString}`)
          .then((response) => {
            // this.gridApi.setRowData(this.enquiries);
            console.log("after enq", response.data);
            this.expEnq = response.data;
          })
          .finally(() => {
            this.$vs.loading.close();
          });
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
    fetchProvinces() {
      axios
        .get(route("admin.provinces"))
        .then((response) => {
          this.provinces = response.data;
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
      this.socialFilter = null;
      this.regionFilter = null;
      this.counselorFilter = null;
      this.statusFilter = null;
      this.typeFilter = null;
      this.eventFilter = null;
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
        // const start_date = moment(date[0]).format("MM/DD/YYYY");
        // const end_date = moment(date[1]).format("MM/DD/YYYY");
        // const [startDateString, endDateString] = date.split(" to ");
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
      // $grand_permission = userPermissions.includes("grand_leads_view");
      // console.log(userPermissions, "user");

      // console.log(userPermissions.includes("grand_leads_view"), "vieww");

      const role = JSON.parse(localStorage.getItem("roles"))[0];
      const user = JSON.parse(localStorage.getItem("admin_user"));
      // if (["SubAdmin", "Administrator", "Senior Operations Manager"].includes(role)) {
      if (userPermissions.includes("grand_leads_view")) {
        this.queryString = {
          grant_permission: "grand_leads_view",
          ...this.initialQuery,
          ...this.queryString,
        };
      } else if (userPermissions.includes("region_leads_view")) {
        this.queryString = {
          region: user.region,
          ...this.initialQuery,
          ...this.queryString,
        };
      } else if (userPermissions.includes("branch_leads_view")) {
        this.queryString = {
          branch: user.branch,
          // user_id: user.id,
          grant_permission: "branch_leads_view",
          ...this.initialQuery,
          ...this.queryString,
        };
        // } else if (["Call Representative"].includes(role)) {
        //   this.queryString = {
        //     ...this.initialQuery,
        //     lead_status: "Open",
        //   };
        // } else if (user.id == 16) {
        //   console.log("user chala");
        //   const startDate = moment("2024-03-01"); // Start date is June 1, 2024
        //   const start_date = startDate.format("MMM Do, YYYY");

        //   const currentDate = moment(); // Current date
        //   const end_date = currentDate.format("MMM Do, YYYY");
        //   this.queryString = {
        //     ...this.initialQuery,
        //     start_date,
        //     end_date,
        //   };
      } else if (userPermissions.includes("user_leads_view")) {
        this.queryString = {
          user_id: user.id,
          ...this.initialQuery,
          ...this.queryString,
        };
      } else {
        // If no permissions match, ensure no query string is generated
        this.queryString = null;
      }

      // Proceed to fetch enquiries if queryString is not null
      if (this.queryString) {
        this.filterFetchEnquiries();
      } else {
        console.log("No permissions available. Query string not generated.");
      }

      // this.filterFetchEnquiries();
    },
    filterFetchEnquiries() {
      this.fetchEnquiries();
    },
    fetchEntry() {
      axios
        .get(`/api/admin/getInstaLeads`)
        .then((response) => {
          console.log("test", response.data);
          this.instaLeads = response.data;
        })
        .catch((err) => {
          if (err.response.status === 404) {
            this.ToasterFailed("Target not found.");
          }
        })
        .finally(() => {});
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
