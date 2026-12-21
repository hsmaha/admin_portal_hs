<template>
  <div>
    <vs-button
      class="bg-primary-gradient w-full"
      icon-pack="feather"
      icon="icon-edit"
      @click="activePromptForTag = true"
    >Add New Tag</vs-button>
    <vs-popup
      title="Add New Tag"
      :active.sync="activePromptForTag"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="saveTag()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Name"
                rules="required"
                vid="name"
              >
                <vs-input
                  v-model="name"
                  class="w-full"
                  label="Tag Name"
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
                  @click.prevent="saveTag()"
                >Save Tag</vs-button>
                <vs-button
                  class="ml-4 "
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
      activePromptForTag: false,
      name: null
    }
  },

  methods: {
    saveTag () {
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
          .post(route('admin.tags.store'), {
            name: this.name,
            slug: this.$helpers.slugify(this.name)
          })
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.$emit('tagsaved')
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
      this.name = null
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
