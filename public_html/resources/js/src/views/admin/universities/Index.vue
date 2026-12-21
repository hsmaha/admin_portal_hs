<template>
  <div id="ag-grid-demo">
    <div class="vx-row">
      <div class="vx-col md:w-1/2 sm:w-1/2 w-full">
        <h2 class="py-6">
          <span style="text-transform: capitalize">{{
            $route.params.country
          }}</span>
          Universities
        </h2>
      </div>
      <div
        v-permission="'universities_add_action'"
        class="vx-col md:w-1/2 sm:w-1/2 w-full justify-end text-right mt-4"
      >
        <vs-button
          :to="`/admin/university/add/${$route.params.country}`"
        >Add New University</vs-button>
      </div>
    </div>
    <vx-card v-permission="'universities_display'">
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
                  universities.length -
                    currentPage * paginationPageSize >
                    0
                    ? currentPage * paginationPageSize
                    : universities.length
                }}
                of {{ universities.length }}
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
            :data="universities"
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
        :row-data="universities"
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
      v-permission:unless="'universities_display'"
    />

    <documents-dialog />
  </div>
</template>

<script>
import Vue from 'vue'
import { AgGridVue } from 'ag-grid-vue'
import '@sass/vuexy/extraComponents/agGridStyleOverride.scss'
// Cell Renderer
import CellRendererApplyLink from './cell-renderer/CellRendererApplyLink'
import CellRendererWebsiteLink from './cell-renderer/CellRendererWebsiteLink'
import CellRendererApplyWebsite from './cell-renderer/CellRendererApplyWebsite'
import CellRendererActions from './cell-renderer/CellRendererActions'
import CellRendererViewCourses from './cell-renderer/CellRendererViewCourses'
import ExportExcel from '../ExportExcel'
import DocumentsDialog from './DocumentsDialog.vue'

export default {
  components: {
    AgGridVue,
    ExportExcel,
    DocumentsDialog
  },
  data () {
    return {
      rowSelection: null,
      headerTitle: [
        'ID',
        'Title',
        'Category',
        'Agency Code',
        'Agreement',
        'Medium',
        'Application Fees',
        'Apply Link',
        'Website Link',
        'Login ID',
        'Login Pass',
        'Account Manager',
        'Manager Email',
        'Manager WhatsApp',
        'International Office',
        'Visa Grants',
        'Application Number',
        'Agent Commision'
      ],
      headerVal: [
        'id',
        'title',
        'agency_code',
        'category',
        'agreement',
        'medium',
        'fees',
        'apply_link',
        'website_link',
        'login_id',
        'login_password',
        'account_manager',
        'manager_email',
        'manager_whatsapp',
        'international_office',
        'visagrants_count',
        'applications_count',
        'agent_commision'
      ],
      universityFilter: { label: 'All', value: 'all' },
      studyLevels: [],
      countries: [],
      universities: [],
      searchQuery: '',
      gridOptions: {
        rowHeight: 40,
        headerHeight: 40,
        onGridReady (params) {
          this.gridApi = params.api
          this.gridColumnApi = params.columnApi
        }
      },
      gridApi: null,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true
      },
      columnDefs: [
        {
          headerName: 'Actions',
          field: 'actions',
          width: 100,
          cellRendererFramework: Vue.extend(CellRendererActions)
        },
        { headerName: 'ID', field: 'id', width: 80 },
        { headerName: 'Applications', field: 'applications_count', width: 100 },
        { headerName: 'Visa Grants', field: 'visagrants_count', width: 100 },
        { headerName: 'Title', field: 'title', width: 240 },
        { headerName: 'Agency Code', field: 'agency_code' },
        { headerName: 'Category', field: 'category' },
        {
          headerName: 'Apply Link',
          field: 'apply_link',
          cellRendererFramework: Vue.extend(CellRendererApplyLink)
        },
        {
          headerName: 'Website Link',
          field: 'website_link',
          cellRendererFramework: Vue.extend(CellRendererWebsiteLink)
        },
        {
          headerName: 'Apply Website',
          field: 'apply_website',
          cellRendererFramework: Vue.extend(CellRendererApplyWebsite)
        },
        { headerName: 'Agreement', field: 'agreement' },
        { headerName: 'Medium', field: 'medium' },
        { headerName: 'Application Fees', field: 'fees' },
        { headerName: 'Login ID', field: 'login_id' },
        { headerName: 'Login Pass', field: 'login_password' },
        { headerName: 'Account Manager', field: 'account_manager' },
        { headerName: 'Manager Email', field: 'manager_email' },
        { headerName: 'Manager WhatsApp', field: 'manager_whatsapp' },
        { headerName: 'International Office', field: 'international_office' },
        {
          headerName: 'Courses',
          field: 'courses',
          cellRendererFramework: Vue.extend(CellRendererViewCourses)
        }
      ],
      components: {
        CellRendererActions,
        CellRendererApplyLink,
        CellRendererWebsiteLink,
        CellRendererApplyWebsite,
        CellRendererViewCourses
      }
    }
  },
  computed: {
    paginationPageSize () {
      if (this.gridApi) return this.gridApi.paginationGetPageSize()
      else return 10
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
  beforeMount () {
    this.rowSelection = 'multiple'
    this.fetchUniversities()
  },
  mounted () {
    this.gridApi = this.gridOptions.api
  },
  methods: {
    fetchUniversities () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.universities.index'), {
          params: {
            country: this.$route.params.country
          }
        })
        .then(response => {
          this.universities = response.data
          this.$vs.loading.close()
        })
    },

    updateSearchQuery (val) {
      this.gridApi.setQuickFilter(val)
    },
    resetColFilters () {
      this.gridApi.setFilterModel(null)
      this.gridApi.onFilterChanged()

      this.$refs.filterCard.removeRefreshAnimation()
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
