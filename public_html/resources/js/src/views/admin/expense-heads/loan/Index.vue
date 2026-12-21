<template>
  <div>
    <div class="flex flex-row justify-between">
      <add-dialog @emp-loan="getEmpLoan" />
      <email-loan />
    </div>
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
                  EmpLoan.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : EmpLoan.length
                }}
                of {{ EmpLoan.length }}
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
            :data="EmpLoan"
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
        :row-data="EmpLoan"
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
import AddDialog from "./dialogs/addEmpLoan";
import EmpLoanCellRenderer from "./cell-renderer/EmpLoanCellRenderer";
import CellRendererStatus from "./cell-renderer/CellRendererStatus";
import EmailLoan from "./dialogs/EmailLoan.vue";
export default {
  components: {
    AgGridVue,
    ExportExcel,
    AddDialog,
    EmailLoan,
  },
  data() {
    return {
      addPrompt: false,
      EmpLoan: [],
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
      headerTitle: [
        "EmpLoan ID",
        "Employee ID",
        "Employee Name",
        "EmpLoan",
        "Created at",
      ],
      headerVal: ["loan_id ", "emp_id", "emp_name", "loan_period", "created_at"],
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
          width: 170,
          cellRendererFramework: Vue.extend(EmpLoanCellRenderer),
        },

        { headerName: "ID", field: "loan_id", width: 90 },
        {
          headerName: "Status",
          field: "status",
          cellRendererFramework: Vue.extend(CellRendererStatus),
        },
        { headerName: "Employee ID", field: "emp_id", width: 90 },
        { headerName: "Employee Name", field: "emp_name", width: 90 },

        { headerName: "Loan Period", field: "loan_period" },
        { headerName: "Amount", field: "loan_amount" },
        { headerName: "Recovered", field: "recovered_amount" },
        { headerName: "Recovery", field: "recovery_amount" },

        {
          headerName: "Created At",
          field: "created_at",
          cellRenderer: (data) => {
            return new Date(data.value).toLocaleDateString();
          },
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
    this.initialQueryString();

    this.$root.$on("emp-loan", (obj) => {
      console.log("chala expense!");
      this.initialQueryString();
    });
  },
  methods: {
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    getEmpLoan() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/getEmpLoan`)
        .then((response) => {
          console.log("get employee loan", response);
          this.EmpLoan = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    initialQueryString() {
      this.getEmpLoan();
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
  },
};
</script>
