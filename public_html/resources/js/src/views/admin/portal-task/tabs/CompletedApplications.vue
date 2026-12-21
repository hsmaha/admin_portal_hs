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

    <vx-card v-permission="'completed_applications_view'">
      <!-- TABLE ACTION ROW -->
      <div class="flex flex-wrap justify-between items-center">
        <!-- ITEMS PER PAGE -->
        <div class="mb-4 md:mb-0 mr-4 ag-grid-table-actions-left">
          <vs-dropdown
            vs-trigger-click
            class="cursor-pointer"
          >
            <div
              class="p-2 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2">
                {{
                  currentPage * paginationPageSize -
                    (paginationPageSize - 1)
                }}
                -
                {{
                  applications.length -
                    currentPage * paginationPageSize >
                    0
                    ? currentPage * paginationPageSize
                    : applications.length
                }}
                of {{ totalRows }}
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
            class=" mr-4"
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
      <vs-pagination
        v-model="currentPage"
        :total="totalPages"
      />
    </vx-card>
    <not-authorized
      v-permission:unless="'completed_applications_view'"
    />
  </div>
</template>

<script>
import Vue from 'vue'
import { AgGridVue } from 'ag-grid-vue'
import '@sass/vuexy/extraComponents/agGridStyleOverride.scss'
import CellRendererPriority from '../cell-renderer/CellRendererPriority'
import CompletedCellRendererActions from '../cell-renderer/CompletedCellRendererActions'
import ExportExcel from '../../ExportExcel'
import EditApplicationDialog from '../dialogs/EditApplicationDialog'
import Filters from '../Filters.vue'
import ComposeEmailDialog from '../dialogs/ComposeEmailDialog.vue'
import CellRendererStatus from '../cell-renderer/CellRendererStatus.vue'

// const regionGetter = function (params) {
//   if (params.data.province_id) {
//     return params.data.province.name
//   } else if (params.data.location) {
//     return params.data.location
//   } else {
//     return null
//   }
// }
export default {
  components: {
    AgGridVue,
    ExportExcel,
    EditApplicationDialog,
    Filters,
    ComposeEmailDialog
  },
  data () {
    return {
      headerTitle: [
        'Task ID',
        'Counselor',
        'DateTime',
        'Priority'
      ],
      headerVal: [
        'task_id',
        'counselor',
        'navigation',
        'task_desc',
        'priority',
        'status',
        'created_at'
      ],
      isComposeEmailActive: false,
      composeApplication: {},
      applications: [],
      filterInitial: {
        status: 'Completed'
      },
      filter: {},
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
        resizable: true
      },
      columnDefs: [
        // {
        //   // headerName: 'Actions',
        //   field: 'actions',
        //   width: 130,
        //   // cellRendererFramework: Vue.extend(
        //   //   CompletedCellRendererActions
        //   // )
        // },
        {
          headerName: 'Priority', field: 'priority', width: 100,
          cellRendererFramework: Vue.extend(CellRendererPriority)
        },
        {
          headerName: 'Counselor', field: 'counselor', width: 150
        },
        {
          headerName: 'Navigation Bar', field: 'navigation', width: 150
        },
        {
          headerName: 'Task', field: 'task_desc', width: 600
        },
        
        {
          headerName: 'Status',
          field: 'status',
          cellRendererFramework: Vue.extend(CellRendererStatus)
        },
        {
          headerName: 'Date', field: 'created_at', width: 300,
          cellRenderer: (data) => {
          return new Date(data.value).toLocaleDateString()
      }
    }          
      ],
      components: {
        CompletedCellRendererActions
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
    totalRows(){
      if (this.gridApi){
        return this.gridApi.paginationGetRowCount()
        
      }else{
         return 0
      }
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
  mounted () {
    this.$root.$on('email-compose-application', obj => {
      this.isComposeEmailActive = true
      this.composeApplication = obj.application
    })
    this.gridApi = this.gridOptions.api
  },
  created () {
    this.initialQueryString()
  },
  methods: {
    closeEmailCompose () {
      this.isComposeEmailActive = false
    },
    filterUpdate (filterQuery) {
      this.filter = Object.assign({
        ...this.filterInitial,
        ...filterQuery
      })
      this.fetchApplications()
    },
    fetchApplications () {
      this.$vs.loading({
        scale: 0.9
      })
      const queryString = this.$helpers.convertObjectToQueryString(
        this.filter
      )

      axios
      .get(`/api/admin/gettasks/1`)
        .then(response => {
          console.log("response here",response.data.data);
          this.applications = response.data.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    updateSearchQuery (val) {
      this.gridApi.setQuickFilter(val)
    },
    resetColFilters () {
      this.gridApi.onFilterChanged()
      this.initialQueryString()
    },

    initialQueryString () {
      this.filter = { ...this.filterInitial }
      const role = JSON.parse(localStorage.getItem('roles'))[0]
      const user = JSON.parse(localStorage.getItem('admin_user'))
      if (['Administrator', 'Senior Operations Manager'].includes(role)) {
        //    this.filter = this.fiter;
      } else if (
        ['SubAdmin', 'Branch Manager', 'Operations Manager'].includes(
          role
        )
      ) {
        this.filter.region = user.region
      } else if (['Counselor'].includes(role)) {
        this.filter.counselor_id = user.id
      }
      this.fetchApplications()
    }
  }
}
</script>

<style lang="scss" scoped></style>
