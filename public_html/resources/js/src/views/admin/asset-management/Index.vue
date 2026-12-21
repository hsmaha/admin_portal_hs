<template>
  <div id="ag-grid-demo">
    <filters v-on:filter-change="filterUpdate" v-on:filter-reset="resetColFilters" />

    <edit-asset-dialog
      :isAssetEditActive="isAssetEditActive"
      :editAsset="editAssetData"
      v-on:close="isAssetEditActive = false"
      v-on:asset-saved="fetchAssets()"
    />
    <assign-asset-dialog
      :isAssignActive="isAssignActive"
      :asset="selectedAsset"
      v-on:close="isAssignActive = false"
      v-on:asset-assigned="fetchAssets()"
    />
    <transfer-asset-dialog
      :isTransferActive="isTransferActive"
      :asset="selectedAsset"
      v-on:close="isTransferActive = false"
      v-on:asset-transferred="fetchAssets()"
    />
    <return-asset-dialog
      :isReturnActive="isReturnActive"
      :asset="selectedAsset"
      v-on:close="isReturnActive = false"
      v-on:asset-returned="fetchAssets()"
    />

    <div class="vx-row">
      <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
        <add-asset-dialog
          v-permission="'asset_create'"
          v-on:asset-saved="fetchAssets()"
        />
      </div>
    </div>

    <vx-card class="mt-3" v-permission="'asset_view'">
      <div class="flex flex-wrap justify-between items-center">
        <div class="mb-4 md:mb-0 mr-4 ag-grid-table-actions-left">
          <vs-dropdown vs-trigger-click class="cursor-pointer">
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2">
                {{ currentPage * paginationPageSize - (paginationPageSize - 1) }}
                -
                {{
                  assets.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : assets.length
                }}
                of {{ assets.length }}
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
              <vs-dropdown-item @click="gridApi.paginationSetPageSize(50)">
                <span>50</span>
              </vs-dropdown-item>
            </vs-dropdown-menu>
          </vs-dropdown>
        </div>

        <div
          class="flex flex-wrap items-center justify-between ag-grid-table-actions-right"
        >
          <vs-input
            class="mb-4 md:mb-0 mr-4"
            v-model="searchQuery"
            @input="updateSearchQuery"
            placeholder="Search assets, employees..."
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
        :rowData="assets"
        colResizeDefault="shift"
        :animateRows="true"
        rowSelection="multiple"
        :pagination="true"
        :paginationPageSize="paginationPageSize"
        :suppressPaginationPanel="true"
      ></ag-grid-vue>

      <vs-pagination :total="totalPages" v-model="currentPage" />
    </vx-card>
    <not-authorized v-permission:unless="'asset_view'"></not-authorized>
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import CellRendererActions from "./cell-renderer/CellRendererActions";
import CellRendererStatus from "./cell-renderer/CellRendererStatus";
import Filters from "./Filters.vue";
import AddAssetDialog from "./dialogs/AddAssetDialog.vue";
import EditAssetDialog from "./dialogs/EditAssetDialog.vue";
import AssignAssetDialog from "./dialogs/AssignAssetDialog.vue";
import TransferAssetDialog from "./dialogs/TransferAssetDialog.vue";
import ReturnAssetDialog from "./dialogs/ReturnAssetDialog.vue";

export default {
  components: {
    AgGridVue,
    CellRendererActions,
    Filters,
    AddAssetDialog,
    EditAssetDialog,
    AssignAssetDialog,
    TransferAssetDialog,
    ReturnAssetDialog,
  },
  data() {
    return {
      assets: [],
      filter: {},
      searchQuery: "",
      isAssetEditActive: false,
      editAssetData: null,
      isAssignActive: false,
      isTransferActive: false,
      isReturnActive: false,
      selectedAsset: null,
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
        { headerName: "Asset Code", field: "asset_code", width: 140 },
        { headerName: "Type", field: "asset_type", width: 100 },
        { headerName: "Brand", field: "brand", width: 130 },
        { headerName: "Model", field: "model", width: 150 },
        { headerName: "Serial Number", field: "serial_number", width: 160 },
        {
          headerName: "Status",
          field: "status",
          width: 130,
          cellRendererFramework: Vue.extend(CellRendererStatus),
        },
        {
          headerName: "Current Holder",
          field: "current_assignment.employee_name",
          width: 170,
          valueGetter: (params) =>
            params.data.current_assignment
              ? params.data.current_assignment.employee_name
              : "-",
        },
        {
          headerName: "Branch",
          field: "current_assignment.branch",
          width: 130,
          valueGetter: (params) =>
            params.data.current_assignment ? params.data.current_assignment.branch : "-",
        },
        { headerName: "Warranty Expiry", field: "warranty_expiry", width: 150 },
        {
          headerName: "Actions",
          field: "actions",
          width: 100,
          cellRendererFramework: Vue.extend(CellRendererActions),
        },
      ],
      components: {
        CellRendererActions,
        CellRendererStatus,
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
  methods: {
    filterUpdate(filterQuery) {
      this.filter = Object.assign({ ...filterQuery });
      this.fetchAssets();
    },
    fetchAssets() {
      this.$vs.loading({ scale: 0.9 });
      let queryString = this.$helpers.convertObjectToQueryString(this.filter);
      axios
        .get("/api/admin/assets?" + queryString)
        .then((response) => {
          console.log("ww", response);

          this.assets = response.data;
          this.$vs.loading.close();
        })
        .catch(() => {
          this.$vs.loading.close();
        });
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    resetColFilters() {
      this.gridApi.onFilterChanged();
      this.filter = {};
      this.fetchAssets();
    },
  },
  mounted() {
    this.gridApi = this.gridOptions.api;
    this.fetchAssets();

    this.$root.$on("edit-asset", (obj) => {
      this.editAssetData = obj;
      this.isAssetEditActive = true;
    });
    this.$root.$on("assign-asset", (obj) => {
      this.selectedAsset = obj;
      this.isAssignActive = true;
    });
    this.$root.$on("transfer-asset", (obj) => {
      this.selectedAsset = obj;
      this.isTransferActive = true;
    });
    this.$root.$on("return-asset", (obj) => {
      this.selectedAsset = obj;
      this.isReturnActive = true;
    });
  },
  beforeDestroy() {
    this.$root.$off("edit-asset");
    this.$root.$off("assign-asset");
    this.$root.$off("transfer-asset");
    this.$root.$off("return-asset");
  },
};
</script>
