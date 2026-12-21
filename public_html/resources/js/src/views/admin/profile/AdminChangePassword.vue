<template>
  <vx-card no-shadow>
    <ValidationObserver ref="form">
      <form>
        <div
          v-for="error in errors"
          :key="error"
        >
          <span class="text-danger text-sm">{{ error[0] }}</span>
        </div>

        <ValidationProvider
          v-slot="{ errors }"
          name="Old Password"
          rules="required"
        >
          <vs-input
            v-model="old_password"
            class="w-full mt-8"
            label-placeholder="Old Password"
            icon-pack="feather"
            icon="icon-lock"
            icon-no-border
          />
          <span class="text-danger text-sm">{{ errors[0] }}</span>
        </ValidationProvider>
        <ValidationProvider
          v-slot="{ errors }"
          name="New Password"
          rules="required|min:6"
        >
          <vs-input
            v-model="password"
            class="w-full mt-8"
            label-placeholder="New Password"
            icon-pack="feather"
            icon="icon-lock"
            icon-no-border
          />
          <span class="text-danger text-sm">{{ errors[0] }}</span>
        </ValidationProvider>
        <ValidationProvider
          v-slot="{ errors }"
          name="Confirm Password"
          rules="required"
        >
          <vs-input
            v-model="password_confirmation"
            class="w-full mt-8"
            label-placeholder="Confirm Password"
            icon-pack="feather"
            icon="icon-lock"
            icon-no-border
          />
          <span class="text-danger text-sm">{{ errors[0] }}</span>
        </ValidationProvider>
        <div class="flex flex-wrap items-center justify-end">
          <vs-button
            id="button-with-loading"
            class="ml-auto mt-2"
            @click="changePassword()"
          >Save Changes</vs-button>
        </div>
      </form>
    </ValidationObserver>
  </vx-card>
</template>

<script>
import { extend } from 'vee-validate'
extend('password', {
  params: ['target'],
  validate (value, { target }) {
    return value === target
  },
  message: 'Password confirmation does not match'
})
export default {
  data () {
    return {
      old_password: '',
      password: '',
      password_confirmation: '',
      backgroundLoading: 'primary',
      colorLoading: '#fff',
      token: localStorage.getItem('token'),
      errors: []
    }
  },
  methods: {
    changePassword () {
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
          .post(
            route('admin.changepassword'),
            {
              old_password: this.old_password,
              new_password: this.password,
              password_confirmation: this.password_confirmation
            },
            {
              headers: {
                Authorization: `Bearer ${this.token}`,
                Accept: 'application/json'
              }
            }
          )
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
