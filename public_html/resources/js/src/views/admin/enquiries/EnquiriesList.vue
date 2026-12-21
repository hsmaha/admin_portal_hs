<template>
  <div id="ag-grid-demo">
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
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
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
          <vs-button @click="resetColFilters()">
            Reset
          </vs-button>
        </div>
      </div>
    </vx-card>
    <div
      v-permission="'enqueries_leads_view'"
      class="vx-row"
    >
      <div class="vx-col md:w-1/3 w-full mb-3 mt-4">
        <add-enquiry-dialog
          :provinces="provinces"
          process-status="None"
          @enquiry-added="fetchEnquiries"
        />
      </div>
    </div>
    <vx-card v-permission="'enqueries_leads_view'">
      <!-- TABLE ACTION ROW -->
      <div class="flex flex-wrap justify-between items-center">
        <!-- ITEMS PER PAGE -->
        <div class="mb-4 md:mb-0 mr-4 ag-grid-table-actions-left">
          <vs-dropdown
            vs-trigger-click
            class="cursor-pointer"
          >
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2">
                {{
                  currentPage * paginationPageSize -
                    (paginationPageSize - 1)
                }}
                -
                {{
                  enquiries.length -
                    currentPage * paginationPageSize >
                    0
                    ? currentPage * paginationPageSize
                    : enquiries.length
                }}
                of {{ enquiries.length }}
              </span>
              <feather-icon
                icon="ChevronDownIcon"
                svg-classes="h-4 w-4"
              />
            </div>
            <vs-dropdown-menu>
              <vs-dropdown-item
                @click="gridApi.paginationSetPageSize(10)"
              >
                <span>10</span>
              </vs-dropdown-item>
              <vs-dropdown-item
                @click="gridApi.paginationSetPageSize(20)"
              >
                <span>20</span>
              </vs-dropdown-item>
              <vs-dropdown-item
                @click="gridApi.paginationSetPageSize(25)"
              >
                <span>25</span>
              </vs-dropdown-item>
              <vs-dropdown-item
                @click="gridApi.paginationSetPageSize(30)"
              >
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
        :row-selection="rowSelection"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />
      <vs-pagination
        v-model="currentPage"
        :total="totalPages"
      />
    </vx-card>
    <not-authorized
      v-permission:unless="'enqueries_leads_view'"
    />
  </div>
</template>

<script>
import Vue from 'vue'
import { AgGridVue } from 'ag-grid-vue'
import '@sass/vuexy/extraComponents/agGridStyleOverride.scss'
import flatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'
import CellRendererActions from './cell-renderer/CellRendererActions'
import CellRendererSelection from './cell-renderer/CellRendererSelection'
import CellRendererStatusSelection from './cell-renderer/CellRendererStatusSelection'
import CellRendererStatus from './cell-renderer/CellRendererStatus'
import ExportExcel from '../ExportExcel'
import AddEnquiryDialog from './AddEnquiryDialog'
import { SocialSources } from '../includes/SocialSources.js'
import { Statuses } from '../includes/LeadStatuses.js'
import moment from 'moment'
export default {
  components: {
    AgGridVue,
    ExportExcel,
    AddEnquiryDialog,
    flatPickr
  },
  data () {
    return {
      socialFilter: null,
      regionFilter: null,
      counselorFilter: null,
      statusFilter: null,
      eventFilter: null,
      socialSources: SocialSources,
      statuses: Statuses,
      rowSelection: null,
      provinces: [],
      date: null,
      pickerConfig: {
        mode: 'range',
        dateFormat: 'Y-m-d'
      },
      headerTitle: [
        'Name',
        'Counselor',
        'Email',
        'Mobile',
        'Status',
        'Fees',
        'Study Destination',
        'Last Qualification',
        'Year Of Completion',
        'IELTS',
        'Sponsor',
        'Region',
        'Source of Visit',
        'Social Source',
        'DateTime'
      ],
      headerVal: [
        'name',
        'user.name',
        'email',
        'mobile_number',
        'status',
        'total_fees_collected',
        'study_destination',
        'last_qualification',
        'year_completion',
        'is_done_ielts',
        'study_sponsor',
        'province.name',
        'source_of_visit',
        'social_source',
        'created_at'
      ],
      initialQuery: {
        type: 'pages',
        enquiries: 'all',
        process_status: 'None'
      },
      events: [],
      enquiries: [],
      counselors: [],
      queryString: null,
      searchQuery: '',
      gridOptions: {
        rowHeight: 40,
        headerHeight: 40,
        onGridReady (params) {
          this.gridApi = params.api
          this.gridColumnApi = params.columnApi
          params.api.sizeColumnsToFit()
        }
      },
      gridApi: null,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true
      },
      columnDefs: [
        { headerName: 'ID', field: 'id' },
        { headerName: 'Name', field: 'name' },
        { headerName: 'Region', field: 'province.name' },
        { headerName: 'Social Source', field: 'social_source' },
        { headerName: 'Fees', field: 'total_fees_collected' },
        { headerName: 'Mobile', field: 'mobile_number' },
        { headerName: 'DateTime', field: 'created_at' },
        {
          headerName: 'Status',
          field: 'status',
          width: 130,
          cellRendererFramework: Vue.extend(CellRendererStatus)
        },
        {
          headerName: 'Select',
          field: 'select',
          cellRendererFramework: Vue.extend(CellRendererSelection)
        },
        {
          headerName: 'Select Status',
          field: 'status',
          cellRendererFramework: Vue.extend(
            CellRendererStatusSelection
          )
        },
        {
          headerName: 'Actions',
          field: 'actions',
          width: 170,
          cellRendererFramework: Vue.extend(CellRendererActions)
        }
      ],
      components: {
        CellRendererActions
      }
    }
  },
  computed: {
    paginationPageSize () {
      if (this.gridApi) return this.gridApi.paginationGetPageSize()
      else return 30
    },
    totalPages () {
      if (this.gridApi) return this.gridApi.paginationGetTotalPages()
      else return 0
    },
    currentPage: {
      get () {
        if (this.gridApi) return this.gridApi.paginationGetCurrentPage() + 1
        else return 1
      },
      set (val) {
        this.gridApi.paginationGoToPage(val - 1)
      }
    }
  },
  watch: {
    socialFilter (social_source) {
      this.queryString = {
        ...this.queryString,
        social_source
      }
      this.fetchEnquiries()
    },
    counselorFilter (counselorId) {
      this.queryString = {
        ...this.queryString,
        user_id: counselorId
      }
      this.fetchEnquiries()
    },
    regionFilter (region) {
      this.queryString = {
        ...this.queryString,
        region
      }
      this.fetchEnquiries()
    },
    statusFilter (status) {
      this.queryString = {
        ...this.queryString,
        lead_status: status
      }
      this.fetchEnquiries()
    },
    eventFilter (eventId) {
      this.queryString = {
        ...this.queryString,
        event_id: eventId
      }
      this.fetchEnquiries()
    }
  },
  mounted () {
    this.rowSelection = 'multiple'
    this.initialQueryString()

    this.$root.$on('status', () => {
      if (!this.queryString) {
      }
    })
    this.counselors = this.$store.state.allCounselors
    this.fetchevents()
    this.fetchEnquiries()
    this.fetchProvinces()
    this.gridApi = this.gridOptions.api
  },
  methods: {
    fetchEnquiries () {
      this.$vs.loading({
        scale: 0.9
      })

      const queryString = this.$helpers.convertObjectToQueryString(
        this.queryString
      )
      axios
        .get(`/api/admin/enquires?${  queryString}`)
        .then(response => {
          this.enquiries = response.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    fetchevents () {
      axios.get(route('admin.events.index')).then(response => {
        this.events = response.data
      })
    },
    fetchProvinces () {
      axios
        .get(route('admin.provinces'))
        .then(response => {
          this.provinces = response.data
        })
        .finally(err => {

        })
    },
       
    updateSearchQuery (val) {
      this.gridApi.setQuickFilter(val)
    },
    setColumnFilter (column, val) {
      const filter = this.gridApi.getFilterInstance(column)
      let modelObj = null
      if (val !== 'all' || val != '') {
        modelObj = { type: 'equals', filter: val }
      }
      filter.setModel(modelObj)
      this.gridApi.onFilterChanged()
    },
    resetColFilters () {
      this.gridApi.onFilterChanged()
      this.$refs.filterCard.removeRefreshAnimation()
      this.socialFilter = null
      this.regionFilter = null
      this.counselorFilter = null
      this.statusFilter = null
      this.eventFilter = null
      this.date = null
      this.queryString = null
      this.initialQueryString()
      this.fetchEnquiries()
    },
    filterDateRangeEnquiries (date) {
      if (date.length > 1) {
        const start_date = moment(date[0]).format('MM/DD/YYYY')
        const end_date = moment(date[1]).format('MM/DD/YYYY')
        this.queryString = {
          ...this.queryString,
          start_date,
          end_date
        }
        this.fetchEnquiries()
      }
    },
    initialQueryString () {
      const role = JSON.parse(localStorage.getItem('roles'))[0]
      const user = JSON.parse(localStorage.getItem('admin_user'))
      if (['Administrator', 'Senior Operations Manager'].includes(role)) {
        this.queryString = {
          ...this.initialQuery
        }
      } else if (['SubAdmin', 'Branch Manager', 'Operations Manager'].includes(role)) {
        this.queryString = {
          region: user.region,
          ...this.initialQuery
        }
      } else {
        this.queryString = {
          user_id: user.id,
          ...this.initialQuery
        }
      }
    }
  }
}
</script>
<style lang="scss">
.ag-unselectable {
    -webkit-user-select: auto !important;
    -moz-user-select: auto !important;
    -ms-user-select: auto !important;
    user-select: auto !important;
}
</style>