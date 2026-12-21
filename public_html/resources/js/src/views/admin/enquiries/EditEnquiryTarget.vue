<template>
  <div>
    <vs-button
      type="border"
      color="primary"
      icon-pack="feather"
      icon="icon-pencil"
      size="small"
      class="mt-3"
      icon-after
      @click="activePrompt = true"
    >EDIT ENQUIRY TARGET</vs-button>
    <vs-popup
      title="EDIT ENQUIRY TARGET"
      :active.sync="activePrompt"
      @close="close()"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="saveForm()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Target Name"
                rules="required"
                vid="address"
              >
                <vs-select
                  v-model="form.title"
                  class="w-full select-large"
                  placeholder="Select Target Name"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(target, index) in targets"
                    :key="index"
                    :value="target.id"
                    :text="target.title"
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
                name="Intake Year"
                rules="required"
                vid="intake_year"
              >
                <vs-select
                  v-model="form.intake_year"
                  class="w-full select-large"
                  placeholder="Select Intake Year"
                  autocomplete
                >
                  <vs-select-item
                    :value="form.intake_year"
                    :text="form.intake_year"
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
                name="Intake Month"
                rules="required"
                vid="intake_month"
              >
                <vs-select
                  v-model="form.intake_month"
                  class="w-full select-large"
                  placeholder="Select Intake Month"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(intakeMonth,
                            key) in intakeMonths"
                    :key="key"
                    :value="intakeMonth.id"
                    :text="intakeMonth.name"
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
                  id="button-with-loading"
                  @click.prevent="saveForm()"
                >Update Target</vs-button>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>
<script>
import { targetMonths } from './../includes/targetMonths.js'
export default {
  components: {},
  props: {
    enquiry: {
      required: true
    }
  },
  data () {
    return {
      intakeMonths: {},
      targets: [],
      target: null,
      activePrompt: false,
      months: targetMonths,
      activeTarget: null,
      activeEnquiryTarget: null,
      form: {
        intake_year: null,
        title: null,
        intake_month: null
      }
    }
  },
  watch: {
    activePrompt () {
      if (this.activePrompt) {
        if (this.enquiry.target_enquiry) {
          this.targetEnquiryFetch()
        }
        this.targetsFetch()
      }
    },
    'form.title' (targetId) {
      if (this.targets) {
        this.activeTarget = this.findById(this.targets, targetId)
      }
    },
    activeTarget () {
      this.handleSelectionTarget()
    },
    activeEnquiryTarget () {
      this.handleResponse()
    }
  },
  methods: {
    findById (source, id) {
      for (let i = 0; i < source.length; i++) {
        if (source[i].id === id) {
          return source[i]
        }
      }
      throw `Couldn't find object with id: ${  id}`
    },
    targetsFetch () {
      axios
        .get(route('admin.target.fetch', this.enquiry.province_id))
        .then(response => {
          this.targets = response.data
        })
        .catch(err => {
          if (err.response.status === 404) {
            this.ToasterFailed('Target not found.')
          }
        })
    },
    targetEnquiryFetch () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(
          route(
            'admin.target-enquiry.edit',
            this.enquiry.target_enquiry.id
          )
        )
        .then(response => {
          this.activeEnquiryTarget = response.data
          this.$vs.loading.close()
        })
        .catch(err => {
          this.$vs.loading.close()
          if (err.response.status === 404) {
            this.ToasterFailed('Target not found.')
          }
        })
    },
    close () {
      this.$emit('close')
    },
    addEnquiryTarget () {
      this.$vs.loading({
        scale: 0.9
      })
      this.$refs.form.validate().then(success => {
        if (!success) {
          this.$vs.loading.close()
          return
        }

        const formData = {
          ...this.form,
          enquiry_id: this.enquiry.id,
          target_id: this.activeTarget.id
        }
        axios
          .post(route('admin.enquiry.target.store'), formData)
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.$emit('enquiry-updated')
              this.activePrompt = false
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
            this.$vs.loading.close()
          })
      })
    },
    saveForm () {
      if (this.enquiry.target_enquiry) {
        this.updateEnquiryTarget()
      } else {
        this.addEnquiryTarget()
      }
    },
    updateEnquiryTarget () {
      this.$vs.loading({
        scale: 0.9
      })

      this.$refs.form.validate().then(success => {
        if (!success) {
          this.$vs.loading.close(
            '.button-with-loading > .con-vs-loading'
          )
          return
        }
        axios
          .post(
            route(
              'admin.target.update',
              this.enquiry.target_enquiry.id
            ),
            {
              ...this.form,
              ...{ target_id: this.activeTarget.id },
              ...{ enquiry_id: this.enquiry.id }
            }
          )
          .then(response => {
            if (response.data.status === true) {
              this.$emit('enquiry-updated')
              this.ToasterSuccess(response.data.message)
            } else {
              this.ToasterFailed(response.data.message)
            }
          })
          .catch(error => {
            this.ToasterFailed(error.response.data.message)
          })
          .finally(() => {
            this.$vs.loading.close()
          })
      })
    },
    handleResponse () {
      const startMonth = this.activeEnquiryTarget.target.start_month
      const endMonth = this.activeEnquiryTarget.target.end_month
      const startMonthIndex = new Date(startMonth).getMonth()
      const endMonthIndex = new Date(endMonth).getMonth()

      this.intakeMonths = this.monthsArray(
        startMonthIndex,
        endMonthIndex
      )

      this.form.intake_year = this.activeEnquiryTarget.intake_year
      this.form.title = this.activeEnquiryTarget.target.id

      setTimeout(
        () => (this.form.intake_month = this.activeEnquiryTarget.intake_month),
        500
      )
    },

    handleSelectionTarget () {
      const startMonth = this.activeTarget.start_month
      const endMonth = this.activeTarget.end_month
      const startMonthIndex = new Date(startMonth).getMonth()
      const endMonthIndex = new Date(endMonth).getMonth()

      this.intakeMonths = this.monthsArray(
        startMonthIndex,
        endMonthIndex
      )
      this.form.intake_year = new Date(startMonth).getFullYear()
      this.form.intake_month = null
    },

    monthsArray (startMonthIndex, endMonthIndex) {
      const monthsArr = []
      for (let index = startMonthIndex; index <= endMonthIndex; index++) {
        monthsArr.push(this.findById(this.months, index))
      }
      return monthsArr
    },
    clearFields () {
      this.country_id = null
      this.budget = null
      this.bank_statment = null
      this.ielts_score = null
      this.source_of_income = null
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
