<template>
  <div>
    <vs-button
      color="primary"
      icon-pack="feather"
      icon="icon-plus"
      icon-after
      @click="activePrompt = true"
      >Add New Lead</vs-button
    >
    <vs-popup title="Add New Lead" :active.sync="activePrompt">
      <ValidationObserver ref="form">
        <form @keyup.enter="saveEnquiry()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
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
            <div class="vx-col sm:w-1/1 w-full mt-4">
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
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Mobile Number"
                vid="mobile_number"
                rules="numeric|required"
              >
                <vs-input
                  v-model="form.mobile_number"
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
                name="Select Lead Type"
                vid="leadtype"
                rules="required"
              >
                <vs-select
                  v-model="form.leadtype"
                  class="w-full select-large"
                  placeholder="Select Lead Type"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(leadtype, index) in types"
                    :key="index"
                    :value="leadtype.name"
                    :text="leadtype.name"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div
            class="vx-row"
            v-if="form.leadtype == 'Potential' || form.leadtype == 'Average'"
          >
            <div class="vx-col sm:w-1/1 w-full mt-4">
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
          <div
            class="vx-row"
            v-if="form.leadtype == 'Potential' || form.leadtype == 'Average'"
          >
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
          <div
            class="vx-row"
            v-if="form.leadtype == 'Potential' || form.leadtype == 'Average'"
          >
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Study Destination"
                vid="study_destination"
                rules="required"
              >
                <vs-select
                  v-model="form.study_destination"
                  class="w-full select-large"
                  placeholder="Select Study Destination"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(study_des, index) in countries"
                    :key="index"
                    :value="study_des.name"
                    :text="study_des.name"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <!-- <div
            class="vx-row"
            v-if="form.leadtype == 'Potential' || form.leadtype == 'Average'"
          > -->
          <!-- <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Region"
                vid="region"
                rules="required"
              >
                <vs-select
                  v-model="form.province_id"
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
          <div class="vx-row" v-if="form.province_id == 3"> -->
          <!-- <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Branch"
                vid="branch"
                rules="required"
              >
                <vs-select
                  v-model="form.branch_id"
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
          </div> -->
          <!-- <div
            class="vx-row"
            v-if="form.leadtype == 'Potential' || form.leadtype == 'Average'"
          >
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Counselor"
                vid="counselor"
                rules="required"
              >
                <vs-select
                  v-model="form.user_id"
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
          </div> -->
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Social Source"
                vid="social_source"
                rules="required"
              >
                <vs-select
                  v-model="form.social_source"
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
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Description"
                vid="Description"
              >
                <vs-textarea
                  v-model="form.description"
                  class="w-full"
                  label="Description"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="saveEnquiry()"
                  >Save Record</vs-button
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
import { SocialSources } from "../../includes/SocialSources.js";
export default {
  props: {
    provinces: {
      type: Array,
      required: true,
    },
    processStatus: {
      type: String,
      required: true,
      default: "None",
    },
  },
  data() {
    return {
      SocialSources,
      counselors: [],
      activePrompt: false,
      form: {
        first_name: null,
        last_name: null,
        mobile_number: null,
        email: null,
        last_qualification: "",
        province_id: null,
        social_source: null,
        user_id: null,
        branch_id: null,
        leadtype: null,
        study_destination: "",
      },
      types: [
        { id: 1, name: "Potential" },
        { id: 2, name: "Average" },
        { id: 3, name: "Trash" },
      ],
      branches: [],
      countries: [],
    };
  },
  watch: {
    activePrompt() {},
    "form.province_id"(newValue, oldValue) {
      console.log(`Province ID changed from ${oldValue} to ${newValue}`);
      this.counselors = this.$store.state.userList.filter(
        (counselor) => counselor.branch_id == newValue
      );
      this.form.branch_id = newValue;
    },
    "form.branch_id"(newVal) {
      this.counselors = this.$store.state.userList.filter(
        (counselor) => counselor.branch_id == newVal
      );
    },
    "form.leadtype"(val) {
      console.log("2345", val);
    },
  },
  mounted() {
    this.fetchCountries();
    this.getBranches();
  },
  methods: {
    fetchCountries() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.courses.countries"))
        .then((response) => {
          console.log("data", this.countries);

          this.countries = response.data;
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    saveEnquiry() {
      const user = JSON.parse(localStorage.getItem("admin_user"));
      this.$vs.loading({
        container: ".button-with-loading",
        scale: 0.45,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close(".button-with-loading > .con-vs-loading");
          return;
        }
        const form = {
          ...this.form,
          user: user,
        };
        axios
          .post(`/api/admin/addcounselor-whatsapp-leads`, { form, user })
          .then((response) => {
            if (response.data.status === 200) {
              this.ToasterSuccess(response.data.message);
              this.$emit("lead-added");
              this.activePrompt = false;
              this.resetForm();
            } else {
              this.ToasterFailed(response.data.message);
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
    getBranches() {
      axios
        .get(`/api/admin/getBranches`)
        .then((response) => {
          console.log(response.data.data);
          this.branches = response.data.data;
        })
        .catch((error) => {
          this.ToasterFailed(error);
        })
        .finally(() => {});
    },
    resetForm() {
      Object.keys(this.form).forEach((key, index) => {
        this.form[key] = null;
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
