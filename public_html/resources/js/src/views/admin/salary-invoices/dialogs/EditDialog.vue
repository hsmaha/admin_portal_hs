<template>
  <div>
    <vs-popup
      title="EDIT SALARY INVOICE"
      :active.sync="activePrompt"
      @close="$emit('close')"
    >
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Salary User"
                rules="required"
                vid="user_id"
              >
                <vs-select
                  v-model="form.user_id"
                  class="w-full select-large"
                  placeholder="Select User"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(user, index) in users"
                    :key="index"
                    :value="user.id"
                    :text="user.name"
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
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Salary Month"
                rules="required"
                vid="salary_month"
              >
                <flat-pickr
                  v-model="form.salary_month"
                  :config="pickerConfig"
                  class="w-full"
                  label="Salary Month"
                  placeholder="Salary Month"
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
                name="Basic Salary"
                vid="basic_salary"
                rules="required|numeric|max:15"
              >
                <vs-input
                  v-model="form.basic_salary"
                  class="w-full"
                  placeholder="Basic Salary"
                  type="number"
                  name="basic_salary"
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
                name="Internet Amount"
                vid="internet_amount"
                rules="numeric|max:15"
              >
                <vs-input
                  v-model="form.internet_amount"
                  class="w-full"
                  placeholder="Internet Amount"
                  type="number"
                  name="internet_amount"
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
                name="Mobile Amount"
                vid="mobile_amount"
                rules="numeric|max:15"
              >
                <vs-input
                  v-model="form.mobile_amount"
                  class="w-full"
                  placeholder="Mobile Amount"
                  type="number"
                  name="mobile_amount"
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
                name="Leave Encashment Amount"
                vid="leave_encashment_amount"
                rules="numeric|max:15"
              >
                <vs-input
                  v-model="form.leave_encashment_amount"
                  class="w-full"
                  placeholder="Leave Encashment Amount"
                  type="number"
                  name="leave_encashment_amount"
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
                name="Punctuality Bonus"
                vid="punctuality_bounus"
                rules="numeric|max:15"
              >
                <vs-input
                  v-model="form.punctuality_bounus"
                  class="w-full"
                  placeholder="Punctuality Bonus"
                  type="number"
                  name="punctuality_bounus"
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
                name="Monthly Allowance"
                vid="monthly_allowance"
                rules="numeric|max:15"
              >
                <vs-input
                  v-model="form.monthly_allowance"
                  class="w-full"
                  placeholder="Monthly Allowance"
                  type="number"
                  name="monthly_allowance"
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
                name="Late Deduction"
                vid="late_deduction"
                rules="numeric|max:15"
              >
                <vs-input
                  v-model="form.late_deduction"
                  class="w-full"
                  placeholder="Late Deduction"
                  type="number"
                  name="late_deduction"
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
                name="Registrations"
                vid="registrations_amount"
                rules="numeric|max:15"
              >
                <vs-input
                  v-model="form.registrations_amount"
                  class="w-full"
                  placeholder="Registrations"
                  type="number"
                  name="registrations_amount"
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
                name="Traveling Amount"
                vid="traveling_amount"
                rules="numeric|max:15"
              >
                <vs-input
                  v-model="form.traveling_amount"
                  class="w-full"
                  placeholder="Traveling Amount"
                  type="number"
                  name="traveling_amount"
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
                name="Visa Application Commission"
                vid="visa_application_commissions"
                rules="numeric|max:15"
              >
                <vs-input
                  v-model="form.visa_application_commissions"
                  class="w-full"
                  placeholder="Visa Application Commission"
                  type="number"
                  name="visa_application_commissions"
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
                name="Gross Payable"
                vid="gross_payable_amount"
                rules="required|numeric|max:15"
              >
                <vs-input
                  v-model="form.gross_payable_amount"
                  class="w-full"
                  placeholder="Gross Payable"
                  type="number"
                  name="gross_payable_amount"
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
                name="Income Tax"
                vid="income_tax"
                rules="required|numeric|max:15"
              >
                <vs-input
                  v-model="form.income_tax"
                  class="w-full"
                  placeholder="Income Tax"
                  type="number"
                  name="income_tax"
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
                name="Advance Loan"
                vid="advance_loan"
                rules="numeric|max:15"
              >
                <vs-input
                  v-model="form.advance_loan"
                  class="w-full"
                  placeholder="Advance Loan"
                  type="number"
                  name="advance_loan"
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
                name="Net Payable"
                vid="net_payable"
                rules="required|numeric|max:15"
              >
                <vs-input
                  v-model="form.net_payable"
                  class="w-full"
                  placeholder="Net Payable"
                  type="number"
                  name="net_payable"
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
              >
                <vs-select
                  v-model="form.payment_mode"
                  class="w-full select-large"
                  placeholder="Select Payment Mode"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(paymentMode,
                            index) in paymentTypes"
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

          <div class="vx-row">
            <div class="vx-col w-full">
              <div
                class="mt-8 flex flex-wrap items-center justify-end"
              >
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="saveSalaryInvoice()"
                >SAVE SALARY INVOICE</vs-button>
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
import monthSelectPlugin from 'flatpickr/dist/plugins/monthSelect/index.js'
import 'flatpickr/dist/plugins/monthSelect/style.css'
import { paymentModeTypes } from '../../includes/paymentModeTypes'
export default {
  components: {
    flatPickr
  },
  props: {
    salaryInvoiceEdit: {
      required: true
    },
    salaryInvoiceEditActive: {
      required: true
    }
  },
  data () {
    return {
      activePrompt: false,
      paymentTypes: paymentModeTypes,
      users: [],
      form: {
        user_id: null,
        salary_month: null,
        date: null,
        basic_salary: null,
        internet_amount: null,
        mobile_amount: null,
        leave_encashment_amount: null,
        punctuality_bounus: null,
        monthly_allowance: null,
        late_deduction: null,
        registrations_amount: null,
        traveling_amount: null,
        visa_application_commissions: null,
        gross_payable_amount: null,
        income_tax: null,
        advance_loan: null,
        net_payable: null,
        payment_method: null
      },
      pickerConfig: {
        plugins: [
          new monthSelectPlugin({
            shorthand: true,
            dateFormat: 'm/Y'
          })
        ]
      }
    }
  },
  watch: {
    salaryInvoiceEditActive (val) {
      this.activePrompt = val
      if (val) {
        this.fetchUsers()
      }
    },
    salaryInvoiceEdit (obj) {
      console.log(obj)
      this.form = obj
    }
  },
  methods: {
    saveSalaryInvoice () {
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
            route('admin.salary-invoices.update', {
              id: this.form.id
            }),
            this.form
          )
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.resetForm()
              this.activePrompt = false
              this.$emit('close')
              this.$emit('salary-invoices-refresh')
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
    resetForm () {
      Object.keys(this.form).forEach(key => {
        this.form[key] = ''
      })

      setTimeout(() => {
        this.$nextTick(() => {
          this.$refs.form.reset()
        })
      }, 1000)
    },
    fetchUsers () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.users.index'), {
          params: {
            status: 1
          }
        })
        .then(response => {
          this.users = response.data
          this.$vs.loading.close()
        })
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
