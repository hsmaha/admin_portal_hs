<template>
  <div>
    <vs-button @click="slipPrompt = true">Add New Audit</vs-button>
    <vs-popup title="Add New Audit" :active.sync="slipPrompt" @close="close()">
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Post Title"
                rules="required"
                vid="postTitle"
              >
                <vs-input v-model="postTitle" class="w-full" label="Enter Post Title" />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <table>
                <thead>
                  <tr>
                    <th>Sno.</th>
                    <th>User</th>
                    <th>Reaction</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(user, index) in users" :key="index">
                    <td>
                      {{ index + 1 }}
                    </td>
                    <td>
                      {{ user.name }}
                    </td>
                    <td>
                      <ValidationProvider
                        v-slot="{ errors }"
                        name="Select Reaction"
                        rules="required"
                        vid="userReaction"
                      >
                        <input type="radio" id="No" value="0" v-model="user.reaction" />
                        <label for="No">No</label>

                        <input type="radio" id="Yes" value="1" v-model="user.reaction" />
                        <label for="Yes">Yes</label>
                        <p class="text-danger text-sm">{{ errors[0] }}</p>
                      </ValidationProvider>
                    </td>
                    <!-- Add more cells as needed -->
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <div class="ml-auto float-right">
                  <vs-button id="button-with-loading" class="mt-2" @click="AddsocialAudit"
                    >Submit</vs-button
                  >
                </div>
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
  data() {
    return {
      slipPrompt: false,
      users: [],
      reaction: 0,
      postTitle: "",
    };
  },
  mounted() {
    const namesToDiscard = ["Humail", "Agent", "Mohsin", "Admin", "Manal"];
    this.users = this.$store.state.activeCounselors.filter((counselor) => {
      return !namesToDiscard.includes(counselor.name);
    });
    console.log("Active users", this.users);
  },
  methods: {
    AddsocialAudit() {
      const userData = this.users.map(({ name, reaction, email, id }) => ({
        name,
        reaction,
        email,
        id,
      }));
      console.log("geteget", userData);
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }
        // console.log(this.users);
        this.$vs.loading({
          scale: 0.9,
        });
        axios
          .post(`/api/admin/createAudit`, {
            title: this.postTitle,
            userData: userData,
          })
          .then((response) => {
            console.log("social response", response.data);
            if (response.data.status == 200) {
              this.slipPrompt = false;
              this.ToasterSuccess(response.data.message);
              this.postTitle = "";
              this.users.forEach((user) => {
                user.reaction = "";
              });
              this.$root.$emit("expense");
            } else {
              this.ToasterFailed("Something Went Wrong");
            }
          })
          .catch((err) => {
            this.ToasterFailed(err);
          })
          .finally(() => {
            this.$vs.loading.close();
          });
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

//   const tdElements = this.$el.querySelectorAll("tbody td");

//   // Extract and log the text content of each <td> element
//   tdElements.forEach((td) => {
//     console.log(td.textContent.trim());
//   });
</script>
<style>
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
