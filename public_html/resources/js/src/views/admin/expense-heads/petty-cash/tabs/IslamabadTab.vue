<template>
  <div id="ag-grid-demo">
    <filters
      title="Agent Filters"
      :status-disabled="false"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <edit-petty-cash-dialog
      v-permission="'petty_cash_edit'"
      :is-petty-cash-edit-active="isPettyCashEditActive"
      :edit-petty-cash="editPettyCash"
      :region-id="1"
      @close="closeEditPettyCash()"
      @petty-cash-saved="fetchPettyCash()"
    />
    <div v-permission="'petty_cash_view'" class="vx-row">
      <div class="vx-col md:w-1/6 w-full mb-3 mt-4">
        <add-petty-cash-dialog
          v-permission="'petty_cash_add'"
          :region-id="1"
          @petty-cash-saved="fetchPettyCash"
        />
      </div>
      <!-- <div v-if="islamabadPettyCash" class="vx-col md:w-1/6 w-full mb-3 mt-4">
        <h3>Total Amount: {{ islamabadPettyCash }}</h3>
      </div>
      <div v-if="islamabadPettyCash" class="vx-col md:w-1/4 w-full mb-3 mt-4">
        <h3>
          Remaining Amount :
          {{ islamabadPettyCash - islamabadPettyCashConsumed }}
        </h3>
      </div> -->

      <div v-if="islamabadPettyCash" class="vx-col md:w-1/6 w-full mb-3 mt-4">
        <h5>Total Amount: {{ islamabadPettyCash ? islamabadPettyCash : 0 }}</h5>
      </div>
      <div v-if="islamabadPettyCash" class="vx-col md:w-1/4 w-full mb-3 mt-4">
        <h5>
          Current Month Remaining:
          {{ islamabadPettyCash - islamabadPettyCashConsumed }}
        </h5>
      </div>
      <div v-if="islamabadPettyCash" class="vx-col md:w-1/4 w-full mb-3 mt-4">
        <h5>
          Previous Month Consumed:
          {{ pettyCashesSumPreviousMonth ? pettyCashesSumPreviousMonth : 0 }}
        </h5>
      </div>
    </div>

    <vx-card v-permission="'petty_cash_view'">
      <!-- TABLE ACTION ROW -->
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
                  pettyCash.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : pettyCash.length
                }}
                of {{ pettyCash.length }}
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
            :data="pettyCash"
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
        :row-data="pettyCash"
        col-resize-default="shift"
        :animate-rows="true"
        row-selection="multiple"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />
      <vs-pagination v-model="currentPage" :total="totalPages" />
    </vx-card>
    <not-authorized v-permission:unless="'petty_cash_view'" />
  </div>
</template>

<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import moment from "moment";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import AddPettyCashDialog from "../dialogs/AddPettyCashDialog.vue";
import CellRendererActions from "./../cell-renderer/CellRendererActions";
import ExportExcel from "../../../ExportExcel";
import Filters from "../Filters.vue";
import EditPettyCashDialog from "../dialogs/EditPettyCashDialog.vue";
import ImagePopup from "../dialogs/ImagePopup";
export default {
  components: {
    AgGridVue,
    AddPettyCashDialog,
    ExportExcel,
    Filters,
    EditPettyCashDialog,
  },
  data() {
    return {
      editPettyCash: null,
      isPettyCashEditActive: false,
      islamabadPettyCash: 0,
      islamabadPettyCashConsumed: 200,
      headerTitle: ["Amount", "Purpose", "DateTime"],
      headerVal: ["amount", "purpose", "created_at"],
      filterInitial: {
        start_date: moment().startOf("month").format("YYYY-MM-DD"),
        end_date: moment().endOf("month").format("YYYY-MM-DD"),
        province_id: 1,
      },
      pettyCash: [],
      filter: {},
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
      gridApi: null,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true,
      },
      columnDefs: [
        { headerName: "ID", field: "id", width: 110 },
        { headerName: "Amount", field: "amount", width: 160 },
        { headerName: "Purpose", field: "purpose", width: 160 },
        { headerName: "Date", field: "date", width: 160 },
        {
          headerName: "Prove",
          field: "img",
          width: 120,
          cellRendererFramework: Vue.extend(ImagePopup),
          cellRendererParams: {
            value: "isl-image-upload", // Pass your static text here
          },
        },
        { headerName: "Created At", field: "created_at", width: 160 },
        {
          headerName: "Actions",
          width: 80,
          cellRendererFramework: Vue.extend(CellRendererActions),
        },
      ],
      components: {
        CellRendererActions,
        ImagePopup,
      },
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
    this.fetchPettyCashSettings();
    this.filterUpdate();
    this.gridApi = this.gridOptions.api;

    this.$root.$on("edit-petty-cash", (obj) => {
      this.isPettyCashEditActive = true;
      this.editPettyCash = obj;
    });

    this.$root.$on("isl-image-upload", (obj) => {
      console.log("isl petty cash");

      this.fetchPettyCash();
    });
  },
  methods: {
    filterUpdate(filterQuery) {
      this.filter = Object.assign({
        ...this.filterInitial,
        ...filterQuery,
      });
      this.fetchPettyCash();
    },
    fetchPettyCash() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.petty-cash.index"), {
          params: this.filter,
        })
        .then((response) => {
          this.pettyCash = response.data.pettyCashes;
          this.islamabadPettyCashConsumed = response.data.pettyCashesSum;
          this.pettyCashesSumPreviousMonth = response.data.pettyCashesSumPreviousMonth;
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchPettyCashSettings() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.settings.keys"), {
          params: {
            keys: ["islamabad_petty_cash"],
          },
        })
        .then((resp) => {
          this.islamabadPettyCash = resp.data.islamabad_petty_cash;
        })
        .catch((error) => {})
        .finally(() => {});
    },
    closeEditPettyCash() {
      this.isPettyCashEditActive = false;
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    resetColFilters() {
      this.gridApi.onFilterChanged();
      this.initialQueryString();
    },
  },
};
</script>
