<template>
  <div class="vx-row">
    <div
      v-permission="'roles_edit_action'"
      class="vx-col sm:w-2/3 mt-4"
    >
      <vx-card>
        <vs-button
          style="display: inline-flex"
          icon-pack="feather"
          icon="icon-arrow-left"
          to="/admin/roles"
        >Back to roles</vs-button>

        <ValidationObserver ref="form">
          <form @keyup.enter="updateRole()">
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
                    label="Permission Name"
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
                    id="button-with-loading"
                    class="button-with-loading vs-con-loading__container"
                    @click.prevent="updateRole()"
                  >Update Role</vs-button>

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
      </vx-card>
    </div>
    <not-authorized v-permission:unless="'roles_edit_action'" />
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
      name: null,
      permissions: [],
      all_permissions: [],
      moudles : []
    }
  },
  mounted () {
    this.fetchRole()
    this.fetchPermissions()
  },

  methods: {
    updateRole () {
      this.$vs.loading({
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
          .put(route('admin.roles.update', this.$route.params.id), {
            name: this.name,
            permissions: this.permissions
          })
          .then(response => {
            if (response.data.status) {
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
            this.$vs.loading.close(
              '#button-with-loading > .con-vs-loading'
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
    fetchRole () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.roles.show', this.$route.params.id))
        .then(resp => {
          this.name = resp.data.name
          this.permissions = resp.data.permissions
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
