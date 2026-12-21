<template>
  <div>
    <filters
      title="Agent Commission Filter"
      :status-disabled="false"
      @filter-change="filterUpdate"
      @filter-reset="resetColFilters"
    />
    <vs-button @click="openCom()">Add New Commission</vs-button>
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
          <export-excel
            :data="dataagentComm"
            :header-val="headerVal"
            :header-title="headerTitle"
          />
          <!-- <button @click="exportToExcel">Export to Excel</button> -->
          <!-- <button @click="exportSelectedRowsToExcel">Export to Excel</button> -->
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
        @selectionChanged="onSelectionChanged"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />
      <vs-pagination v-model="currentPage" :total="totalPages" />
    </vx-card>

    <vs-popup title="ADD AGENT COMMISSION" :active.sync="activePrompt" @close="close()">
      <ValidationObserver ref="commForm">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Agent"
                rules="required"
                vid="Select Agent"
              >
                <label><small>Agent Name</small></label>

                <vs-select
                  v-model="agent_id"
                  class="w-full select-large"
                  @input="fetchEnquiries"
                  placeholder="Select Agent"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(agent, index) in agents"
                    :key="index"
                    :value="agent.ag_id"
                    :text="
                      agent.company_name +
                      ' | ' +
                      agent.manager_name +
                      ' - ' +
                      agent.company_city +
                      (agent.branch_add ? ' - ' + agent.branch_add : '')
                    "
                    class="w-full"
                  />
                </vs-select>

                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>

          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Country"
                rules="required"
              >
                <label><small>Country</small></label>

                <vs-select
                  v-model="country_id"
                  class="w-full select-large"
                  placeholder="Select Country"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(item, index) in countries"
                    :key="index"
                    :value="item.id"
                    :text="item.name"
                    class="w-full mt-4"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select University"
                rules="required"
              >
                <label><small>University</small></label>

                <vs-select
                  v-model="university_id"
                  class="w-full select-large"
                  @input="fetchEnquiries"
                  placeholder="Select University"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(university, index) in universities"
                    :key="index"
                    :value="university"
                    :text="university.title"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Student"
                rules="required"
              >
                <label><small>Student Name</small></label>

                <vs-select
                  v-model="enquiry_id"
                  class="w-full select-large"
                  placeholder="Select Student"
                  autocomplete
                >
                  <vs-select-item
                    v-if="enquiries.length > 0"
                    v-for="(enquiry, index) in enquiries"
                    :key="index"
                    :value="enquiry.id"
                    :text="
                      enquiry.first_name +
                      ' ' +
                      enquiry.last_name +
                      ' - ' +
                      enquiry.id +
                      ' - ' +
                      enquiry.agent_details
                    "
                    class="w-full"
                  />
                  <vs-select-item
                    v-if="enquiries.length == 0"
                    value="no record found"
                    text="no record found"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Student ID"
                rules="required|numeric"
                vid="student_id"
              >
                <label><small>HS Portal ID</small></label>

                <vs-input class="w-full" placeholder="Student ID" v-model="enquiry_id" />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="University ID"
                rules="required|numeric"
                vid="university_id"
              >
                <label><small>University ID</small></label>

                <vs-input
                  class="w-full"
                  placeholder="University ID"
                  v-model="university_std"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/3 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Tuition Fee"
                vid="fee_in_country"
                rules="required|numeric"
              >
                <label><small>Tuition Fee</small></label>

                <vs-input
                  class="w-full"
                  placeholder="Tuition Fee"
                  v-model="fee_country"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="sm:w-1/6 mt-4 pt-4">
              <ValidationProvider v-slot="{ errors }" name="Currency" rules="required">
                <vs-select
                  v-model="currency"
                  class="w-full select-large pt-1"
                  placeholder="Currency"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(currency, index) in currencies"
                    :key="index"
                    :value="currency"
                    :text="currency"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>

          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Commission due on fee"
                vid="commission_due_on_fee"
                rules="required|numeric"
              >
                <label><small>Commission due on fee</small></label>

                <vs-input
                  class="w-full mt-4"
                  placeholder="Commission due on fee"
                  v-model="commission_due_on_fee"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Rate"
                vid="rate"
                rules="required"
              >
                <label><small>Rate</small></label>

                <vs-input
                  type="text"
                  class="w-full mt-4"
                  placeholder="Rate"
                  v-model="fee_rate"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Commission Due"
                vid="comm_due_acc_currency"
                rules="required|numeric"
              >
                <label><small>Commission Due</small></label>

                <vs-input
                  class="w-full mt-4"
                  placeholder="Commission Due"
                  v-model="comm_due_acc_currency"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/3 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Company Share"
                vid="company_share"
                rules="required|numeric"
              >
                <label><small>Company Share</small></label>

                <vs-input
                  class="w-full mt-4"
                  placeholder="Company Share"
                  v-model="company_share"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="sm:w-1/6 mt-4 pt-4">
              <ValidationProvider v-slot="{ errors }" name="Currency" rules="required">
                <vs-select
                  v-model="share_currency"
                  class="w-full select-large mt-4 pt-2"
                  placeholder="Currency"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(currency, index) in currencies"
                    :key="index"
                    :value="currency"
                    :text="currency"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>

          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="note"
                vid="note"
                rules="required"
              >
                <label><small>Note</small></label>

                <vs-input
                  class="w-full mt-4"
                  placeholder="Note"
                  v-model="note"
                  rules="required"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <div class="ml-auto float-right">
                  <vs-button id="button-with-loading" class="mt-2" @click="ConfirmPay"
                    >Confirm</vs-button
                  >
                </div>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../ExportExcel";
import Filters from "./Filters";
import CellRendererActions from "./cell-renderers/CellRendererActions.vue";
import XLSX from "xlsx";
export default {
  components: {
    AgGridVue,
    ExportExcel,
    Filters,
  },
  data() {
    return {
      note: "",
      fee_rate: "",
      comm_due_acc_currency: "",
      commission_due_on_fee: "",
      university_std: "",
      share_currency: "",
      company_share: "",
      currency: null,
      currencies: [],
      discardPrompt: false,
      checkImg: false,
      checkPreview: null,
      selectedcheckImg: false,
      receiptPreview: null,
      receipt: false,
      selectedReceiptImage: null,
      bank_name: "",
      check_num: "",
      cash_rece: "",
      paydetails: "",
      agentComm: [],
      dataagentComm: [],
      uploadPrompt: false,
      fee_country: "",
      enquiry_id: "",
      enquiries: [],
      agent_id: "",
      agents: [],
      banks: [],
      universities: [],
      countries: [],
      country_id: "",
      cellAutoWidth: true,
      selectedFormat: "xlsx",
      activePrompt: false,
      headerTitle: [
        "ID",
        "Total Payments",
        "Agent Name",
        "Country",
        "University",
        "Student Name",
        "Student ID",
        "Dues",
        "Tuition Fees",
        "Created At",
      ],
      headerVal: [
        "id",
        "total_rows",
        "ag_name",
        "country",
        "institute",
        "student_name",
        "std_id",
        "pending_dues",
        "fee_acc_country",
        "created_at",
      ],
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
        {
          headerCheckboxSelection: true,
          checkboxSelection: true,
          field: "selected",
          width: 50,
        },
        {
          headerName: "Actions",
          field: "actions",
          width: 170,
          cellRendererFramework: Vue.extend(CellRendererActions),
        },

        { headerName: "ID", field: "id", width: 90 },
        { headerName: "Total Payments", field: "total_rows", width: 160 },
        { headerName: "Agent Name", field: "ag_name", width: 160 },
        { headerName: "Country", field: "country", width: 120 },
        { headerName: "University", field: "uni_id" },
        { headerName: "University ID", field: "institute" },
        { headerName: "Student Name", field: "student_name", width: 200 },
        { headerName: "Student ID", field: "std_id", width: 200 },
        { headerName: "Dues", field: "pending_dues", width: 160 },

        {
          headerName: "Tuition Fees",
          field: "fee_acc_country",
          width: 120,
          cellRenderer: (params) => {
            const { data } = params;
            return data.fee_acc_country + data.currency;
          },
        },
        // {
        //   headerName: "Rate",
        //   field: "rate",
        //   width: 180,
        // },
        // { headerName: "Commission Due On Fee", field: "comm_due", width: 200 },
        // {
        //   headerName: "Commission Due Acc. Currency",
        //   field: "comm_due_acc_country",
        //   width: 200,
        // },
        // {
        //   headerName: "Commission Due In Rupees",
        //   field: "comm_due_acc_rupee",
        //   width: 120,
        // },
        // { headerName: "Commission Paid By", field: "payment_type", width: 280 },
        // { headerName: "Bank Name", field: "bank_name", width: 280 },
        // { headerName: "Check No.", field: "check_num", width: 280 },
        // { headerName: "Payed Cash", field: "receive_cash", width: 280 },

        // { headerName: "Note", field: "note", width: 150 },
        {
          headerName: "Created At",
          field: "created_at",
          width: 150,
          sortable: true,
          filter: "agDateColumnFilter",
          filterParams: { comparator: this.dateFilterComparator },
        },
      ],
    };
  },
  watch: {
    country_id(newValue, oldValue) {
      this.fetchUniversities();
    },
    // agent_id(new1) {
    //   console.log("chala to hai");
    //   this.fetchEnquiries();
    // },
    university_id(value) {
      this.fetchEnquiries();
    },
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

    this.fetchAgentCommission();
    this.$root.$on("agent-commission", (obj) => {
      console.log("chala chala");
      this.fetchAgentCommission();
    });
  },
  methods: {
    dateFilterComparator(filterLocalDateAtMidnight, cellValue) {
      // Convert cellValue to date object
      const cellDate = new Date(cellValue);

      // Check if cell date is within the range of the filter
      if (filterLocalDateAtMidnight.getTime() === cellDate.getTime()) {
        return 0; // Dates are equal
      }
      if (cellDate < filterLocalDateAtMidnight) {
        return -1; // Cell date is before the filter date
      }
      return 1; // Cell date is after the filter date
    },
    exportToExcel() {
      const selectedRows = this.gridApi.getSelectedRows();
      const allRows = this.gridApi.getModel().rowsToDisplay.map((row) => row.data);
      console.log(selectedRows, allRows);

      if (selectedRows.length > 0) {
        console.log("selected");
        this.dataagentComm = selectedRows;
      } else {
        this.dataagentComm = allRows;
        console.log("not selected");
      }
    },
    onSelectionChanged() {
      this.exportToExcel();
    },
    // -------------------------------
    // onFirstDataRendered(params) {
    //   console.log("param ex", params.api);
    //   this.gridApi = params.api; // Store the API instance
    // },
    // exportSelectedRowsToExcel() {
    //   const selectedRows = this.gridApi.getSelectedRows();
    //   console.log("Selected Rows Data:", selectedRows);
    //   this.headerVal = Object.keys(selectedRows[0]);
    //   // You can now use the selectedRows array as needed
    // },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    openCom() {
      console.log("pop");
      this.activePrompt = true;
      this.fetchCountries();
      this.fetchUniversities();
      this.fetchAgent();
      this.fetchBanks();
      this.fetchCurrencies();
      // this.fetchEnquiries();
    },
    close() {
      this.$emit("close");
    },
    fetchCurrencies() {
      axios
        .get(`/api/admin/currencies`)
        .then((response) => {
          console.log("currency", response.data);
          this.currencies = response.data.data;
        })
        .finally(() => {
          console.log("currency");
        });
    },
    fetchCountries() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.courses.countries"))
        .then((response) => {
          this.countries = response.data;
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchUniversities() {
      axios
        .get(route("admin.application.universities"), {
          params: {
            country_id: this.country_id,
          },
        })
        .then((response) => {
          this.universities = response.data;
          console.log("uni", this.universities);
        });
    },
    fetchEnquiries() {
      console.log("chalaaw", this.university_id);
      console.log("chalaaw", this.university_id.id);
      console.log("chalaaw", this.university_id.title);
      console.log("ag", this.agent_id);

      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/fetchAgentEnq`, {
          ag_id: this.agent_id,
          uni_id: this.university_id.id,
        })
        .then((response) => {
          this.enquiries = response.data.data;
          console.log("response is here", response.data);
          console.log("enq", this.enquiries);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchAgent() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/allAgents`)
        .then((response) => {
          console.log("agents", response.data.data);
          this.agents = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchBanks() {
      axios
        .get(route("admin.banks.index"))
        .then((resp) => {
          this.banks = resp.data;
          console.log("banks api", this.banks);
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {});
    },
    ConfirmPay() {
      this.$vs.loading({
        scale: 0.9,
      });
      this.$refs.commForm.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }
        let formData = new FormData();
        formData.append("agent_id", this.agent_id);
        formData.append("country_id", this.country_id);
        formData.append("university_id", this.university_id.title);
        formData.append("enquiry_id", this.enquiry_id);
        formData.append("fee_country", this.fee_country);
        formData.append("currency", this.currency);
        formData.append("fee_rate", this.fee_rate);
        formData.append("university_std", this.university_std);
        formData.append("company_share", this.company_share + this.share_currency);
        formData.append("commission_due_on_fee", this.commission_due_on_fee);
        formData.append("comm_due_acc_currency", this.comm_due_acc_currency);
        formData.append("note", this.note);
        // formData.append("bank_name", this.bank_name);
        // formData.append("check_num", this.check_num);
        // formData.append("cash_rece", this.cash_rece);
        // formData.append("paydetails", this.paydetails);
        // formData.append("comm_due_on_rupees", this.comm_due_on_rupees);
        axios
          .post(`/api/admin/addAgentComm`, formData)
          .then((response) => {
            console.log("agent comm", response);

            this.ToasterSuccess("Added");
            this.activePrompt = false;
            this.fetchAgentCommission();
            this.$emit("agent-commission");
            this.university_id = "";
            this.university_std = "";
            this.commission_due_on_fee = "";
            this.fee_rate = "";
            this.comm_due_acc_currency = "";
            this.note = "";
            this.share_currency = "";
            this.company_share = "";
            this.currency = null;
            this.checkImg = false;
            this.checkPreview = null;
            this.selectedcheckImg = false;
            this.receiptPreview = null;
            this.receipt = false;
            this.selectedReceiptImage = null;
            this.bank_name = "";
            this.check_num = "";
            this.cash_rece = "";
            this.paydetails = "";
            this.fee_country = "";
            this.enquiry_id = "";
            this.agent_id = "";
            this.country_id = "";
          })
          .catch((err) => {
            console.log(err);
            this.ToasterFailed(err);
          })
          .finally(() => {
            this.$vs.loading.close();
          });
      });
    },

    fetchAgentCommission() {
      axios
        .get(`/api/admin/getAgentComm`)
        .then((response) => {
          console.log("agent comm fetch", response.data.data);
          this.agentComm = response.data.data;
          this.dataagentComm = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    filterUpdate(filterQuery) {
      this.filter = Object.assign({
        ...this.filterInitial,
        ...filterQuery,
      });
      this.fetchAgentCommission();
    },
    resetColFilters() {
      this.gridApi.onFilterChanged();
      this.initialQueryString();
    },

    UploadPay() {
      this.activePrompt = false;
      this.uploadPrompt = true;
    },
    UploadCheck() {
      let fileInput = this.$refs.upload_check;
      fileInput.click();
    },
    UploadReceipt() {
      let fileInput = this.$refs.upload_receipt;
      fileInput.click();
    },
    handleCheckUpload() {
      this.checkPreview = this.$refs.upload_check.files[0];
      this.selectedcheckImg = URL.createObjectURL(this.checkPreview);
      this.checkImg = true;
    },
    handleReceiptUpload() {
      this.receiptPreview = this.$refs.upload_receipt.files[0];
      this.selectedReceiptImage = URL.createObjectURL(this.receiptPreview);
      this.receipt = true;
    },
    removeFile() {
      this.receipt = false;
    },
    removeCheck() {
      this.checkImg = false;
    },
    Back() {
      if (this.paydetails == "Check") {
        this.$refs.form.validate().then((success) => {
          if (!success || this.checkPreview == null) {
            return (this.discardPrompt = true);
          } else {
            this.activePrompt = true;
            this.uploadPrompt = false;
          }
        });
      } else if (this.paydetails == "Online Deposit") {
        this.$refs.OnlineDep.validate().then((success) => {
          if (this.receiptPreview == null) {
            return (this.discardPrompt = true);
          }
          this.activePrompt = true;
          this.uploadPrompt = false;
        });
      } else if (this.paydetails == "Cash") {
        this.$refs.cash.validate().then((success) => {
          if (this.cash_rece == "") {
            return (this.discardPrompt = true);
          }
          this.activePrompt = true;
          this.uploadPrompt = false;
        });
      } else {
        this.activePrompt = true;
        this.uploadPrompt = false;
      }
    },
    Discard() {
      this.discardPrompt = false;
      this.checkImg = false;
      this.checkPreview = null;
      this.selectedcheckImg = false;
      this.receiptPreview = null;
      this.receipt = false;
      this.selectedReceiptImage = null;
      this.bank_name = "";
      this.check_num = "";
      this.cash_rece = "";
      this.paydetails = "";
      this.activePrompt = true;
      this.uploadPrompt = false;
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
<style>
.con-vs-popup .vs-popup {
  width: 850px !important;
}
</style>
