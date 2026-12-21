<template>
  <div id="page-user-view">
    <vs-alert color="danger" title="Agent Not Found" :active.sync="user_not_found">
      <span>Agent record with id: {{ $route.params.id }} not found. </span>
      <span>
        <span>Check </span
        ><router-link :to="{ name: 'admin-agents' }" class="text-inherit underline"
          >All Agents</router-link
        >
      </span>
    </vs-alert>

    <div id="user-data">
      <ValidationObserver ref="form">
        <form>
          <h3 class="text-center mb-8">Company Owner Details</h3>
          <div class="vx-row mt-8">
            <div class="vx-col md:w-1/5 w-full pl-4">
              <vs-avatar
                v-if="form.avatar"
                :src="'/storage/admin/' + form.avatar"
                size="110px"
                class="ml-8 mb-4"
                style="display: block; border: 2px solid"
              />
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <label class="mt-4"><b>Company Name</b></label>
              <div class="mb-4">{{ this.form.company_name }}</div>
              <label class="mt-4"><b>Agent Name</b></label>
              <div class="mb-4">{{ this.form.agent_name }}</div>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <label class="mt-4"><b>Agent Email</b></label>
              <div class="mb-4">{{ this.form.agent_email }}</div>
              <label class="mt-4"><b>Agent NIC</b></label>
              <div class="mb-4">{{ this.form.nic_number }}</div>
            </div>
          </div>

          <h3 class="text-center mt-4 mb-8">Other Details</h3>
          <div class="vx-row">
            <div class="vx-col md:w-1/5 w-full"></div>
            <div class="vx-col md:w-1/4 w-full">
              <label class="mt-4"><b>Office Category</b></label>
              <div class="mb-4">{{ this.form.category }}</div>
              <label class="mt-4"><b>Manager Phone</b></label>
              <div class="mb-4">{{ this.form.mobile }}</div>
              <label class="mt-4"><b>Secondary Contact number</b></label>
              <div class="mb-4">{{ this.form.secondary_contact_number }}</div>
            </div>
            <div class="vx-col md:w-1/4 w-full">
              <label class="mt-4"><b>Manager Name</b></label>
              <div class="mb-4">{{ this.form.manager_name }}</div>
              <label class="mt-4"><b>Company City</b></label>
              <div class="mb-4">{{ this.form.company_city }}</div>
              <label class="mt-4"><b>Address</b></label>
              <div class="mb-4">{{ this.form.address }}</div>
            </div>
            <div class="vx-col md:w-1/4 w-full">
              <label class="mt-4"><b>Manager Email</b></label>
              <div class="mb-4">{{ this.form.manager_email }}</div>
              <label class="mt-4"><b>Secondary Contact Person</b></label>
              <div class="mb-4">{{ this.form.secondary_contact_person }}</div>
            </div>
          </div>

          <h3 class="text-center mt-4 mb-8">Commission Account Details</h3>
          <div class="vx-row">
            <div class="vx-col md:w-1/5 w-full"></div>
            <div class="vx-col md:w-1/4 w-full">
              <label class="mt-4"><b>Bank Name</b></label>
              <div class="mb-4">{{ this.form.bank_name }}</div>
              <label class="mt-4"><b>Bank City</b></label>
              <div class="mb-4">{{ this.form.bank_city }}</div>
            </div>
            <div class="vx-col md:w-1/4 w-full">
              <label class="mt-4"><b>Account Title</b></label>
              <div class="mb-4">{{ this.form.account_title }}</div>
              <label class="mt-4"><b>Bank Address</b></label>
              <div class="mb-4">{{ this.form.bank_address }}</div>
            </div>
            <div class="vx-col md:w-1/4 w-full">
              <label class="mt-4"><b>Account Number</b></label>
              <div class="mb-4">{{ this.form.account_number }}</div>
            </div>
          </div>

          <h3 class="text-center mt-4 mb-8">
            Commission Corresponding Contact Person or Next Of Kin
          </h3>
          <div class="vx-row">
            <div class="vx-col md:w-1/5 w-full"></div>
            <div class="vx-col md:w-1/4 w-full">
              <label class="mt-4"><b>Name</b></label>
              <div class="mb-4">{{ this.form.name }}</div>
              <label class="mt-4"><b>Relation with Owner</b></label>
              <div class="mb-4">{{ this.form.relation }}</div>
            </div>
            <div class="vx-col md:w-1/4 w-full">
              <label class="mt-4"><b>Phone number</b></label>
              <div class="mb-4">{{ this.form.ofkin_mobile }}</div>
              <label class="mt-4"><b>Of kin NIC</b></label>
              <div class="mb-4">{{ this.form.ofkin_nic }}</div>
            </div>
            <div class="vx-col md:w-1/4 w-full">
              <label class="mt-4"><b>Email Address</b></label>
              <div class="mb-4">{{ this.form.email_address }}</div>
            </div>
          </div>
          <div></div>
        </form>
      </ValidationObserver>

      <!-- Permissions -->
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      user: null,
      user_not_found: false,
      form: {
        category: null,
        company_name: null,
        agent_name: null,
        agent_email: null,
        nic_number: null,
        manager_name: null,
        manager_email: null,
        mobile: null,
        secondary_contact_person: null,
        secondary_contact_number: null,
        company_city: null,
        address: null,
        bank_name: null,
        account_title: null,
        account_number: null,
        bank_city: null,
        bank_address: null,
        name: null,
        ofkin_mobile: null,
        email_address: null,
        relation: null,
        ofkin_nic: null,
        avatar: null,
        image_change: false,
        avatar: null,
        is_avatar_public: 1,
      },
    };
  },

  computed: {
    chipColor() {
      return (value) => {
        if (value === 1) return "success";
        else return "danger";
      };
    },
  },
  created() {
    this.getAgent();
  },
  methods: {
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Delete",
        text: `You are about to delete "${this.user.name}"`,
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },
    deleteRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .delete(route("admin.users.destroy", [this.user.id]))
        .then((resp) => {
          if (resp.data.status === true) {
            this.$router.push({ name: "admin-users" });
            this.showDeleteSuccess();
          } else {
            this.ToasterFailed("Something went wrong.");
          }
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          this.ToasterFailed(err.response.data.message);
        });
    },
    showDeleteSuccess() {
      this.$vs.notify({
        color: "success",
        title: "User Deleted",
        text: "The selected user was successfully deleted",
      });
    },
    ToasterFailed(message) {
      this.$vs.notify({
        title: "Failed",
        text: message,
        color: "danger",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-alert-circle",
      });
    },
    getAgent() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/getAgent/${this.$route.params.id}`)
        .then((response) => {
          this.form = response.data.data[0];
          console.log("resp", this.form);
        })
        .catch((err) => {
          if (err.response.status === 404) {
            this.user_not_found = true;
          }
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
  },
};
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
