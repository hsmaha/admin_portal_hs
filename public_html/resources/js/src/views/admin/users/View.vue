<template>
  <div id="page-user-view">
    <vs-alert
      color="danger"
      title="User Not Found"
      :active.sync="user_not_found"
    >
      <span>User record with id: {{ $route.params.userId }} not found.
      </span>
      <span>
        <span>Check </span><router-link
          :to="{ name: 'admin-users' }"
          class="text-inherit underline"
        >All Users</router-link>
      </span>
    </vs-alert>

    <div
      v-if="user"
      id="user-data"
    >
      <vx-card
        title="Account"
        class="mb-base"
      >
        <!-- Avatar -->
        <div class="vx-row">
          <!-- Avatar Col -->
          <div
            id="avatar-col"
            class="vx-col"
          >
            <div class="img-container mb-4">
              <img
                :src="user.avatar"
                class="rounded w-full"
              >
            </div>
          </div>

          <!-- Information - Col 1 -->
          <div
            id="account-info-col-1"
            class="vx-col flex-1"
          >
            <table>
              <tr>
                <td class="font-semibold">
                  Name
                </td>
                <td>{{ user.name }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Sur Name
                </td>
                <td>{{ user.sur_name }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Father Name
                </td>
                <td>{{ user.father_name }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  HS Email Address
                </td>
                <td>{{ user.email }}</td>
              </tr>
            </table>
          </div>
          <div
            id="account-info-col-2"
            class="vx-col flex-1"
          >
            <table>
              <tr>
                <td class="font-semibold">
                  Status
                </td>
                <td>
                  <vs-chip
                    class="ag-grid-cell-chip"
                    :color="chipColor(user.status)"
                  >
                    <span>{{
                      user.status == 1
                        ? "Active"
                        : "Deactive"
                    }}</span>
                  </vs-chip>
                </td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Role
                </td>
                <td>{{ user.roles[0] ? user.roles[0].name : '-' }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Joining Date
                </td>
                <td>{{ user.joining_date }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Gender
                </td>
                <td>
                  {{ user.gender == 0 ? "Female" : "Male" }}
                </td>
              </tr>
            </table>
          </div>
          <!-- /Information - Col 2 -->
          <div
            id="account-manage-buttons"
            class="vx-col w-full flex"
          >
            <vs-button
              v-permission="'users_edit_action'"
              icon-pack="feather"
              icon="icon-edit"
              class="mr-4"
              :to="{
                name: 'admin-users-edit',
                params: { id: $route.params.id }
              }"
            >Edit</vs-button>
            <vs-button
              v-permission="'users_delete_action'"
              type="border"
              color="danger"
              icon-pack="feather"
              icon="icon-trash"
              @click="confirmDeleteRecord"
            >Delete</vs-button>
          </div>
        </div>
      </vx-card>

      <div class="vx-row">
        <div class="vx-col lg:w-1/2 w-full">
          <vx-card
            title="Personal Information"
            class="mb-base"
          >
            <table>
              <tr>
                <td class="font-semibold">
                  Gender
                </td>
                <td>
                  {{ user.gender == 0 ? "Female" : "Male" }}
                </td>
              </tr>
              <tr>
                <td class="font-semibold">
                  DOB
                </td>
                <td>{{ user.dob }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Address
                </td>
                <td>{{ user.address }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  City
                </td>
                <td>{{ user.city }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  NIC Number
                </td>
                <td>{{ user.nic_number }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Personal Email
                </td>
                <td>{{ user.personal_email }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Personal Number
                </td>
                <td>{{ user.personal_mobile }}</td>
              </tr>
            </table>
          </vx-card>
        </div>
        <div class="vx-col lg:w-1/2 w-full">
          <vx-card
            title="Additional Information"
            class="mb-base"
          >
            <table>
              <tr>
                <td class="font-semibold">
                  HS Mobile Number
                </td>
                <td>{{ user.hs_mobile }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Highest Education
                </td>
                <td>{{ user.education }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Area of Expertise
                </td>
                <td><template v-for="expertise in user.expertise">
                  {{ expertise }},
                </template></td>
              </tr>
              <tr>
                <td class="font-semibold">
                  HS Designation
                </td>
                <td>{{ user.designation }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Countries Expertise
                </td>
                <td><template v-for="country_expertise in user.countries_expertise">
                  {{ country_expertise }},
                </template></td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Counseling Experience
                </td>
                <td>{{ user.counseling_experience }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Study Abroad Experience
                </td>
                <td>{{ user.abroad_experience }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  HS Experience
                </td>
                <td>{{ user.hs_consultants_experience }}</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  HS Joining Date
                </td>
                <td>{{ user.joining_date }}</td>
              </tr>
            </table>
          </vx-card>
        </div>
      </div>

      <!-- Permissions -->
      <vx-card>
        <div class="vx-row">
          <div class="vx-col w-full">
            <div class="flex items-end px-3">
              <feather-icon
                svg-classes="w-6 h-6"
                icon="LockIcon"
                class="mr-2"
              />
              <span class="font-medium text-lg leading-none">Permissions</span>
            </div>
            <div class="block overflow-x-auto">
              <table class="w-full permissions-table">
                <tr
                  v-for="(val, name) in user.permissions"
                  :key="name"
                >
                  <td class="px-3 py-2">
                    {{ val.name }}
                  </td>
                </tr>
              </table>
            </div>
            <vs-divider />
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
      user: null,
      user_not_found: false
    }
  },

  computed: {
    chipColor () {
      return value => {
        if (value === 1) return 'success'
        else return 'danger'
      }
    }
  },
  created () {
    this.getUser()
  },
  methods: {
    confirmDeleteRecord () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Delete',
        text: `You are about to delete "${this.user.name}"`,
        accept: this.deleteRecord,
        acceptText: 'Delete'
      })
    },
    deleteRecord () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .delete(route('admin.users.destroy', [this.user.id]))
        .then(resp => {
          if (resp.data.status === true) {
            this.$router.push({ name: 'admin-users' })
            this.showDeleteSuccess()
          } else {
            this.ToasterFailed('Something went wrong.')
          }
          this.$vs.loading.close()
        })
        .catch(err => {
          this.$vs.loading.close()
          this.ToasterFailed(err.response.data.message)
        })
    },
    showDeleteSuccess () {
      this.$vs.notify({
        color: 'success',
        title: 'User Deleted',
        text: 'The selected user was successfully deleted'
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
    },
    getUser () {
      this.$vs.loading({
        scale: 0.9
      })
      const userId = this.$route.params.id
      axios
        .get(route('admin.users.show', [userId]))
        .then(response => {
          this.user = response.data
        })
        .catch(err => {
          if (err.response.status === 404) {
            this.user_not_found = true
                        
          }
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    }
  }
}
</script>

<style lang="scss">
#avatar-col {
    width: 10rem;
}

#page-user-view {
    table {
        td {
            vertical-align: top;
            min-width: 240px;
            padding-bottom: 0.8rem;
            word-break: break-all;
        }

        &:not(.permissions-table) {
            td {
                @media screen and (max-width: 370px) {
                    display: block;
                }
            }
        }
    }
}

@media screen and (min-width: 1201px) and (max-width: 1211px),
    only screen and (min-width: 636px) and (max-width: 991px) {
    #account-info-col-1 {
        width: calc(100% - 12rem) !important;
    }
}
</style>
<style lang="scss" scpoped>
.ag-grid-cell-chip {
    &.vs-chip-success {
        background: rgba(var(--vs-success), 0.15);
        color: rgba(var(--vs-success), 1) !important;
        font-weight: 500;
    }
    &.vs-chip-warning {
        background: rgba(var(--vs-warning), 0.15);
        color: rgba(var(--vs-warning), 1) !important;
        font-weight: 500;
    }
    &.vs-chip-danger {
        background: rgba(var(--vs-danger), 0.15);
        color: rgba(var(--vs-danger), 1) !important;
        font-weight: 500;
    }
}
</style>
