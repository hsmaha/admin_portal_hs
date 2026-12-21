<template>
  <div id="ag-grid-demo">
    <vx-card
    
        ref="filterCard"
        v-permission="'other_leads_view'"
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
          </div> -->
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
          <!-- <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
            <flat-pickr
            v-model="date"
            :config="pickerConfig"
            class="w-full"
            label="Date"
            placeholder="Date"
            @on-change="filterDateRangeEnquiries"
            />
          </div> -->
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
          <!-- <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-3">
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
          </div> -->
          <div class="vx-col md:w-1/6 sm:w-1/2 w-full mt-3">
            <vs-button @click="resetColFilters()"> Reset </vs-button>
          </div>
        </div>
      </vx-card>
      <vx-card v-permission="'other_leads_view'">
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
                  of {{ enquiries.length }}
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
              v-permission="'leads_exports'"
              :data="enquiries"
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
          :row-data="enquiries"
          col-resize-default="shift"
          :animate-rows="true"
          row-selection="multiple"
          :pagination="true"
          :pagination-page-size="paginationPageSize"
          :suppress-pagination-panel="true"
        />
        <vs-pagination v-model="currentPage" :total="totalPages" />
      </vx-card>
      <not-authorized v-permission:unless="'other_leads_view'" />
</div>
</template>
<script>
 const regionGetter = function (params) {
    if (params.data.province_id) {
      return params.data.province.name;
    } else if (params.data.location) {
      return params.data.location;
    } else {
      return null;
    }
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
  import { AgGridVue } from "ag-grid-vue";
  import "flatpickr/dist/flatpickr.css";
  import Vue from "vue";
  import moment from "moment";
  import flatPickr from "vue-flatpickr-component";
  import ExportExcel from "../ExportExcel";
  import { Statuses } from "../includes/LeadStatuses.js";
  import { SocialSources } from "../includes/SocialSources.js";
  export default {
    components: {
      AgGridVue,
      ExportExcel,
      flatPickr,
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
        provinces: [],
        events: [],
        enquiries: [],
        counselors: [],
        userList: [],
        queryString: {},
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
        gridApi: null,
        defaultColDef: {
          sortable: true,
          resizable: true,
          suppressMenu: true,
        },
        columnDefs: [
          { headerName: "ID", field: "id" },
          { headerName: "Name", field: "name" },
  
          // {
          //   headerName: "Region",
          //   valueGetter: regionGetter,
          // },
  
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
            // cellRendererFramework: Vue.extend(CellRendererStatus),
          },
          {
            headerName: "Counselor",
            field: "user.name",
            // cellRendererFramework: Vue.extend(CellRendererSelection),
          },
          // {
          //   headerName: "Select Status",
          //   field: "status",
          //   // cellRendererFramework: Vue.extend(CellRendererStatusSelection),
          // },
          // { headerName: "Event", field: "event.name" },
          // { headerName: "Type", field: "type" },
  
          
        ],
        components: {
        },
      };
    },
    computed: {
      userList() {
        return this.$store.getters.getUserList;
      },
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
  
      this.fetchevents();
      this.fetchProvinces();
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
            // console.log("now data", this.userList);
            // console.log("active data test", this.$store.state.activeCounselors);
          })
          .catch((error) => {
            this.ToasterFailed(error);
          })
          .finally(() => {});
      },
      fetchEnquiries() {
        this.$vs.loading({
          scale: 0.9,
        });
        
        const queryString = this.$helpers.convertObjectToQueryString(this.queryString);
        
        const user = JSON.parse(localStorage.getItem("admin_user"));
        
        axios
          .get(`/api/admin/otherLeads/${user.id}?${queryString}`)
          .then((response) => {
            console.log("checkcheck",response);
            console.log("checkcheck",response.data.data);
            this.enquiries = response.data.data;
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
      fetchProvinces() {
        axios
          .get(route("admin.provinces"))
          .then((response) => {
            this.provinces = response.data;
          })
          .finally(() => {});
        },
        
        updateSearchQuery(val) {
          this.gridApi.setQuickFilter(val);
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
        const user = JSON.parse(localStorage.getItem("admin_user"));
        this.queryString = {
            ...this.initialQuery,
          };
        this.filterFetchEnquiries();
      },
      filterFetchEnquiries() {
        this.fetchEnquiries();
      },
    },
}

</script>