<template>
  <div>
    <vs-button
      type="border"
      color="primary"
      icon-pack="feather"
      icon="icon-pencil"
      size="small"
      class="mt-3"
      icon-after
      @click="activePrompt = true"
      >EDIT ENQUIRY INFORMATION</vs-button
    >
    <vs-popup title="EDIT INFORMATION" :active.sync="activePrompt">
      <ValidationObserver ref="form">
        <form @keyup.enter="updateEnquiry()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-2">
              <ValidationProvider
                v-slot="{ errors }"
                name="First Name"
                vid="first_name"
                rules="required"
              >
                <vs-input
                  v-model="form.first_name"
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
            <div class="vx-col sm:w-1/1 w-full mt-2">
              <ValidationProvider
                v-slot="{ errors }"
                name="Last Name"
                vid="last_name"
                rules="required"
              >
                <vs-input
                  v-model="form.last_name"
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
            <div class="vx-col sm:w-1/1 w-full mt-2">
              <ValidationProvider
                v-slot="{ errors }"
                name="Mobile Number"
                vid="mobile_number"
                rules="numeric"
              >
                <vs-input
                  v-model="form.mobile_number"
                  class="w-full"
                  label="Mobile Number"
                  type="number"
                  name="mobile"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-2">
              <ValidationProvider
                v-slot="{ errors }"
                name="Email Address"
                vid="email"
                rules="email"
              >
                <vs-input
                  v-model="form.email"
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
            <div class="vx-col sm:w-1/1 w-full mt-2">
              <ValidationProvider
                v-slot="{ errors }"
                name="Last Qualification"
                vid="last_qualification"
                rules="required"
              >
                <vs-input
                  v-model="form.last_qualification"
                  class="w-full"
                  label="Last Qualification"
                  name="last_qualification"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>

          <div v-permission="'enquiry_information_update'" class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-2">
              <ValidationProvider
                v-slot="{ errors }"
                name="Social Source"
                vid="social_source"
              >
                <vs-select
                  v-model="form.social_source"
                  class="w-full select-large"
                  label="Select Social Source"
                  placeholder="Select Social Source"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(social_source, index) in socialSources"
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
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-2">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Sponsor"
                vid="study_sponsor"
                rules="required"
              >
                <vs-select
                  v-model="form.study_sponsor"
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
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-2">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Year Completion"
                vid="year_completion"
                rules="required"
              >
                <vs-select
                  v-model="form.year_completion"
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
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div v-if="!qrlead" class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-2">
              <ValidationProvider
                v-slot="{ errors }"
                name="HS Location"
                vid="province_id"
                rules="required"
              >
                <vs-select
                  v-model="form.province_id"
                  class="w-full select-large"
                  label="Select Nearest HS Location"
                  placeholder="Select Nearest HS Location"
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
          <div v-permission="'enquiry_information_update'" class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-2">
              <ValidationProvider
                v-slot="{ errors }"
                name="study destination"
                vid="study_destination"
                rules="required"
              >
                <vs-select
                  v-model="form.study_destination"
                  multiple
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
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div v-permission="'enquiry_information_update'" class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Source of Visit"
                vid="source_of_visit"
                rules="required"
              >
                <vs-select
                  v-model="form.source_of_visit"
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
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div v-permission="'permit_assign_counselor'" class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Counselor"
                vid="user_id"
                rules="required"
              >
                <vs-select
                  v-model="form.user_id"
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
          <div class="vx-row mt-5">
            <div class="vx-col md:w-1/1 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Have you done IELTS?"
                vid="is_done_ielts"
                rules="required"
              >
                <label class="vs-input--label mb-4" style="display: block"
                  >Have you done IELTS?</label
                >
                <vs-radio
                  v-model="form.is_done_ielts"
                  vs-name="is_done_ielts"
                  vs-value="Yes"
                  >Yes</vs-radio
                >
                <vs-radio
                  v-model="form.is_done_ielts"
                  vs-name="is_done_ielts"
                  vs-value="No"
                  >No</vs-radio
                >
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
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="updateEnquiry()"
                  >Save Enquiry</vs-button
                >
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>
<script>
import { SocialSources } from "../includes/SocialSources.js";
export default {
  components: {},
  props: ["qrlead"],
  data() {
    return {
      years: [],
      socialSources: SocialSources,
      sources: [
        "HS Website",
        "Any Referral",
        "Digital Social Media",
        "Family & Friends",
        "Other",
      ],
      sponsors: ["Parents", "Self", "Uncle/Aunt", "Brother/Sister", "Other"],
      activePrompt: false,
      countries: [],
      provinces: [],
      counselors: [],
      form: {
        first_name: null,
        last_name: null,
        mobile_number: null,
        email: null,
        last_qualification: null,
        year_completion: null,
        social_source: null,
        is_done_ielts: null,
        study_sponsor: null,
        province_id: null,
        study_destination: [],
        user_id: null,
        source_of_visit: null,
      },
    };
  },
  watch: {
    activePrompt() {
      if (this.activePrompt) {
        this.counselors = this.$store.state.activeCounselors;
        this.generateYears();
        this.enquiryViewData();
        this.fetchCountries();
        this.fetchProvinces();
      }
    },
  },
  mounted() {},
  methods: {
    updateEnquiry() {
      this.$vs.loading({
        container: ".button-with-loading",
        scale: 0.45,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close(".button-with-loading > .con-vs-loading");
          return;
        }
        axios
          .post(route("admin.enquiry.update", this.$route.params.id), this.form)
          .then((response) => {
            if (response.data.status) {
              this.ToasterSuccess(response.data.message);
              this.$emit("enquiry-updated");
            } else {
              this.ToasterFailed("Something went wrong.");
            }
          })
          .catch((error) => {
            if (error.response.status === 422) {
              this.$refs.form.setErrors(error.response.data.errors);
            }
            this.ToasterFailed(error.response.data.message);
          })
          .finally(() => {
            this.$vs.loading.close(".button-with-loading > .con-vs-loading");
          });
      });
    },
    enquiryViewData() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.enquiry.view", [this.$route.params.id]))
        .then((response) => {
          this.form.first_name = response.data.first_name;
          this.form.last_name = response.data.last_name;
          this.form.mobile_number = response.data.mobile_number;
          this.form.email = response.data.email;
          this.form.last_qualification = response.data.last_qualification;
          this.form.year_completion = response.data.year_completion;
          this.form.social_source = response.data.social_source;
          this.form.study_destination = response.data.study_destination.split(",");
          this.form.study_sponsor = response.data.study_sponsor;
          this.form.is_done_ielts = response.data.is_done_ielts;
          this.form.source_of_visit = response.data.source_of_visit;
          this.form.province_id = response.data.province_id;
          this.form.user_id = response.data.user_id;
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          if (err.response.status === 404) {
            this.ToasterFailed("Enquiry not found.");
          }
        });
    },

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
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.provinces"))
        .then((response) => {
          this.provinces = response.data;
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
    generateYears() {
      const yearsTemp = [];
      for (let i = new Date().getFullYear(); i >= new Date().getFullYear() - 10; i--) {
        yearsTemp.push(i);
      }
      this.years = yearsTemp;
    },
  },
};
</script>
