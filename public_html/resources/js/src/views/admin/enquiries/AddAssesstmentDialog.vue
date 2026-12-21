<template>
  <div>
    <vs-button
      color="primary"
      type="flat"
      icon-pack="feather"
      icon="icon-plus"
      icon-after
      @click="activePrompt = true"
    >ADD 1ST ASSESSTMENT</vs-button>
    <vs-popup
      title="Add Assessments"
      :active.sync="activePrompt"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="saveAssessments()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Country"
                rules="required|integer"
                vid="country_id"
              >
                <vs-select
                  v-model="form.country_id"
                  class="w-full select-large"
                  label="Select Country"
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
                name="Budget"
                rules="required"
                vid="budget"
              >
                <vs-input
                  v-model="form.budget"
                  class="w-full"
                  label="Budget"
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
                name="Bank Statment"
                rules="required"
                vid="bank_statment"
              >
                <vs-input
                  v-model="form.bank_statment"
                  class="w-full"
                  label="Bank Statment"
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
                name="IELTS Score"
                vid="ielts_score"
              >
                <vs-input
                  v-model="form.ielts_score"
                  class="w-full"
                  label="IELTS Score"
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
                name="Source of Income"
                rules="required"
                vid="source_of_income"
              >
                <vs-select
                  v-model="form.source_of_income"
                  class="w-full select-large"
                  label="Select Source of Income"
                  placeholder="Select Source of Income"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(source, index2) in source_of_incomes"
                    :key="index2"
                    :value="source"
                    :text="source"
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
                  @click.prevent="saveAssessments()"
                >Save Assessment</vs-button>
                <vs-button
                  class="ml-4"
                  type="border"
                  color="warning"
                  @click="clearFields"
                >Reset</vs-button>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>
<script>
export default {
  components: {},
  data () {
    return {
      activePrompt: false,
      countries: [],
      source_of_incomes: ['My Self', 'Parents', 'Others'],
      form: {
        country_id: null,
        budget: null,
        bank_statment: null,
        ielts_score: null,
        source_of_income: null,
        enquiry_id: this.$route.params.id
      }
    }
  },
  mounted () {
    this.fetchCountries()
  },
  methods: {
    saveAssessments () {
      this.$vs.loading({
        scale: 0.9
      })
      this.$refs.form.validate().then(success => {
        if (!success) {
          this.$vs.loading.close()
          return
        }
        axios
          .post(route('admin.assesstments.store'), this.form)
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.$emit('assesstmentsaved')
              this.clearFields()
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
    clearFields () {
      this.country_id = null
      this.budget = null
      this.bank_statment = null
      this.ielts_score = null
      this.source_of_income = null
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
