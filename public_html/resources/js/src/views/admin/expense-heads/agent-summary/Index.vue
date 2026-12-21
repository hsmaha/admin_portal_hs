<template>
  <div id="ag-grid-demo">
    <filters
      title="Agent Summary Filters"
      :status-disabled="false"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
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
                  agentSum.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : agentSum.length
                }}
                of {{ agentSum.length }}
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
          <export-excel
            v-permission="'agentSum_exports'"
            :data="agentSum"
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
        :row-data="agentSum"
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
import ExportExcel from "../../ExportExcel";
import Filters from "./Filters";
import CellRendererActions from "./cell-renderer/CellRendererActions";
export default {
  components: {
    AgGridVue,
    ExportExcel,
    Filters,
  },
  data() {
    return {
      agentSum: [],
      stdRec: [],

      headerTitle: [
        "ID",
        "Requested By",
        "Amount",
        "Incentive Type",
        "Student Name",
        "Country",
        "Booking Amount",
        "Total Received",
        "Incentive MonthYear",
        "Purpose",
        "Created At",
      ],
      headerVal: [
        "id",
        "user.name",
        "amount",
        "type",
        "enquiry.name",
        "country.name",
        "enquiry.total_fees",
        "enquiry.payments_sum_amount",
        "incentive_month_year",
        "purpose",
        "created_at",
      ],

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

      filter: {},
      gridApi: null,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true,
      },
      columnDefs: [
        {
          headerName: "Actions",
          field: "actions",
          cellRendererFramework: Vue.extend(CellRendererActions),

          width: 50,
        },
        { headerName: "S.No.", valueGetter: "node.rowIndex + 1", width: 50 },
        { headerName: "Agent", field: "ag_name", width: 100 },
        {
          headerName: "Total Company Share",
          field: "total_share",
          width: 100,
        },
        {
          headerName: "Total Commission Paid",
          field: "total_pay",
          width: 100,
        },
      ],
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
    this.fetchAgentSummary();
  },
  methods: {
    fetchAgentSummary() {
      this.$vs.loading({
        scale: 0.9,
      });
      const queryString = this.$helpers.convertObjectToQueryString(this.filter);
      axios
        .get(`/api/admin/agentSummary?${queryString}`)
        .then((response) => {
          this.agentSum = response.data.final;
          this.stdRec = response.data.record;
          console.log("test inc", this.agentSum);
          console.log("stdRec", this.stdRec);
          // this.calculateTotalProfit(response.data)
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
        });
    },
    filterUpdate(filterQuery) {
      console.log("filter", filterQuery);
      this.filter = Object.assign({
        ...filterQuery,
      });
      this.fetchAgentSummary();
    },
    resetColFilters() {
      this.gridApi.onFilterChanged();
      this.initialQueryString();
    },
    initialQueryString() {
      this.filter = {};
      this.fetchAgentSummary();
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
      this.gridApi.redrawRows();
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
