<template>
  <div>
    <vs-button
      class="bg-primary-gradient mr-2 w-full"
      icon-pack="feather"
      icon="icon-edit"
      @click="activePrompt = true"
    >Add New Role</vs-button>
    <vs-popup
      title="Add New Role"
      :active.sync="activePrompt"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="saveRole()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Name"
                rules="required"
                vid="name"
              >
                <vs-input
                  v-model="name"
                  class="w-full"
                  label="Role Name"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="Permissions"
                vid="permissions"
                rules="required"
              >
                <div class="mt-4">
                  <label class="text-sm">Permissions</label>
                  <v-select
                    v-model="permissions"
                    multiple
                    label="name"
                    :close-on-select="false"
                    :options="all_permissions"
                    name="permissions"
                    :dir="$vs.rtl ? 'rtl' : 'ltr'"
                  />
                  <span class="text-danger text-sm">
                    {{ errors[0] }}
                  </span>
                </div>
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
                  @click.prevent="saveRole()"
                >Save Role</vs-button>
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
import vSelect from 'vue-select'
export default {
  components: {
    vSelect
  },
  data () {
    return {
      activePrompt: false,
      name: null,
      permissions: [],
      all_permissions: []
    }
  },
  mounted () {
    this.fetchPermissions()
  },

  methods: {
    saveRole () {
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
          .post(route('admin.roles.store'), {
            name: this.name,
            permissions: this.permissions
          })
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.$emit('rolesaved')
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
    fetchPermissions () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.permissions.index'))
        .then(response => {
          this.all_permissions = response.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    clearFields () {
      this.name = null
      this.permissions = []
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
