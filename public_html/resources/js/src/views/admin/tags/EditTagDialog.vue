<template>
  <vx-card>
    <div>
      <ValidationObserver ref="form">
        <form @keyup.enter="updateTag()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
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
                class="mt-8 flex flex-wrap items-center justify-start text-left"
              >
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="updateTag()"
                >Update Tag</vs-button>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </div>
  </vx-card>
</template>
<script>
export default {
  data () {
    return {
      activePromptForTag: true,
      name: null
    }
  },
  mounted () {
    this.fetchTag()
  },

  methods: {
    updateTag () {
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
          .put(route('admin.tags.update', this.$route.params.id), {
            name: this.name,
            slug: this.$helpers.slugify(this.name)
          })
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.$emit('tagsaved')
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
    fetchTag () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.tags.show', this.$route.params.id))
        .then(resp => {
          this.name = resp.data.name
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
