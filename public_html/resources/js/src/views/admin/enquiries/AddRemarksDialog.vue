<template>
  <div>
    <vs-button
      color="primary"
      type="flat"
      icon-pack="feather"
      icon="icon-plus"
      icon-after
      @click="activePrompt = true"
    >ADD REMARKS</vs-button>
    <vs-popup
      title="Add Remarks"
      :active.sync="activePrompt"
    >
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <vs-select
                v-model="form.remarks_action_id"
                class="w-full select-large"
                label="Select Action"
                placeholder="Select Action"
                autocomplete
              >
                <vs-select-item
                  v-for="(action, index) in actions"
                  :key="index"
                  :value="action.id"
                  :text="action.title"
                  class="w-full"
                />
              </vs-select>
            </div>
          </div>

          <div
            v-if="form.remarks_action_id == 10"
            class="vx-row"
          >
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Visa Date"
                rules="required"
                vid="start_date"
              >
                <label class="vs-select--label">Visa Date</label>
                <flat-pickr
                  v-model="form.visa_date"
                  class="w-full"
                  label="Visa Date"
                  placeholder="Visa Date"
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
                name="Remarks"
                rules="required"
                vid="Remarks"
              >
                <vs-textarea
                  v-model="form.remarks"
                  height="180px"
                  class="w-full"
                  label="Remarks"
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
                  id="button-with-loading"
                  @click.prevent="saveRemarks()"
                >Save Remarks</vs-button>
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
import flatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'
export default {
  components: {
    flatPickr
  },
  data () {
    return {
      activePrompt: false,
      // configFromdateTimePicker: {
      //     minDate: new Date(),
      //     maxDate: null
      // },
      actions: [],
      form: {
        remarks_action_id: null,
        visa_date: null,
        remarks: null,
        enquiry_id: this.$route.params.id
      }
    }
  },
  mounted () {
    this.fetchRemarksActions()
  },
  methods: {
    saveRemarks () {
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
          .post(route('admin.remarks.store'), this.form)
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.$emit('remarksaved')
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
            this.$vs.loading.close(
              '#button-with-loading > .con-vs-loading'
            )
          })
      })
    },
    clearFields () {
      this.remarks_action_id = null
      this.visa_date = null
      this.remarks = null
    },
    fetchRemarksActions () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.remarks.actions'))
        .then(response => {
          this.actions = response.data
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
