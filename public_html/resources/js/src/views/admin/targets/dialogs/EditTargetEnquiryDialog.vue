<template>
  <div>
    <vs-button
      color="primary"
      type="flat"
      icon-pack="feather"
      icon="icon-pencil"
      icon-after
      @click="activePrompt = true"
      >EDIT ENQUIRY INOFRMATION</vs-button
    >
    <vs-popup title="EDIT ENQUIRY INOFRMATION" :active.sync="activePrompt">
      <form-wizard
        ref="formWizard"
        color="rgba(var(--vs-primary), 1)"
        error-color="rgba(var(--vs-danger), 1)"
        :title="null"
        :subtitle="null"
        step-size="sm"
        finish-button-text="Submit"
        @on-complete="updateEnquiry"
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
              <div v-if="agentDetails" class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Agent Details"
                    vid="enquiry.agent_details"
                    :rules="{ required: agentDetails }"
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
                      label="Select Region"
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

              <div class="vx-row" v-permission="'permit_assign_counselor'">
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
                      label="Select Counselor"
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
                <div class="vx-col sm:w-1/1 w-full mt-2">
                  <vs-select
                    v-model="enquiry.study_destination"
                    class="w-full select-large"
                    label="Select study destination"
                    placeholder="Select study destination"
                    autocomplete
                  >
                    <vs-select-item
                      v-for="(country, index) in countries"
                      :key="index"
                      :value="country.name"
                      :text="country.name"
                      class="w-full"
                    />
                  </vs-select>
                </div>
              </div>
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <vs-select
                    v-model="enquiry.source_of_visit"
                    class="w-full select-large"
                    label="Select Source of Visit"
                    placeholder="Select Source of Visit"
                    autocomplete
                  >
                    <vs-select-item
                      v-for="(source, index) in sources"
                      :key="index"
                      :value="source"
                      :text="source"
                      class="w-full"
                    />
                  </vs-select>
                </div>
              </div>
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-2">
                  <vs-select
                    v-model="enquiry.study_sponsor"
                    class="w-full select-large"
                    label="Select Sponsor"
                    placeholder="Select Sponsor"
                    autocomplete
                  >
                    <vs-select-item
                      v-for="(study_sponsor, index) in sponsors"
                      :key="index"
                      :value="study_sponsor"
                      :text="study_sponsor"
                      class="w-full"
                    />
                  </vs-select>
                </div>
              </div>
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-2">
                  <vs-select
                    v-model="enquiry.year_completion"
                    class="w-full select-large"
                    label="Select Year Completion"
                    placeholder="Select Year Completion"
                    autocomplete
                  >
                    <vs-select-item
                      v-for="(year, index) in years"
                      :key="index"
                      :value="year"
                      :text="year"
                      class="w-full"
                    />
                  </vs-select>
                </div>
              </div>
              <div class="vx-row mt-5">
                <div class="vx-col md:w-1/1 w-full">
                  <label class="vs-input--label mb-4" style="display: block"
                    >Have you done IELTS?</label
                  >
                  <vs-radio
                    v-model="enquiry.is_done_ielts"
                    vs-name="is_done_ielts"
                    vs-value="Yes"
                    >Yes</vs-radio
                  >
                  <vs-radio
                    v-model="enquiry.is_done_ielts"
                    vs-name="is_done_ielts"
                    vs-value="No"
                    >No</vs-radio
                  >
                </div>
              </div>
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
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
                </div>
              </div>
            </form>
          </ValidationObserver>
        </tab-content>
        <tab-content
          v-if="!targetForm"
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
import { sponsors } from "../../includes/Sponsors.js";
import { sources } from "../../includes/Sources.js";
import vSelect from "vue-select";

export default {
  components: {
    FormWizard,
    TabContent,
    vSelect,
  },
  props: ["enquiryDetails", "targetDetails"],
  data() {
    return {
      sources,
      sponsors,
      intakeMonths: [],
      months: targetMonths,
      years: [],
      targets: [],
      provinces: [],
      countries: [],
      activeTarget: null,
      SocialSources,
      counselors: [],
      agentDetails: false,
      targetForm: false,
      activePrompt: false,
      target: {
        intake_year: null,
        intake_month: null,
        target_id: null,
      },
      enquiry: {},
    };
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
  watch: {
    "target.target_id"(targetId) {
      if (this.targets.length > 0 && targetId > 0) {
        const activeTarget = this.findById(this.targets, targetId);
        this.target.intake_month = null;
        this.generateMonths(activeTarget);
      }
    },
    "enquiry.is_agent_enquiry"(val) {
      this.agentToggle(val);
    },
    "target.intake_year"(intakeYear) {
      if (intakeYear) {
        this.target.target_id = null;
        this.targetFetch(intakeYear);
      }
    },
    activePrompt() {
      if (this.activePrompt) {
        this.counselors = this.$store.state.activeCounselors;
        this.fetchProvinces();
        this.fetchCountries();
        this.yearsList();
        this.enquiry = this.enquiryDetails;
      }
    },
  },
  methods: {
    fetchCountries() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.courses.countries"))
        .then((response) => {
          this.countries = response.data;
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchProvinces() {
      axios
        .get(route("admin.provinces"))
        .then((response) => {
          this.provinces = response.data;
        })
        .finally(() => {});
    },
    toggleActiveTarget(targetId) {
      this.activeTarget = this.targets.find((item) => targetId === item.id);
      this.generateMonths(this.activeTarget);
    },
    agentToggle(boolean) {
      this.agentDetails = boolean;
      this.targetForm = boolean;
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
        .get(route("admin.target.fetch", [this.enquiryDetails.province_id, year]))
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
    generateMonths(target) {
      const startMonthIndex = new Date(target.start_month).getMonth();
      const endMonthIndex = new Date(target.end_month).getMonth();
      this.intakeMonths = this.monthsArray(startMonthIndex, endMonthIndex);
    },

    monthsArray(startMonthIndex, endMonthIndex) {
      const monthsArr = [];
      for (let index = startMonthIndex; index <= endMonthIndex; index++) {
        monthsArr.push(this.findById(this.months, index));
      }
      return monthsArr;
    },
    validateStep1() {
      return new Promise((resolve, reject) => {
        this.$refs.form1.validate().then((result) => {
          if (result) {
            if (!this.enquiry.is_agent_enquiry) {
              if (this.targetDetails) {
                this.targetFetch(this.targetDetails.intake_year);
                this.generateMonths(this.targetDetails.target);
                this.target.intake_year = Number(this.targetDetails.intake_year);
                this.target.target_id = Number(this.targetDetails.target_id);
                this.target.intake_month = Number(this.targetDetails.intake_month);
              }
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

    updateEnquiry() {
      this.$vs.loading({
        scale: 0.9,
      });
      let targetObj = {};
      let formData = {};
      if (!this.enquiry.is_agent_enquiry) {
        targetObj = {
          ...this.target,
        };
      }
      formData = { target: targetObj, enquiry: this.enquiry };
      axios
        .post(route("admin.target-enquiry.update", this.enquiry.id), formData)
        .then((response) => {
          if (response.data.status) {
            this.ToasterSuccess(response.data.message);
            this.$emit("target-enquiry-updated");
            this.activePrompt = false;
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
    yearsList() {
      for (let i = new Date().getFullYear(); i >= new Date().getFullYear() - 10; i--) {
        this.years.push(i);
      }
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
