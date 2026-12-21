<template>
  <div>
    <vs-popup
      title="EDIT TRANSACTION"
      :active.sync="activePrompt"
      @close="close()"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="saveCommission()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Student"
                rules="required"
              >
                <vs-select
                  v-model="commission.enquiry_id"
                  class="w-full select-large"
                  placeholder="Select Student"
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
          <div class="vx-col md:w-1/1 w-full mt-4">
            <vs-input
              v-model="commission.reprsentative"
              class="w-full"
              placeholder="Enquiry Assignee Details"
              readonly
            />
          </div>
          <div class="vx-col md:w-1/1 w-full mt-4">
            <vs-input
              v-model="commission.program_study"
              class="w-full"
              placeholder="Program Study"
              name="program_study"
              readonly
            />
          </div>
          
          <div class="vx-col md:w-1/1 w-full mt-4">
            <vs-input
              v-model="commission.country"
              class="w-full"
              placeholder="Country"
              name="country"
              readonly
            />
            
          </div>
          <div class="vx-col md:w-1/1 w-full mt-4">
            <vs-input
              v-model="commission.university"
              class="w-full"
              placeholder="University"
              name="university"
              readonly
            />
             
          </div>
          <div class="vx-col md:w-1/1 w-full mt-4">
            <h2>Transaction Information</h2>
            <hr>
          </div>
          <div class="vx-col sm:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Select Payer Type"
              rules="required"
            >
              <vs-select
                v-model="commission.payer_type"
                class="w-full select-large"
                placeholder="Select Payer Type"
                autocomplete
              >
                <vs-select-item
                  v-for="(payer, index) in payerTypes"
                  :key="index"
                  :value="payer.value"
                  :text="payer.label"
                  class="w-full"
                />
              </vs-select>
              <span class="text-danger text-sm">{{
                errors[0]
              }}</span>
            </ValidationProvider>
          </div>
          <div class="vx-col md:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Payer Details"
              vid="payer_details"
              rules="required"
            >
              <vs-input
                v-model="commission.payer_details"
                class="w-full"
                placeholder="Payer Details"
                name="payer_details"
              />
              <span class="text-danger text-sm">
                {{ errors[0] }}
              </span>
            </ValidationProvider>
          </div>
          <div class="vx-col sm:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Select Transaction Mode"
              rules="required"
            >
              <vs-select
                v-model="commission.transaction_mode"
                class="w-full select-large"
                placeholder="Select Transaction Mode"
                autocomplete
              >
                <vs-select-item
                  v-for="(transaction,
                          index) in transactionModes"
                  :key="index"
                  :value="transaction.value"
                  :text="transaction.label"
                  class="w-full"
                />
              </vs-select>
              <span class="text-danger text-sm">{{
                errors[0]
              }}</span>
            </ValidationProvider>
          </div>
          <div
            v-if="bankToggle"
            class="vx-col sm:w-1/1 w-full mt-4"
          >
            <ValidationProvider
              v-slot="{ errors }"
              name="Select Bank"
              rules="required"
            >
              <vs-select
                v-model="commission.bank_id"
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
          <div class="vx-col sm:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Select Comission Mode"
              rules="required"
            >
              <vs-select
                v-model="commission.commission_mode"
                class="w-full select-large"
                placeholder="Select Comission Mode"
                autocomplete
              >
                <vs-select-item
                  v-for="(commission_mode,
                          index) in commissionModes"
                  :key="index"
                  :value="commission_mode.value"
                  :text="commission_mode.label"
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
              name="Select Currency"
              rules="required"
            >
              <vs-select
                v-model="commission.tuition_fees_currency"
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

          <div class="vx-col md:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Commission"
              vid="commission"
              rules="required|double:2"
            >
              <vs-input
                v-model="commission.commission"
                class="w-full"
                placeholder="Commission"
                type="number"
                name="commission"
              />
              <span class="text-danger text-sm">
                {{ errors[0] }}
              </span>
            </ValidationProvider>
          </div>
          <div class="vx-col md:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Commission Tax "
              vid="commission_tax_percent"
              rules="double:2"
            >
              <vs-input
                v-model="commission.commission_tax_percent"
                type="number"
                class="w-full"
                placeholder="Commission Tax "
                name="commission_tax_percent"
              />
              <span class="text-danger text-sm">
                {{ errors[0] }}
              </span>
            </ValidationProvider>
          </div>
          <div class="vx-col md:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Commission After Tax"
              vid="commission_after_tax"
              rules="double:2"
            >
              <vs-input
                v-model="commission.commission_after_tax"
                type="number"
                class="w-full"
                readonly
                placeholder="Commission After Tax"
                name="commission_after_tax"
              />
              <span class="text-danger text-sm">
                {{ errors[0] }}
              </span>
            </ValidationProvider>
          </div>

          <div class="vx-col md:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Commission in Rupees "
              vid="commission_in_rupees"
              rules="double:2"
            >
              <vs-input
                v-model="commission.commission_in_rupees"
                type="number"
                class="w-full"
                placeholder="Commission in Rupees "
                name="commission_in_rupees"
              />
              <span class="text-danger text-sm">
                {{ errors[0] }}
              </span>
            </ValidationProvider>
          </div>

          <div class="vx-col md:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Commission Rupees Tax "
              vid="commission_rupees_tax"
              rules="double:2"
            >
              <vs-input
                v-model="commission.commission_rupees_tax"
                type="number"
                class="w-full"
                placeholder="Commission Rupees Tax  "
                name="commission_rupees_tax"
              />
              <span class="text-danger text-sm">
                {{ errors[0] }}
              </span>
            </ValidationProvider>
          </div>

          <div class="vx-col md:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Commission in Rupees after tax "
              vid="commission_in_rupees_after_tax"
              rules="double:2"
            >
              <vs-input
                v-model="commission.commission_in_rupees_after_tax"
                type="number"
                class="w-full"
                readonly
                placeholder="Commission in Rupees after tax "
                name="commission_in_rupees_after_tax"
              />
              <span class="text-danger text-sm">
                {{ errors[0] }}
              </span>
            </ValidationProvider>
          </div>
          

          <div class="vx-row">
            <div class="vx-col w-full">
              <div
                class="mt-8 flex flex-wrap items-center justify-end"
              >
                <vs-button
                  id="button-with-loading"
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="saveCommission()"
                >Save Commission</vs-button>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>
<script>
import { currencies } from '../../includes/Currencies.js'
import { programs } from '../../includes/Programs'
export default {
  components: {},
  props: {
    banks: {
      required: true,
      type: Array
    },
    isCommissionEditActive: {
      type: Boolean
    },
    commissionEdit: {
      required: true,
      type: Object
    }
  },
  data () {
    return {
      bankToggle: false,
      activePrompt: false,
      counselors: [],
      programs,
      currencies,
      enquiries: [],
      payerTypes: [
        { label: 'University', value: 'university' },
        { label: 'Agent', value: 'agent' },
        { label: 'Company', value: 'company' }
      ],
      transactionModes: [
        { label: 'Bank', value: 'bank' },
        { label: 'Easy Paisa', value: 'easy_paisa' },
        { label: 'Cash On Hand', value: 'cash_on_hand' }
      ],
      commissionModes: [
        { label: '1st Commission', value: '1st_commission' },
        { label: '2nd Commission', value: '2nd_commission' },
        { label: '3rd Commission', value: '3rd_commission' },
        {
          label: 'Progession Commission',
          value: 'progession_commission'
        }
      ],
      commission: {
        enquiry_id: null,
        university: null,
        program_study: null,
        country: null,
        reprsentative: null,
        bank_id: null,
        tuition_fees_currency: null,
        commission: null,
        commission_tax_percent: null,
        commission_after_tax: null,
        commission_in_rupees: null,
        commission_rupees_tax: null,
        commission_in_rupees_after_tax: null,
        payer_type: null,
        payer_details: null,
        transaction_mode: null,
        commission_mode: null,
        is_agent_commission: 0
      }
    }
  },
  watch: {
    isCommissionEditActive (val) {
      this.activePrompt = val
      if (val) {
        this.counselors = this.$store.state.activeCounselors
        this.fetchCountries()
        this.fetchEnquiries()
      }
    },
    commissionEdit (commission) {
      this.commission = commission

      const {
        university: {title: university},
        program_study,
        country: {name: country}
      } = commission.enquiry
      this.commission.university = university
      this.commission.program_study = program_study
      this.commission.country = country
      if (commission.enquiry.is_agent_enquiry) {
        this.commission.reprsentative = commission.enquiry.agent_details
        this.commission.is_agent_commission = 1
      } else {
        this.commission.reprsentative = `${commission.enquiry.user.name} ${commission.enquiry.user.sur_name}`
      }
    },
    'commission.enquiry_id' (enquiryId) {
      this.fetchEnquiryDetails(enquiryId)
    },
    'commission.commission_tax_percent' (tax) {
      //  calculate commission after tax 
      this.commission.commission_after_tax = (this.commission.commission - tax)
    },

    'commission.commission' (commission) {
      this.commission.commission_after_tax = (commission  - this.commission.commission_tax_percent)
    },

    'commission.commission_rupees_tax' (tax) {
      this.commission.commission_in_rupees_after_tax = (this.commission.commission_in_rupees - tax)
    },

    'commission.commission_in_rupees' (rupees) {
      this.commission.commission_in_rupees_after_tax = (rupees - this.commission.commission_rupees_tax)
    },

    'commission.transaction_mode' (mode) {
      if (mode === 'bank') {
        this.bankToggle = true
      } else {
        this.bankToggle = false
      }
    },
    'commission.payer_type' (type) {
      console.log(this.commission.payer_details)
      if (type === 'university') {
        this.commission.payer_details = this.commission.university
      } else {
        this.commission.payer_details = this.commission.payer_details
      }
    }
        
  
  },
  mounted () {},
  methods: {
    saveCommission () {
      this.$vs.loading({
        container: '#button-with-loading',
        scale: 0.45
      })
      this.$refs.form.validate().then(success => {
        if (!success) {
          this.$vs.loading.close(
            '#button-with-loading > .con-vs-loading'
          )
          return
        }
        axios
          .put(
            route('admin.commissions.update', { id: this.commission.id }),
            this.commission
          )
          .then(response => {
            if (response.data.status) {
              this.ToasterSuccess(response.data.message)
              this.activePrompt = false
              this.close()
              this.$emit('commission-refresh')
            } else {
              this.ToasterFailed('Something went wrong.')
            }
          })
          .catch(err => {
            if (err.response.status === 422) {
              this.$refs.form.setErrors(err.response.data.errors)
            }
            this.ToasterFailed(err.response.data.message)
          })
          .finally(() => {
            this.$vs.loading.close(
              '#button-with-loading > .con-vs-loading'
            )
          })
      })
    },
    close () {
      this.$emit('close')
    },
    fetchEnquiries () {
      axios
        .get(route('admin.commission.enquiries'))
        .then(response => {
          this.enquiries = response.data
        })
        .finally(() => {})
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
    fetchEnquiryDetails (enquiryId) {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.enquiry.details', enquiryId))
        .then(response => {
          if (response.data.is_agent_enquiry) {
            this.commission.reprsentative = response.data.agent_details
            this.commission.is_agent_commission = 1
          } else {
            this.commission.reprsentative = `${response.data.user.name} ${response.data.user.sur_name}`
          }
          const {
            university: {title: university},
            program_study,
            country: {name: country}
          } = response.data
          this.commission.university = university
          this.commission.program_study = program_study
          this.commission.country = country
        
        })
        .finally(() => {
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

<style lang="scss">
.btn-group button {
    padding: 0.375rem 0.75rem !important;
}
.con-vs-popup .vs-popup {
    width: 50% !important;
}
</style>
