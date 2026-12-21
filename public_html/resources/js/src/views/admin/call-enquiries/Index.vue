<template>
  <div>
    <import-lead @leads-imported="fetchCallLeads" />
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
                  agentComm.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : agentComm.length
                }}
                of {{ agentComm.length }}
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
        :row-data="agentComm"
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
const regionGetter = function (params) {
  if (params.data.province_id) {
    return params.data.province.name;
  } else if (params.data.location) {
    return params.data.location;
  } else {
    return null;
  }
};
const sourceGetter = function (params) {
  if (params.data.social_source) {
    return params.data.social_source;
  } else if (params.data.source_of_visit) {
    return params.data.source_of_visit;
  } else {
    return null;
  }
};
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../ExportExcel";
import UpdateStatus from "./cell-renderer/CellRendererUpdate";
import ImportLead from "./dialogs/ImportLeads";
export default {
  components: {
    AgGridVue,
    ExportExcel,
    ImportLead,
  },
  data() {
    return {
      agentComm: [],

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
        {
          headerName: "Actions",
          field: "actions",
          width: 170,
          // cellRendererFramework: Vue.extend(CellRendererActions),
        },

        { headerName: "ID", field: "id", width: 90 },

        {
          headerName: "Name",
          field: "first_name",
          width: 120,
          cellRenderer: (params) => {
            const { data } = params;
            return data.first_name + data.last_name;
          },
        },
        { headerName: "Region", valueGetter: regionGetter, width: 160 },
        { headerName: "Qualification", field: "last_qualification" },

        {
          headerName: "Social Source",
          field: "social_source",
          valueGetter: sourceGetter,
          filter: "agTextColumnFilter",
        },
        { headerName: "Mobile", field: "mobile_number" },
        { headerName: "Date", field: "created_at" },
        {
          headerName: "Status",
          field: "status",
          cellRendererFramework: Vue.extend(UpdateStatus),
        },

        { headerName: "Event", field: "event.name" },
        { headerName: "Type", field: "type" },
      ],
      components: {},
    };
  },
  watch: {},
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

    this.fetchCallLeads();

    this.$root.$on("leads-imported", (obj) => {
      console.log("chala payments");
      this.fetchCallLeads();
    });
  },
  methods: {
    fetchCallLeads() {
      axios
        .get(`/api/admin/getcall_leads`)
        .then((response) => {
          console.log("agent comm fetch", response.data);
          this.agentComm = response.data.data;

          // this.agents = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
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
