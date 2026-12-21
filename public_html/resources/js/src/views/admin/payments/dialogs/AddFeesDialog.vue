<template>
  <div>
    <vs-button
      color="primary"
      icon-pack="feather"
      icon="icon-plus"
      icon-after
      @click="activePrompt = true"
      >ADD PAYMENT</vs-button
    >

    <vs-popup title="ADD FEES" :active.sync="activePrompt">
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Student"
                rules="required"
                vid="enquiry"
              >
                <v-select
                  v-model="selectEnquiry"
                  class="w-full"
                  placeholder="Type here to search student"
                  label-placeholder="Type here to search student"
                  :clearable="false"
                  :options="enquiries"
                  @input="enquiryInput"
                  @search="fetchOptions"
                  :filterable="false"
                >
                  <template slot="no-options"> type to search leads.. </template>
                  <template #option="{ id, name, user, process_status }">
                    {{ name }} - {{ id }} - {{ user ? user.name : "No Counselor" }} -
                    {{ process_status }}
                  </template>
                  <template #selected-option="{ id, name, user, process_status }">
                    {{ name }} - {{ id }} - {{ user ? user.name : "No Counselor" }} -
                    {{ process_status }}
                  </template>
                </v-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Date"
                rules="required"
                vid="start_date"
              >
                <flat-pickr
                  v-model="form.date"
                  class="w-full"
                  label="Date"
                  placeholder="Date"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Payment Mode"
                rules="required"
                vid="payment_mode"
              >
                <vs-select
                  v-model="form.payment_mode"
                  class="w-full select-large"
                  placeholder="Select Payment Mode"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(paymentMode, index) in paymentModeTypes"
                    :key="index"
                    :value="paymentMode"
                    :text="paymentMode"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <vs-select
                v-model="form.bank_id"
                class="w-full select-large"
                placeholder="Select Bank"
                autocomplete
              >
                <vs-select-item
                  v-for="(bank, index) in banks"
                  :key="index"
                  :value="bank.id"
                  :text="bank.title"
                  class="w-full"
                />
              </vs-select>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Country"
                rules="required"
                vid="country_id"
              >
                <vs-select
                  v-model="form.country_id"
                  class="w-full select-large"
                  placeholder="Select Country"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(item, index) in countries"
                    :key="index"
                    :value="item.id"
                    :text="item.name"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row" v-if="form.country_id == 5">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Category"
                rules="required"
                vid="university_cat"
              >
                <vs-select
                  v-model="form.university_cat"
                  class="w-full select-large"
                  placeholder="Select Category"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(item, index) in unicats"
                    :key="index"
                    :value="item.type"
                    :text="item.name"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row" v-if="form.university_cat === 'pub'">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Payment Mode"
                rules="required"
                vid="uni_cat_paymode"
              >
                <vs-select
                  v-model="form.uni_cat_paymode"
                  class="w-full select-large"
                  placeholder="Select Payment Mode"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(item, index) in unipaymode"
                    :key="index"
                    :value="item.type"
                    :text="item.name"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div v-if="selectEnquiry && selectEnquiry.total_fees == 0" class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4 flex">
              What Consultancy you are going to charge from student / for other amount
              please click here
              <vs-checkbox v-model="total_amount_check" />
            </div>
          </div>
          <div
            v-if="!total_amount_check && selectEnquiry && selectEnquiry.total_fees == 0"
            class="vx-row"
          >
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="What Consultancy you are going to charge from student"
                rules="required"
                vid="total_fees"
              >
                <vs-select
                  v-model="form.total_fees"
                  class="w-full select-large"
                  placeholder="What Consultancy you are going to charge from student"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(totalAmount, index) in [
                      5000,
                      10000,
                      15000,
                      20000,
                      25000,
                      30000,
                      35000,
                      40000,
                      50000,
                    ]"
                    :key="index"
                    :value="totalAmount"
                    :text="totalAmount"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>

          <div
            v-if="selectEnquiry && selectEnquiry.total_fees == 0 && total_amount_check"
            class="vx-row"
          >
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="What Consultancy you are going to charge from student"
                rules="required|integer"
                vid="total_fees"
              >
                <vs-input
                  v-model="form.total_fees"
                  class="w-full"
                  label="What Consultancy you are going to charge from student"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4 flex">
              How much amount student paid / for other amount please click here
              <vs-checkbox v-model="paid_amount_check" />
            </div>
          </div>
          <div v-if="!paid_amount_check" class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select How much amount student paid"
                rules="required"
                vid="amount"
              >
                <vs-select
                  v-model="form.amount"
                  class="w-full select-large"
                  placeholder="Select How much amount student paid"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(paidAmount, index) in [
                      5000,
                      10000,
                      15000,
                      20000,
                      25000,
                      30000,
                      35000,
                      40000,
                      50000,
                    ]"
                    :key="index"
                    :value="paidAmount"
                    :text="paidAmount"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>

          <div v-if="paid_amount_check" class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="How much amount student paid"
                rules="required|integer"
                vid="amount"
              >
                <vs-input
                  v-model="form.amount"
                  class="w-full"
                  label="How much amount student paid"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Payment Installment"
                rules="required"
                vid="installment"
              >
                <vs-select
                  v-model="form.installment"
                  class="w-full select-large"
                  placeholder="Select Payment Installment"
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
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Payment Purpose"
                rules="required"
                vid="purpose"
              >
                <vs-select
                  v-model="form.purpose"
                  class="w-full select-large"
                  placeholder="Select Payment Purpose"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(purpose, index) in paymentPurposes"
                    :key="index"
                    :value="purpose"
                    :text="purpose"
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
                name="Description"
                vid="Description"
              >
                <vs-textarea
                  v-model="form.description"
                  class="w-full"
                  label="Description"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <p v-if="selectEnquiry && selectEnquiry.total_fees > 0">
            Total Remaining:
            {{ totalRemainingAmount }}
          </p>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="saveFees()"
                  >Save and move</vs-button
                >
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>

    <vs-popup title="" :active.sync="modalShow" button-close-hidden @close="closePopup">
      <p>Press ok to proceed</p>
      <vs-button style="float: right" @click="this.pageReload">OK</vs-button>
    </vs-popup>
  </div>
</template>
<script>
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import { paymentModeTypes } from "../../includes/paymentModeTypes.js";
import { paymentPurposes } from "../../includes/paymentPurposes.js";
import { paymentInstallments } from "../../includes/paymentInstallments.js";

import debounce from "lodash/debounce";
import vSelect from "vue-select";

export default {
  components: {
    flatPickr,
    vSelect,
  },
  data() {
    return {
      installmentcount: 0,
      modalShow: false,
      activePrompt: false,
      paid_amount_check: false,
      total_amount_check: false,
      totalRemainingAmount: 0,
      total_dues: 0,
      consultancy_fees: 0,
      enquiries: [],
      banks: [],
      countries: [],
      paymentModeTypes,
      paymentPurposes,
      paymentInstallments,
      unicats: [
        { id: 1, type: "pub", name: "Public" },
        { id: 2, type: "priv", name: "Private" },
      ],
      unipaymode: [
        { id: 1, type: "full", name: "Full Payment" },
        { id: 2, type: "half", name: "Half Payment" },
      ],
      Installments: [
        "1st Installment",
        "2nd Installment",
        "3rd Installment",
        "4th Installment",
        "5th Installment",
      ],
      selectEnquiry: null,
      searchQuery: null,
      form: {
        amount: null,
        total_fees: null,
        date: null,
        purpose: null,
        enquiry_id: null,
        bank_id: null,
        country_id: null,
        payment_mode: null,
        description: null,
        installment: null,
        university_cat: null,
        uni_cat_paymode: null,
      },
    };
  },
  watch: {
    activePrompt() {
      if (this.activePrompt) {
        this.fetchBanks();
        this.fetchCountries();
      }
    },
    "form.amount"(amount) {
      this.totalRemainingAmount = this.selectEnquiry.remaining_fees;
      if (
        this.selectEnquiry.total_fees != 0 &&
        amount > this.selectEnquiry.remaining_fees
      ) {
        this.ToasterFailed("Entered amount is larger than remaining amount.");
        return;
      }
      this.totalRemainingAmount = this.totalRemainingAmount - amount;
    },
    "form.country_id"(id) {
      if (id != 5) {
        this.university_cat = null;
        this.uni_cat_paymode = null;
      }
    },
  },
  methods: {
    show() {
      this.$modal.show("my-modal");
    },
    closePopup(value) {
      if (!value) this.modalShow = true;
    },
    enquiryInput(enquiry) {
      console.log("enquiry", enquiry);
      this.total_dues = enquiry.remaining_fees;
      this.totalRemainingAmount = enquiry.remaining_fees;
      this.form.enquiry_id = enquiry.id;
      this.form.total_fees = enquiry.total_fees;
      this.consultancy_fees = enquiry.total_fees;
      axios
        .get(`/api/admin/payinstallment/${enquiry.id}`)
        .then((response) => {
          console.log("installment log", response.data.data);
          this.installmentcount = response.data.data;
          // Installments:[ "1st Installment","2nd Installment","3rd Installment","4th Installment","5th Installment"],

          if (this.installmentcount == 0) {
            this.Installments = this.Installments;
          } else if (this.installmentcount == 1) {
            this.Installments = [
              "2nd Installment",
              "3rd Installment",
              "4th Installment",
              "5th Installment",
            ];
          } else if (this.installmentcount == 2) {
            this.Installments = ["3rd Installment", "4th Installment", "5th Installment"];
          } else if (this.installmentcount == 3) {
            this.Installments = ["4th Installment", "5th Installment"];
          } else if (this.installmentcount == 4) {
            this.Installments = ["5th Installment"];
          } else if (this.installmentcount > 4) {
            this.Installments = ["Maximum installment limit exceed"];
          }
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchOptions(search, loading) {
      if (search.length) {
        loading(true);
        this.searchEnquiries(loading, search, this);
      }
    },
    searchEnquiries: debounce((loading, search, vm) => {
      vm.fetchEnquiries(search);
      loading(false);
    }),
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
    fetchBanks() {
      axios
        .get(route("admin.banks.index"))
        .then((resp) => {
          this.banks = resp.data;
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {});
    },
    saveFees() {
      this.$vs.loading({
        scale: 0.9,
        text: "Your slip is in process",
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          console.log("if chala");

          this.$vs.loading.close();
          // this.activePrompt = false;
          // this.modalShow = true;
          return;
        }
        if (
          this.total_dues <= 0 &&
          this.form.amount > this.total_dues &&
          this.consultancy_fees > 0
        ) {
          console.log("second if chala", this.consultancy_fees);

          this.ToasterFailed("Entered amount is larger than remaining amount.");
          this.$vs.loading.close();
          return;
        } else {
          console.log("else chala");
          axios
            .post(route("admin.payments.store"), this.form)
            .then((response) => {
              if (response.data.status === true) {
                this.ToasterSuccess(response.data.message);
                this.clearFields();
                (this.activePrompt = false), (this.enquiries = []);
                this.$emit("fees_saved");
                this.$vs.loading.close();
              } else {
                this.ToasterFailed("Something went wrong.");
              }
            })
            .catch((error) => {
              if (error.response.status === 422) {
                this.$refs.form.setErrors(error.response.data.errors);
              } else {
                this.activePrompt = false;
                this.modalShow = true;
              }
              // this.$vs.dialog({
              //     type: "confirm",
              //     color:'primary',
              //     title: `Slip Generated`,
              //     text: `Please press ok to proceed`,
              //     accept: this.pageReload,
              //     acceptText: "OK",
              // });
              // this.ToasterFailed(error.response.data.message);
            })
            .finally(() => {
              this.$vs.loading.close();
            });
        }
      });
    },
    pageReload() {
      location.reload();
    },
    fetchEnquiries(searchQuery) {
      axios
        .get(route("admin.selection.enquiries"), {
          params: {
            process_status: ["target", "visa-center"],
            search: searchQuery,
          },
        })
        .then((response) => {
          // console.log("extra",response.data);
          this.enquiries = response.data;
        });
    },

    clearFields() {
      this.form.amount = 0;
      this.form.date = null;
      this.form.purpose = null;
      this.form.enquiry_id = null;
      this.form.total_fees = null;
      this.selectEnquiry = null;
      this.form.payment_mode = null;
      this.form.bank_id = null;
      this.form.country_id = null;
      this.form.description = null;
      this.form.installment = null;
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
  // computed: {
  //     validateFirst(){
  //        return selectEnquiry?.total_fees == null ? !total_amount_check && selectEnquiry?.total_fees == null : !total_amount_check && selectEnquiry?.total_fees == 0
  //     },
  //     validateSecond(){
  //         return selectEnquiry?.total_fees == null ? selectEnquiry?.total_fees == null && total_amount_check : selectEnquiry?.total_fees == 0 && total_amount_check
  //     },
  //     validated12(){
  //         return selectEnquiry?.total_fees == null ? selectEnquiry?.total_fees == null : selectEnquiry?.total_fees == 0
  //     }
  // },
};
</script>
