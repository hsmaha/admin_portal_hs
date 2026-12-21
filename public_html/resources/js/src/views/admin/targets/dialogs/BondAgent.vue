<template>
  <div>
    <vs-button
      color="primary"
      type="flat"
      icon-pack="feather"
      icon="icon-pencil"
      icon-after
      @click="activePrompt = true"
      >BOND AGENT +</vs-button
    >
    <vs-popup title="BOND AGENT" :active.sync="activePrompt">
      <div class="vx-row">
        <div class="vx-col sm:w-1/1 w-full mt-4">
          <ValidationProvider
            v-slot="{ errors }"
            name="Select Agent"
            vid="Select Agent"
            rules="required"
          >
            <vs-select
              v-model="SelectUser"
              class="w-full"
              placeholder="Select Agent"
              autocomplete
            >
              <vs-select-item
                v-for="(agent, index) in agents"
                :key="index"
                :value="agent.ag_id"
                :text="
                  agent.company_name +
                  ' | ' +
                  agent.manager_name +
                  ' - ' +
                  agent.company_city +
                  (agent.branch_add ? ' - ' + agent.branch_add : '')
                "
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
          <div class="mt-8 flex flex-wrap items-center justify-end">
            <vs-button
              id="button-with-loading"
              class="ml-auto mt-2 float-right"
              @click="BondAgent()"
              >Add agent</vs-button
            >
          </div>
        </div>
      </div>
    </vs-popup>
  </div>
</template>
<script>
import "vue-form-wizard/dist/vue-form-wizard.min.css";

export default {
  props: ["enquiryDetails", "targetDetails"],
  data() {
    return {
      activePrompt: false,
      enquiry: {},
      agents: [],
      SelectUser: null,
      e_id: null,
    };
  },
  watch: {
    activePrompt() {
      if (this.activePrompt) {
        this.fetchAgent();
        this.enquiry = this.enquiryDetails;
        this.e_id = this.enquiryDetails.id;
        console.log("ad_idd", this.e_id);
        console.log("yess", this.enquiry);
      }
    },
  },
  methods: {
    fetchAgent() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/allAgents`)
        .then((response) => {
          console.log("agents", response.data.data);
          this.agents = response.data.data;
          console.log("enquiryy", this.enquiry);
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    BondAgent() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/bondAgent`, {
          id: this.e_id,
          uid: this.SelectUser,
        })
        .then((response) => {
          console.log("bond", response);
          //   this.agents = response.data.data;
          if (response.data.status == 200) {
            this.ToasterSuccess(response.data.message);
            this.activePrompt = false;
            this.$emit("bond-agent");
          } else {
            this.ToasterFailed("Something went wrong!");
          }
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

<style lang="scss">
.vs-switch {
  width: 60px !important;
}
</style>
