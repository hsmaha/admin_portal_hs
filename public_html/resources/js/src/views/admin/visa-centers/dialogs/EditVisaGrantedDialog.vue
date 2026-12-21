<template>
  <vs-popup
    title="EDIT VISA CENTER INFORMATION"
    :active.sync="activePrompt"
  >
    <ValidationObserver ref="form">
      <form @keyup.enter="updateVisaGranted()">
        <div class="vx-row">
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
                  v-for="(university, index) in universities"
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
        <div class="vx-row">
          <div class="vx-col sm:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Program Study"
              vid="program_study"
              rules="required"
            >
              <vs-input
                v-model="form.program_study"
                class="w-full "
                label-placeholder="Program Study"
                name="program_study"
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
              name="Program"
              rules="required"
              vid="program"
            >
              <vs-select
                v-model="form.program"
                class="w-full select-large"
                placeholder="Select Program"
                autocomplete
              >
                <vs-select-item
                  v-for="(program, index) in programs"
                  :key="index"
                  :value="program"
                  :text="program"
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
              name="Pathway"
              rules="required"
              vid="pathway"
            >
              <vs-select
                v-model="form.pathway"
                class="w-full select-large"
                placeholder="Select Pathway"
                autocomplete
              >
                <vs-select-item
                  v-for="(pathway, index) in pathways"
                  :key="index"
                  :value="pathway"
                  :text="pathway"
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
          <div class="vx-col sm:w-1/1 w-full mt-4 ">
            <ValidationProvider
              v-slot="{ errors }"
              name="Select Country"
              rules="required"
            >
              <vs-select
                v-model="form.country_id"
                class="w-full select-large "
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
                @click.prevent="updateVisaGranted()"
              >Save Enquiry</vs-button>
            </div>
          </div>
        </div>
      </form>
    </ValidationObserver>
  </vs-popup>
</template>
<script>
import { pathways } from '../../includes/Pathways'
import { programs } from '../../includes/Programs'
export default {
  data () {
    return {
      activePrompt: false,
      universities: [],
      countries: [],
      programs,
      pathways,
      enquiryId: null,
      form: {
        university_id: null,
        pathway: null,
        program: null,
        program_study: null,
        country_id: null
      }
    }
  },
  mounted () {
    this.$root.$on('edit-visa-enquiry', obj => {
      this.activePrompt = true
      this.enquiryId = obj.id
      this.form.country_id = obj.country_id
      this.form.pathway = obj.pathway
      this.form.program_study = obj.program_study
      this.form.program = obj.program
      this.form.university_id = obj.university_id
      this.fetchUniversities()
      this.fetchCountries()
    })
  },
  methods: {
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
    fetchUniversities () {
      axios
        .get(route('admin.application.universities'))
        .then(response => {
          this.universities = response.data
        })
    },
    updateVisaGranted () {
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
          .post(
            route('admin.visacenter.update', this.enquiryId),
            this.form
          )
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.$emit('enquiry-updated')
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
