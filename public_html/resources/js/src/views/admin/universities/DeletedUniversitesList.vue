<template>
  <div id="ag-grid-demo">
       
    <vx-card v-permission="'universites_deleted_display'">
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
            :data="courses"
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
    <not-authorized v-permission:unless="'universites_deleted_display'" />
  </div>
</template>

<script>
import Vue from 'vue'
import { AgGridVue } from 'ag-grid-vue'
import '@sass/vuexy/extraComponents/agGridStyleOverride.scss'
// Cell Renderer
import CellRendererRestoreActions from './cell-renderer/CellRendererRestoreActions'
import CellRendererViewCourses from './cell-renderer/CellRendererViewCourses'
import ExportExcel from '../ExportExcel'

export default {
  components: {
    AgGridVue,
    ExportExcel
  },
  data () {
    return {
      rowSelection: null,
      headerTitle: [
        'University Title',
        'University Rank',
        'Total Courses',
        'Views'
      ],
      headerVal: ['title', 'rank', 'activecourse_count', 'views'],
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
        { headerName: 'Title', field: 'title', width: 240 },
        { headerName: 'Rank', field: 'rank' },
        { headerName: 'Total Course', field: 'activecourse_count' },
        { headerName: 'Views', field: 'views' },
        {
          headerName: 'Actions',
          field: 'actions',
          cellRendererFramework: Vue.extend(CellRendererRestoreActions)
        },
        {
          headerName: 'Courses',
          field: 'courses',
          cellRendererFramework: Vue.extend(CellRendererViewCourses)
        }
      ],
      components: {
        CellRendererRestoreActions,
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
  watch: {
    universityFilter (obj) {
      this.setColumnFilter('title', obj.title)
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
      axios.get(route('admin.universities.deleted')).then(response => {
        this.universities = response.data
        this.$vs.loading.close()
      })
    },

    updateSearchQuery (val) {
      this.gridApi.setQuickFilter(val)
    },
    exportToExcel () {
      this.$helpers.exportToExcel(
        this.universities,
        this.headerVal,
        this.fileName,
        this.cellAutoWidth,
        this.headerTitle
      )
    },
    clearFields () {
      this.fileName = ''
      this.cellAutoWidth = true
      this.selectedFormat = 'xlsx'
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
    }
  }
}
</script>
