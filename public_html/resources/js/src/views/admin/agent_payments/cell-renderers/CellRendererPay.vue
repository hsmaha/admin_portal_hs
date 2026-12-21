<template>
  <div>
    <button class="payButton" @click="confirmPayment()">
      <a class="text-white" href="javascript:void(0)">Pay</a>
    </button>
    <vs-popup title="Payment Details" :active.sync="commPrompt">
      <ValidationObserver ref="form">
        <form>
          <div class="vs-row mb-2">
            <div class="vx-col">
              <label
                ><b>Total Dues:</b>
                <span
                  >&nbsp;&nbsp;{{
                    this.params.data.comm_due_acc_country + this.params.data.currency
                  }}</span
                ></label
              >
              <label
                ><b>Dues:</b>
                <span
                  >&nbsp;&nbsp;{{
                    this.params.data.pending_dues + this.params.data.currency
                  }}</span
                ></label
              >
            </div>
          </div>
          <div class="w-full mt-4">
            <ValidationProvider v-slot="{ errors }" name="installment" rules="required">
              <label>Select Installment</label>

              <vs-select
                v-model="installment"
                class="w-full select-large"
                placeholder="Installment"
                autocomplete
              >
                <vs-select-item
                  v-for="(installment, index) in Installments"
                  :key="index"
                  :value="installment"
                  :text="installment"
                  class="w-full"
                />
              </vs-select>
              <span class="text-danger text-sm">{{ errors[0] }}</span>
            </ValidationProvider>
          </div>
          <small class="mt-4">Agent Commission Due</small>
          <div class="vx-row">
            <div class="vx-col sm:w-1/2">
              <ValidationProvider
                v-slot="{ errors }"
                name="Payment"
                vid="payment"
                rules="required|numeric"
              >
                <vs-input
                  class="w-full"
                  placeholder="Enter commission due"
                  v-model="paying_comm"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>

            <div class="sm:w-1/6">
              <ValidationProvider v-slot="{ errors }" name="Currency" rules="required">
                <vs-select
                  v-model="currency"
                  class="w-full select-large"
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
          <div class="vx-row w-full" v-if="this.installment != ''">
            <div class="vx-col w-full mt-4">
              <label>Current Balance</label>
              <p>{{ this.balance }}</p>
              <!-- <vs-input class="w-full" :value="balance" v-model="balance" /> -->
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full mt-4">
              <ValidationProvider v-slot="{ errors }" name="rate_today" rules="required">
                <label>Enter Rate As Per Current Day</label>
                <vs-input
                  class="w-full"
                  placeholder="Enter Rate as per today"
                  v-model="rate_today"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="paying_rupee"
                rules="required|numeric"
              >
                <label>Enter Payment In Rupees</label>
                <vs-input
                  class="w-full"
                  placeholder="Enter payment in rupees"
                  v-model="paying_rupee"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>

          <!-- </form>
      </ValidationObserver> -->
          <vs-button class="mt-4 float-right" v-on:click="UploadPayment()"
            >Submit</vs-button
          >
        </form>
      </ValidationObserver>
      <!-- <div v-if="this.paydetails == ''">
        <vs-button class="mt-4" @click="removeSelected()">Back to form</vs-button>
      </div> -->
    </vs-popup>
  </div>
</template>

<script>
export default {
  name: "CellRendererPay",
  components: {},
  data() {
    return {
      balance: "",
      dues: "",
      installmentcount: "",
      Installments: [
        "1st Installment",
        "2nd Installment",
        "3rd Installment",
        "4th Installment",
        "5th Installment",
        "Full Payment",
      ],
      installment: "",
      paying_rupee: "",
      currency: "",
      currencies: "",
      commPrompt: false,
      agent_name: null,
      country: null,
      institute: null,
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
    };
  },
  watch: {
    currency(value) {
      this.balance =
        this.params.data.pending_dues - this.paying_comm + this.params.data.currency;
    },
  },
  mounted() {
    this.fetchBanks();
    this.fetchCurrencies();
  },
  methods: {
    fetchInstallment() {
      axios
        .get(`/api/admin/Agentdues/${this.params.data.id}`)
        .then((response) => {
          console.log("installment log", response.data);
          this.installmentcount = response.data.countCom;
          this.dues = response.data.data;
          // Installments:[ "1st Installment","2nd Installment","3rd Installment","4th Installment","5th Installment"],

          if (this.installmentcount == 0) {
            this.Installments = this.Installments;
          } else if (this.installmentcount == 1) {
            this.Installments = [
              "2nd Installment",
              "3rd Installment",
              "4th Installment",
              "5th Installment",
              "Full Payment",
            ];
          } else if (this.installmentcount == 2) {
            this.Installments = [
              "3rd Installment",
              "4th Installment",
              "5th Installment",
              "Full Payment",
            ];
          } else if (this.installmentcount == 3) {
            this.Installments = ["4th Installment", "5th Installment", "Full Payment"];
          } else if (this.installmentcount == 4) {
            this.Installments = ["5th Installment", "Full Payment"];
          } else if (this.installmentcount > 4) {
            this.Installments = ["Maximum installment limit exceed"];
          }
        })
        .finally(() => {
          this.$vs.loading.close();
        });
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
    confirmPayment() {
      console.log("view record", this.params.data.id);
      console.log("ins", this.installment);

      this.commPrompt = true;
      this.fetchInstallment();
      this.balance = this.params.data.pending_dues + this.params.data.currency;
    },
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Delete",
        text:
          "You are about to delete enquiry " +
          this.params.data.id +
          ". This Action is irreversible",
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },
    // UploadPayment() {},
    UploadPayment() {
      this.$vs.loading({
        scale: 0.9,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }
        console.log("check", this.checkPreview);
        let formData = new FormData();

        formData.append("dues", this.dues);
        formData.append("installment", this.installment);
        formData.append("paying_comm", this.paying_comm);
        formData.append("currency", this.currency);
        formData.append("paying_rupee", this.paying_rupee);
        formData.append("rate_today", this.rate_today);
        // formData.append("image", this.checkPreview);
        // formData.append("bank_name", this.bank_name);
        // formData.append("check_num", this.check_num);
        // formData.append("cash_rece", this.cash_rece);
        // formData.append("paydetails", this.paydetails);

        axios
          .post(`/api/admin/updatePayment/${this.params.data.id}`, formData)
          .then((response) => {
            console.log("agent comm", response);
            this.ToasterSuccess("Updated");
            this.commPrompt = false;
            this.$root.$emit("agent-payments");
            this.installment = "";
            this.paying_rupee = "";
            this.currency = "";
            // this.paydetails = "";
            // this.checkImg = false;
            // this.checkPreview = null;
            // this.selectedcheckImg = false;
            // this.receiptPreview = null;
            // this.receipt = false;
            // this.selectedReceiptImage = null;
            // this.bank_name = "";
            // this.check_num = "";
            // this.cash_rece = "";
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

      // if (this.paydetails == "Check") {
      //   this.$refs.form.validate().then((success) => {
      //     if (!success) {
      //       this.$vs.loading.close();
      //       return;
      //     }
      //     console.log("check", this.checkPreview);
      //     let formData = new FormData();

      //     formData.append("dues", this.dues);
      //     formData.append("installment", this.installment);
      //     formData.append("paying_comm", this.paying_comm);
      //     formData.append("currency", this.currency);
      //     formData.append("paying_rupee", this.paying_rupee);
      //     formData.append("rate_today", this.rate_today);
      //     formData.append("image", this.checkPreview);
      //     formData.append("bank_name", this.bank_name);
      //     formData.append("check_num", this.check_num);
      //     formData.append("cash_rece", this.cash_rece);
      //     formData.append("paydetails", this.paydetails);

      //     axios
      //       .post(`/api/admin/updatePayment/${this.params.data.id}`, formData)
      //       .then((response) => {
      //         console.log("agent comm", response);
      //         this.ToasterSuccess("Updated");
      //         this.commPrompt = false;
      //         this.$root.$emit("agent-payments");
      //         this.installment = "";
      //         this.paying_rupee = "";
      //         this.currency = "";
      //         this.paydetails = "";
      //         this.checkImg = false;
      //         this.checkPreview = null;
      //         this.selectedcheckImg = false;
      //         this.receiptPreview = null;
      //         this.receipt = false;
      //         this.selectedReceiptImage = null;
      //         this.bank_name = "";
      //         this.check_num = "";
      //         this.cash_rece = "";
      //         // this.removeSelected();
      //         // this.agents = response.data.data;
      //       })
      //       .catch((err) => {
      //         console.log(err);
      //         this.ToasterFailed(err);
      //       })
      //       .finally(() => {
      //         this.$vs.loading.close();
      //       });
      //   });
      // } else if (this.paydetails == "Online Deposit") {
      //   this.$refs.form.validate().then((success) => {
      //     if (!success) {
      //       this.$vs.loading.close();
      //       return;
      //     }
      //     console.log("Deposit", this.receiptPreview);
      //     let formData = new FormData();
      //     formData.append("dues", this.dues);
      //     formData.append("installment", this.installment);
      //     formData.append("paying_comm", this.paying_comm);
      //     formData.append("currency", this.currency);
      //     formData.append("paying_rupee", this.paying_rupee);
      //     formData.append("rate_today", this.rate_today);
      //     formData.append("image", this.receiptPreview);
      //     formData.append("bank_name", this.bank_name);
      //     formData.append("check_num", this.check_num);
      //     formData.append("cash_rece", this.cash_rece);
      //     formData.append("paydetails", this.paydetails);

      //     axios
      //       .post(`/api/admin/updatePayment/${this.params.data.id}`, formData)
      //       .then((response) => {
      //         console.log("agent comm", response);
      //         this.ToasterSuccess("Updated");
      //         this.commPrompt = false;
      //         this.$root.$emit("agent-payments");
      //         this.installment = "";
      //         this.paying_rupee = "";
      //         this.currency = "";
      //         this.paydetails = "";
      //         this.checkImg = false;
      //         this.checkPreview = null;
      //         this.selectedcheckImg = false;
      //         this.receiptPreview = null;
      //         this.receipt = false;
      //         this.selectedReceiptImage = null;
      //         this.bank_name = "";
      //         this.check_num = "";
      //         this.cash_rece = "";
      //         // this.removeSelected();
      //         // this.agents = response.data.data;
      //       })
      //       .catch((err) => {
      //         console.log(err);
      //         this.ToasterFailed(err);
      //       })
      //       .finally(() => {
      //         this.$vs.loading.close();
      //       });
      //   });
      // } else if (this.paydetails == "Cash") {
      //   this.$refs.form.validate().then((success) => {
      //     if (!success) {
      //       this.$vs.loading.close();
      //       return;
      //     }
      //     let formData = new FormData();
      //     formData.append("dues", this.dues);
      //     formData.append("installment", this.installment);
      //     formData.append("paying_comm", this.paying_comm);
      //     formData.append("currency", this.currency);
      //     formData.append("paying_rupee", this.paying_rupee);
      //     formData.append("rate_today", this.rate_today);
      //     formData.append("image", this.receiptPreview);
      //     formData.append("bank_name", this.bank_name);
      //     formData.append("check_num", this.check_num);
      //     formData.append("cash_rece", this.cash_rece);
      //     formData.append("paydetails", this.paydetails);

      //     axios
      //       .post(`/api/admin/updatePayment/${this.params.data.id}`, formData)
      //       .then((response) => {
      //         console.log("agent comm", response);
      //         this.ToasterSuccess("Updated");
      //         this.commPrompt = false;
      //         this.$root.$emit("agent-payments");
      //         this.installment = "";
      //         this.paying_rupee = "";
      //         this.currency = "";
      //         this.paydetails = "";
      //         this.checkImg = false;
      //         this.checkPreview = null;
      //         this.selectedcheckImg = false;
      //         this.receiptPreview = null;
      //         this.receipt = false;
      //         this.selectedReceiptImage = null;
      //         this.bank_name = "";
      //         this.check_num = "";
      //         this.cash_rece = "";
      //         // this.removeSelected();
      //         // this.agents = response.data.data;
      //       })
      //       .catch((err) => {
      //         console.log(err);
      //         this.ToasterFailed(err);
      //       })
      //       .finally(() => {
      //         this.$vs.loading.close();
      //       });
      //   });
      // }
    },
    deleteRecord() {
      console.log("delete");
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/deleteCom/${this.params.data.id}`)
        .then((resp) => {
          if (resp.data.status === 200) {
            this.removeSelected();
            this.ToasterSuccess(resp.data.message);
          } else {
            this.ToasterFailed("Something went wrong.");
          }
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          this.ToasterFailed(err.response.data.message);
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
.payButton {
  padding: 0.3rem 2rem !important;
  background-color: #7367f0;
  border-radius: 10%;
  border: none;
}
.afont {
  color: white !important;
}
</style>
