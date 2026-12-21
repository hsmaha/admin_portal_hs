<template>
  <div>
    <add-dialog @bank-char="getBankCharges" />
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
                  BankCharges.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : BankCharges.length
                }}
                of {{ BankCharges.length }}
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
            :data="BankCharges"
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
        :row-data="BankCharges"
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
const nameGetter = function (params) {
  if (params.data.enquiry?.first_name && params.data.enquiry?.last_name) {
    return `${params.data.enquiry.first_name} ${params.data.enquiry.last_name}`;
  } else {
    return "";
  }
};
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../ExportExcel.vue";
import AddDialog from "./dialogs/addBankCharges";
import ExpenseCellRenderer from "./cell-renderer/ExpenseCellRenderer";
import confirmationStatus from "./cell-renderer/confirmationStatus";
import DocPopup from "./dialogs/DocPopup";
export default {
  components: {
    AgGridVue,
    ExportExcel,
    AddDialog,
    DocPopup,
  },
  data() {
    return {
      headerTitle: [
        "ID",
        "Enquiry ID",
        "Student Name",
        "Meeting Date",
        "Date Attended",
        "Meeting Mode",
        "Meeting Details",
        "Attachment",
        "Confirmation",
        "Created At",
      ],
      headerVal: [
        "rec_id",
        "enquiry_id",
        "enquiry.first_name", // nameGetter uses enquiry.first_name + last_name
        "meeting_date",
        "attended_date",
        "meeting_mode",
        "meeting_details",
        "attachment",
        "confirmation",
        "created_at",
      ],
      addPrompt: false,
      BankCharges: [],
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
        //
        // {
        //   headerName: "Actions",
        //   field: "actions",
        //   width: 170,
        //   cellRendererFramework: Vue.extend(ExpenseCellRenderer),
        //   cellRendererParams: {
        //     value: "bank-charges", // Pass your static text here
        //   },
        // },
        { headerName: "ID", field: "rec_id", width: 90 },
        { headerName: "Enquiry ID", field: "enquiry_id" },
        { headerName: "Student Name", valueGetter: nameGetter },
        { headerName: "Meeting Date", field: "meeting_date" },

        { headerName: "Date Attended", field: "attended_date" },
        { headerName: "Meeting Mode", field: "meeting_mode" },
        { headerName: "Meeting Details", field: "meeting_details" },
        {
          headerName: "Attachment",
          field: "attachment",
          width: 120,
          cellRendererFramework: Vue.extend(DocPopup),
        },
        {
          headerName: "Confirmation",
          field: "confirmation",
          width: 280,
          cellRendererFramework: Vue.extend(confirmationStatus),
        },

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
    this.$root.$on("bank-charges", (obj) => {
      console.log("chala payments");
      this.initialQueryString();
    });
  },
  methods: {
    AddBankCharges() {
      this.addPrompt = true;
    },
    SubmitBankCharges() {
      this.$vs.loading({
        scale: 0.9,
      });

      axios
        .post(`/api/admin/AddBankCharges`)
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
      });
      this.fetchAgentSummary();
    },
    resetColFilters() {
      this.gridApi.onFilterChanged();
      this.initialQueryString();
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    getBankCharges() {
      console.log("getting", this.$route.params.id);
      const urlId = this.$route.params.id;
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/getInterviewHistory`, { params: { id: urlId } })
        .then((response) => {
          console.log("get interview details", response);
          this.BankCharges = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    initialQueryString() {
      this.getBankCharges();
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
