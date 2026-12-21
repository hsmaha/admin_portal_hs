<template>
  <div id="ag-grid-demo">
    <div class="vx-row">
      <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
        <add-category-dialog
          v-permission="'categories_add_action'"
          :categories="categories"
          @categoriesaved="fetchCategories"
        />
      </div>
    </div>
    <vx-card v-permission="'categories_view'">
      <!-- TABLE ACTION ROW -->
      <div class="flex flex-wrap justify-between items-center mt-3">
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
                  categories.length -
                    currentPage * paginationPageSize >
                    0
                    ? currentPage * paginationPageSize
                    : categories.length
                }}
                of {{ categories.length }}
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
            :data="categories"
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
        :row-data="categories"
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
      v-permission:unless="'categories_view'"
    />
  </div>
</template>

<script>
import Vue from 'vue'
import { AgGridVue } from 'ag-grid-vue'
import '@sass/vuexy/extraComponents/agGridStyleOverride.scss'
import CellRendererActions from './cell-renderer/CellRendererActions'
import AddCategoryDialog from './AddCategoryDialog'
import ExportExcel from '../ExportExcel'

export default {
  components: {
    AgGridVue,
    AddCategoryDialog,
    ExportExcel
  },
  data () {
    return {
      rowSelection: null,
      headerTitle: ['ID', 'Title', 'Parent Category', 'Courses Count'],
      headerVal: ['id', 'title', 'parent.title', 'courses_count'],
      categories: [],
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
        { headerName: 'Parent Category', field: 'parent.title' },
        { headerName: 'Child Category', field: 'title', width: 240 },
        { headerName: 'Courses Count', field: 'courses_count' },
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
    this.fetchCategories()
  },

  mounted () {
    this.gridApi = this.gridOptions.api
  },
  methods: {
    fetchCategories () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.categories.index'))
        .then(response => {
          this.categories = response.data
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