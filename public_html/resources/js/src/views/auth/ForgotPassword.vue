<template>
  <div class="h-screen flex w-full bg-img">
    <div class="vx-col w-5/5 sm:w-4/12 md:w-3/5 lg:w-3/4 xl:w-4/12 mx-auto self-center">
      <vx-card>
        <ValidationObserver ref="form">
          <form>
            <div class="vx-row">
              <div
                class="vx-col sm:w-full md:w-full mx-auto self-center d-theme-dark-bg"
              >
                <div class="p-8">
                  <div class="vx-card__title mb-8">
                    <h4 class="mb-4">
                      Recover your password
                    </h4>
                    <p>Please enter your email address and we'll send you instructions on how to reset your password.</p>
                  </div>

                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Email"
                    rules="required|email"
                  >
                    <vs-input
                      v-model="email"
                      name="email"
                      icon-no-border
                      icon="icon icon-user"
                      icon-pack="feather"
                      label-placeholder="Email"
                      class="w-full mb-2"
                    />
                    <span class="text-danger text-sm float-left">
                      {{
                        errors[0]
                      }}
                    </span>
                  </ValidationProvider>
                  <vs-button
                    type="border"
                    to="/admin/login"
                    class="px-4 w-full md:w-auto mt-6 float-left"
                    style="clear: both;"
                  >Back To Login</vs-button>
                  <vs-button
                    id="button-with-loading"
                    class="float-right px-4 w-full md:w-auto mt-6 mb-8 md:mb-0"
                    @click.prevent="submitForgot()"
                  >Recover Password</vs-button>
                </div>
              </div>
            </div>
          </form>
        </ValidationObserver>
      </vx-card>
    </div>
  </div>
</template>

<script>
export default {
  data () {
    return {
      email: ''
    }
  },
  methods: {
    submitForgot () {
      this.$vs.loading({
        background: this.backgroundLoading,
        color: this.colorLoading,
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
          .post(route('admin.password.email'), {
            email: this.email
          })
          .then(res => {
            this.$vs.loading.close(
              '#button-with-loading > .con-vs-loading'
            )
            if (res.data.status) {
              this.ToasterSuccess(res.data.message)
            } else {
              this.ToasterFailed(res.data.message)
            }
          })
          .catch(err => {
            this.$vs.loading.close(
              '#button-with-loading > .con-vs-loading'
            )
            if (err.response.status === 422) {
              this.errors = err.response.data.errors
            }
            this.ToasterFailed(err.response.data.message)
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
