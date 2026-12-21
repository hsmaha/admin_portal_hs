<template>
  <div>
    <vs-button
      color="primary"
      type="flat"
      icon-pack="feather"
      icon="icon-plus"
      icon-after
      @click="activePrompt = true"
    >CHANGE STATUS</vs-button>
    <vs-popup
      title="CHANGE STATUS"
      :active.sync="activePrompt"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="changeStatus()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Status"
                vid="form.status"
                rules="required"
              >
                <vs-select
                  v-model="form.status"
                  class="w-full select-large"
                  label="Select Status"
                  placeholder="Select Status"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(status, index) in statuses"
                    :key="index"
                    :value="status"
                    :text="status"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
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
                  @click.prevent="changeStatus()"
                >Change Status</vs-button>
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
  props: ['enquiryStatus'],
  data () {
    return {
      activePrompt: false,
      statuses: [
        'Open',
        'Follow Up',
        'Important',
        'Not Attend Call',
        'Mobile Off',
        'Most Urgent',
        'No Response',
        'Future Student',
        'Visited',
        '2nd Follow Up',
        '3rd Follow Up',
        '4th Follow Up',
        'Closed'
      ],
      form: {
        status: null,
        enquiry_id: this.$route.params.id
      }
    }
  },
  mounted () {
    this.form.status = this.enquiryStatus
  },
  methods: {
    changeStatus () {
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
          .post(route('admin.enquiry.status'), this.form)
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.$emit('status_changed')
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
