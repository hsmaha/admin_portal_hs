<template>
  <div>
    <!-- <vs-button
            class="bg-primary-gradient w-full"
            icon-pack="feather"
            icon="icon-edit"
            @click="activePrompt = true"
            >Add New Location</vs-button
        > -->
    <vs-popup
      title="Update Location"
      :active.sync="activePrompt"
    >
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Name"
                rules="required"
                vid="name"
              >
                <vs-input
                  v-model="form.name"
                  class="w-full"
                  label="Name"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="Website Link"
                rules="required"
                vid="link"
              >
                <vs-input
                  v-model="form.url"
                  class="w-full"
                  label="Website Link"
                  type="url"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="Mobile 1"
                vid="mobile1"
                rules="numeric|required"
              >
                <vs-input
                  v-model="form.mobile1"
                  class="w-full mt-4"
                  label="Mobile 1"
                  type="number"
                  name="mobile1"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="Mobile 2"
                vid="mobile2"
                rules="numeric"
              >
                <vs-input
                  v-model="form.mobile2"
                  class="w-full mt-4"
                  label="Mobile 2"
                  type="number"
                  name="mobile2"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="Phone 1"
                vid="phone1"
                rules="numeric|required|max:20"
              >
                <vs-input
                  v-model="form.phone1"
                  class="w-full mt-4"
                  label="Phone 1"
                  type="number"
                  name="phone1"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="Phone 2"
                vid="phone"
                rules="numeric|max:20"
              >
                <vs-input
                  v-model="form.phone2"
                  class="w-full mt-4"
                  label="Phone 2"
                  type="number"
                  name="phone"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="Address"
                vid="address"
                rules="required|max:150"
              >
                <vs-input
                  v-model="form.address"
                  class="w-full mt-4"
                  label="Address"
                  type="text"
                  name="address"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="City"
                vid="city"
                rules="required|max:30"
              >
                <vs-input
                  v-model="form.city"
                  class="w-full mt-4"
                  label="City"
                  type="text"
                  name="city"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="Postal Code"
                vid="postal_code"
                rules="required|max:10"
              >
                <vs-input
                  v-model="form.postal_code"
                  class="w-full mt-4"
                  label="Postal Code"
                  type="text"
                  name="postal_code"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="Email"
                vid="email"
                rules="required|email|max:50"
              >
                <vs-input
                  v-model="form.email"
                  class="w-full mt-4"
                  label="Email"
                  type="email"
                  name="email"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="Latitude"
                vid="latitude"
                rules="required|max:30"
              >
                <vs-input
                  v-model="form.latitude"
                  class="w-full mt-4"
                  label="Latitude"
                  type="latitude"
                  name="latitude"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="Longitude"
                vid="longitude"
                rules="required|max:30"
              >
                <vs-input
                  v-model="form.longitude"
                  class="w-full mt-4"
                  label="Longitude"
                  type="longitude"
                  name="longitude"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Google Map Link"
                rules="required"
                vid="google_map_link"
              >
                <label class="text-sm">Google Map Link</label>
                <vs-textarea
                  v-model="form.google_map_link"
                  type="text"
                  class="w-full"
                  label="Google Map Link"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Openings"
                rules="required"
                vid="openings"
              >
                <label class="text-sm">Openings</label>
                <vs-textarea
                  v-model="form.openings"
                  type="text"
                  class="w-full"
                  label="Openings"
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
                  @click.prevent="saveLocation()"
                >Update Location</vs-button>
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
      locationId: null,
      form: {
        name: null,
        url: null,
        phone1: null,
        phone2: null,
        mobile1: null,
        mobile2: null,
        address: null,
        city: null,
        postal_code: null,
        email: null,
        latitude: null,
        longitude: null,
        google_map_link: null,
        openings: null
      }
    }
  },
  mounted () {
    this.$root.$on('edit-location', obj => {
      this.activePrompt = true
      this.locationId = obj.id
      this.fetchLocation()
    })
  },

  methods: {
    fetchLocation () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.locations.show', { id: this.locationId }))
        .then(response => {
          this.form = response.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    saveLocation () {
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
          .put(route('admin.locations.update', { id: this.locationId }), this.form)
          .then(response => {
            if (response.data.status) {
              this.ToasterSuccess(response.data.message)
              this.$vs.loading.close(
                '.button-with-loading > .con-vs-loading'
              )
              this.$emit('location-updated')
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
            this.$vs.loading.close(
              '.button-with-loading > .con-vs-loading'
            )
          })
      })
    },
    clearFields () {
      const self = this
      Object.keys(this.form).forEach(function (key, index) {
        self.form[key] = null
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
<style lang="scss">
.con-input-upload {
    height: 2.5rem;
    padding: 0px;
    margin: 0px;
    width: 100%;
}
.con-img-upload {
    padding: 0px;
    margin: 0px;
}
.vs-popup {
    width: 800px !important;
}
</style>
