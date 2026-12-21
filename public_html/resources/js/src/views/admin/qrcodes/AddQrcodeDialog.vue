<template>
  <div>
    <vs-button
      class="bg-primary-gradient w-full"
      icon-pack="feather"
      icon="icon-edit"
      @click="activePrompt = true"
    >Add New QrCode</vs-button>

    <vs-popup
      title="Add New QrCode"
      :active.sync="activePrompt"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="generateQRCode()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Link"
                rules="required"
                vid="link"
              >
                <vs-input
                  v-model="link"
                  class="w-full"
                  label="Link"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <vs-select
                v-model="branch_id"
                class="w-full select-large"
                label="Select Branch"
                placeholder="Select Branch"
                autocomplete
              >
                <vs-select-item
                  v-for="(branch, index) in branches"
                  :key="index"
                  :value="branch.id"
                  :text="branch.title"
                  class="w-full"
                />
              </vs-select>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div
                class="mt-8 flex flex-wrap items-center justify-end"
              >
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="generateQRCode()"
                >Generate QRCode</vs-button>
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
      link: null,
      branches: [],
      branch_id: null
    }
  },
  beforeMount () {
    this.fetchBranches()
  },
  methods: {
    generateQRCode () {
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
          .post(route('admin.qrcodes.store'), {
            link: this.link,
            branch_id: this.branch_id
          })
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.$emit('qrcodeaved')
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
    fetchBranches () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.branches'))
        .then(response => {
          this.branches = response.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },

    clearFields () {
      this.link = null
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
