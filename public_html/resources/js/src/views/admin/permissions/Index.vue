<template>
  <div id="ag-grid-demo">

    <div class="vx-row">
      <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
        <add-dialog v-on:permissionsaved="fetchPermissions()" v-permission="'permissions_add_action'" />
      </div>
    </div>

    <vx-card class="mt-3" v-permission="'permissions_display'">
      <!-- TABLE ACTION ROW -->

      <div class="flex flex-wrap justify-between items-center">
        <!-- ITEMS PER PAGE -->

        <div class="mb-4 md:mb-0 mr-4 ag-grid-table-actions-left">
          <vs-dropdown vs-trigger-click class="cursor-pointer">
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2">
                {{
                  currentPage * paginationPageSize - (paginationPageSize - 1)
                }}

                -

                {{
                  permissions.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : permissions.length
                }}

                of {{ permissions.length }}
              </span>

              <feather-icon icon="ChevronDownIcon" svgClasses="h-4 w-4" />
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
            class="mb-4 md:mb-0 mr-4"
            v-model="searchQuery"
            @input="updateSearchQuery"
            placeholder="Search..."
          />
          <export-excel
            :data="permissions"
            :header-val="headerVal"
            :header-title="headerTitle"
          />
        </div>
      </div>

      <ag-grid-vue
        ref="agGridTable"
        :components="components"
        :gridOptions="gridOptions"
        class="ag-theme-material w-100 my-4 ag-grid-table"
        :columnDefs="columnDefs"
        :defaultColDef="defaultColDef"
        :rowData="permissions"
        colResizeDefault="shift"
        :animateRows="true"
        rowSelection="multiple"
        :pagination="true"
        :paginationPageSize="paginationPageSize"
        :suppressPaginationPanel="true"
      ></ag-grid-vue>

      <vs-pagination :total="totalPages" v-model="currentPage" />
    </vx-card>
      <not-authorized v-permission:unless="'permissions_display'"></not-authorized>
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import CellRendererActions from "./cell-renderer/CellRendererActions";
import ExportExcel from "../ExportExcel";
import AddDialog from "./AddDialog";
export default {
  components: {
    AgGridVue,
    CellRendererActions,
    ExportExcel,
    AddDialog,
  },
  data() {
    return {
      rowSelection: null,
      headerTitle: [
        "ID",
        "Name",
      ],
      headerVal: [
        "id",
        "name",
      ],
      permissions: [],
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
        {
          headerName: "Actions",
          field: "actions",
          cellRendererFramework: Vue.extend(CellRendererActions),
        },
      ],
      components: {
        CellRendererActions,
      },
    };
  },
  computed: {
    paginationPageSize() {
      if (this.gridApi) return this.gridApi.paginationGetPageSize();
      else return 10;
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
  beforeMount() {
    this.fetchPermissions();
  },
  methods: {
    fetchPermissions() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios.get(route("admin.permissions.index")).then((response) => {
        this.permissions = response.data;
        this.$vs.loading.close();
      });
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    setColumnFilter(column, val) {
      const filter = this.gridApi.getFilterInstance(column);
      let modelObj = null;
      if (val !== "all" || val != "") {
        modelObj = { type: "equals", filter: val };
      }
      filter.setModel(modelObj);
      this.gridApi.onFilterChanged();
    },
    resetColFilters() {
      this.gridApi.setFilterModel(null);
      this.gridApi.onFilterChanged();
      this.$refs.filterCard.removeRefreshAnimation();
    },
  },
  mounted() {
    this.gridApi = this.gridOptions.api;
  },
};
</script>
