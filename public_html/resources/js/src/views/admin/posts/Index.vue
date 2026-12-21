<template>
  <div id="ag-grid-demo">
    <div class="vx-row">
      <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
        <add-post-dialog @post-added="fetchPosts" />
      </div>
      <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
        <add-tag-dialog />
      </div>
    </div>
    <edit-post-dialog @post-updated="fetchPosts" />
    <vx-card class="mt-3">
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
                  posts.length -
                    currentPage * paginationPageSize >
                    0
                    ? currentPage * paginationPageSize
                    : posts.length
                }}
                of {{ posts.length }}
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
        </div>
      </div>
      <ag-grid-vue
        ref="agGridTable"
        :components="components"
        :grid-options="gridOptions"
        class="ag-theme-material w-100 my-4 ag-grid-table"
        :column-defs="columnDefs"
        :default-col-def="defaultColDef"
        :row-data="posts"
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
  </div>
</template>

<script>
import Vue from 'vue'
import { AgGridVue } from 'ag-grid-vue'
import '@sass/vuexy/extraComponents/agGridStyleOverride.scss'
// Cell Renderer
import CellRendererActions from './cell-renderer/CellRendererActions'
import CellRendererStatus from './cell-renderer/CellRendererStatus'
import AddPostDialog from './AddPostDialog'
import AddTagDialog from '../tags/AddTagDialog'
import EditPostDialog from './EditPostDialog'
export default {
  components: {
    AgGridVue,
    AddPostDialog,
    AddTagDialog,
    EditPostDialog
  },
  data () {
    return {
      rowSelection: null,
      posts: [],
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
      activePrompt: false,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true
      },
      columnDefs: [
        { headerName: 'Title', field: 'title', width: 240 },
        { headerName: 'Excerpt', field: 'excerpt' },
        { headerName: 'Views', field: 'views', width: 60 },
        {
          headerName: 'Published',
          field: 'actions',
          width: 80,
          cellRendererFramework: Vue.extend(CellRendererStatus)
        },
        {
          headerName: 'Actions',
          field: 'actions',
          width: 80,
          cellRendererFramework: Vue.extend(CellRendererActions)
        }
      ],
      components: {
        CellRendererStatus,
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
      this.setColumnFilter('title', obj.title)
    }
  },
  beforeMount () {
    this.rowSelection = 'multiple'
    this.fetchPosts()
  },
  mounted () {
    this.gridApi = this.gridOptions.api
  },
  methods: {
    fetchPosts () {
      this.$vs.loading({
        scale: 0.9
      })
      axios.get(route('admin.posts.index')).then(response => {
        this.posts = response.data
        this.$vs.loading.close()
      })
    },

    updateSearchQuery (val) {
      this.gridApi.setQuickFilter(val)
    }
  }
}
</script>
<style lang="scss">
.con-input-upload {
    height: 2.5rem;
    padding: 0px;
    margin: 0px;
    width: 100%;
}
.con-img-upload {
    padding: 0px;
    margin: 0px;
}
.vs-popup {
   width: 800px !important;
}
.tox-tinymce-aux {
    z-index: 203000 !important;
}
.ag-unselectable {
    -webkit-user-select: auto !important;
    -moz-user-select: auto !important;
    -ms-user-select: auto !important;
    user-select: auto !important;
}
</style>
