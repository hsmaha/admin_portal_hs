<template>
  <div>
    <filters
      title="Company Book"
      :status-disabled="false"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <div class="vx-row">
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
        <data-import />
      </div>
    </div>
    <div class="vx-row mt-3">
      <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
        <add-dialog @company-bk="getCompanyBook" />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <BalanceManagement />
      </div>
      <div class="vx-col md:w-1/3 sm:w-1/2 w-full">
        <h2>
          <b>Total Balance: {{ this.initialBalance }} </b>
        </h2>
      </div>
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
                  CompanyBook.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : CompanyBook.length
                }}
                of {{ CompanyBook.length }}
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
            :data="CompanyBook"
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
        :row-data="CompanyBook"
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
import AddDialog from "../dialogs/AddDialog";
import CellRenderer from "../cell-renderer/CellRenderer";
import filters from "../filters";
import filePopup from "../dialogs/filePopup";
import BankBalance from "../dialogs/BankBalance";
import BalanceManagement from "../dialogs/BalanceManagement.vue";
import DataImport from "../dialogs/DataImport.vue";
export default {
  components: {
    filters,
    AgGridVue,
    ExportExcel,
    AddDialog,
    BankBalance,
    BalanceManagement,
    DataImport,
  },
  data() {
    return {
      CompanyBook: [],
      initialBalance: 0,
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
        "ID",
        "Cheque No.",
        "Bank",
        "Description",
        "Type",
        "Amount",
        "Balance",
        "Attachment",
        "Posting Date",
        "Created At",
      ],
      headerVal: [
        "recan_id",
        "cheque_no",
        "bank_name",
        "description",
        "type",
        "amount",
        "balance",
        "pdf",
        "posting_date",
        "created_at",
      ],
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
          cellRendererFramework: Vue.extend(CellRenderer),
        },
        { headerName: "ID", field: "recan_id", width: 90 },
        { headerName: "Posting Date", field: "posting_date" },
        { headerName: "Region", field: "branch.name" },

        { headerName: "Cheque No.", field: "cheque_no" },
        { headerName: "Description", field: "description" },

        {
          headerName: "Debit",
          field: "debited",

          valueFormatter: (params) => {
            let creditAmount = parseFloat(params.data.debited) || 0; // Default to 0 if null/empty
            console.log("Amount:", creditAmount); // Debugging

            return creditAmount.toLocaleString("en-US", {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2,
            });
          },
        },
        {
          headerName: "Credit",
          field: "credited",
          valueFormatter: (params) => {
            let creditAmount = parseFloat(params.data.credited) || 0; // Default to 0 if null/empty
            console.log("Amount:", creditAmount); // Debugging

            return creditAmount.toLocaleString("en-US", {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2,
            });
          },
          // valueFormatter: (params) => {
          //   console.log("Amount:", params.data.credited);
          //   return parseFloat(params.data.credited).toLocaleString("en-US", {
          //     minimumFractionDigits: 2,
          //     maximumFractionDigits: 2,
          //   });
          // },
        },
        {
          headerName: "Balance",
          field: "balance",
        },
        { headerName: "Head", field: "head_name" },
        // {
        //   headerName: "Balance",
        //   field: "balance",
        //   valueGetter: this.calculateBalance,
        // },
        {
          headerName: "Attachment",
          field: "pdf",
          width: 120,
          // cellRenderer: (params) => {
          //   const { data } = params;
          //   if (data.img != "no image") {
          //     return "<button class='btn btn-success' style='padding: 7px 10px;background-color: #6a5acd; border-radius: 10%;color: white; border: none;'>View</button>";
          //   } else {
          //     return "<button style='padding: 7px 10px;background-color: #6a5acd; border-radius: 10%;color: white; border: none;'>Upload</button>";
          //   }
          // },
          cellRendererFramework: Vue.extend(filePopup),
        },
        // {
        //   headerName: "Balance",
        //   field: "balance",
        //   valueFormatter: (params) => this.customNameRenderer,
        // },
        // { headerName: "Balance", field: "balance", valueGetter: this.calculateBalance },
        {
          headerName: "Created At",
          field: "created_at",
          cellRenderer: (data) => {
            return new Date(data.value).toLocaleDateString("en-US", {
              year: "numeric",
              month: "2-digit",
              day: "2-digit",
            });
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
    formattedBalance() {
      // Convert the number to a formatted string with commas for thousand separators
      return this.initialBalance.toLocaleString("en-US", { maximumFractionDigits: 1 });
    },
  },
  mounted() {
    this.gridApi = this.gridOptions.api;
    this.initialQueryString();
    this.$root.$on("update-recan", (obj) => {
      console.log("chala add recon");
      this.initialQueryString();
    });
  },
  methods: {
    // filterUpdate(filterQuery) {
    //   console.log("filter", filterQuery);
    //   this.filter = Object.assign({
    //     ...filterQuery,
    //   });
    //   this.fetchApplications();
    // },
    // resetColFilters() {
    //   this.gridApi.onFilterChanged();
    //   this.initialQueryString();
    // },
    calculateBalance(params) {
      const rowData = params.data;
      const rowIndex = params.node.rowIndex;
      let previousBalance = this.initialBalance;

      const currentAmount = parseFloat(rowData.amount);
      console.log("now balance", previousBalance);
      if (rowData.type === "Credited") {
        this.initialBalance = this.initialBalance + currentAmount;
        console.log("deb", this.initialBalance);
        return this.initialBalance.toLocaleString("en-US", { maximumFractionDigits: 1 });
      } else if (rowData.type === "Debited") {
        this.initialBalance = this.initialBalance - currentAmount;
        console.log("cred", this.initialBalance);
        return this.initialBalance.toLocaleString("en-US", { maximumFractionDigits: 1 });
      } else {
        this.initialBalance = this.initialBalance;
        console.log("else", this.initialBalance);
        return this.initialBalance.toLocaleString("en-US", { maximumFractionDigits: 1 }); // Return previous balance if type is neither debit nor credit
      } 
    },
    SubmitCompanyBook() {
      this.$vs.loading({
        scale: 0.9,
      });

      axios
        .post(`/api/admin/AddCompanyBook`)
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
    filterUpdate(filterQuery) {
      console.log("filter", filterQuery);
      this.filter = Object.assign({
        ...filterQuery,
        bank_cat: "Dubai Islamic Bank",
      });
      this.getCompanyBook();
    },
    resetColFilters() {
      this.filter = {};
      this.gridApi.onFilterChanged();
      this.initialQueryString();
      // Reset initialBalance to the initial value after filtering
      this.initialBalance = 0; // or whatever the initial balance should be
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    getCompanyBook() {
      const queryString = this.$helpers.convertObjectToQueryString(this.filter);
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/getCompanyBook?${queryString}`)
        .then((response) => {
          console.log("get company book", response);
          // this.CompanyBook = response.data.data;
          // this.initialBalance = response.data.initialBalance;
          console.log("get company book", response);
          const data = response.data.data;
          let runningBalance = response.data.initialBalanceDubai;
          for (let i = 0; i < data.length; i++) {
            const rowData = data[i];
            const creditAmount = parseFloat(rowData.credited) || 0;
            const debitAmount = parseFloat(rowData.debited) || 0;

            runningBalance += creditAmount;
            runningBalance -= debitAmount;
            rowData.balance = runningBalance.toLocaleString("en-US", {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2,
            });
          }
          this.CompanyBook = data;
          this.initialBalance = runningBalance.toLocaleString("en-US", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
          });
        }) 
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    initialQueryString() {
      console.log("chala");
      this.filter.bank_cat = "Dubai Islamic Bank";
      this.getCompanyBook();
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
