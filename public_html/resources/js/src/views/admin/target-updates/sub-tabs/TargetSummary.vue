<template>
  <vx-card>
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
                rowData.length - currentPage * paginationPageSize > 0
                  ? currentPage * paginationPageSize
                  : rowData.length
              }}
              of {{ rowData.length }}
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
      </div>
    </div>
    <ag-grid-vue
      ref="agGridTable"
      :components="components"
      :grid-options="gridOptions"
      class="ag-theme-material w-100 my-4 ag-grid-table"
      :column-defs="columnDefs"
      :default-col-def="defaultColDef"
      :row-data="rowData"
      col-resize-default="shift"
      :animate-rows="true"
      row-selection="multiple"
      :pagination="true"
      :pagination-page-size="paginationPageSize"
      :suppress-pagination-panel="true"
    />
    <vs-pagination v-model="currentPage" :total="totalPages" />
  </vx-card>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";

export default {
  components: {
    AgGridVue,
  },

  props: {
    branch: {
      type: Object,
      required: true,
    },
  },
  data() {
    return {
      statusCounts: {},
      enquiries: [],
      status: [],
      rowData: [],
      searchQuery: "",
      gridOptions: {
        rowHeight: 40,
        headerHeight: 40,
        onGridReady(params) {
          this.gridApi = params.api;
          this.gridColumnApi = params.columnApi;
        },
      },
      gridApi: null,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true,
      },
      columnDefs: [
        { headerName: "Status", field: "status", width: 400 },
        { headerName: "Count", field: "count", width: 400 },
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
    enquiries: {
      handler() {
        this.calculateStatusCounts();
      },
      deep: true,
    },
    status: {
      handler() {
        this.calculateStatusCounts();
      },
      deep: true,
    },
  },
  mounted() {
    this.initialQueryString();
    this.fetchTargetStatus();
    this.counselors = this.$store.state.userList.filter(
      (counselor) => counselor.branch_id == this.branch
    );
    this.gridApi = this.gridOptions.api;
  },

  methods: {
    calculateStatusCounts() {
      if (!this.enquiries.length || !this.status.length) return;

      this.statusCounts = this.status.reduce((acc, status) => {
        acc[status.title] = this.enquiries.filter(
          (enquiry) => enquiry.target_status === status.title
        ).length;
        return acc;
      }, {});
      this.rowData = Object.keys(this.statusCounts).map((status) => ({
        status,
        count: this.statusCounts[status],
      }));
      console.log("Updated Status Counts:", this.statusCounts);
    },
    fetchEnquiries() {
      this.$vs.loading({
        scale: 0.9,
      });
      const queryParam = [{ branch: this.branch }];
      console.log(this.branch);
      const queryString = this.$helpers.convertObjectToQueryString(this.filter);

      axios
        .get(`/api/admin/annual-target?${queryString}`, {
          branch: this.branch,
        })
        .then((response) => {
          //   console.log("now id", this.country.id);
          console.log("dataaay", response.data);
          this.enquiries = response.data;
          console.log("response is here", this.enquiries);

          console.log("count", this.statusCounts);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchTargetStatus() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios.get(`/api/admin/target-status`).then((response) => {
        this.status = response.data;
        console.log("status agaye", this.status);
      });
    },
    initialQueryString() {
      this.filter = Object.assign({
        branch_id: this.branch,
      });
      this.filterFetchEnquiries();
    },
    filterFetchEnquiries() {
      this.fetchEnquiries();
    },
  },
};
</script>
