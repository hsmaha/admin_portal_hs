<template>
  <div>
    <add-dialog />
    <vx-card class="mt-3">
      <!-- TABLE ACTION ROW -->
      <div class="flex flex-wrap justify-between items-center">
        <!-- ITEMS PER PAGE -->
        <div class="mb-4 md:mb-0 mr-4 ag-grid-table-actions-left">
          <vs-dropdown vs-trigger-click class="cursor-pointer">
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2">
                {{ currentPage * paginationPageSize - (paginationPageSize - 1) }}
                -
                {{
                  socialAudit.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : socialAudit.length
                }}
                of {{ socialAudit.length }}
              </span>
              <feather-icon icon="ChevronDownIcon" svg-classes="h-4 w-4" />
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
            v-model="searchQuery"
            class="mb-4 md:mb-0 mr-4"
            placeholder="Search..."
            @input="updateSearchQuery"
          />
          <export-excel />
        </div>
      </div>
      <ag-grid-vue
        ref="agGridTable"
        :components="components"
        :grid-options="gridOptions"
        class="ag-theme-material w-100 my-4 ag-grid-table"
        :column-defs="columnDefs"
        :default-col-def="defaultColDef"
        :row-data="socialAudit"
        :postCount="postCount"
        col-resize-default="shift"
        :animate-rows="true"
        row-selection="multiple"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />
      <vs-pagination v-model="currentPage" :total="totalPages" />
    </vx-card>
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../ExportExcel";
import AddDialog from "./dialogs/addsocialAudit";
import CellRendererView from "./cell-renderer/CellRendererView";
export default {
  components: {
    AgGridVue,
    ExportExcel,
    AddDialog,
  },
  data() {
    return {
      addPrompt: false,
      socialAudit: [],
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
      postCount: "",
      filter: {},
      gridApi: null,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true,
      },
      columnDefs: [
        { headerName: "Sno.", valueGetter: "node.rowIndex + 1", width: 100 },
        { headerName: "User", field: "name", width: 200 },
        {
          headerName: "View Summary",
          field: "email",
          width: 300,
          cellRendererFramework: Vue.extend(CellRendererView),
        },
        {
          headerName: "Total Reactions",
          field: "total_reactions",
          width: 400,
          valueFormatter: this.customValueFormatter,
        },
      ],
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
    totalRows() {
      if (this.gridApi) {
        return this.gridApi.paginationGetRowCount();
      } else {
        return 0;
      }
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
    this.getsocialAudit();

    this.$root.$on("expense", (obj) => {
      console.log("chala expense");
      this.getsocialAudit();
    });
    this.rowData.forEach((row, index) => {
      row.serialNumber = index + 1;
    });
  },
  methods: {
    AddsocialAudit() {
      this.addPrompt = true;
    },
    SubmitsocialAudit() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/AddsocialAudit`)
        .then((response) => {
          console.log("add insurance expense", response);
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    getsocialAudit() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/getsocialAudit`)
        .then((response) => {
          console.log("get Audit", response);
          // this.socialAudit = response.data.data;
          this.socialAudit = response.data.data.map((row) => ({
            ...row,
            postCount: response.data.postCount,
          }));
          // this.postCount = response.data.postCount;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    ToasterSuccess(message) {
      this.$vs.notify({
        title: "Success",
        text: message,
        color: "success",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-check-circle",
      });
    },
    ToasterFailed(message) {
      this.$vs.notify({
        title: "Failed",
        text: message,
        color: "danger",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-alert-circle",
      });
    },
    customValueFormatter(params) {
      // Access the original data for the row
      const rowData = params.data;
      const miss = rowData.postCount - rowData.total_reactions;
      return (
        "Post " +
        rowData.postCount +
        " | " +
        rowData.total_reactions +
        " Like(s)" +
        " | " +
        miss +
        " Miss"
      );
    },
  },
};
</script>
