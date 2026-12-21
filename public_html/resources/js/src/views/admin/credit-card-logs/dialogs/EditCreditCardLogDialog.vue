<template>
  <div>
    <vs-popup
      title="Edit CREDIT CARD PAYMENT"
      :active.sync="activePrompt"
      @close="close()"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="saveCreditCardLog()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <vs-switch
                v-model="form.is_student_payment"
                icon-pack="feather"
                class="mt-3"
                vs-icon-on="icon-check-circle"
                vs-icon-off="icon-slash"
                @input="studentDetailsToggle"
              >
                <span slot="on">Student Credit Card Entry</span>
                <span slot="off">Outside Credit Card Entry</span>
              </vs-switch>
            </div>
          </div>
          <h4
            v-if="studentPaymentDetails"
            class="mt-3"
          >
            Student Information
          </h4>
          <div
            v-if="studentPaymentDetails"
            class="vx-row"
          >
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Enquiry"
                rules="required"
              >
                <vs-select
                  v-model="form.enquiry_id"
                  class="w-full select-large"
                  placeholder="Select Enquiry"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(enquiry, index) in enquiries"
                    :key="index"
                    :value="enquiry.id"
                    :text="enquiry.name + '-' + enquiry.id"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div
            v-if="studentPaymentDetails"
            class="vx-row"
          >
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Country"
                rules="required"
              >
                <vs-select
                  v-model="form.country_id"
                  class="w-full select-large"
                  placeholder="Select Country"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(country, index) in countries"
                    :key="index"
                    :value="country.id"
                    :text="country.name"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select University"
                rules="required"
              >
                <vs-select
                  v-model="form.university_id"
                  class="w-full select-large"
                  placeholder="Select University"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(university,
                            index) in universities"
                    :key="index"
                    :value="university.id"
                    :text="university.title"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>
                  
          <hr>
          <h4 class="mt-3">
            Payment Collection Information
          </h4>
          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Amount In PKR"
                rules="required"
                vid="amount_in_pkr"
              >
                <vs-input
                  v-model="form.amount_in_pkr"
                  class="w-full"
                  placeholder="Amount In PKR"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Payment Received As"
                rules="required"
              >
                <vs-select
                  v-model="form.payment_received"
                  class="w-full select-large"
                  placeholder="Select Payment Received As"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(paymentReceived,
                            index) in paymentReceivedTypes"
                    :key="index"
                    :value="paymentReceived"
                    :text="paymentReceived"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div
              v-if="studentPaymentDetails"
              class="vx-col sm:w-1/2 w-full mt-4"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Payment For"
                rules="required"
              >
                <vs-select
                  v-model="form.payment_for"
                  class="w-full select-large"
                  placeholder="Select Payment For"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(paymentMode,
                            index) in paymentModeTypes"
                    :key="index"
                    :value="paymentMode"
                    :text="paymentMode"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>

          <hr>
          <h4 class="mt-3">
            Card Holder Information
          </h4>
          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Card Holder Name"
                rules="required"
                vid="card_holder_name"
              >
                <vs-input
                  v-model="form.card_holder_name"
                  class="w-full"
                  placeholder="Card Holder Name"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Exchange Rate"
                rules="decimal:2"
                vid="exchange_rate"
              >
                <vs-input
                  v-model="form.exchange_rate"
                  class="w-full"
                  placeholder="Exchange Rate"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Billied Rate"
                rules="decimal:2"
                vid="billed_rate"
              >
                <vs-input
                  v-model="form.billed_rate"
                  class="w-full"
                  placeholder="Billied Rate"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Profit"
                rules="decimal:2"
                vid="profit"
              >
                <vs-input
                  v-model="form.profit"
                  class="w-full"
                  placeholder="Profit"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>

            <div
              v-if="!studentPaymentDetails"
              class="vx-col sm:w-1/2 w-full mt-4"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Full Name"
                rules="required"
                vid="name"
              >
                <vs-input
                  v-model="form.full_name"
                  class="w-full"
                  placeholder="Full Name"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div
              v-if="!studentPaymentDetails"
              class="vx-col sm:w-1/2 w-full mt-4"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Contact Number"
                rules="required|integer"
                vid="contact_number"
              >
                <vs-input
                  v-model="form.contact_number"
                  class="w-full"
                  placeholder="Contact Number"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>

            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Bank"
                rules="required"
              >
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
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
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
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Currency"
                rules="required"
              >
                <vs-select
                  v-model="form.currency"
                  class="w-full select-large"
                  placeholder="Select Currency"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(currency, index) in currencies"
                    :key="index"
                    :value="currency.currency"
                    :text="currency.currency"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Amount"
                rules="required|decimal:2"
                vid="amount"
              >
                <vs-input
                  v-model="form.amount"
                  class="w-full"
                  placeholder="Amount"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Purpose"
                vid="Purpose"
              >
                <vs-textarea
                  v-model="form.purpose"
                  class="w-full"
                  label="Purpose"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div
                class="mt-8 flex flex-wrap items-center justify-end"
              >
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="saveCreditCardLog()"
                >Save Entry</vs-button>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>
<script>
import flatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'
import { currencies } from '../../includes/Currencies.js'
import { paymentModeTypes } from '../../includes/paymentModeTypes.js'
import { paymentReceivedTypes } from '../../includes/paymentReceivedTypes.js'
export default {
  components: {
    flatPickr
  },
  props: {
    banks: {
      required: true,
      type: Array
    },
    isCreditPaymentEditActive: {
      type: Boolean
    },
    editCreditCardPayment: {
      required: true
    }
  },
  data () {
    return {
      paymentReceivedTypes,
      activePrompt: false,
      enquiries: [],
      countries: [],
      universities: [],
      currencies,
      paymentModeTypes,
      studentPaymentDetails: true,
      selectEnquiry: null,
      totalProfit: 0,
      form: {
        is_student_payment: true,
        amount: null,
        date: null,
        purpose: null,
        bank_id: null,
        enquiry_id: null,
        payment_for: null,
        full_name: null,
        contact_number: null,
        cnic_number: null,
        country_id: null,
        university_id: null,
        currency: null,
        payment_received: null,
        profit: null
      }
    }
  },
  watch: {
    'form.country_id' (newValue, oldValue) {
      this.fetchUniversities()
    },
    editCreditCardPayment (cardPayment) {
      this.studentDetailsToggle(cardPayment.is_student_payment)
      this.form = cardPayment
    },
    isCreditPaymentEditActive (val) {
      this.activePrompt = val
      if (val) {
        this.fetchEnquiries()
        this.fetchCountries()
        this.fetchUniversities()
      }
    }
  },
  methods: {
    studentDetailsToggle (toggleEv) {
      this.studentPaymentDetails = toggleEv
    },
    saveCreditCardLog () {
      this.$vs.loading({
        container: '.button-with-loading',
        scale: 0.45
      })
      this.$refs.form.validate().then(success => {
        if (!success) {
          this.$vs.loading.close(
            '.button-with-loading > .con-vs-loading'
          )
          return
        }
        axios
          .put(
            route('admin.credit-card.update', { id: this.form.id }),
            this.form
          )
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.activePrompt = false
              this.close()
              this.$emit('credit-card-log-saved')
            } else {
              this.ToasterFailed('Something went wrong.')
            }
          })
          .catch(error => {
            if (error.response.status === 422) {
              this.$refs.form.setErrors(
                error.response.data.errors
              )
            }
            this.ToasterFailed(error.response.data.message)
          })
          .finally(() => {
            this.$vs.loading.close(
              '.button-with-loading > .con-vs-loading'
            )
          })
      })
    },
    fetchUniversities () {
      axios
        .get(route('admin.application.universities'), {
          params: {
            country_id: this.form.country_id
          }
        })
        .then(response => {
          this.universities = response.data
        })
    },
    fetchEnquiries () {
          
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.selection.enquiries'), {
          params: {
            process_status: ['target', 'visa-center', 'None']
          }
        })
        .then(response => {
          this.enquiries = response.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    fetchCountries () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.courses.countries'))
        .then(response => {
          this.countries = response.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    close () {
      this.$emit('close')
    },
    clearFields () {
      this.form.amount = null
      this.form.date = null
      this.form.purpose = null
      this.form.enquiry_id = null
    },
    ToasterSuccess (message) {
      this.$vs.notify({
        title: 'Success',
        text: message,
        color: 'success',
        iconPack: 'feather',
        position: 'bottom-center',
        icon: 'icon-check-circle'
      })
    },
    ToasterFailed (message) {
      this.$vs.notify({
        title: 'Failed',
        text: message,
        color: 'danger',
        iconPack: 'feather',
        position: 'bottom-center',
        icon: 'icon-alert-circle'
      })
    }
  }
}
</script>
