<template>
  <div>
    <vs-button
      color="primary"
      icon-pack="feather"
      icon="icon-plus"
      icon-after
      @click="activePrompt = true"
      >ADD NEW ENQUIRY</vs-button
    >
    <vs-popup title="ADD NEW ENQUIRY" :active.sync="activePrompt">
      <form-wizard
        ref="formWizard"
        color="rgba(var(--vs-primary), 1)"
        error-color="rgba(var(--vs-danger), 1)"
        :title="null"
        :subtitle="null"
        step-size="sm"
        finish-button-text="Submit"
        @on-complete="saveEnquiry"
      >
        <tab-content title="Lead Information" :before-change="validateStep1">
          <ValidationObserver ref="form1">
            <form data-vv-scope="step-1">
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <label class="text-danger">Is This an Agent Enquiry?</label>
                  <vs-switch
                    v-model="enquiry.is_agent_enquiry"
                    icon-pack="feather"
                    class="mt-3"
                    vs-icon-on="icon-check-circle"
                    vs-icon-off="icon-slash"
                    @input="agentToggle"
                  >
                    <span slot="on">YES</span>
                    <span slot="off">NO</span>
                  </vs-switch>
                </div>
              </div>
              <div v-if="agentDetails" class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Select Agent"
                    rules="required"
                    vid="enquiry.agent_details"
                  >
                    <vs-select
                      v-model="enquiry.agent_id"
                      class="w-full select-large"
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
                  <!-- <ValidationProvider
                    v-slot="{ errors }"
                    name="Agent Details"
                    vid="enquiry.agent_details"
                    rules="required"
                  >
                    <vs-input
                      v-model="enquiry.agent_details"
                      class="w-full"
                      label="Agent Details"
                      type="agent_details"
                      name="agent_details"
                    />
                    <span class="text-danger text-sm">
                      {{ errors[0] }}
                    </span>
                  </ValidationProvider> -->
                </div>
              </div>
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="First Name"
                    vid="enquiry.first_name"
                    rules="required"
                  >
                    <vs-input
                      v-model="enquiry.first_name"
                      class="w-full"
                      label="First Name"
                      name="first_name"
                    />
                    <span class="text-danger text-sm">
                      {{ errors[0] }}
                    </span>
                  </ValidationProvider>
                </div>
              </div>
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Last Name"
                    vid="enquiry.last_name"
                    rules="required"
                  >
                    <vs-input
                      v-model="enquiry.last_name"
                      class="w-full"
                      label="Last Name"
                      name="last_name"
                    />
                    <span class="text-danger text-sm">
                      {{ errors[0] }}
                    </span>
                  </ValidationProvider>
                </div>
              </div>
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Mobile Number"
                    vid="enquiry.mobile_number"
                    rules="numeric|required"
                  >
                    <vs-input
                      v-model="enquiry.mobile_number"
                      class="w-full"
                      label="Mobile Number"
                      name="mobile_number"
                    />
                    <span class="text-danger text-sm">
                      {{ errors[0] }}
                    </span>
                  </ValidationProvider>
                </div>
              </div>
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Email Address"
                    vid="enquiry.email"
                    rules="email"
                  >
                    <vs-input
                      v-model="enquiry.email"
                      class="w-full"
                      label="Email Address"
                      type="email"
                      name="email"
                    />
                    <span class="text-danger text-sm">
                      {{ errors[0] }}
                    </span>
                  </ValidationProvider>
                </div>
              </div>

              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Select Region"
                    vid="enquiry.province_id"
                    rules="required"
                  >
                    <vs-select
                      v-model="enquiry.province_id"
                      class="w-full select-large"
                      placeholder="Select Region"
                      autocomplete
                    >
                      <vs-select-item
                        v-for="(province, index) in provinces"
                        :key="index"
                        :value="province.id"
                        :text="province.name"
                        class="w-full"
                      />
                    </vs-select>
                    <span class="text-danger text-sm">
                      {{ errors[0] }}
                    </span>
                  </ValidationProvider>
                </div>
              </div>
              <div class="vx-row" v-if="enquiry.province_id == 3">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Select Branch"
                    vid="branch"
                    rules="required"
                  >
                    <vs-select
                      v-model="enquiry.branch_id"
                      class="w-full select-large"
                      placeholder="Select Branch"
                      autocomplete
                    >
                      <vs-select-item
                        v-for="(branch, index) in branches"
                        :key="index"
                        :value="branch.id"
                        :text="branch.name"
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
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Select Counselor"
                    rules="required"
                    vid="enquiry.user_id"
                  >
                    <vs-select
                      v-model="enquiry.user_id"
                      class="w-full select-large"
                      placeholder="Select Counselor"
                      autocomplete
                    >
                      <vs-select-item
                        v-for="(counselor, index) in counselors"
                        :key="index"
                        :value="counselor.id"
                        :text="counselor.name"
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
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Social Source"
                    vid="enquiry.social_source"
                    rules="required"
                  >
                    <vs-select
                      v-model="enquiry.social_source"
                      class="w-full select-large"
                      placeholder="Select Social Source"
                      autocomplete
                    >
                      <vs-select-item
                        v-for="(social_source, index) in SocialSources"
                        :key="index"
                        :value="social_source"
                        :text="social_source"
                        class="w-full"
                      />
                    </vs-select>
                    <span class="text-danger text-sm">
                      {{ errors[0] }}
                    </span>
                  </ValidationProvider>
                </div>
              </div>
            </form>
          </ValidationObserver>
        </tab-content>
        <tab-content
          v-if="targetForm == 'false' || enquiry.social_source != 'Visit Visa'"
          title="Target Information"
          class="mb-5"
          :before-change="validateStep2"
        >
          <ValidationObserver ref="form2">
            <form data-vv-scope="step-2">
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Intake Year"
                    rules="required"
                    vid="target.intake_year"
                  >
                    <vs-select
                      v-model="target.intake_year"
                      class="w-full select-large"
                      placeholder="Select Intake Year"
                      autocomplete
                    >
                      <vs-select-item
                        v-for="(intakeYear, index) in intakeYears"
                        :key="index"
                        :value="intakeYear"
                        :text="intakeYear"
                        class="w-full"
                      />
                    </vs-select>
                    <span class="text-danger text-sm">{{ errors[0] }}</span>
                  </ValidationProvider>
                </div>
              </div>
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Target Name"
                    rules="required"
                    vid="target.target_id"
                  >
                    <v-select
                      v-model="target.target_id"
                      class="w-full"
                      placeholder="Select Target Name"
                      label-placeholder="Select Target Name"
                      :clearable="false"
                      :options="targets"
                      label="title"
                      :reduce="(target) => target.id"
                    />

                    <span class="text-danger text-sm">{{ errors[0] }}</span>
                  </ValidationProvider>
                </div>
              </div>
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Intake Month"
                    rules="required"
                    vid="target.intake_month"
                  >
                    <vs-select
                      v-model="target.intake_month"
                      class="w-full select-large"
                      placeholder="Select Intake Month"
                      autocomplete
                    >
                      <vs-select-item
                        v-for="(intakeMonth, key) in intakeMonths"
                        :key="key"
                        :value="intakeMonth.id"
                        :text="intakeMonth.name"
                        class="w-full"
                      />
                    </vs-select>
                    <span class="text-danger text-sm">{{ errors[0] }}</span>
                  </ValidationProvider>
                </div>
              </div>
            </form>
          </ValidationObserver>
        </tab-content>
      </form-wizard>
    </vs-popup>
  </div>
</template>
<script>
import { FormWizard, TabContent } from "vue-form-wizard";
import "vue-form-wizard/dist/vue-form-wizard.min.css";
import { SocialSources } from "../../includes/SocialSources.js";
import { targetMonths } from "../../includes/targetMonths.js";
import vSelect from "vue-select";

export default {
  components: {
    FormWizard,
    TabContent,
    vSelect,
  },
  data() {
    return {
      intakeMonths: [],
      months: targetMonths,
      agents: [],
      targets: [],
      provinces: [],
      activeTarget: null,
      SocialSources,
      allCounselors: [],
      counselors: [],
      agentDetails: false,
      targetForm: false,
      activePrompt: false,
      enquiry: {
        first_name: null,
        last_name: null,
        mobile_number: null,
        email: null,
        agent_id: null,
        agent_details: null,
        province_id: null,
        social_source: null,
        user_id: null,
        is_agent_enquiry: false,
        branch_id: null,
      },
      branches: [
        { id: 4, name: "Gulshan Branch" },
        { id: 3, name: "DHA Branch" },
      ],
      target: {
        intake_year: "",
        target_id: "",
        intake_month: "",
      },
    };
  },
  watch: {
    isTargetActive(val) {
      this.activePrompt = val;
    },
    activePrompt() {
      if (this.activePrompt) {
        this.fetchCounselors();
        this.fetchProvinces();
        this.fetchAgent();
      }
    },
    "enquiry.province_id"(newValue, oldValue) {
      console.log(`Province ID changed from ${oldValue} to ${newValue}`);
      this.counselors = this.filterCounselorsByBranch(newValue);
      this.enquiry.branch_id = newValue;
    },
    "enquiry.branch_id"(newVal) {
      this.counselors = this.filterCounselorsByBranch(newVal);
    },
    "target.target_id"(targetId) {
      if ((this.targets.length > 0) & (targetId > 0)) {
        const activeTarget = this.findById(this.targets, targetId);
        this.target.intake_month = null;
        this.generateMonths(activeTarget);
      }
    },
    "target.intake_year"(intakeYear) {
      if (intakeYear) {
        this.target.target_id = null;
        this.targetFetch(intakeYear);
      }
    },
    "enquiry.social_source"(value_social) {
      console.log("value_social", value_social);
      console.log("social", this.enquiry.social_source);
      if (value_social == "Visit Visa") {
        this.target.intake_year = 0;
        this.target.target_id = "none";
        this.target.intake_month = 0;
      }
    },
  },
  computed: {
    intakeYears() {
      var years = [];
      var startYear = new Date().getFullYear() - 2;
      for (let i = startYear; i < startYear + 10; i++) {
        years.push(i);
      }
      return years;
    },
  },
  methods: {
    fetchCounselors() {
      axios
        .get(`/api/admin/getCounselorList`)
        .then((response) => {
          this.allCounselors = response.data.data;
          this.$store.commit("setUserList", this.allCounselors);
        })
        .catch((err) => {
          this.ToasterFailed(err);
        });
    },
    filterCounselorsByBranch(branchId) {
      return this.allCounselors.filter((counselor) => {
        const raw = String(counselor.branch_id).replace(/['"]/g, "");
        const ids = raw.split(",").map((id) => Number(id.trim()));
        return ids.includes(Number(branchId));
      });
    },
    generateMonths(target) {
      const startMonthIndex = new Date(target.start_month).getMonth();
      const endMonthIndex = new Date(target.end_month).getMonth();
      this.intakeMonths = this.monthsArray(startMonthIndex, endMonthIndex);
      console.log(this.intakeMonths);
    },
    fetchProvinces() {
      axios
        .get(route("admin.provinces"))
        .then((response) => {
          this.provinces = response.data;
        })
        .finally(() => {});
    },
    agentToggle(boolean) {
      this.agentDetails = boolean;
      this.targetForm = boolean;
      if (boolean === true) {
        this.enquiry.user_id = 34;
      } else if (boolean === false && this.enquiry.user_id == 34) {
        this.enquiry.user_id = null;
      }
    },
    monthsArray(startMonthIndex, endMonthIndex) {
      const monthsArr = [];
      for (let index = startMonthIndex; index <= endMonthIndex; index++) {
        monthsArr.push(this.findById(this.months, index));
      }
      return monthsArr;
    },
    fetchAgent() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/allAgents`)
        .then((response) => {
          console.log("agents", response.data.data);
          this.agents = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },

    findById(source, id) {
      for (let i = 0; i < source.length; i++) {
        if (source[i].id === id) {
          return source[i];
        }
      }
      throw `Couldn't find object with id: ${id}`;
    },
    targetFetch(year) {
      if (!this.enquiry.province_id) {
        this.ToasterFailed("Enquiry Regions is not valid, please update enquiry region.");
        return;
      }
      this.targets = [];
      axios
        .get(route("admin.target.fetch", [this.enquiry.province_id, year]))
        .then((response) => {
          this.targets = response.data;
        })
        .catch((err) => {
          if (err.response.status === 404) {
            this.ToasterFailed("Target not found.");
          }
        })
        .finally(() => {});
    },
    validateStep1() {
      // return true;
      return new Promise((resolve, reject) => {
        this.$refs.form1.validate().then((result) => {
          if (result) {
            if (!this.enquiry.is_agent_enquiry) {
              // this.targetFetch(this.enquiry.targetDetails.intake_year);
            }
            resolve(true);
          } else {
            reject("correct all values");
          }
        });
      });
    },
    validateStep2() {
      return new Promise((resolve, reject) => {
        this.$refs.form2.validate().then((result) => {
          if (result) {
            resolve(true);
          } else {
            reject("correct all values");
          }
        });
      });
    },
    // saveEnquiry() {
    //   console.log("tetsy", this.agents);
    //   this.agents.map((i) => {
    //     if (i.ag_id == this.enquiry.agent_id) {
    //       this.enquiry.agent_details = i.agent_name;
    //       return this.enquiry.agent_details;
    //     }
    //   });
    //   console.log("det", this.enquiry.agent_details);
    //   console.log("tetsy name", this.enquiry.agent_id);
    // },
    saveEnquiry() {
      this.$vs.loading({
        scale: 0.9,
      });
      let targetObj = {};
      let formData = {};
      if (this.enquiry.is_agent_enquiry) {
        console.log("tetsy", this.agents);
        this.agents.map((i) => {
          if (i.ag_id == this.enquiry.agent_id) {
            this.enquiry.agent_details = i.agent_name;
            return this.enquiry.agent_details;
          }
        });
      } else {
        targetObj = {
          ...this.target,
        };
      }
      formData = { target: targetObj, enquiry: this.enquiry };
      axios
        .post(route("admin.target-enquiry.store"), formData)
        .then((response) => {
          if (response.data.status === true) {
            this.ToasterSuccess(response.data.message);
            this.$emit("target-enquiry-added");
            this.activePrompt = false;
            this.resetForm();
            this.$refs.formWizard.prevTab();
            this.$refs.formWizard.reset();
          } else {
            this.ToasterFailed("Something went wrong.");
          }
        })
        .catch((error) => {
          if (error.response.status === 422) {
            this.$refs.form1.setErrors(error.response.data.errors);
            this.$refs.form2.setErrors(error.response.data.errors);
          }
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    resetForm() {
      Object.keys(this.enquiry).forEach((key, index) => {
        this.enquiry[key] = null;
      });
      Object.keys(this.target).forEach((key, index) => {
        this.target[key] = null;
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
