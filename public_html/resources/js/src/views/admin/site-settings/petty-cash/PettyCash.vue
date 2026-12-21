<template>
  <div id="page-user-view">
    <div id="user-data">
      <vx-card class="mb-base">
        <ValidationObserver ref="form">
          <form @keyup.enter="savePettCash()">
            <div class="vx-row">
              <div class="vx-col sm:w-1/1 w-full mt-4">
                <ValidationProvider
                  v-slot="{ errors }"
                  name="Karachi Petty Cash Amount"
                  rules="required"
                  vid="karachi_petty_cash"
                >
                  <vs-input
                    v-model="settings.karachi_petty_cash"
                    class="w-full"
                    label="Karachi Petty Cash Amount"
                  />
                  <span class="text-danger text-sm">{{
                    errors[0]
                  }}</span>
                </ValidationProvider>
              </div>
            </div>
            <div class="vx-row">
              <div class="vx-col sm:w-1/1 w-full mt-4">
                <ValidationProvider
                  v-slot="{ errors }"
                  name="Lahore Petty Cash Amount"
                  rules="required"
                  vid="lahore_petty_cash"
                >
                  <vs-input
                    v-model="settings.lahore_petty_cash"
                    class="w-full"
                    label="Lahore Petty Cash Amount"
                  />
                  <span class="text-danger text-sm">{{
                    errors[0]
                  }}</span>
                </ValidationProvider>
              </div>
            </div>
            <div class="vx-row">
              <div class="vx-col sm:w-1/1 w-full mt-4">
                <ValidationProvider
                  v-slot="{ errors }"
                  name="Islamabad Petty Cash Amount"
                  rules="required"
                  vid="islamabad_petty_cash"
                >
                  <vs-input
                    v-model="settings.islamabad_petty_cash"
                    class="w-full"
                    label="Islamabad Petty Cash Amount"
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
                    @click.prevent="savePettCash()"
                  >Save Petty Cash</vs-button>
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
      settings: {
        karachi_petty_cash: null,
        lahore_petty_cash: null,
        islamabad_petty_cash: null
      }
    }
  },
  mounted () {
    this.fetchPettyCashSettings()
  },
  methods: {
    savePettCash () {
      this.$vs.loading({
        scale: 0.9
      })
      this.$refs.form.validate().then(success => {
        if (!success) {
          this.$vs.loading.close()
          return
        }
        axios
          .post(route('admin.settings.update'), this.settings)
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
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
            this.$vs.loading.close()
          })
      })
    },
    fetchPettyCashSettings () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.settings.keys'), {
          params: {
            keys: [
              'karachi_petty_cash',
              'lahore_petty_cash',
              'islamabad_petty_cash'
            ]
          }
        })
        .then(resp => {
          this.settings = resp.data
        })
        .catch(error => {
          this.ToasterFailed(error.response.data.message)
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
