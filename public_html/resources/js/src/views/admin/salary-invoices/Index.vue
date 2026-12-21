<template>
  <div id="ag-grid-demo">
    <filters
      title="Salary Invoices Filters"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <edit-dialog
      v-permission="'salary_invoices_edit'"
      :salary-invoice-edit-active="salaryInvoiceEditActive"
      :salary-invoice-edit="salaryInvoiceEdit"
      @close="salaryInvoiceEditActive = false"
      @salary-invoices-refresh="fetchSalaryInvoices()"
    />
    <div class="vx-row">
      <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
        <add-dialog
          v-permission="'salary_invoices_add'"
          @salary-invoices-refresh="fetchSalaryInvoices()"
        />
      </div>
    </div>
    <div class="vx-row">
      <div class="vx-col md:w-1/6 mt-4">
        <import-dialog
          v-permission="'attendance_import'"
          @import-success="fetchSalaryInvoices"
        />
      </div>
    </div>
    <vx-card v-permission="'salary_invoices_view'" class="mt-3">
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
    <not-authorized v-permission:unless="'salary_invoices_view'" />
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import CellRendererActions from "./cell-renderer/CellRendererActions";
import AddDialog from "./dialogs/AddDialog";
import EditDialog from "./dialogs/EditDialog";
import ExportExcel from "../ExportExcel";
import ImportDialog from "./dialogs/ImportDialog";
import Filters from "./Filters.vue";
export default {
  components: {
    AgGridVue,
    ExportExcel,
    Filters,
    ImportDialog,
    AddDialog,
    EditDialog,
  },
  data() {
    return {
      salaryInvoiceEditActive: false,
      salaryInvoiceEdit: null,
      headerTitle: [
        "User Name",
        "Salary Month",
        "Date",
        "Basic Salary",
        "Extra Duty",
        "Incentive",
        "Late Deduction",
        "Less Deduction",
        "Additional Amount",
        "Commission",
        "Gross Payable",
        "Income Tax Deduction",
        "Total Amount",
        "Created At",
      ],
      headerVal: [
        "user.name",
        "salary_month",
        "date",
        "basic_salary",
        "extra_duty",
        "incentive",
        "late_deduction",
        "less_deduction",
        "additional_amount",
        "commission",
        "gross_payable",
        "income_tax_deduction",
        "total_amount",
        "created_at",
      ],
      salaryInvoices: [],
      banks: [],
      date: null,
      searchQuery: "",
      gridOptions: {
        rowHeight: 40,
        headerHeight: 40,
        onGridReady(params) {
          this.gridApi = params.api;
          this.gridColumnApi = params.columnApi;
          // params.api.sizeColumnsToFit();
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
        { headerName: "ID", field: "id", width: 90 },
        {
          headerName: "Name",
          field: "user.name",
          width: 150,
        },
        {
          headerName: "Salary Month",
          field: "salary_month",
          width: 150,
        },
        { headerName: "Date", field: "date", width: 150 },
        { headerName: "Basic Salary", field: "basic_salary", width: 120 },

        { headerName: "Extra Duty", field: "extra_duty", width: 150 },
        { headerName: "Incentive", field: "incentive", width: 150 },
        {
          headerName: "Late Deduction",
          field: "late_deduction",
          width: 150,
        },
        {
          headerName: "Less Deduction",
          field: "less_deduction",
          width: 150,
        },
        {
          headerName: "Additional Amount",
          field: "additional_amount",
          width: 120,
        },
        {
          headerName: "Commission",
          field: "commission",
          width: 120,
        },
        {
          headerName: "Gross Payable",
          field: "gross_payable",
          width: 150,
        },
        {
          headerName: "Income Tax Deduction",
          field: "income_tax_deduction",
          width: 150,
        },

        {
          headerName: "Total Amount",
          field: "total_amount",
          width: 150,
        },
        { headerName: "Created At", field: "created_at", width: 150 },
      ],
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
  mounted() {
    this.gridApi = this.gridOptions.api;
    this.fetchSalaryInvoices();
    this.$root.$on("invoice-salary-edit", (obj) => {
      this.salaryInvoiceEditActive = true;
      this.salaryInvoiceEdit = obj;
    });
  },
  methods: {
    filterUpdate(filterQuery) {
      this.filter = Object.assign({
        ...filterQuery,
      });
      this.fetchSalaryInvoices();
    },
    fetchSalaryInvoices() {
      this.$vs.loading({
        scale: 0.9,
      });

      const queryString = this.$helpers.convertObjectToQueryString(this.filter);
      axios
        .get(`/api/admin/salary/invoices?${queryString}`)
        .then((response) => {
          this.salaryInvoices = response.data;
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
        });
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    resetColFilters() {
      this.gridApi.onFilterChanged();
      this.filter = {};
      this.fetchSalaryInvoices();
    },
  },
};
</script>
