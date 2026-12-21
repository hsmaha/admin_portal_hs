<template>
  <div id="ag-grid-demo">
    <vx-card
      ref="filterCard"
      v-permission="'qrcodes_leads_view'"
      title="Filters"
      class="user-list-filters mb-4"
      :filter-card="true"
      action-buttons
      @refresh="resetColFilters"
      @remove="resetColFilters"
    >
      <div class="vx-row">
        <div class="vx-col md:w-1/4 sm:w-1/2 w-full">
          <vs-select
            v-model="qrCodeLeadFilter"
            class="w-full select-large"
            placeholder="Select Branch"
            autocomplete
          >
            <vs-select-item
              v-for="(branch, index) in branches"
              :key="index"
              :value="branch.title"
              :text="branch.title"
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
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <vs-button @click="resetColFilters()">
            Reset
          </vs-button>
        </div>
      </div>
    </vx-card>
    <div
      v-permission="'qrcodes_leads_view'"
      class="vx-col md:w-1/2 sm:w-1/2 w-full"
    >
      <h2
        v-if="$route.params.id && enquiries.length > 0"
        class="py-6"
      >
        <span style="text-transform: capitalize">{{
          enquiries[0].event.name
        }}</span>
      </h2>
    </div>

    <vx-card v-permission="'qrcodes_leads_view'">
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
      <vs-pagination
        v-model="currentPage"
        :total="totalPages"
      />
    </vx-card>
    <not-authorized
      v-permission:unless="'qrcodes_leads_view'"
    />
  </div>
</template>

<script>
import Vue from 'vue'
import { AgGridVue } from 'ag-grid-vue'
import '@sass/vuexy/extraComponents/agGridStyleOverride.scss'
import CellRendererActions from './cell-renderer/CellRendererActions'
import CellRendererSelection from './cell-renderer/CellRendererSelection'
import CellRendererStatusSelection from './cell-renderer/CellRendererStatusSelection'
import CellRendererStatus from './cell-renderer/CellRendererStatus'
import ExportExcel from '../ExportExcel'
import flatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'
import moment from 'moment'

export default {
  components: {
    AgGridVue,
    ExportExcel,
    flatPickr
  },
  data () {
    return {
      counselors: [],
      queryString: null,
      socialFilter: { label: 'All', value: 'all' },
      regionFilter: { label: 'All', value: 'all' },
      counselorFilter: { label: 'All', value: 'all' },
      statusFilter: { label: 'All', value: 'all' },
      statuses: [
        'Open',
        'Follow Up',
        'Important',
        'Not Attend Call',
        'Mobile Off',
        'Most Urgent',
        'No Response',
        'Future Student',
        'Visited',
        '2nd Follow Up',
        '3rd Follow Up',
        '4th Follow Up',
        'Closed'
      ],
      date: null,
      pickerConfig: {
        mode: 'range',
        dateFormat: 'Y-m-d'
      },
      branches: [],
      headerTitle: [
        'QrCode ID',
        'First Name',
        'Last Name',
        'Counselor',
        'Branch',
        'Email',
        'Mobile',
        'Study Destination',
        'Last Qualification',
        'Year Of Completion',
        'Have you done IELTS',
        'Sponsor Your Studies',
        'Source of Visit',
        'Social Source',
        'Total Fees',
        'DateTime'
      ],
      headerVal: [
        'qrcode_id',
        'first_name',
        'last_name',
        'user.name',
        'location',
        'email',
        'mobile_number',
        'study_destination',
        'last_qualification',
        'year_completion',
        'is_done_ielts',
        'study_sponsor',
        'source_of_visit',
        'social_source',
        'total_fees',
        'created_at'
      ],
      qrCodeLeadFilter: { label: 'All', value: 'all' },
      enquiries: [],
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
      initialQuery: {
        type: 'qrcode',
        process_status: 'None'
      },
      gridApi: null,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true
      },
      columnDefs: [
        { headerName: 'ID', field: 'id' },
        { headerName: 'QrCode ID', field: 'qrcode_id', width: 120 },
        { headerName: 'First Name', field: 'first_name' },
        { headerName: 'Last Name', field: 'last_name' },
        { headerName: 'Mobile', field: 'mobile_number' },
        { headerName: 'Collected Fees', field: 'total_fees_collected' },
        { headerName: 'Region', field: 'location' },
        { headerName: 'DateTime', field: 'created_at', width: 260 },
        {
          headerName: 'Select',
          field: 'select',
          cellRendererFramework: Vue.extend(CellRendererSelection)
        },
        {
          headerName: 'Select Status',
          field: 'status',
          width: 130,
          cellRendererFramework: Vue.extend(CellRendererStatusSelection)
        },

        {
          headerName: 'Status',
          field: 'status',
          width: 130,
          cellRendererFramework: Vue.extend(CellRendererStatus)
        },
        {
          headerName: 'Actions',
          field: 'actions',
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
    qrCodeLeadFilter (title) {
      this.setColumnFilter('location', title)
    },
    counselorFilter (counselorId) {
      this.queryString = this.$helpers.convertObjectToQueryString({
        user_id: counselorId,
        ...this.initialQuery
      })
      this.fetchEnquiries()
    },
    statusFilter (status) {
      if (status !== null) {
        this.setColumnFilter('status', status)
      }
    }
  },
  mounted () {
    this.initialQueryString()
    this.counselors = this.$store.state.activeCounselors
    this.$root.$on('status', () => {
      if (!this.queryString) {
        this.initialQueryString()
      }
      this.fetchEnquiries()
    })
    this.fetchEnquiries()
    this.fetchBranches()
    this.gridApi = this.gridOptions.api
  },
  methods: {
    fetchEnquiries () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(`/api/admin/enquires?${  this.queryString}`)
        .then(response => {
          this.enquiries = response.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    fetchBranches () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.branches'))
        .then(response => {
          this.branches = response.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
      
    updateSearchQuery (val) {
      this.gridApi.setQuickFilter(val)
    },
    setColumnFilter (column, val) {
      const filter = this.gridApi.getFilterInstance(column)
      let modelObj = null

      if (val !== 'all' || val !== '') {
        modelObj = { type: 'equals', filter: val }
      }

      filter.setModel(modelObj)
      this.gridApi.onFilterChanged()
    },
    resetColFilters () {
      this.gridApi.setFilterModel(null)
      this.gridApi.onFilterChanged()

      this.$refs.filterCard.removeRefreshAnimation()
      this.queryString = this.$helpers.convertObjectToQueryString(
        this.initialQuery
      )
      this.fetchEnquiries()
    },
    filterDateRangeEnquiries (date) {
      if (date.length > 1) {
        const start_date = moment(date[0]).format('MM/DD/YYYY')
        const end_date = moment(date[1]).format('MM/DD/YYYY')
        this.queryString = this.$helpers.convertObjectToQueryString({
          start_date,
          end_date,
          ...this.initialQuery
        })
        this.fetchEnquiries()
      }
    },
    initialQueryString () {
      const role = JSON.parse(localStorage.getItem('roles'))[0]
      const user = JSON.parse(localStorage.getItem('admin_user'))
      if (['Administrator', 'Senior Operations Manager'].includes(role)) {
        this.queryString = this.$helpers.convertObjectToQueryString({
          ...this.initialQuery
        })
      } else if (['SubAdmin', 'Branch Manager', 'Operations Manager'].includes(role)) {
        this.queryString = this.$helpers.convertObjectToQueryString({
          region: user.region,
          ...this.initialQuery
        })
      } else {
        this.queryString = this.$helpers.convertObjectToQueryString({
          user_id: user.id,
          ...this.initialQuery
        })
      }
    }
  }
}
</script>
