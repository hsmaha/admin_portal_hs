<template>
  <div>
    <button class="payButton" @click="ViewDetails()">
      <a class="text-white" href="javascript:void(0)">View</a>
    </button>
    <vs-popup title="View Reaction Details" :active.sync="ViewPrompt">
      <div class="vx-row">
        <div class="vx-col w-full">
          <table class="table">
            <thead>
              <tr>
                <th>Sno.</th>
                <th>Post</th>
                <th>Reactions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(user, index) in UserpostData" :key="index">
                <td>
                  {{ index + 1 }}
                </td>
                <td>{{ user.title }}</td>
                <td>{{ user[Username] == 1 ? "Yes" : "No" }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="vx-row">
        <div class="vx-col w-full">
          <div class="mt-8 flex flex-wrap items-center justify-end">
            <div class="ml-auto float-right">
              <vs-button id="button-with-loading" class="mt-2" @click="EmailSocialAudit"
                >Email</vs-button
              >
            </div>
          </div>
        </div>
      </div>
    </vs-popup>
  </div>
</template>
<script>
export default {
  name: "CellRendererView",
  components: {},
  data() {
    return {
      ViewPrompt: false,
      UserpostData: [],
      Username: "",
    };
  },
  methods: {
    EmailSocialAudit() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/socialAuditUser`, {
          name: this.params.data.name,
          email: this.params.data.email,
        })
        .then((response) => {
          console.log("email social audit", response);
          if (response.data.status == 200) {
            this.ToasterSuccess(response.data.message);
          }
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    ViewDetails() {
      this.Username = this.params.data.name;
      this.ViewPrompt = true;
      console.log("audit params", this.params);
      this.ViewAllReaction();
    },

    ViewAllReaction() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/getsocialAuditUser/${this.params.data.name}`)
        .then((response) => {
          console.log("get user Audit", response);
          this.UserpostData = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    ToasterSuccess(message) {
      this.$vs.notify({
        title: "Success",
        text: message,
        color: "success",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-check-circle",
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
  },
};
</script>
<style>
.payButton {
  padding: 0.3rem 2rem !important;
  background-color: #7367f0;
  border-radius: 10%;
  border: none;
}
.afont {
  color: white !important;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}

table,
th,
td {
  border: 1px solid black;
}

th,
td {
  padding: 10px;
  text-align: left;
}
</style>
