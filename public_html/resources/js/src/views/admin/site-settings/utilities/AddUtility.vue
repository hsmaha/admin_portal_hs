<template>
  <div>
    <vs-button
      class="bg-primary-gradient"
      icon-pack="feather"
      icon="icon-edit"
      @click="activePrompt = true"
    >Add New Utility</vs-button>
    <vs-popup
      title="Add New Utility"
      :active.sync="activePrompt"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="saveUtility()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Title"
                rules="required"
                vid="title"
              >
                <vs-input
                  v-model="form.title"
                  class="w-full"
                  label="Title"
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
                  @click.prevent="saveUtility()"
                >Save Utility</vs-button>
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
      form: {
        title: null
      },
      activePrompt: false
    }
  },
  methods: {
    saveUtility () {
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
          .post(route('admin.utilities.store'), this.form)
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.$emit('utilities-refresh')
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
              '.button-with-loading > .con-vs-loading'
            )
          })
      })
    },
    clearFields () {
      this.form.title = null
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
