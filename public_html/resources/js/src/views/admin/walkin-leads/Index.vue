<template>
  <div>
    <vx-card
      ref="filterCard"
      v-permission="'enqueries_leads_view'"
      title="Filters"
      class="user-list-filters mb-4"
      action-buttons
      :filter-card="true"
      @refresh="resetColFilters"
      @remove="resetColFilters"
    >
      <div class="vx-row">
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <flat-pickr
            v-model="date"
            :config="pickerConfig"
            class="w-full"
            label="Date"
            placeholder="Date"
            @on-change="filterDateRangeEnquiries"
          />
        </div>
      </div>
    </vx-card>
    <add-dialog @walkin-leads="getWalkin" />
    <vx-card class="mt-3" v-permission="'walkin_leads_view'">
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
                  Walkin.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : Walkin.length
                }}
                of {{ Walkin.length }}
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
            :data="Walkin"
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
        :row-data="Walkin"
        col-resize-default="shift"
        :animate-rows="true"
        row-selection="multiple"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />
      <vs-pagination v-model="currentPage" :total="totalPages" />
    </vx-card>
    <not-authorized v-permission:unless="'walkin_leads_view'" />
  </div>
</template>
<script>
const nameGetter = function (params) {
  return params.data.first_name + " " + params.data.last_name;
};

const statusGetter = function (params) {
  if (params.data.status == 1) {
    return "Potential";
  } else if (params.data.status == 2) {
    return "non-Potential";
  } else if (params.data.status == 3) {
    return "Waiting";
  } else {
    return "None";
  }
};
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../ExportExcel";
import AddDialog from "./dialogs/addLead.vue";
import CellRenderer from "./cell-renderer/cellRenderer.vue";
import walkInStatus from "./cell-renderer/walkInStatus";
import "flatpickr/dist/flatpickr.css";
import flatPickr from "vue-flatpickr-component";
import moment from "moment";

export default {
  components: {
    AgGridVue,
    ExportExcel,
    AddDialog,
    flatPickr,
  },
  data() {
    return {
      addPrompt: false,
      Walkin: [],
      searchQuery: "",
      date: null,
      pickerConfig: {
        mode: "range",
        dateFormat: "Y-m-d",
      },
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
        "Name",
        "Mobile",
        "Email",
        "Destination",
        "Qualification",
        "Region",
        "Counselor",
        "Source of Visit",
        "Status",
        "Created At",
      ],
      headerVal: [
        "id",
        "name",
        "mobile",
        "email",
        "destination",
        "qualification",
        "branch.name",
        "user.name",
        "source_of_visit",
        "status",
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
        { headerName: "ID", field: "id", width: 90 },
        { headerName: "Name", field: "name" },
        { headerName: "Mobile", field: "mobile" },
        { headerName: "Email", field: "email" },
        { headerName: "Destination", field: "destination" },
        { headerName: "Qualification", field: "qualification" },
        { headerName: "Region", field: "branch.name" },
        { headerName: "Source of Visit", field: "source_of_visit" },
        { headerName: "Counselor", field: "user.name" },
        {
          headerName: "Status",
          field: "status",
          cellRendererFramework: Vue.extend(walkInStatus),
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

    this.$root.$on("walkin-leads", (obj) => {
      this.initialQueryString();
    });
  },
  methods: {
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    getWalkin() {
      this.$vs.loading({
        scale: 0.9,
      });
      const queryString = this.$helpers.convertObjectToQueryString({
        ...this.filter,
      });
      axios
        .get(`/api/admin/WalkInLead?${queryString}`)
        .then((response) => {
          console.log("get leads", response);
          this.Walkin = response.data.data.map((item) => {
            return {
              ...item,
              name: `${item.first_name} ${item.last_name}`,
            };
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
      this.getWalkin();
    },
    filterDateRangeEnquiries(date) {
      if (date.length > 1) {
        console.log("this is date", date);
        const startDate = moment(date[0], "YYYY-MM-DD");
        const endDate = moment(date[1], "YYYY-MM-DD");

        const start_date = startDate.format("MMM Do, YYYY");
        const end_date = endDate.format("MMM Do, YYYY");
        this.filter = {
          ...this.filter,
          start_date,
          end_date,
        };
        this.initialQueryString();
      }
    },
    resetColFilters() {
      this.gridApi.onFilterChanged();
      this.$refs.filterCard.removeRefreshAnimation();
      this.date = null;
      this.filter = null;
      this.initialQueryString();
      // this.fetchEnquiries();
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
