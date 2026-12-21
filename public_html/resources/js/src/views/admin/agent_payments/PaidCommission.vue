<template>
  <div>
    <vx-card class="mt-3">
      <vs-button @click="generateSlip()">Generate Slip</vs-button>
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
                  paidComm.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : paidComm.length
                }}
                of {{ paidComm.length }}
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
        :row-data="paidComm"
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
    <vs-popup title="Generate Slip" :active.sync="slipPrompt" @close="close()">
      <div v-if="this.paymentSlip.length > 0">
        <div class="p-4 m-4">
          <div class="p-4 m-4" style="border: solid; height: 80%">
            <div class="vx-row">
              <div class="vx-col sm:w-1/2">
                <img
                  src="https://hsconsultants.net/assets/images/hs-logo-50.png"
                  height="55%"
                  width="60%"
                />
              </div>
            </div>
            <div class="vx-row p-1 mt-4">
              <div class="vx-col sm:w-1/2" style="font-size: smaller">
                <p style="font-size: smaller">
                  <b>Agent Name:</b> &nbsp;{{ this.slipAgent }}
                </p>
              </div>
              <div class="vx-col sm:w-1/2">
                <p class="float-right" style="font-size: 8px">
                  Dated: {{ this.currentDate }}
                </p>
                <br />
                <p class="float-right" style="font-size: 8px">Ref no.:xxxxxx</p>
              </div>
            </div>
            <!-- <div class="vx-row">
              <div class="vx-col p-4">
                <div class="vx-row">
                  <div class="vx-col ml-4" style="border: 1px solid">
                    <small class="pl-2 pr-2 ml-4 mr-4">Student Name</small>
                  </div>
                  <div class="vx-col" style="border: 1px solid">
                    <small class="pl-4 pr-4 ml-4 mr-4">Counselor</small>
                  </div>
                </div> -->
            <div class="invoice-box mt-4 pt-4 mb-4 pb-4">
              <table class="table-responsive">
                <thead class="p-1">
                  <tr>
                    <th><small>Student Name</small></th>
                    <!-- <th><small>Agent Name</small></th> -->
                    <th><small>Country</small></th>
                    <th><small>University</small></th>
                    <th><small>Installment</small></th>
                    <th><small>At Rate</small></th>
                    <!-- <th><small>University ID</small></th>
                    <th><small>Pending Dues</small></th> -->
                  </tr>
                </thead>
                <tbody class="p-1">
                  <tr v-for="(paydata, index) in paymentSlip" :key="index">
                    <td style="font-size: 8px">
                      {{ paydata.student_name }}
                    </td>
                    <!-- <td style="font-size: 8px">
                      {{ paydata.ag_name }}
                    </td> -->
                    <td style="font-size: 8px">
                      {{ paydata.country }}
                    </td>
                    <td style="font-size: 8px">
                      {{ paydata.institute }}
                    </td>
                    <td style="font-size: 8px">
                      {{ paydata.installment }}
                    </td>
                    <td style="font-size: 8px">
                      {{ paydata.rate_today }}
                    </td>
                    <!-- <td style="font-size: 8px">
                      {{ paydata.uni_id }}
                    </td>
                    <td style="font-size: 8px">
                      {{ paydata.pending_dues }} 
                    </td>-->
                  </tr>
                </tbody>
              </table>
            </div>
            <div v-if="paymentSlip.length < 3">
              <div class="vx-row mt-4 pt-4 mb-4 pb-4">
                <div class="vx-col sm:w-1/2"></div>
                <div class="vx-col sm:w-1/2"></div>
              </div>
              <div class="vx-row mt-4 pt-4 mb-4 pb-4">
                <div class="vx-col sm:w-1/2"></div>
                <div class="vx-col sm:w-1/2"></div>
              </div>
              <div class="vx-row mt-4 pt-4 mb-4 pb-4">
                <div class="vx-col sm:w-1/2"></div>
                <div class="vx-col sm:w-1/2"></div>
              </div>
              <div class="vx-row mt-4 pt-4 mb-4 pb-4">
                <div class="vx-col sm:w-1/2"></div>
                <div class="vx-col sm:w-1/2"></div>
              </div>
            </div>

            <div v-if="paymentSlip.length < 7">
              <div class="vx-row mt-4 pt-4 mb-4 pb-4">
                <div class="vx-col sm:w-1/2"></div>
                <div class="vx-col sm:w-1/2"></div>
              </div>
            </div>
            <div class="vx-row mt-4 pt-4 mb-4 pb-4">
              <div class="vx-col sm:w-1/1">
                <div class="float-right" style="font-size: 8px">
                  <b>Cheque No.:</b> xxxxxxxxxxx <br />
                  <b>Bank Name:</b> xxxxxxxxxxx <br />
                  <b>Total Paid Commission:</b> {{ this.sumDue + this.currency }}<br />
                  <b>Total Paid Commission In Rupees:</b> {{ this.totalpkr + "PKR" }}
                  <br />
                  <b>After Less 1%:</b> <br />
                  <b>Total Paid Commission:</b>
                  {{ this.totalCurr_with_tax + this.currency }} <br />
                  <b>Total Paid Commission In Rupees:</b>
                  {{ this.totalpkr_with_tax + "PKR" }}
                </div>
              </div>
            </div>
            <!-- <vs-table class="table table-bordered">
              <thead>
                <tr>
                  <th><small>Student Name</small></th>
                  <th><small>Counselor</small></th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(paydata, index) in paymentSlip">
                  <td style="font-size: 8px">
                    {{ paydata.student_name }}
                  </td>
                  <td style="font-size: 8px">
                    {{ paydata.ag_name }}
                  </td>
                </tr>
              </tbody>
            </vs-table> -->

            <!-- </div>
            </div> -->
          </div>
        </div>
        <ValidationObserver ref="form">
          <form>
            <div class="vx-row">
              <div class="vx-col w-full">
                <vs-select
                  class="w-full mt-4"
                  placeholder="Select any type"
                  v-model="opt"
                >
                  <vs-select-item value="Pay And Email" text="Pay And Email" />
                  <vs-select-item value="Email Only" text="Email Only" />
                </vs-select>
              </div>
            </div>
            <div class="vx-row">
              <div class="vx-col sm:w-1/1 w-full">
                <ValidationProvider
                  v-slot="{ errors }"
                  name="Agent email"
                  vid="agent_email"
                  rules="required|email"
                >
                  <vs-input
                    v-model="agent_email"
                    class="w-full mt-4"
                    label="Agent email"
                    type="email"
                    name="agent_email"
                    @input="filterSuggestions"
                  />
                  <ul v-if="filteredSuggestions.length" class="suggestions">
                    <li
                      class="list-item"
                      v-for="(suggestion, index) in filteredSuggestions"
                      @click="selectSuggestion(index)"
                    >
                      <a class="w-full" href="javascript:void(0);">{{ suggestion }}</a>
                      <hr />
                    </li>
                  </ul>
                  <span class="text-danger text-sm">
                    {{ errors[0] }}
                  </span>
                </ValidationProvider>
              </div>
            </div>
            <!-- <div class="vx-row">
              <div class="vx-col sm:w-1/1 w-full">
                <ValidationProvider
                  v-slot="{ errors }"
                  name="Reference No"
                  vid="ref_no"
                  rules="required"
                >
                  <vs-input
                    v-model="ref_no"
                    class="w-full mt-4"
                    label="Reference No"
                    type="text"
                    name="ref_no"
                  />
                  <span class="text-danger text-sm">
                    {{ errors[0] }}
                  </span>
                </ValidationProvider>
              </div>
            </div> -->
            <div v-if="this.opt == 'Pay And Email'">
              <div class="vx-row">
                <div class="vx-col w-full">
                  <vs-select
                    class="w-full mt-4"
                    placeholder="Select any payment type"
                    v-model="paydetails"
                  >
                    <vs-select-item value="Cheque" text="Cheque" />
                    <vs-select-item value="Online Deposit" text="Online Deposit" />
                    <vs-select-item value="Cash" text="Cash" />
                  </vs-select>
                </div>
              </div>
              <div class="mt-4" v-if="this.paydetails == 'Cheque'">
                <ValidationProvider
                  v-slot="{ errors }"
                  name="Cheque Number"
                  vid="check_num"
                  rules="required"
                >
                  <small>Enter Cheque Number</small>
                  <vs-input
                    class="w-full"
                    placeholder="Cheque Number"
                    v-model="check_num"
                  />
                  <span class="text-danger text-sm">
                    {{ errors[0] }}
                  </span>
                </ValidationProvider>
                <div class="vx-col md:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Select Bank"
                    vid="bank_name"
                    rules="required"
                  >
                    <label class="text-sm">Select Bank</label>
                    <vs-select
                      v-model="bank_name"
                      class="w-full"
                      placeholder="Select Bank"
                      autocomplete
                    >
                      <vs-select-item
                        v-for="(bank, index) in banks"
                        :key="index"
                        :value="bank.title"
                        :text="bank.title"
                        class="w-full"
                      />
                    </vs-select>
                    <span class="text-danger text-sm">
                      {{ errors[0] }}
                    </span>
                  </ValidationProvider>
                </div>
                <!-- <vs-input class="w-full mt-4" placeholder="Bank Name" v-model="bank_name" /> -->
                <div class="mt-4">
                  <small>Cheque Upload</small>
                  <div class="text-center" v-if="this.checkImg == true">
                    <img
                      :src="selectedcheckImg"
                      alt="Selected Cheque"
                      height="50%"
                      width="50%"
                    />
                    <div>
                      <button
                        v-on:click="removeCheque()"
                        style="
                          padding: 12px 25px;
                          background-color: #990000;
                          border-radius: 4%;
                          color: white;
                          border: none;
                        "
                      >
                        Remove/Select another
                      </button>
                    </div>
                  </div>
                  <div class="text-center mt-4" v-else>
                    <p>no image</p>
                    <vs-button class="mt-4" v-on:click="UploadCheque()"
                      >Upload Cheque</vs-button
                    >
                    <input
                      type="file"
                      id="upload_check"
                      ref="upload_check"
                      accept="image/*"
                      v-on:change="handleChequeUpload()"
                      style="display: none"
                    />
                  </div>
                </div>

                <div>
                  <!-- <vs-button class="mt-4" v-on:click="UploadPayment()">Submit</vs-button> -->
                </div>
              </div>

              <div class="text-center" v-if="this.paydetails == 'Online Deposit'">
                <!-- <ValidationObserver ref="OnlineDep">
          <form> -->
                <div class="vx-row">
                  <div class="vx-col md:w-1/1 w-full mt-4">
                    <ValidationProvider
                      v-slot="{ errors }"
                      name="Select Bank"
                      vid="bank_name"
                      rules="required"
                    >
                      <label class="text-sm">Select Bank</label>
                      <vs-select
                        v-model="bank_name"
                        class="w-full"
                        placeholder="Select Bank"
                        autocomplete
                      >
                        <vs-select-item
                          v-for="(bank, index) in banks"
                          :key="index"
                          :value="bank.title"
                          :text="bank.title"
                          class="w-full"
                        />
                      </vs-select>
                      <span class="text-danger text-sm">
                        {{ errors[0] }}
                      </span>
                    </ValidationProvider>
                  </div>
                </div>
                <div class="mt-4" v-if="this.receipt == true">
                  <div>
                    <img
                      :src="selectedReceiptImage"
                      alt="Selected Image"
                      height="50%"
                      width="50%"
                    />
                  </div>
                  <div>
                    <button
                      v-on:click="removeFile()"
                      style="
                        padding: 12px 25px;
                        background-color: #990000;
                        border-radius: 4%;
                        color: white;
                        border: none;
                      "
                    >
                      Remove/Select another
                    </button>
                    <!-- <vs-button class="mt-4" v-on:click="Back()">Submit & back to form</vs-button> -->
                  </div>
                </div>

                <div class="text-center mt-4" v-else>
                  <p>no image</p>
                  <vs-button class="mt-4" v-on:click="UploadReceipt()"
                    >Upload Receipt</vs-button
                  >
                  <input
                    type="file"
                    id="upload_receipt"
                    ref="upload_receipt"
                    accept="image/*"
                    v-on:change="handleReceiptUpload()"
                    style="display: none"
                  />
                </div>
                <div>
                  <!-- <vs-button class="mt-4" v-on:click="UploadPayment()">Submit</vs-button> -->
                </div>
                <!-- </form>
        </ValidationObserver> -->
              </div>
              <div class="text-center" v-if="this.paydetails == 'Cash'"></div>
              <!-- <ValidationObserver ref="cash">
          <form>
            <ValidationProvider
              v-slot="{ errors }"
              name="Cash Received"
              vid="cash"
              rules="required"
            >
              <vs-input
                class="w-full mt-4"
                placeholder="Cash Received"
                v-model="cash_rece"
              />
            </ValidationProvider> -->
              <!-- <vs-button class="mt-4" v-on:click="UploadPayment()">Submit</vs-button> -->
              <!-- </form>
        </ValidationObserver> -->
            </div>
          </form>
        </ValidationObserver>
        <div class="vx-row mt-4">
          <div class="vx-col sm:w-1/2"></div>
          <div class="vx-col sm:w-1/2">
            <div class="float-right">
              <vs-button @click="SendCom">Send</vs-button>
            </div>
          </div>
        </div>
      </div>
      <div v-else>No data selected</div>
    </vs-popup>
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../ExportExcel";
// import CellRendererActions from "./cell-renderers/CellRendererActions.vue";

export default {
  components: {
    AgGridVue,
    ExportExcel,
  },
  data() {
    return {
      opt: "",
      totalCurr_with_tax: 0,
      totalpkr_with_tax: 0,
      slipAgent: "",
      headerChequeboxSelection: false,
      checkboxSelection: false,
      banks: [],
      ref_no: "",
      agent_email: "",
      currency: "",
      currentDate: "",
      paymentSlip: [],
      slipPrompt: false,
      sumDue: 0,
      paidComm: [],
      totalpkr: 0,
      searchQuery: "",
      paydetails: "",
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
      balance: "",
      dues: "",
      email: "", // User's input
      emailSuggestions: [], // List of previously entered emails
      filteredSuggestions: [], // Filtered suggestions based on user input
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
          headerChequeboxSelection: true,
          checkboxSelection: true,
          field: "selected",
          width: 90,
        },
        // {
        //   headerName: "Actions",
        //   field: "actions",
        //   width: 170,
        //   cellRendererFramework: Vue.extend(CellRendererActions),
        // },
        { headerName: "ID", field: "id", width: 90 },
        { headerName: "Agent Name", field: "ag_name", width: 160 },
        { headerName: "Student Name", field: "student_name", width: 160 },
        { headerName: "Student ID", field: "std_id", width: 120 },
        { headerName: "Commission ID", field: "com_id", width: 160 },
        { headerName: "University", field: "institute" },
        { headerName: "University ID", field: "uni_id" },

        { headerName: "Payment Method", field: "payment_type", width: 200 },
        { headerName: "Rate Today", field: "rate_today", width: 200 },
        { headerName: "Installment", field: "installment", width: 160 },
        {
          headerName: "Company Share",
          field: "company_share",
          width: 120,
          //   cellRenderer: (params) => {
          //     const { data } = params;
          //     return data.fee_acc_country + data.currency;
          //   },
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
    this.fetchPaidCommission();
    this.$root.$on("agent-payment-list", (obj) => {
      console.log("chala chala");
      this.fetchPaidCommission();
    });
  },
  methods: {
    filterSuggestions() {
      console.log("ghg", this.agent_email);
      if (this.agent_email) {
        console.log("ifchala", this.email);
        this.emailSuggestions = this.email;
        console.log("list", this.emailSuggestions);
        // this.emailSuggestions = [
        //   "john@example.com",
        //   "jane@example.com",
        //   "test@example.com",
        // ];
      } else {
        console.log("elsechala");
        this.emailSuggestions = [];
      }
      console.log();
      const input = this.agent_email.toLowerCase();
      this.filteredSuggestions = this.emailSuggestions.filter((suggestion) =>
        suggestion.toLowerCase().includes(input)
      );
    },
    selectSuggestion(index) {
      this.agent_email = this.filteredSuggestions[index];
      console.log("hey", this.agent_email);
      this.emailSuggestions = [];
      // Optionally, you can hide the suggestions dropdown here
    },
    unselectAllRows() {
      if (this.gridApi) {
        const selectedNodes = this.gridApi.getSelectedNodes();
        selectedNodes.forEach((node) => {
          node.setSelected(false);
        });
      }
    },
    fetchEmailList() {
      axios
        .get(`/api/admin/agent_emails`)
        .then((resp) => {
          console.log("resp", resp.data);

          this.email = resp.data.data.map((item) => item.email);

          console.log("resp em", this.email);
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {});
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
    SendCom() {
      this.$vs.loading({
        scale: 0.9,
      });
      if (this.opt == "Pay And Email") {
        this.$refs.form.validate().then((success) => {
          if (!success) {
            this.$vs.loading.close();
            return;
          }

          if (this.paydetails == "Cheque") {
            this.$refs.form.validate().then((success) => {
              if (!success) {
                this.$vs.loading.close();
                return;
              }
              console.log("check", this.checkPreview);
              let formData = new FormData();
              formData.append("opt", this.opt);
              formData.append("currency", this.currency);
              formData.append("ref_no", this.ref_no);
              formData.append("paySlip", JSON.stringify(this.paymentSlip));
              formData.append("totalCurr", this.sumDue);
              formData.append("totalpkr", this.totalpkr);
              formData.append("agent_email", this.agent_email);

              formData.append("image", this.checkPreview);
              formData.append("bank_name", this.bank_name);
              formData.append("check_num", this.check_num);
              formData.append("cash_rece", this.cash_rece);
              formData.append("paydetails", this.paydetails);

              axios
                .post(`/api/admin/sendComSlip`, formData)
                .then((response) => {
                  console.log("agent comm", response);
                  this.ToasterSuccess("Updated");
                  this.commPrompt = false;
                  this.unselectAllRows();
                  this.$emit("agent-payment-list");
                  this.slipPrompt = false;
                  this.currency = "";
                  this.ref_no = "";
                  this.paymentSlip = "";
                  this.sumDue = 0;
                  this.totalpkr = 0;
                  this.agent_email = "";
                  this.paydetails = "";
                  this.checkImg = false;
                  this.checkPreview = null;
                  this.selectedcheckImg = false;
                  this.receiptPreview = null;
                  this.receipt = false;
                  this.selectedReceiptImage = null;
                  this.bank_name = "";
                  this.check_num = "";
                  this.cash_rece = "";
                  // this.removeSelected();
                  // this.agents = response.data.data;
                })
                .catch((err) => {
                  console.log(err);
                  this.ToasterFailed(err);
                })
                .finally(() => {
                  this.$vs.loading.close();
                });
            });
          } else if (this.paydetails == "Online Deposit") {
            this.$refs.form.validate().then((success) => {
              if (!success) {
                this.$vs.loading.close();
                return;
              }
              console.log("Deposit", this.receiptPreview);
              let formData = new FormData();
              formData.append("opt", this.opt);

              formData.append("currency", this.currency);
              formData.append("ref_no", this.ref_no);
              formData.append("paySlip", JSON.stringify(this.paymentSlip));
              formData.append("totalCurr", this.sumDue);
              formData.append("totalpkr", this.totalpkr);
              formData.append("agent_email", this.agent_email);

              formData.append("image", this.receiptPreview);
              formData.append("bank_name", this.bank_name);
              formData.append("check_num", this.check_num);
              formData.append("cash_rece", this.cash_rece);
              formData.append("paydetails", this.paydetails);

              axios
                .post(`/api/admin/sendComSlip`, formData)
                .then((response) => {
                  console.log("agent comm", response);
                  this.ToasterSuccess("Updated");
                  this.commPrompt = false;
                  this.unselectAllRows();
                  this.$emit("agent-payment-list");
                  this.slipPrompt = false;
                  this.currency = "";
                  this.ref_no = "";
                  this.paymentSlip = "";
                  this.sumDue = 0;
                  this.totalpkr = 0;
                  this.agent_email = "";
                  this.paydetails = "";
                  this.checkImg = false;
                  this.checkPreview = null;
                  this.selectedcheckImg = false;
                  this.receiptPreview = null;
                  this.receipt = false;
                  this.selectedReceiptImage = null;
                  this.bank_name = "";
                  this.check_num = "";
                  this.cash_rece = "";
                  // this.removeSelected();
                  // this.agents = response.data.data;
                })
                .catch((err) => {
                  console.log(err);
                  this.ToasterFailed(err);
                })
                .finally(() => {
                  this.$vs.loading.close();
                });
            });
          } else if (this.paydetails == "Cash") {
            this.$refs.form.validate().then((success) => {
              if (!success) {
                this.$vs.loading.close();
                return;
              }
              let formData = new FormData();
              formData.append("opt", this.opt);

              formData.append("currency", this.currency);
              formData.append("ref_no", this.ref_no);
              formData.append("paySlip", JSON.stringify(this.paymentSlip));
              formData.append("totalCurr", this.sumDue);
              formData.append("totalpkr", this.totalpkr);
              formData.append("agent_email", this.agent_email);

              formData.append("image", this.receiptPreview);
              formData.append("bank_name", this.bank_name);
              formData.append("check_num", this.check_num);
              formData.append("cash_rece", this.cash_rece);
              formData.append("paydetails", this.paydetails);

              axios
                .post(`/api/admin/sendComSlip`, formData)
                .then((response) => {
                  console.log("agent comm", response);
                  this.ToasterSuccess("Updated");
                  this.commPrompt = false;
                  this.unselectAllRows();
                  this.$emit("agent-payment-list");
                  this.slipPrompt = false;
                  this.currency = "";
                  this.ref_no = "";
                  this.paymentSlip = "";
                  this.sumDue = 0;
                  this.totalpkr = 0;
                  this.agent_email = "";
                  this.paydetails = "";
                  this.checkImg = false;
                  this.checkPreview = null;
                  this.selectedcheckImg = false;
                  this.receiptPreview = null;
                  this.receipt = false;
                  this.selectedReceiptImage = null;
                  this.bank_name = "";
                  this.check_num = "";
                  this.cash_rece = "";
                  // this.removeSelected();
                  // this.agents = response.data.data;
                })
                .catch((err) => {
                  console.log(err);
                  this.ToasterFailed(err);
                })
                .finally(() => {
                  this.$vs.loading.close();
                });
            });
          }

          // axios
          //   .post(`/api/admin/sendComSlip`, {
          //     currency: this.currency,
          //     ref_no: this.ref_no,
          //     paySlip: this.paymentSlip,
          //     totalCurr: this.sumDue,
          //     totalpkr: this.totalpkr,
          //     agent_email: this.agent_email,
          //   })
          //   .then((response) => {
          //     console.log("paid", response.data);
          //   })
          //   .finally(() => {
          //     this.$vs.loading.close();
          //   });
          console.log("send slip", this.totalpkr);
        });
      } else {
        let formData = new FormData();
        formData.append("opt", this.opt);
        formData.append("currency", this.currency);
        formData.append("ref_no", this.ref_no);
        formData.append("paySlip", JSON.stringify(this.paymentSlip));
        formData.append("totalCurr", this.sumDue);
        formData.append("totalpkr", this.totalpkr);
        formData.append("agent_email", this.agent_email);
        formData.append("image", "");
        formData.append("bank_name", "");
        formData.append("check_num", "");
        formData.append("cash_rece", "");
        formData.append("paydetails", "");
        axios
          .post(`/api/admin/sendComSlip`, formData)
          .then((response) => {
            console.log("agent comm", response);
            this.ToasterSuccess("Updated");
            this.commPrompt = false;
            this.unselectAllRows();
            this.$emit("agent-payment-list");
            this.slipPrompt = false;
            this.currency = "";
            this.ref_no = "";
            this.paymentSlip = "";
            this.sumDue = 0;
            this.totalpkr = 0;
            this.agent_email = "";
            this.paydetails = "";
            this.checkImg = false;
            this.checkPreview = null;
            this.selectedcheckImg = false;
            this.receiptPreview = null;
            this.receipt = false;
            this.selectedReceiptImage = null;
            this.bank_name = "";
            this.check_num = "";
            this.cash_rece = "";
            // this.removeSelected();
            // this.agents = response.data.data;
          })
          .catch((err) => {
            console.log(err);
            this.ToasterFailed(err);
          })
          .finally(() => {
            this.$vs.loading.close();
          });
      }
    },
    generateSlip() {
      console.log("pop", this.totalpkr);
      // this.unselectAllRows();
      // After submitting, reset the checkbox state
      // const selectedNodes = this.gridApi.getSelectedNodes();

      // // Remove selected rows
      // this.gridApi.removeItems(selectedNodes);
      const current = new Date();
      this.fetchBanks();
      this.currentDate =
        current.getDate() + "-" + (current.getMonth() + 1) + "-" + current.getFullYear();
      this.totalpkr = this.paymentSlip.reduce((acc, item) => acc + item.pay_rupees, 0);
      // let count = 0;
      // this.paymentSlip.reduce((acc, ele) => {
      //   this.slipAgent = ele.ag_name;
      //   console.log("count", count);
      //   this.currency = ele.currency;
      //   // this.totalpkr = acc + parseInt(ele.pay_rupees, 10);
      //   console.log("actual", ele.pay_rupees);
      //   console.log(acc, "blank", ele);
      //   const parsedInt =
      //     this.totalpkr + parseInt(ele.pay_rupees != null ? ele.pay_rupees : 0, 10);
      //   this.totalpkr = parsedInt;
      //   console.log(parsedInt, "parsing", this.totalpkr);
      //   count++;
      // }, 0);
      const taxpkr = 0.01 * this.totalpkr;
      this.totalpkr_with_tax = this.totalpkr - taxpkr;
      this.fetchEmailList();
      this.slipPrompt = true;
    },
    ecportSlip() {
      const selectedRows = this.gridApi.getSelectedRows();
      const allRows = this.gridApi.getModel().rowsToDisplay.map((row) => row.data);
      console.log(selectedRows, allRows);

      if (selectedRows.length > 0) {
        console.log("selected");
        this.paymentSlip = selectedRows;
        this.paymentSlip.reduce(
          (total, item) => (this.sumDue = total + item.payment_acc_country),
          0
        );
        const taxcurr = 0.01 * this.sumDue;
        this.totalCurr_with_tax = this.sumDue - taxcurr;

        return this.paymentSlip;
      } else {
        this.paymentSlip = allRows;
        console.log("not selected");
        return this.paymentSlip;
      }
    },
    onSelectionChanged() {
      this.ecportSlip();
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    fetchPaidCommission() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/AllPaidComm`)
        .then((response) => {
          console.log("paid comlist", response.data);
          this.paidComm = response.data.data;
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    removeSelected() {
      const selectedData = this.params.api.getSelectedRows();
      this.params.api.updateRowData({ remove: selectedData });
    },
    UploadPay() {
      this.activePrompt = false;
      this.uploadPrompt = true;
    },
    UploadCheque() {
      let fileInput = this.$refs.upload_check;
      fileInput.click();
    },
    UploadReceipt() {
      let fileInput = this.$refs.upload_receipt;
      fileInput.click();
    },
    handleChequeUpload() {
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
    removeCheque() {
      this.checkImg = false;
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
.invoice-box {
  max-width: 800px;
  /* margin: 25px; */
  /* padding: 10px; */
  border: 1px solid #eee;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
  font-size: 16px;
  line-height: 24px;
  font-family: "Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif;
  color: #555;
}

.invoice-box table {
  width: inherit;
  /* line-height: inherit; */
  text-align: left;
}

.invoice-box table td {
  /* padding: 5px; */
  vertical-align: top;
  border: 1px solid #ddd;
}
.invoice-box table th {
  border: 1px solid #ddd;
}
.invoice-box table tr.top table td {
  padding-bottom: 20px;
}

.invoice-box table tr.top table td.title {
  font-size: 45px;
  line-height: 45px;
  color: #333;
}

.invoice-box table tr.information table td {
  padding-bottom: 40px;
}

.invoice-box table tr.heading td {
  background: #eee;
  border-bottom: 1px solid #ddd;
  font-weight: bold;
}

.invoice-box table tr.details td {
  padding-bottom: 20px;
}

.invoice-box table tr.item td {
  border-bottom: 1px solid #eee;
}

.invoice-box table tr.item.last td {
  border-bottom: none;
}

.invoice-box table tr.total td:nth-child(2) {
  border-top: 2px solid #eee;
  font-weight: bold;
}

thead th {
  font-size: 11px;
}
tbody td {
  font-size: 11px;
}
.float-right {
  float: right;
}
.custom-table {
  margin-top: 9px;
  border-collapse: collapse;
  width: 60%;
}

.custom-table th,
.custom-table td {
  border: 1px solid #ddd;
  padding: 8px;
  text-align: left;
}

.custom-table th {
  background-color: #f2f2f2;
}

.custom-table tr:nth-child(even) {
  background-color: white;
}
.list-item {
  padding: 1%;
  /* border:gray */
}
.list-item a {
  color: black;
}
/* .custom-table tr:hover {
   #f2f2f2
  background-color: #ddd;
} */
</style>
