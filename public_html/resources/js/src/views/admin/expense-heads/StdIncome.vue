<template>
  <div id="ag-grid-demo">
    <div v-permission="'payments_view'" class="vx-row">
      <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
        <add-fees-dialog @fees_saved="enquiryPayments()" />
      </div>
      <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
        <h3>Total : {{ totalPayments | currency }}</h3>
      </div>
    </div>

    <vx-card v-permission="'payments_view'" class="mt-3">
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
                  payments.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : payments.length
                }}
                of {{ payments.length }}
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
            v-permission="'payments_exports'"
            :data="payments"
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
        :row-data="payments"
        col-resize-default="shift"
        :animate-rows="true"
        :row-selection="rowSelection"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
        @application-added="enquiryPayments()"
      />

      <vs-pagination v-model="currentPage" :total="totalPages" />
    </vx-card>
    <not-authorized v-permission:unless="'payments_view'" />
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import ExportExcel from "../ExportExcel";
import moment from "moment";
import { paymentModeTypes } from "../includes/paymentModeTypes.js";

export default {
  components: {
    AgGridVue,
    ExportExcel,
    flatPickr,
  },
  data() {
    return {
      dues: [
        "1000-5000",
        "6000-10000",
        "11000-15000",
        "16000-20000",
        "21000-25000",
        "26000-30000",
        "31000-35000",
        "36000-40000",
      ],
      editPaymentDialogActive: false,
      AddDiscountDialogActive: false,
      RemoveDiscountDialogActive: false,
      requestIncentiveDialogActive: false,
      AddMoreDiscountDialogActive: false,
      data1: "abc",
      paymentData: null,
      totalPayments: 0,
      rowSelection: null,
      paymentModeTypes,
      duesFilter: { label: "All", value: "all" },
      counselorFilter: { label: "All", value: "all" },
      paymentModeFilter: { label: "All", value: "all" },
      headerTitle: [
        "Enquiry ID",
        "Name",
        "Amount",
        "Total Received",
        "Dues",
        "Waveoff",
        "Discount",
        "Reason",
        "Booking Amount",
        "After Discount",
        "Counselor",
        "Installment",
        "Country",
        "Bank",
        "Purpose",
        "Payment Mode",
        "Added By",
        "Date",
        "Created At",
      ],
      headerVal: [
        "enquiry.id",
        "enquiry.name",
        "amount",
        "enquiry.payments_sum_amount",
        "enquiry.remaining_fees",
        "enquiry.waveoff",
        "enquiry.discount",
        "enquiry.reason",
        "enquiry.total_fees",
        "enquiry.after_discount",
        "enquiry.user.name",
        "installment",
        "country.name",
        "bank.title",
        "purpose",
        "payment_mode",
        "user.name",
        "date",
        "created_at",
      ],
      initialQuery: {},
      payments: [],
      date: null,
      queryString: null,
      counselors: [],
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
      gridApi: null,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true,
      },
      pickerConfig: {
        mode: "range",
        dateFormat: "Y-m-d",
      },
      columnDefs: [
        {
          headerName: "Actions",
          field: "actions",
          width: 100,
          //   cellRendererFramework: Vue.extend(CellRendererActions),
        },
        // { headerName: "ID", field: "id", width: 100 },
        { headerName: "Enquiry ID", field: "enquiry.id", width: 120 },

        { headerName: "Name", field: "enquiry.name", width: 200 },
        { headerName: "Amount", field: "amount", width: 120 },
        {
          headerName: "Total Received",
          field: "enquiry.payments_sum_amount",
          width: 120,
        },
        {
          headerName: "Dues",
          field: "enquiry.remaining_fees",
          width: 120,
        },
        {
          headerName: "Booking Amount",
          field: "enquiry.total_fees",
          width: 150,
        },
        {
          headerName: "After Discount",
          // field: 'currency',
          field: "enquiry.after_discount",
          valueFormatter: (params) =>
            params.data.enquiry.total_fees - params.data.enquiry.discount + ".00",
          width: 150,
        },
        {
          headerName: "Counselor",
          field: "enquiry.user.name",
          width: 130,
        },
        { headerName: "Installment", field: "installment", width: 150 },
        {
          headerName: "Wave off",
          field: "enquiry.waveoff",
          width: 120,
        },
        {
          headerName: "Discount",
          field: "enquiry.discount",
          width: 120,
        },
        {
          headerName: "Reason",
          field: "enquiry.reason",
          width: 120,
        },
        { headerName: "Country", field: "country.name", width: 120 },
        { headerName: "Bank", field: "bank.title", width: 330 },
        { headerName: "Purpose", field: "purpose", width: 330 },
        { headerName: "Description", field: "description", width: 330 },
        {
          headerName: "Payment Mode",
          field: "payment_mode",
          width: 180,
        },
        { headerName: "Added By", field: "user.name", width: 180 },
        { headerName: "Date", field: "date", width: 150 },
        {
          headerName: "Created At",
          field: "created_at",
          width: 150,
          cellRenderer: (data) => {
            return new Date(data.value).toLocaleDateString();
          },
        },
      ],
      //         rowData: [
      //     { after_discount: enquiry.total_fees - enquiry.discount}
      //   ],
      components: {
        // CellRendererActions,
      },
    };
  },
  computed: {
    paginationPageSize() {
      if (this.gridApi) return this.gridApi.paginationGetPageSize();
      else return 14;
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
  watch: {
    duesFilter(due) {
      this.queryString = {
        ...this.queryString,
        remaining_fees: due,
      };
      this.updateCurrentUrl(this.queryString);
    },
    counselorFilter(counselorId) {
      this.queryString = {
        ...this.queryString,
        user_id: counselorId,
      };
      this.updateCurrentUrl(this.queryString);
    },
    paymentModeFilter(paymentMode) {
      this.queryString = {
        payment_mode: paymentMode,
        ...this.initialQuery,
      };
      this.updateCurrentUrl(this.queryString);
    },
  },
  beforeMount() {
    this.rowSelection = "multiple";
  },
  mounted() {
    this.gridApi = this.gridOptions.api;
    this.initialQueryString();
    this.counselors = this.$store.state.activeCounselors;

    this.$root.$on("edit-payment", (obj) => {
      this.editPaymentDialogActive = true;
      this.paymentData = obj;
    });
    this.$root.$on("request-incentive", (obj) => {
      this.requestIncentiveDialogActive = true;
      this.paymentData = obj;
    });
    this.$root.$on("give-discount", (obj) => {
      this.AddDiscountDialogActive = true;
      this.paymentData = obj;
    });
    this.$root.$on("remove-discount", (obj) => {
      this.RemoveDiscountDialogActive = true;
      this.paymentData = obj;
    });

    this.$root.$on("add-more-discount", (obj) => {
      this.AddMoreDiscountDialogActive = true;
      this.paymentData = obj;
    });
  },
  methods: {
    enquiryPayments() {
      this.$vs.loading({
        scale: 0.9,
      });

      const queryString = this.$helpers.convertObjectToQueryString(this.$route.query);
      axios
        .get(`/api/admin/payments?${queryString}`)
        .then((response) => {
          this.payments = response.data;
          this.calculateTotal(response.data);
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
        });
    },

    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    setColumnFilter(column, val) {
      const filter = this.gridApi.getFilterInstance(column);
      let modelObj = null;
      if (val !== "all" || val !== "") {
        modelObj = { type: "equals", filter: val };
      }
      filter.setModel(modelObj);
      this.gridApi.onFilterChanged();
    },
    resetColFilters() {
      this.gridApi.setFilterModel(null);
      this.gridApi.onFilterChanged();
      this.$refs.filterCard.removeRefreshAnimation();
      this.initialQuery = {};
      this.queryString = null;
      this.date = null;
      this.counselorFilter = null;
      this.initialQueryString();
      this.removeQueryStrigs();
      this.enquiryPayments();
    },
    filterDateRangePayments(date) {
      this.initialQuery = {};
      if (date.length > 1) {
        const start_date = moment(date[0]).format("MM/DD/YYYY");
        const end_date = moment(date[1]).format("MM/DD/YYYY");
        this.queryString = {
          ...this.queryString,
          start_date,
          end_date,
        };
        this.updateCurrentUrl(this.queryString);
      }
    },
    initialQueryString() {
      this.queryString = {
        ...this.initialQuery,
      };

      this.updateCurrentUrl(this.queryString);
    },
    updateCurrentUrl(params) {
      this.$router.push(
        {
          query: Object.assign({ ...this.$route.query }, params),
        },
        () => {}
      );
      this.enquiryPayments();
    },
    removeQueryStrigs() {
      this.$router.replace(
        {
          query: {},
        },
        () => {}
      );
    },
    calculateTotal(payments) {
      let totalPayments = 0;
      payments.forEach((payment) => {
        totalPayments += Number(payment.amount);
      });
      this.totalPayments = totalPayments;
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
