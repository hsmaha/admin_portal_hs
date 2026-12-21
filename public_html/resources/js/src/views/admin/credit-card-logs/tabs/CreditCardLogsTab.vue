<template>
  <div id="ag-grid-demo">
    <filters
      title="Credit Card Payments Filters"
      :banks="banks"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <edit-credit-card-log-dialog
      v-permission="'credit_card_logs_edit'"
      :banks="banks"
      :is-credit-payment-edit-active="isCreditPaymentEditActive"
      :edit-credit-card-payment="editCreditCardPayment"
      @close="closeEditCardPayment()"
      @credit-card-log-saved="creditCardLogs()"
    />
    <div class="vx-row">
      <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
        <add-credit-card-log-dialog
          v-permission="'credit_card_logs_add'"
          :banks="banks"
          @credit-card-log-saved="creditCardLogs()"
        />
      </div>
      <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
        <h3>Total : {{ totalProfit | currency }}</h3>
      </div>
    </div>
    <vx-card
      v-permission="'credit_card_logs_view'"
      class="mt-3"
    >
      <!-- TABLE ACTION ROW -->
      <div class="flex flex-wrap justify-between items-center">
        <!-- ITEMS PER PAGE -->
        <div class="mb-4 md:mb-0 mr-4 ag-grid-table-actions-left">
          <vs-dropdown
            vs-trigger-click
            class="cursor-pointer"
          >
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2">
                {{
                  currentPage * paginationPageSize -
                    (paginationPageSize - 1)
                }}
                -
                {{
                  payments.length -
                    currentPage * paginationPageSize >
                    0
                    ? currentPage * paginationPageSize
                    : payments.length
                }}
                of {{ payments.length }}
              </span>
              <feather-icon
                icon="ChevronDownIcon"
                svg-classes="h-4 w-4"
              />
            </div>
            <vs-dropdown-menu>
              <vs-dropdown-item
                @click="gridApi.paginationSetPageSize(10)"
              >
                <span>10</span>
              </vs-dropdown-item>
              <vs-dropdown-item
                @click="gridApi.paginationSetPageSize(20)"
              >
                <span>20</span>
              </vs-dropdown-item>
              <vs-dropdown-item
                @click="gridApi.paginationSetPageSize(25)"
              >
                <span>25</span>
              </vs-dropdown-item>
              <vs-dropdown-item
                @click="gridApi.paginationSetPageSize(30)"
              >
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
        row-selection="multiple"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />
      <vs-pagination
        v-model="currentPage"
        :total="totalPages"
      />
    </vx-card>
    <not-authorized v-permission:unless="'credit_card_logs_view'" />
  </div>
</template>
<script>
import Vue from 'vue'
import { AgGridVue } from 'ag-grid-vue'
import '@sass/vuexy/extraComponents/agGridStyleOverride.scss'
import CellRendererActions from './../cell-renderer/CellRendererActions'
import ExportExcel from '../../ExportExcel'
import AddCreditCardLogDialog from './../dialogs/AddCreditCardLogDialog'
import EditCreditCardLogDialog from './../dialogs/EditCreditCardLogDialog'
import Filters from '../Filters.vue'
export default {
  components: {
    AgGridVue,
    ExportExcel,
    AddCreditCardLogDialog,
    EditCreditCardLogDialog,
    Filters
  },
  data () {
    return {
      counselorFilter: null,
      paymentModeFilter: null,
      editCreditCardPayment: null,
      isCreditPaymentEditActive: false,
      headerTitle: [
        'ID',
        'Enquiry ID',
        'Name',
        'Currency',
        'Amount',
        'Payment For',
        'Payment Received As',
        'University',
        'Country',
        'Country Number',
        'Purpose',
        'Added By',
        'CNIC',
        'Log Type',
        'Date',
        'Created At'
      ],
      headerVal: [
        'id',
        'enquiry.id',
        'name',
        'currency',
        'amount',
        'payment_for',
        'payment_received',
        'university.title',
        'country.name',
        'contact_number',
        'purpose',
        'user.name',
        'cnic',
        'payment_log_type',
        'date',
        'created_at'
      ],
      totalProfit: 0,
      banks: [],
      payments: [],
      date: null,
      counselors: [],
      searchQuery: '',
      gridOptions: {
        rowHeight: 40,
        headerHeight: 40,
        onGridReady (params) {
          this.gridApi = params.api
          this.gridColumnApi = params.columnApi
          // params.api.sizeColumnsToFit();
        }
      },
      filter: {},
      gridApi: null,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true
      },
      columnDefs: [
        {
          headerName: 'Actions',
          field: 'actions',
          width: 100,
          cellRendererFramework: Vue.extend(CellRendererActions)
        },
        { headerName: 'ID', field: 'id', width: 90 },
        { headerName: 'Enquiry ID', field: 'enquiry.id', width: 120 },
        { headerName: 'Name', field: 'name', width: 160 },
        { headerName: 'Currency', field: 'currency', width: 120 },
        { headerName: 'Amount', field: 'amount', width: 120 },
        {
          headerName: 'Amount In PKR',
          field: 'amount_in_pkr',
          width: 160
        },
        { headerName: 'Billed Rate', field: 'billed_rate', width: 140 },
        {
          headerName: 'Exchange Rate',
          field: 'exchange_rate',
          width: 140
        },
        {
          headerName: 'Profit',
          field: 'profit',
          width: 120
        },
        {
          headerName: 'Payment For',
          field: 'payment_for',
          width: 180
        },
        {
          headerName: 'Payment Received As',
          field: 'payment_received',
          width: 180
        },
        {
          headerName: 'Card Holder Name',
          field: 'card_holder_name',
          width: 180
        },
        { headerName: 'Bank', field: 'bank.title', width: 180 },
        {
          headerName: 'Countryname',
          field: 'country.name',
          width: 120
        },
        {
          headerName: 'University',
          field: 'university.title',
          width: 200
        },
        {
          headerName: 'Contact Number',
          field: 'contact_number',
          width: 130
        },
        { headerName: 'Purpose', field: 'purpose', width: 330 },
        { headerName: 'Added By', field: 'user.name', width: 180 },
                
        {
          headerName: 'Log Type',
          field: 'payment_log_type',
          width: 190
        },
        { headerName: 'Date', field: 'date', width: 150 },
        { headerName: 'Created At', field: 'created_at', width: 150 }
      ],
      components: {
        CellRendererActions
      }
    }
  },
  computed: {
    paginationPageSize () {
      if (this.gridApi) return this.gridApi.paginationGetPageSize()
      else return 10
    },
    totalPages () {
      if (this.gridApi) return this.gridApi.paginationGetTotalPages()
      else return 0
    },
    currentPage: {
      get () {
        if (this.gridApi) return this.gridApi.paginationGetCurrentPage() + 1
        else return 1
      },
      set (val) {
        this.gridApi.paginationGoToPage(val - 1)
      }
    }
  },
  mounted () {
    this.gridApi = this.gridOptions.api
    this.creditCardLogs()
    this.fetchBanks()
    this.$root.$on('edit-credit-log', obj => {
      this.isCreditPaymentEditActive = true
      this.editCreditCardPayment = obj
    })
  },
  methods: {
    filterUpdate (filterQuery) {
      this.filter = Object.assign({
        ...filterQuery
      })
      this.creditCardLogs()
    },
    creditCardLogs () {
      this.$vs.loading({
        scale: 0.9
      })
      const queryString = this.$helpers.convertObjectToQueryString(
        this.filter
      )
      axios
        .get(`/api/admin/credit-card?${  queryString}`)
        .then(response => {
          this.payments = response.data
          this.calculateTotalProfit(response.data)
          this.$vs.loading.close()
        })
        .catch(err => {
          this.$vs.loading.close()
        })
    },
    fetchBanks () {
      axios
        .get(route('admin.banks.index'))
        .then(resp => {
          this.banks = resp.data
        })
        .catch(error => {
          this.ToasterFailed(error.response.data.message)
        })
        .finally(() => {
        })
    },
    calculateTotalProfit (payments) {
      let totalProfit = 0
      payments.forEach(payment => {
        totalProfit += Number(payment.profit)
      })
      this.totalProfit = totalProfit
    },
    closeEditCardPayment () {
      this.isCreditPaymentEditActive = false
    },
    updateSearchQuery (val) {
      this.gridApi.setQuickFilter(val)
    },
    resetColFilters () {
      this.gridApi.onFilterChanged()
      this.filter = {}
      this.creditCardLogs()
    }
  }
}
</script>
