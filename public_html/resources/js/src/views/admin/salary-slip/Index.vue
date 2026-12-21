<template>
  <div id="ag-grid-demo">
    <!-- Toolbar: main actions left, tax tools right -->
    <div class="salary-toolbar mt-4">
      <div class="toolbar-group">
        <add-dialog v-permission="'salary_add_view'" @add-salary="getSalaryList" />
        <vs-button
          v-permission="'salary_slip_add_view'"
          icon-pack="feather"
          icon="icon-file-text"
          @click="generateSlipView"
          >Generate Slip</vs-button
        >
        <div v-permission="'salary_add_view'" class="contents">
          <increment-dialog />
        </div>
      </div>
      <div class="toolbar-group">
        <vs-button
          v-permission="'salary_slip_view'"
          type="border"
          icon-pack="feather"
          icon="icon-bar-chart-2"
          @click="$router.push({ name: 'admin-salary-tax-report' })"
          >Salary &amp; Tax Report</vs-button
        >
        <div v-permission="'salary_add_view'" class="contents">
          <tax-slabs-dialog />
        </div>
      </div>
    </div>
    <vx-card v-permission="'salary_slip_view'" class="mt-3">
      <div class="flex flex-wrap justify-between items-center">
        <div class="mb-4 md:mb-0 mr-4 ag-grid-table-actions-left flex items-center">
          <vs-dropdown vs-trigger-click class="cursor-pointer">
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2">
                {{ currentPage * paginationPageSize - (paginationPageSize - 1) }}

                -
                {{
                  salaryInvoices.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : salaryInvoices.length
                }}

                of {{ salaryInvoices.length }}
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
          <span class="tax-auto-badge ml-4">
            <feather-icon icon="PercentIcon" svg-classes="h-3 w-3 mr-1" />
            Income tax auto-calculated &middot; {{ fyLabel }} slabs
          </span>
        </div>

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
            v-permission="'salary_exports'"
            :data="salaryInvoices"
            :header-val="headerVal"
            :header-title="headerTitle"
          />
        </div>
      </div>

      <ag-grid-vue
        :components="components"
        ref="agGridTable"
        :grid-options="gridOptions"
        class="ag-theme-material w-100 my-4 ag-grid-table"
        :column-defs="columnDefs"
        :default-col-def="defaultColDef"
        :row-data="salaryInvoices"
        col-resize-default="shift"
        :animate-rows="true"
        row-selection="multiple"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />

      <vs-pagination v-model="currentPage" :total="totalPages" />
    </vx-card>
    <not-authorized v-permission:unless="'salary_slip_view'" />
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../ExportExcel";
import AddDialog from "./dialogs/AddDialog";
import IncrementDialog from "./dialogs/IncrementDialog";
import CellRendererActions from "./cell-renderer/CellRendererActions";
import generateSlip from "./dialogs/GenerateSlip";
import TaxSlabsDialog from "./dialogs/TaxSlabsDialog";
import { fiscalYearLabel } from "./taxSlabs";

const money = (params) =>
  params.value === undefined || params.value === null || params.value === ""
    ? ""
    : Number(params.value).toLocaleString();
export default {
  components: {
    AgGridVue,
    ExportExcel,
    AddDialog,
    IncrementDialog,
    TaxSlabsDialog,
  },
  data() {
    return {
      salaryInvoices: [],
      fyLabel: fiscalYearLabel(),
      headerTitle: [
        "Employee",
        "Basic Salary",
        "Annual Salary",
        "Tax Slab %",
        "Annual Tax",
        "Monthly Tax",
        "Net Salary",
        "Created At",
      ],
      headerVal: [
        "employee_name",
        "basic_salary",
        "annual_salary",
        "tax_slab",
        "annual_tax",
        "monthly_tax",
        "net_salary",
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
          width: 100,
          cellRendererFramework: Vue.extend(CellRendererActions),
        },
        { headerName: "ID", field: "sal_id", width: 90 },
        {
          headerName: "Name",
          field: "userName", // Use a different field name for flat user name
          valueGetter: (params) => {
            const user = params.data.user;
            if (user && user.first_name && user.last_name) {
              return user.first_name + " " + user.last_name;
            } else {
              return ""; // Or any other default value you prefer
            }
          },
          width: 150,
          // valueFormatter: (params) =>
          //   params.data.user.first_name + " " + params.data.user.last_name,
        },

        { headerName: "Basic Salary", field: "basic_salary", width: 120, valueFormatter: money },
        { headerName: "Annual Salary", field: "annual_salary", width: 130, valueFormatter: money },
        {
          headerName: "Tax Slab",
          field: "tax_slab",
          width: 100,
          valueFormatter: (params) => (params.value === undefined ? "" : Number(params.value) + "%"),
        },
        { headerName: "Annual Tax (Rs)", field: "annual_tax", width: 140, valueFormatter: money },
        {
          headerName: "Monthly Tax (Rs)",
          field: "monthly_tax",
          width: 140,
          valueFormatter: money,
          cellStyle: { color: "rgba(var(--vs-primary), 1)", fontWeight: 600 },
        },
        { headerName: "Net Salary", field: "net_salary", width: 130, valueFormatter: money },
        { headerName: "Created At", field: "created_at", width: 160 },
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
    this.getSalaryList();
    this.$root.$on("update-salary", (obj) => {
      console.log("ct");
      this.getSalaryList();
    });
  },
  methods: {
    generateSlipView() {
      this.$router.push({
        name: "admin-salary-slip-view",
        // params: {
        //   data: "abc",
        // },
      });
    },
    getSalaryList() {
      axios
        .get(`/api/admin/SalaryList`)
        .then((response) => {
          console.log(response);
          this.salaryInvoices = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {});
    },
    updateSearchQuery(val) {
      console.log("val", val);
      this.gridApi.setQuickFilter(val);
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
<style scoped>
.salary-toolbar {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  align-items: center;
  gap: 0.75rem;
}
.toolbar-group {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 0.75rem;
}
.contents {
  display: contents;
}
.tax-auto-badge {
  display: inline-flex;
  align-items: center;
  background: rgba(var(--vs-primary), 0.08);
  color: rgba(var(--vs-primary), 1);
  border-radius: 999px;
  padding: 0.35rem 0.9rem;
  font-size: 0.8rem;
  font-weight: 500;
  white-space: nowrap;
}
</style>
