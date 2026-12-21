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
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../ExportExcel";
import CellRendererActions from "./cell-renderers/CellRendererActions.vue";
import CellRendererPay from "./cell-renderers/CellRendererPay.vue";

export default {
  components: {
    AgGridVue,
    ExportExcel,
  },
  data() {
    return {
      slipPrompt: false,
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
      paymentSlip: [],
      agentComm: [],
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
      activePrompt: false,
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
          cellRendererFramework: Vue.extend(CellRendererActions),
        },

        { headerName: "ID", field: "id", width: 90 },
        { headerName: "Total Payments", field: "total_rows", width: 160 },
        { headerName: "Agent Name", field: "ag_name", width: 160 },
        { headerName: "Country", field: "country", width: 120 },
        { headerName: "University", field: "institute" },
        { headerName: "University ID", field: "uni_id" },
        { headerName: "Student Name", field: "student_name", width: 200 },

        {
          headerName: "Payment",
          field: "payment_type",
          cellRendererFramework: Vue.extend(CellRendererPay),
          width: 280,
        },
      ],
      components: {
        // CellRendererActions,
        // CellRendererStatus,
      },
    };
  },
  watch: {
    country_id(newValue, oldValue) {
      this.fetchUniversities();
    },
    agent_id(new1) {
      console.log("chala to hai");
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

    this.$root.$on("agent-payments", (obj) => {
      console.log("chala payments");
      this.fetchAgentCommission();
    });
  },
  methods: {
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
      // this.fetchEnquiries();
    },
    close() {
      this.$emit("close");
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
    // onChangeCountry() {
    //   console.log("ag", this.agent_id);
    //   this.fetchEnquiries();
    // },
    fetchEnquiries() {
      console.log("ag", this.agent_id);

      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/fetchAgentEnq/${this.agent_id}`)
        .then((response) => {
          this.enquiries = response.data.data;
          console.log("response is here", response.data);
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
    // ConfirmPay() {
    //   this.$vs.loading({
    //     scale: 0.9,
    //   });
    //   this.$refs.commForm.validate().then((success) => {
    //     if (!success) {
    //       this.$vs.loading.close();
    //       return;
    //     }
    //     // if (success && this.paydetails == "Check") {
    //     // console.log("check", this.checkPreview);
    //     let formData = new FormData();
    //     // formData.append("image", this.checkPreview);
    //     formData.append("bank_name", this.bank_name);
    //     formData.append("check_num", this.check_num);
    //     formData.append("cash_rece", this.cash_rece);
    //     formData.append("paydetails", this.paydetails);
    //     formData.append("agent_id", this.agent_id);
    //     formData.append("country_id", this.country_id);
    //     formData.append("university_id", this.university_id);
    //     formData.append("enquiry_id", this.enquiry_id);
    //     formData.append("fee_country", this.fee_country);
    //     formData.append("fee_rate", this.fee_rate);
    //     formData.append("commission_due_on_fee", this.commission_due_on_fee);
    //     formData.append("comm_due_acc_currency", this.comm_due_acc_currency);
    //     formData.append("comm_due_on_rupees", this.comm_due_on_rupees);
    //     formData.append("note", this.note);
    //     axios
    //       .post(`/api/admin/addAgentComm`, formData)
    //       .then((response) => {
    //         console.log("agent comm", response);

    //         this.ToasterSuccess("Added");
    //         this.activePrompt = false;
    //         this.fetchAgentCommission();
    //         this.$emit("agent-commission");
    //         // this.agents = response.data.data;
    //       })
    //       .catch((err) => {
    //         console.log(err);
    //         this.ToasterFailed(err);
    //       })
    //       .finally(() => {
    //         this.$vs.loading.close();
    //       });
    //     // } else if (success && this.paydetails == "Online Deposit") {
    //     //   console.log("Deposit", this.receiptPreview);
    //     //   let formData = new FormData();
    //     //   formData.append("image", this.receiptPreview);
    //     //   formData.append("bank_name", this.bank_name);
    //     //   formData.append("check_num", this.check_num);
    //     //   formData.append("cash_rece", this.cash_rece);
    //     //   formData.append("paydetails", this.paydetails);
    //     //   formData.append("agent_id", this.agent_id);
    //     //   formData.append("country_id", this.country_id);
    //     //   formData.append("university_id", this.university_id);
    //     //   formData.append("enquiry_id", this.enquiry_id);
    //     //   formData.append("fee_country", this.fee_country);
    //     //   formData.append("fee_rate", this.fee_rate);
    //     //   formData.append("commission_due_on_fee", this.commission_due_on_fee);
    //     //   formData.append("comm_due_acc_currency", this.comm_due_acc_currency);
    //     //   formData.append("comm_due_on_rupees", this.comm_due_on_rupees);
    //     //   formData.append("note", this.note);
    //     //   axios
    //     //     .post(`/api/admin/addAgentComm`, formData)
    //     //     .then((response) => {
    //     //       console.log("agent comm", response);
    //     //       this.ToasterSuccess("Added");
    //     //       this.activePrompt = false;
    //     //       this.fetchAgentCommission();
    //     //       this.$emit("agent-commission");
    //     //       // this.agents = response.data.data;
    //     //     })
    //     //     .catch((err) => {
    //     //       this.ToasterFailed(err);
    //     //     })
    //     //     .finally(() => {
    //     //       this.$vs.loading.close();
    //     //     });
    //     // } else if (success && this.paydetails == "Cash") {
    //     //   axios
    //     //     .post(`/api/admin/addAgentComm`, {
    //     //       image: this.receiptPreview,
    //     //       bank_name: this.bank_name,
    //     //       check_num: this.check_num,
    //     //       cash_rece: this.cash_rece,
    //     //       paydetails: this.paydetails,
    //     //       agent_id: this.agent_id,
    //     //       country_id: this.country_id,
    //     //       university_id: this.university_id,
    //     //       enquiry_id: this.enquiry_id,
    //     //       fee_country: this.fee_country,
    //     //       fee_rate: this.fee_rate,
    //     //       commission_due_on_fee: this.commission_due_on_fee,
    //     //       comm_due_acc_currency: this.comm_due_acc_currency,
    //     //       comm_due_on_rupees: this.comm_due_on_rupees,
    //     //       note: this.note,
    //     //     })
    //     //     .then((response) => {
    //     //       console.log("agent comm", response);
    //     //       this.ToasterSuccess("Added");
    //     //       this.activePrompt = false;
    //     //       this.fetchAgentCommission();
    //     //       this.$emit("agent-commission");
    //     //       // this.agents = response.data.data;
    //     //     })
    //     //     .catch((err) => {
    //     //       this.ToasterFailed(err);
    //     //     })
    //     //     .finally(() => {
    //     //       this.$vs.loading.close();
    //     //     });
    //     // }
    //   });
    // },
    fetchAgentCommission() {
      axios
        .get(`/api/admin/getAgentCommRecord`)
        .then((response) => {
          console.log("agent comm fetch", response.data.data);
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
        // this.$vs.loading({
        //   container: "#button-with-loading",
        //   scale: 0.45,
        // });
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
