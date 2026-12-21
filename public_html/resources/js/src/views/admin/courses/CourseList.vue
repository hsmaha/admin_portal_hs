<template>
  <div id="ag-grid-demo">
    <div class="vx-row">
      <div class="vx-col md:w-1/2 sm:w-1/2 w-full">
        <h2
          v-if="selectedUniversity"
          class="py-6"
        >
          <span style="text-transform: capitalize">{{
            selectedUniversity.title
          }}</span>
          Courses ({{ selectedUniversity.country.name }})
        </h2>
      </div>
      <div
        class="vx-col md:w-1/2 sm:w-1/2 w-full justify-end text-right mt-4"
      >
        <vs-button
          v-if="selectedUniversity"
          v-permission="'universities_display'"
          style="display: inline-flex"
          icon-pack="feather"
          icon="icon-arrow-left"
          :to="
            `/admin/universites/${selectedUniversity.country.slug}`
          "
        >Back to University Listings
        </vs-button>
        <vs-button
          v-permission="'courses_add_action'"
          :to="`/admin/course/add/${$route.params.university}`"
        >Add New Course</vs-button>
      </div>
    </div>
    <vx-card v-permission="'courses_display'">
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
                  courses.length -
                    currentPage * paginationPageSize >
                    0
                    ? currentPage * paginationPageSize
                    : courses.length
                }}
                of {{ courses.length }}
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
          <courses-next-date-dialogue
            v-if="selectedUniversity"
            :country="selectedUniversity.country.id"
            type="active_list"
            @datechanged="fetchCourses"
          />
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
        :row-data="courses"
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
    <not-authorized v-permission:unless="'courses_display'" />
  </div>
</template>

<script>
import Vue from 'vue'
import { AgGridVue } from 'ag-grid-vue'
import '@sass/vuexy/extraComponents/agGridStyleOverride.scss'
import ExportExcel from '../ExportExcel'
import CellRendererActions from './cell-renderer/CellRendererActions'
import CoursesNextDateDialogue from './CoursesNextDateDialogue'

export default {
  components: {
    AgGridVue,
    ExportExcel,
    CoursesNextDateDialogue
  },
  data () {
    return {
      selectedUniversity: null,
      rowSelection: null,
      headerTitle: [
        'ID',
        'Course Title',
        'University',
        'Qualification',
        'Next Starting',
        'National Rank',
        'Visits'
      ],
      headerVal: [
        'id',
        'title',
        'university.title',
        'qualification',
        'start_date',
        'national_rank',
        'visits'
      ],
      universityFilter: { label: 'All', value: 'all' },
      courses: [],
      countries: [],
      universities: [],
      searchQuery: '',
      gridOptions: {
        rowHeight: 40,
        headerHeight: 35,
        onGridReady (params) {
          this.gridApi = params.api
          this.gridColumnApi = params.columnApi
          params.api.sizeColumnsToFit()
        }
      },
      gridApi: null,
      activePrompt: false,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true
      },
      columnDefs: [
        { headerName: 'ID', field: 'id' },
        { headerName: 'Title', field: 'title' },
        { headerName: 'University', field: 'university.title' },
        { headerName: 'Qualification', field: 'qualification' },
        { headerName: 'Next Starting', field: 'start_date' },
        { headerName: 'National Rank', field: 'national_rank' },
        { headerName: 'Visits', field: 'visits' },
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
  watch: {
    universityFilter (obj) {
      this.setColumnFilter('university.title', obj.title)
    }
  },
  beforeMount () {
    this.rowSelection = 'multiple'
    this.fetchCourses()
  },
  mounted () {
    this.gridApi = this.gridOptions.api
  },
  methods: {
    fetchCourses () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.courses.index'), {
          params: {
            university: this.$route.params.university
          }
        })
        .then(response => {
          this.courses = response.data.courses
          this.countries = response.data.countries
          this.universities = response.data.universities
          this.selectedUniversity = response.data.university
          this.$vs.loading.close()
        })
    },

    updateSearchQuery (val) {
      this.gridApi.setQuickFilter(val)
    },

    renameKeys (obj, newKeys) {
      const keyValues = Object.keys(obj).map(key => {
        const newKey = newKeys[key] || key
        return { [newKey]: obj[key] }
      })
      return Object.assign({}, ...keyValues)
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
      this.gridApi.setFilterModel(null)
      this.gridApi.onFilterChanged()

      this.$refs.filterCard.removeRefreshAnimation()
    }
  }
}
</script>
