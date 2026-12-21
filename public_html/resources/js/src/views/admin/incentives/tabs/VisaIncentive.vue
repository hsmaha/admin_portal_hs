<template>
  <div>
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
                  VInc.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : VInc.length
                }}
                of {{ VInc.length }}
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
          <export-excel />
        </div>
      </div>
      <ag-grid-vue
        ref="agGridTable"
        :components="components"
        :grid-options="gridOptions"
        class="ag-theme-material w-100 my-4 ag-grid-table"
        :column-defs="columnDefs"
        :default-col-def="defaultColDef"
        :row-data="VInc"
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
const studentGetter = function (params) {
  if (params.data.enquiry) {
    return params.data.enquiry.name;
  } else {
    return "";
  }
};
const assignedGetter = function (params) {
  if (params.data.enquiry && params.data.enquiry.is_agent_enquiry) {
    return params.data.enquiry.agent_details;
  } else if (
    params.data.enquiry &&
    !params.data.enquiry.is_agent_enquiry &&
    params.data.enquiry.user
  ) {
    return params.data.enquiry.user.name;
  }
};
export default {
  components: {
    AgGridVue,
  },

  data() {
    return {
      addPrompt: false,
      VInc: [],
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
        { headerName: "ID", field: "vi_id", width: 90 },
        { headerName: "Request By", field: "user.name" },
        { headerName: "Student Name", width: 120, valueGetter: studentGetter },
        { headerName: "Amount", field: "amount" },
        { headerName: "Student ID", field: "enquiry_id" },
        { headerName: "Counselor Assigned", valueGetter: assignedGetter, width: 180 },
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
    getVInc() {
      this.$vs.loading({
        scale: 0.9,
      });
      const queryString = this.$helpers.convertObjectToQueryString(this.filter);
      console.log("lar");

      axios
        .get(`/api/admin/getVisaInc?${queryString}`)
        .then((response) => {
          console.log("get incentive", response);
          this.VInc = response.data.visainc.flat();
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    initialQueryString() {
      const role = JSON.parse(localStorage.getItem("roles"))[0];
      const user = JSON.parse(localStorage.getItem("admin_user"));
      if (["Administrator", "SubAdmin", "Assistant Operations Manager"].includes(role)) {
        this.filter = {};
      } else {
        this.filter = {
          emp_id: user.id,
        };
      }
      this.getVInc();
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
