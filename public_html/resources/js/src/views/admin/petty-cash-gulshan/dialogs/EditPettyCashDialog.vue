<template>
  <div>
    <vs-popup
      title="EDIT PETTY CASH"
      :active.sync="activePrompt"
      @close="close()"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="savePettyCash()">
          <div class="vx-col sm:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Amount"
              rules="required|double"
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
                  @click.prevent="savePettyCash()"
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
export default {
  components: {
    flatPickr
  },
  props: {
    regionId: {
      type: Number
    },
    isPettyCashEditActive: {
      type: Boolean
    },
    editPettyCash: {
      require: true
    }
  },
  data () {
    return {
      activePrompt: false,
      form: {
        amount: null,
        purpose: null,
        date: null
      }
    }
  },
  watch: {
    editPettyCash (obj) {
      this.form = obj
    },
    isPettyCashEditActive (val) {
      this.activePrompt = val
    }
  },
  methods: {
    savePettyCash () {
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
        const formData = {
          ...this.form,
          ...{ province_id: this.regionId }
        }
        axios
          .put(route('admin.petty-cash.update', {id: this.form.id}), formData)
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.activePrompt = false
              this.close()
              this.clearFields()
              this.$emit('petty-cash-saved')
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
    close () {
      this.$emit('close')
    },
    clearFields () {
      this.form.amount = null
      this.form.date = null
      this.form.purpose = null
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
