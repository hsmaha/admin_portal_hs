<template>
  <div id="page-user-list">
    <vs-button v-permission="'users_add_action'" to="/admin/users/add/">
      Add New User
    </vs-button>

    <div v-permission="'users_display'" class="vx-card p-6 mt-3">
      <div class="flex flex-wrap items-center">
        <!-- ITEMS PER PAGE -->
        <div class="flex-grow">
          <vs-dropdown vs-trigger-click class="cursor-pointer">
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2"
                >{{ currentPage * paginationPageSize - (paginationPageSize - 1) }}
                -
                {{
                  users.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : users.length
                }}
                of {{ users.length }}</span
              >
              <feather-icon icon="ChevronDownIcon" svg-classes="h-4 w-4" />
            </div>
            <!-- <vs-button class="btn-drop" type="line" color="primary" icon-pack="feather" icon="icon-chevron-down"></vs-button> -->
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
        <vs-input
          v-model="searchQuery"
          class="sm:mr-4 mr-0 sm:w-auto w-full sm:order-normal order-3 sm:mt-0 mt-4"
          placeholder="Search..."
          @input="updateSearchQuery"
        />
        <!-- <vs-button class="mb-4 md:mb-0" @click="gridApi.exportDataAsCsv()">Export as CSV</vs-button> -->

        <!-- ACTION - DROPDOWN -->
        <export-excel :data="users" :header-val="headerVal" :header-title="headerTitle" />
      </div>

      <!-- AgGrid Table -->
      <ag-grid-vue
        ref="agGridTable"
        :components="components"
        :grid-options="gridOptions"
        class="ag-theme-material w-100 my-4 ag-grid-table"
        :column-defs="columnDefs"
        :default-col-def="defaultColDef"
        :row-data="users"
        col-resize-default="shift"
        :animate-rows="true"
        row-selection="multiple"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />

      <vs-pagination v-model="currentPage" :total="totalPages" :max="7" />
    </div>
    <not-authorized v-permission:unless="'users_display'" />
  </div>
</template>

<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../../ExportExcel";
import CellRendererStatus from "../cell-renderer/CellRendererStatus.vue";
import CellRendererLink from "../cell-renderer/CellRendererLink.vue";
import CellRendererActions from "../cell-renderer/CellRendererActions.vue";

export default {
  components: {
    AgGridVue,
    ExportExcel,
  },
  data() {
    return {
      users: [],
      roles: [],
      gridOptions: {
        rowHeight: 40,
        headerHeight: 35,
        onGridReady(params) {
          this.gridApi = params.api;
          this.gridColumnApi = params.columnApi;
          params.api.sizeColumnsToFit();
        },
      },
      headerTitle: ["ID", "Name", "Email", "Designation"],
      headerVal: ["id", "name", "email", "designation"],
      gridApi: null,
      searchQuery: "",
      // AgGrid
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true,
      },
      columnDefs: [
        {
          headerName: "Avatar",
          field: "avatar",
          width: 100,
          cellRendererFramework: Vue.extend(CellRendererLink),
        },
        {
          headerName: "ID",
          field: "id",
          width: 80,
        },
        {
          headerName: "Name",
          field: "name",
          width: 150,
        },
        {
          headerName: "Email",
          field: "email",
          width: 300,
        },
        {
          headerName: "Mobile",
          field: "hs_mobile",
        },
        {
          headerName: "Role",
          field: this.$gates.hasRole("Administrator") ? "roles.0.name" : "",
        },
        {
          headerName: "Designation",
          field: "designation",
        },
        {
          headerName: "Status",
          field: "status",
          cellRendererFramework: Vue.extend(CellRendererStatus),
        },
        {
          headerName: "Actions",
          field: "actions",
          cellRendererFramework: Vue.extend(CellRendererActions),
        },
      ],
      // Cell Renderer Components
      components: {},
    };
  },
  computed: {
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
  mounted() {
    this.gridApi = this.gridOptions.api;
  },
  created() {
    this.fetchUsers();
  },
  methods: {
    fetchUsers() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.users.index"), {
          params: {
            status: 1,
          },
        })
        .then((response) => {
          this.users = response.data;
          console.log("user", this.users);
          this.$vs.loading.close();
        }); 
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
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
