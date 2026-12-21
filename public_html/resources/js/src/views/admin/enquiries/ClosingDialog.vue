<template>
  <div>
    <vs-button
      color="primary"
      type="flat"
      icon-pack="feather"
      icon="icon-x"
      icon-after
      @click="activePrompt = true"
    >CLOSE ENQUIRY</vs-button>
    <vs-popup
      title="Closing Remarks"
      :active.sync="activePrompt"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="closing()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Remarks"
                rules="required"
                vid="Remarks"
              >
                <vs-textarea
                  v-model="remarks"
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
                  @click.prevent="closing()"
                >Close Enquiry</vs-button>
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
  data () {
    return {
      activePrompt: false,
      remarks: null,
      enquiry_id: this.$route.params.id
    }
  },
  methods: {
    closing () {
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
          .post(route('admin.enquires.close'), {
            remarks: this.remarks,
            enquiry_id: this.enquiry_id
          })
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.$emit('closing')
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
      this.remarks = null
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
