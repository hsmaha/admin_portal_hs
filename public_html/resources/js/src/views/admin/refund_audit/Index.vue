<template>
  <div>
    <vx-card v-permission="'salary_slip_view'" class="mt-3">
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

export default {
  components: {
    AgGridVue,
    ExportExcel,
  },
  data() {
    return {
      salaryInvoices: [],
      headerTitle: [
        "User Name",
        "Basic Salary",
        "Income Tax Deduction",
        "Professional Tax",
        "Total Amount",
        "Created At",
      ],
      headerVal: [
        "username",
        "basic_salary",
        "income_tax_deduction",
        // "prof_tax",
        "total_amount",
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
          //   cellRendererFramework: Vue.extend(CellRendererActions),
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

        { headerName: "Basic Salary", field: "basic_salary", width: 120 },

        {
          headerName: "Income Tax Deduction",
          field: "income_tax_deduction",
          width: 150,
        },
        // {
        //   headerName: "Professional Tax",
        //   field: "prof_tax",
        //   width: 150,
        // },
        {
          headerName: "Total Amount",
          field: "total_amount",
          valueFormatter: (params) =>
            params.data.basic_salary - params.data.income_tax_deduction,
          width: 150,
        },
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
