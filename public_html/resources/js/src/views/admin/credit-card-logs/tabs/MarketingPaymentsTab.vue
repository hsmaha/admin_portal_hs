<template>
  <div id="ag-grid-demo">
    <marketing-filters
      title="Marketing Payments Filters"
      :banks="banks"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <edit-marketing-payment-dialog
      :banks="banks"
      :is-marketing-payment-edit-active="isMarketingPaymentEditActive"
      :edit-marketing-payment="editMarketingPayment"
      @close="closeEditMarketingPayment()"
      @marketting-payment-saved="marketingPayments()"
    />
    <div class="vx-row">
      <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
        <add-marketing-payment-dialog
          :banks="banks"
          @marketting-payment-saved="marketingPayments()"
        />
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
import MarketingCellRendererActions from './../cell-renderer/MarketingCellRendererActions'
import ExportExcel from '../../ExportExcel'
import AddMarketingPaymentDialog from './../dialogs/AddMarketingPaymentDialog'
import  EditMarketingPaymentDialog from './../dialogs/EditMarketingPaymentDialog'
import MarketingFilters from '../MarketingFilters.vue'
export default {
  components: {
    AgGridVue,
    ExportExcel,
    AddMarketingPaymentDialog,
    EditMarketingPaymentDialog,
    MarketingFilters
  },
  data () {
    return {
      counselorFilter: null,
      paymentModeFilter: null,
      editMarketingPayment: null,
      isMarketingPaymentEditActive: false,
      headerTitle: [
        'ID',
        'Title',
        'Amount',
        'Total Amount',
        'Card Holder Name',
        'Card Last 4 Digits',
        'Bank',
        'Date Range',
        'Added By',
        'Created At',
        'Description'
      ],
      headerVal: [
        'id',
        'title',
        'amount',
        'total_amount',
        'card_holder_name',
        'card_last_digits',
        'bank.title',
        'date_range',
        'user.name',
        'created_at',
        'description'
      ],
      banks: [],
      payments: [],
      date: null,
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
          cellRendererFramework: Vue.extend(MarketingCellRendererActions)
        },
        { headerName: 'ID', field: 'id', width: 90 },
        { headerName: 'Title', field: 'title', width: 180 },
        { headerName: 'Amount', field: 'amount', width: 150 },
        { headerName: 'Total Amount', field: 'total_amount', width: 150 },
        { headerName: 'Date Range', field: 'date_range', width: 220 },
        {
          headerName: 'Card Holder Name',
          field: 'card_holder_name',
          width: 180
        },
        {
          headerName: 'Card Last 4 Digits',
          field: 'card_last_digits',
          width: 120
        },
        { headerName: 'Bank', field: 'bank.title', width: 180 },
        { headerName: 'Description', field: 'description', width: 330 },
        { headerName: 'Created At', field: 'created_at', width: 150 }
      ],
      components: {
        MarketingCellRendererActions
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
    this.fetchBanks()
    this.marketingPayments()
    this.$root.$on('edit-marketing-payment-log', obj => {
      this.isMarketingPaymentEditActive = true
      this.editMarketingPayment = obj
    })
  },
  methods: {
    filterUpdate (filterQuery) {
      this.filter = Object.assign({
        ...filterQuery
      })
      this.marketingPayments()
    },
    marketingPayments () {
      this.$vs.loading({
        scale: 0.9
      })
      const queryString = this.$helpers.convertObjectToQueryString(
        this.filter
      )
      axios
        .get(`/api/admin/marketing-payments?${  queryString}`)
        .then(response => {
          this.payments = response.data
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
    closeEditMarketingPayment () {
      this.isMarketingPaymentEditActive = false
    },
    updateSearchQuery (val) {
      this.gridApi.setQuickFilter(val)
    },
    resetColFilters () {
      this.gridApi.onFilterChanged()
      this.filter = {}
      this.marketingPayments()
    }
  }
}
</script>
