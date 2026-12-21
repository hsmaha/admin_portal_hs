<template>
  <div class="h-screen flex w-full bg-img">
    <div
      class="vx-col w-5/5 sm:w-4/12 md:w-3/5 lg:w-3/4 xl:w-4/12 mx-auto self-center"
    >
      <vx-card>
        <div class="vx-row">
          <div
            class="vx-col sm:w-full md:w-full mx-auto self-center d-theme-dark-bg"
          >
            <ValidationObserver ref="form">
              <form>
                <div class="p-8">
                  <div v-for="error in errors">
                    <span class="text-danger text-sm">{{
                      error[0]
                    }}</span>
                  </div>
                  <div class="vx-card__title mb-8">
                    <h4 class="mt-5">
                      Reset Password
                    </h4>
                    <p>Please enter your new password.</p>
                  </div>
                  <input
                    v-model="token"
                    type="hidden"
                    name="token"
                  >
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Email"
                    rules="required|email"
                  >
                    <vs-input
                      v-model="email"
                      type="email"
                      label-placeholder="Email"
                      class="w-full mb-6"
                      icon-pack="feather"
                      icon="icon-user"
                      icon-no-border
                    />
                    <span class="text-danger text-sm ">
                      {{ errors[0] }}
                    </span>
                  </ValidationProvider>
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Password"
                    rules="required|min:6"
                  >
                    <vs-input
                      v-model="password"
                      type="password"
                      label-placeholder="Password"
                      class="w-full mb-6"
                      icon-pack="feather"
                      icon="icon-lock"
                      icon-no-border
                    />
                    <span class="text-danger text-sm ">
                      {{ errors[0] }}
                    </span>
                  </ValidationProvider>
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Confirm Password"
                    rules="required"
                  >
                    <vs-input
                      v-model="confirm_password"
                      type="password"
                      label-placeholder="Confirm Password"
                      class="w-full mb-6"
                      icon-pack="feather"
                      icon="icon-lock"
                      icon-no-border
                    />
                    <span class="text-danger text-sm ">
                      {{ errors[0] }}
                    </span>
                  </ValidationProvider>
                  <div
                    class="flex flex-wrap justify-between flex-col-reverse sm:flex-row mt-5"
                  >
                    <vs-button
                      type="border"
                      to="/admin/login"
                      class="w-full sm:w-auto mb-8 sm:mb-auto mt-6 sm:mt-auto"
                    >Go Back To Login</vs-button>
                    <vs-button
                      id="button-with-loading"
                      class="w-full sm:w-auto"
                      @click.prevent="resetPassword()"
                    >Reset</vs-button>
                  </div>
                </div>
              </form>
            </ValidationObserver>
          </div>
        </div>
      </vx-card>
    </div>
  </div>
</template>

<script>
export default {
  data () {
    return {
      token: this.$route.params.token,
      email: '',
      password: '',
      confirm_password: '',
      errors: []
    }
  },
  methods: {
    resetPassword () {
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
          .post(route('admin.password.update'), {
            token: this.token,
            email: this.email,
            password: this.password,
            password_confirmation: this.confirm_password
          })
          .then(res => {
            this.$vs.loading.close(
              '#button-with-loading > .con-vs-loading'
            )
            if (res.data.status) {
              this.ToasterSuccess(res.data.message)
              this.$router.push('/admin/login')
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
