<template>
  <div>
    <vs-popup
      title="EDIT INCENTIVE"
      :active.sync="activePrompt"
      @close="close()"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="saveIncentive()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Incentive Type"
                rules="required"
              >
                <vs-select
                  v-model="form.type"
                  class="w-full select-large"
                  placeholder="Select Incentive Type"
                  autocomplete
                  @change="getIncentiveTypes"
                >
                  <vs-select-item
                    v-for="(incentive,
                            index) in incentiveTypes"
                    :key="index"
                    :value="incentive.title"
                    :text="incentive.title"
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
            class="vx-row"
          >
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select User"
                rules="required"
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
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div
            v-if="enquiryRequired"
            class="vx-row"
          >
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Enquiry"
                :rules="`${enquiryRequired ? 'required' : ''}`"
              >
                <v-select
                  v-model="form.enquiry_id"
                  class="w-full"
                  placeholder="Select Enquiry"
                  label-placeholder="Select Enquiry"
                  label="name"
                  :clearable="false"
                  :reduce="enquiry => enquiry.id"
                  :options="enquiries"
                >
                  <template #option="{ name, is_agent_enquiry,agent_details,user }">
                    <p v-if="is_agent_enquiry">
                      {{ name }} - {{ agent_details }}
                    </p>
                    <p v-else-if="!is_agent_enquiry && user">
                      {{ name }} -  {{ `${user.name} ${user.sur_name}` }}
                    </p>
                  </template>
                </v-select>
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>
          
          <div
            v-if="countryRequired"
            class="vx-row"
          >
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Country"
                :rules="`${countryRequired ? 'required' : ''}`" 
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
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Amount"
                rules="required|numeric"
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
                  @click.prevent="saveIncentive()"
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
import { incentiveTypes } from '../../includes/incentiveTypes.js'
import VSelect from 'vue-select'

export default {
  components: {
    VSelect
  },
  props: {
    countries: {
      type: Array,
      default: () => []
    },
    users: {
      type: Array,
      default: () => []
    },
    isIncentiveEditActive: {
      type: Boolean,
      required: true
    },
    editIncentiveData: {
      default: () => {},
      type: Object
    }
  },
  data () {
    return {
      activePrompt: false,
      countryRequired: false,
      enquiryRequired: false,
      enquiries: [],
      incentiveTypes,
      form: {
        user_id: null,
        enquiry_id: null,
        country_id: null,
        type: null,
        amount: null,
        purpose: null
      }
    }
  },
  watch: {
    isIncentiveEditActive (val) {
      this.activePrompt = val
      if (val) {
        this.fetchEnquiries()
      }
    },
    editIncentiveData (incentive) {
      this.form = incentive
    }
  },
  methods: {
    getIncentiveTypes (type) {
      if (['Excellent Performance', 'Bonus', 'Eidi', 'Medical Insurance'].includes(type)) {
        this.countryRequired = false
        this.enquiryRequired = false
      } else {
        this.countryRequired = true
        this.enquiryRequired = true
      }
    },
    saveIncentive () {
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
            route('admin.incentive.update', { id: this.form.id }),
            this.form
          )
          .then(response => {
            if (response.data.status) {
              this.ToasterSuccess(response.data.message)
              this.activePrompt = false
              this.close()
              this.$emit('incentive-saved')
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
    fetchEnquiries () {
          
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.selection.enquiries'), {
          params: {
            process_status: ['target', 'visa-center']
          }
        })
        .then(response => {
          this.enquiries = response.data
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
      this.form.purpose = null
      this.form.enquiry_id = null
      this.form.user_id = null
      this.form.type = null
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
