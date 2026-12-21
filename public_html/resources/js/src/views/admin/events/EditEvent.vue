<template>
  <div class="vx-row">
    <div
      v-permission="'events_edit_action'"
      class="vx-col sm:w-2/3 mt-4"
    >
      <vx-card>
        <vs-button
          style="display: inline-flex"
          icon-pack="feather"
          icon="icon-arrow-left"
          to="/admin/events"
        >Back to Events</vs-button>
        <ValidationObserver ref="form">
          <form @keyup.enter="saveEvent()">
            <div class="vx-row">
              <div class="vx-col sm:w-1/1 w-full mt-4">
                <ValidationProvider
                  v-slot="{ errors }"
                  name="Name"
                  rules="required"
                  vid="name"
                >
                  <vs-input
                    v-model="form.name"
                    class="w-full"
                    label="Event Name"
                  />
                  <span class="text-danger text-sm">{{ errors[0] }}</span>
                </ValidationProvider>
              </div>
            </div>
            <div class="vx-row">
              <div class="vx-col sm:w-1/1 w-full mt-4">
                <ValidationProvider
                  v-slot="{ errors }"
                  name="Start Date"
                  rules="required"
                  vid="start_date"
                >
                  <label class="vs-select--label">Start Date</label>
                  <flat-pickr
                    v-model="form.start_date"
                    class="w-full"
                    label="Start Date"
                    placeholder="Start Date"
                    :config="configFromdateTimePicker"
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
                  name="End Date"
                  rules="required"
                  vid="end_date"
                >
                  <label class="vs-select--label">End Date</label>
                  <flat-pickr
                    v-model="form.end_date"
                    class="w-full"
                    label="End Date"
                    placeholder="End Date"
                    :config="configFromdateTimePicker"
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
                  name="Budget"
                  rules="required"
                  vid="budget"
                >
                  <vs-input
                    v-model="form.budget"
                    class="w-full"
                    label="Budget"
                  />
                  <span class="text-danger text-sm">{{ errors[0] }}</span>
                </ValidationProvider>
              </div>
            </div>
            <div class="vx-row">
              <div class="vx-col sm:w-1/1 w-full mt-4">
                <ValidationProvider
                  v-slot="{ errors }"
                  name="Comments"
                  rules="required"
                  vid="Comments"
                >
                  <vs-textarea
                    v-model="form.comments"
                    class="w-full"
                    label="Comments"
                  />
                  <span class="text-danger text-sm">{{ errors[0] }}</span>
                </ValidationProvider>
              </div>
            </div>

            <div class="vx-row">
              <div class="vx-col w-full">
                <div class="mt-8 flex flex-wrap items-center justify-end">
                  <vs-button
                    class="button-with-loading vs-con-loading__container"
                    @click.prevent="updateEvent()"
                  >Save Event</vs-button>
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
      </vx-card>
    </div>
    <not-authorized v-permission:unless="'events_edit_action'" />
  </div>
</template>
<script>
import flatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'
export default {
  components: {
    flatPickr
  },
  data () {
    return {
      configFromdateTimePicker: {
      },
      form: {
        name: null,
        start_date: null,
        end_date: null,
        budget: null,
        comments : null
      }
    }
  },
  mounted () {
    this.fetchEvent()
  },

  methods: {
    updateEvent () {
      this.$vs.loading({
        container: '.button-with-loading',
        scale: 0.45
      })
      this.$refs.form.validate().then(success => {
        if (!success) {
          this.$vs.loading.close('.button-with-loading > .con-vs-loading')
          return
        }

        axios
          .put(route('admin.events.update', this.$route.params.id), this.form)
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.$emit('eventaved')
            } else {
              this.ToasterFailed('Something went wrong.')
            }
          })
          .catch(error => {
            if (error.response.status === 422) {
              this.$refs.form.setErrors(error.response.data.errors)
            }
            this.ToasterFailed(error.response.data.message)
          })
          .finally(() => {
            this.$vs.loading.close('.button-with-loading > .con-vs-loading')
          })
      })
    },
    clearFields () {
      const self = this
      Object.keys(this.form).forEach(function (key, index) {
        self.form[key] = null
      })
    },
    fetchEvent () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.events.show', this.$route.params.id))
        .then(resp => {
          this.form = resp.data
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
