<template>
  <div>
    <vs-button @click="slipPrompt = true">Add WalkIn Lead</vs-button>
    <vs-popup title="Add New Lead" :active.sync="slipPrompt" @close="close()">
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="First Name"
                vid="first_name"
                rules="required"
              >
                <vs-input
                  v-model="first_name"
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
                  v-model="last_name"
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
                  v-model="mobile_number"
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
                vid="email"
                rules="email"
              >
                <vs-input
                  v-model="email"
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
                name="Qualification"
                vid="qualification"
                rules="required"
              >
                <vs-input
                  v-model="qualification"
                  class="w-full"
                  label="Qualification"
                  type="qualification"
                  name="qualification"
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
                name="Select Country"
                rules="required"
              >
                <vs-select
                  v-model="country_id"
                  class="w-full select-large"
                  placeholder="Select Country"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(item, index) in countries"
                    :key="index"
                    :value="item.name"
                    :text="item.name"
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
                name="Select Region"
                vid="province_id"
                rules="required"
              >
                <vs-select
                  v-model="province_id"
                  class="w-full select-large"
                  placeholder="Select Region"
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
                name="Social Source"
                vid="social_source"
                rules="required"
              >
                <vs-select
                  v-model="social_source"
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
            <div class="vx-col sm:8 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Employee"
                rules="required"
                vid="Select Employee"
              >
                <vs-select
                  v-model="username"
                  class="w-full select-large"
                  placeholder="Select Employee"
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
          <div></div>

          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <div class="ml-auto float-right">
                  <vs-button id="button-with-loading" class="mt-2" @click="AddWalkInLead"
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
import { SocialSources } from "../../includes/SocialSources.js";

export default {
  data() {
    return {
      qualification: null,
      SocialSources,
      slipPrompt: false,
      province_id: null,
      counselors: [],
      username: null,
      provinces: [],
      first_name: null,
      last_name: null,
      mobile_number: null,
      email: null,
      countries: [],
      country_id: null,
      branches: [],
      social_source: null,
    };
  },
  watch: {
    slipPrompt() {
      if (this.slipPrompt === true) {
        // this.EmployeeList();
        this.getBranches();
        this.fetchCountries();
      }
    },
    province_id(newValue, oldValue) {
      console.log(`Province ID changed from ${oldValue} to ${newValue}`);
      // this.counselors = this.$store.state.userList.filter(
      //   (counselor) => counselor.branch_id == newValue
      // );
      this.counselors = this.$store.state.userList.filter((counselor) => {
        if (typeof counselor.branch_id === "string") {
          const ids = counselor.branch_id.split(",").map((id) => Number(id.trim()));
          return ids.includes(Number(newValue));
        }

        return Number(counselor.branch_id) === Number(newValue);
      });
      console.log("uu", this.counselors);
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
    EmployeeList() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/employeeList`)
        .then((response) => {
          console.log(response);
          this.counselors = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    AddWalkInLead() {
      const user = JSON.parse(localStorage.getItem("admin_user"));

      this.$vs.loading({
        scale: 0.9,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }
        console.log("chala");
        axios
          .post(`/api/admin/AddLead`, {
            name: this.first_name + " " + this.last_name,
            username: this.username,
            email: this.email,
            region: this.province_id,
            country: this.country_id,
            mobile: this.mobile_number,
            first_name: this.first_name,
            last_name: this.last_name,
            user_id: user.id,
            qualification: this.qualification,
            social_source: this.social_source,
          })
          .then((response) => {
            if (response.data.status === 200) {
              console.log("add", response);
              this.slipPrompt = false;
              this.$root.$emit("walkin-leads");
              this.email = null;
              this.province_id = null;
              this.country_id = null;
              this.mobile_number = null;
              this.first_name = null;
              this.last_name = null;
              this.qualification = null;
              this.social_source = null;
              this.username = null;
              this.ToasterSuccess("Added Successfully");
            } else {
              this.ToasterFailed(response.data.message);
            }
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
</script>
