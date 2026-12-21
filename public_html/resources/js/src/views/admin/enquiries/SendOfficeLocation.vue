<template>
  <div>
    <vs-button
      color="primary"
      type="flat"
      icon-pack="feather"
      icon="icon-send"
      icon-after
      @click="activePrompt = true"
    >SEND ADDRESS</vs-button>
    <vs-popup
      title="SEND OFFICE LOCATION"
      :active.sync="activePrompt"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="sendOfficeAddress()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Office Location"
                rules="required"
                vid="address"
              >
                <vs-select
                  v-model="form.location_id"
                  class="w-full select-large"
                  label="Select Office Location"
                  placeholder="Select Office Location"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(location, index) in locations"
                    :key="index"
                    :value="location.id"
                    :text="location.name"
                    class="w-full"
                  />
                </vs-select>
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
                  @click.prevent="sendOfficeAddress()"
                >Send Address</vs-button>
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
  components: {},
  data () {
    return {
      activePrompt: false,
      locations: [],
      form: {
        location_id: null,
        enquiry_id: this.$route.params.id
      }
    }
  },
  mounted () {
    this.fetchLocations()
  },
  methods: {
    sendOfficeAddress () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .post(route('admin.sendofficeaddress'), {
          enquiry_id: this.$route.params.id,
          location_id: this.form.location_id
        })
        .then(response => {
          if (response.data.status === true) {
            this.$emit('address-sent')
            this.ToasterSuccess(response.data.message)
          } else {
            this.ToasterFailed(response.data.message)
          }
        })
        .catch(error => {
          this.ToasterFailed(error.response.data.message)
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    clearFields () {
      this.country_id = null
      this.budget = null
      this.bank_statment = null
      this.ielts_score = null
      this.source_of_income = null
    },
    fetchLocations () {
      this.$vs.loading({
        scale: 0.9
      })
      axios.get(route('admin.locations.index')).then(response => {
        this.locations = response.data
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
