<template>
  <div id="page-user-list">
    <vs-button v-permission="'agents_add_action'" to="/admin/agents/add/">
      Add New Agent
    </vs-button>

    <div v-permission="'agents_display'" class="vx-card p-6 mt-3">
      <div class="flex flex-wrap items-center">
        <!-- ITEMS PER PAGE -->
        <div class="flex-grow">
          <vs-dropdown vs-trigger-click class="cursor-pointer">
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2"
                >{{ currentPage * paginationPageSize - (paginationPageSize - 1) }}
                -
                {{
                  agents.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : agents.length
                }}
                of {{ agents.length }}</span
              >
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
        <vs-input
          v-model="searchQuery"
          class="sm:mr-4 mr-0 sm:w-auto w-full sm:order-normal order-3 sm:mt-0 mt-4"
          placeholder="Search..."
          @input="updateSearchQuery"
        />
        <export-excel
          :data="agents"
          :header-val="headerVal"
          :header-title="headerTitle"
        />
      </div>

      <!-- AgGrid Table -->
      <ag-grid-vue
        ref="agGridTable"
        :components="components"
        :grid-options="gridOptions"
        class="ag-theme-material w-100 my-4 ag-grid-table"
        :column-defs="columnDefs"
        :default-col-def="defaultColDef"
        :row-data="agents"
        col-resize-default="shift"
        :animate-rows="true"
        row-selection="multiple"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />

      <vs-pagination v-model="currentPage" :total="totalPages" :max="7" />
    </div>
    <not-authorized v-permission:unless="'agents_display'" />
  </div>
</template>

<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../../ExportExcel";
import CellRendererStatus from "../cell-renderer/CellRendererStatus.vue";
import CellRendererLink from "../cell-renderer/CellRendererLink.vue";
import CellRendererActions from "../cell-renderer/CellRendererActions.vue";

export default {
  components: {
    AgGridVue,
    ExportExcel,
  },
  data() {
    return {
      agents: [],
      roles: [],
      gridOptions: {
        rowHeight: 40,
        headerHeight: 35,
        onGridReady(params) {
          this.gridApi = params.api;
          this.gridColumnApi = params.columnApi;
          params.api.sizeColumnsToFit();
        },
      },
      headerTitle: [
        "ID",
        "Applications",
        "Company Name",
        "Agent Name",
        "Agent Email",
        "Branch",
        "Agent NIC",
        "Manager Name",
        "Company City",
        "Manager Email",
        "Mobile",
        "Secondary Person Name",
        "Secondary Number",
        "Address",
        "Account Title",
        "Account Number",
        "Bank Name",
        "Bank City",
        "Bank Address",
        "Of Kin Name",
        "Of Kin Contact",
        "Of Kin Email",
        "Relation with Agent",
        "Of Kin NIC",
      ],
      headerVal: [
        "ag_id",
        "total_rows",
        "company_name",
        "agent_name",
        "agent_email",
        "category",
        "nic_number",
        "manager_name",
        "company_city",
        "manager_email",
        "mobile",
        "secondary_contact_person",
        "secondary_contact_number",
        "address",
        "account_title",
        "account_number",
        "bank_name",
        "bank_city",
        "bank_address",
        "name",
        "ofkin_mobile",
        "email_address",
        "relation",
        "ofkin_nic",
      ],
      gridApi: null,
      searchQuery: "",
      // AgGrid
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true,
      },
      columnDefs: [
        {
          headerName: "Avatar",
          field: "avatar",
          // width: 100,
          cellRendererFramework: Vue.extend(CellRendererLink),
        },
        {
          headerName: "ID",
          field: "ag_id",
          // width: 80,
        },
        {
          headerName: "Applications",
          field: "total_rows",
          // width: 150,
        },
        {
          headerName: "Company Name",
          field: "company_name",
          // width: 150,
        },

        {
          headerName: "Agent Name",
          field: "agent_name",
          // width: 150,
        },
        {
          headerName: "Agent Email",
          field: "agent_email",
          // width: 150,
        },
        // {
        //   headerName: "Role",
        //   field: this.$gates.hasRole("Administrator") ? "roles.0.name" : "",
        // },
        // {
        //   headerName: "Agent NIC",
        //   field: "nic_number",
        // },
        {
          headerName: "Branch",
          field: "category",
          // width: 150,
        },
        {
          headerName: "Manager Name",
          field: "manager_name",
          // width: 150,
        },
        {
          headerName: "Company City",
          field: "company_city",
          // width: 150,
        },
        {
          headerName: "Manager Email",
          field: "manager_email",
          // width: 150,
        },
        {
          headerName: "Mobile",
          field: "mobile",
          // width: 150,
        },
        // {
        //   headerName: "Secondary Person Name",
        //   field: "secondary_contact_person",
        // width: 150,
        // },
        // {
        //   headerName: "Secondary Number",
        //   field: "secondary_contact_number",
        // width: 150,
        // },

        // {
        //   headerName: "Address",
        //   field: "address",
        // width: 150,
        // },
        // {
        //   headerName: "Account Title",
        //   field: "account_title",
        // width: 150,
        // },
        // {
        //   headerName: "Account Number",
        //   field: "account_number",
        // width: 150,
        // },
        // {
        //   headerName: "Bank Name",
        //   field: "bank_name",
        // width: 150,
        // },
        // {
        //   headerName: "Bank City",
        //   field: "bank_city",
        // width: 150,
        // },
        // {
        //   headerName: "Bank Address",
        //   field: "bank_address",
        // width: 150,
        // },
        // {
        //   headerName: "Of Kin Name",
        //   field: "name",
        // width: 150,
        // },
        // {
        //   headerName: "Of Kin Contact",
        //   field: "ofkin_mobile",
        // width: 150,
        // },
        // {
        //   headerName: "Of Kin Email",
        //   field: "email_address",
        // width: 150,
        // },
        // {
        //   headerName: "Relation with Agent",
        //   field: "relation",
        // width: 150,
        // },
        // {
        //   headerName: "Of Kin NIC",
        //   field: "ofkin_nic",
        // width: 150,
        // },
        {
          headerName: "Status",
          field: "status",
          cellRendererFramework: Vue.extend(CellRendererStatus),
        },
        {
          headerName: "Actions",
          field: "actions",
          width: 300,
          cellRendererFramework: Vue.extend(CellRendererActions),
        },
      ],

      // Cell Renderer Components
      components: {},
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
    this.gridApi = this.gridOptions.api;
  },
  created() {
    this.fetchAgents();
  },
  methods: {
    fetchAgents() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios.get(`/api/admin/agentlist/0`).then((response) => {
        console.log("agents", response.data.data);
        this.agents = response.data.data;
        console.log("deactive", this.agents);
        this.$vs.loading.close();
      });
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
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
