<template>
  <div id="ag-grid-demo">
    <!-- <filters
            title="Commissions Filters"
            v-on:filter-change="filterUpdate"
            v-on:filter-reset="resetColFilters"
        /> -->
    <AddDirectTransactionDialog
      :banks="banks"
      :universities="universities"
      @commission-refresh="fetchCommissions()"
    />
    <EditCommissionDialog
      :is-commission-edit-active="isCommissionEditActive"
      :commission-edit="commissionEdit"
      :banks="banks"
      @close="isCommissionEditActive = false"
      @commission-refresh="fetchCommissions()"
    />
    <vx-card
      v-permission="'commissions_view'"
      class="mt-3"
    >
      <div class="flex flex-wrap justify-between items-center">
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
                  commissions.length -
                    currentPage * paginationPageSize >
                    0
                    ? currentPage * paginationPageSize
                    : commissions.length
                }}

                of {{ commissions.length }}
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
          v-permission="'commission_exports'"
            :data="commissions"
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
        :row-data="commissions"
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
    <not-authorized
      v-permission:unless="'commissions_view'"
    />
  </div>
</template>
<script>
const assignedGetter = function (params) {
  if (params.data.enquiry.is_agent_enquiry) {
    return params.data.enquiry.agent_details
  } else {
    return `${params.data.enquiry.user.name}`
  }
}
const transactionGetter = function (params) {
  const  transactionModes = [
    { label: 'Bank', value: 'bank' },
    { label: 'Easy Paisa', value: 'easy_paisa' },
    { label: 'Cash On Hand', value: 'cash_on_hand' }
  ]
  if (params.data.transaction_mode === 'bank') {
    return params.data.bank.title
  } else {
    return transactionModes.find(transactionMode => transactionMode.value === params.data.transaction_mode).label
  }
}
const commissionTaxGetter = function (params) {
  return `${params.data.commission_tax_percent} ${params.data.tuition_fees_currency}`
}
const commissionGetter = function (params) {
  return `${params.data.commission} ${params.data.tuition_fees_currency}`
}
const commissionAfterTaxGetter = function (params) {
  return `${params.data.commission_after_tax} ${params.data.tuition_fees_currency}`
}
import Vue from 'vue'
import { AgGridVue } from 'ag-grid-vue'
import '@sass/vuexy/extraComponents/agGridStyleOverride.scss'
import CellRendererActions from '../cell-renderer/CellRendererActions'
import ExportExcel from '../../ExportExcel'
import AddDirectTransactionDialog from '../dialogs/AddDirectTransactionDialog'
import EditCommissionDialog from '../dialogs/EditCommissionDialog'

export default {
  components: {
    AgGridVue,
    ExportExcel,
    AddDirectTransactionDialog,
    EditCommissionDialog
  },
  data () {
    return {
      headerTitle: [
        'ID',
        'Currency',
        'Student Name',
        'University',
        'Program',
        'Country',
        'Commission',
        'Bank',
        'Comission After Tax',
        '1st Commission',
        '2nd Commission',
        'Progession Commission',
        'Created At'
      ],
      headerVal: [
        'id',
        'enquiry.name',
        'target',
        'intake',
        'pathways',
        'university.title',
        'program',
        'country.name',
        'commission_rate',
        'first_commission',
        'second_commission',
        'progession_commission_rate',
        'commission_release_amount',
        'bill_amount',
        'agent_name',
        'tax_detection',
        'agent_commission',
        'agent_commission_percentage',
        'created_at'
      ],
      isCommissionEditActive: false,
      commissionEdit: {},
      commissions: [],
      universities: [],
      banks: [],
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
      filter: {
        is_hs_commission: 1
      },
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
          width: 80,
          cellRendererFramework: Vue.extend(CellRendererActions)
        },
        { headerName: 'ID', field: 'id', width: 80 },
        {
          headerName: 'Student Name',
          field: 'enquiry.name',
          width: 180
        },
        {
          headerName: 'University',
          field: 'enquiry.university.title',
          width: 200
        },
        {
          headerName: 'Assigned',
          valueGetter: assignedGetter,
          width: 180
        },
        {
          headerName: 'Payer Details',
          field: 'payer_details',
          width: 170
        },
        {
          headerName: 'Transaction Mode',
          valueGetter: transactionGetter,
          width: 200
        },
        {
          headerName: 'Country',
          field: 'enquiry.country.name',
          width: 80
        },
        {
          headerName: 'Commission Mode',
          field: 'commission_mode',
          width: 150
        },
        {
          headerName: 'Commission',
          valueGetter: commissionGetter,
          width: 150
        },
        {
          headerName: 'Tax ',
          valueGetter: commissionTaxGetter,
          width: 100
        },
        {
          headerName: 'After Tax',
          valueGetter: commissionAfterTaxGetter,
          width: 100
        },
        {
          headerName: 'Commission PKR',
          field: 'commission_in_rupees',
          width: 150
        },
        {
          headerName: 'Tax PKR',
          field: 'commission_rupees_tax',
          width: 150
        },
        {
          headerName: 'After Tax PKR',
          field: 'commission_in_rupees_after_tax',
          width: 150
        },
        { headerName: 'Program Study', field: 'enquiry.program_study', width: 130 },
       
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
    this.fetchCommissions()
    this.fetchBanks()
    this.fetchUniversities()

    this.$root.$on('edit-direct-commission', obj => {
      this.isCommissionEditActive = true
      this.commissionEdit = obj
    })
  },
  methods: {
    filterUpdate (filterQuery) {
      this.filter = Object.assign({
        ...filterQuery
      })
      this.fetchCommissions()
    },
    fetchCommissions () {
      this.$vs.loading({
        scale: 0.9
      })

      const queryString = this.$helpers.convertObjectToQueryString(
        this.filter
      )
      axios
        .get(`/api/admin/commissions?${  queryString}`)
        .then(response => {
          this.commissions = response.data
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
        .finally(() => {})
    },
    fetchUniversities () {
      axios
        .get(route('admin.application.universities'))
        .then(response => {
          this.universities = response.data
        })
    },
    updateSearchQuery (val) {
      this.gridApi.setQuickFilter(val)
    },
    resetColFilters () {
      this.gridApi.onFilterChanged()
      this.filter = {}
      this.fetchCommissions()
    }
  }
}
</script>
