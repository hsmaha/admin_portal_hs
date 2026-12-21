<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <vs-dropdown vs-custom-content vs-trigger-click class="cursor-pointer">
      <feather-icon
        icon="SettingsIcon"
        svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      />
      <vs-dropdown-menu>
        <ul style="min-width: 15rem">
          <li
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="viewEnquiry()"
          >
            <feather-icon icon="EyeIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Edit</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
    <vs-popup title="Edit Lead" :active.sync="activePrompt">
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
                  @click.prevent="updateRecord()"
                  >Update Record</vs-button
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
  name: "CellRendererActions",
  components: {},
  data() {
    return {
      SocialSources,
      activePrompt: false,
      types: [
        { id: 1, name: "Potential" },
        { id: 2, name: "Average" },
        { id: 3, name: "Trash" },
      ],
      branches: [],
      countries: [],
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
        description: "",
      },
    };
  },
  methods: {
    updateRecord() {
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
          .post(`/api/admin/update-record`, {
            form: this.form,
            id: this.params.data.wl_id,
          })
          .then((response) => {
            console.log("update chala");
            if (response.data.status === 200) {
              this.ToasterSuccess(response.data.message);
              this.activePrompt = false;
              this.$root.$emit("update-lead");
            } else {
              this.ToasterFailed("Something went wrong.");
            }
          })
          .catch((error) => {
            this.$vs.loading.close(".button-with-loading > .con-vs-loading");
            this.ToasterFailed(error.response.data.message);
          })
          .finally(() => {
            this.$vs.loading.close(".button-with-loading > .con-vs-loading");
          });
      });
    },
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

    viewEnquiry() {
      console.log("enquiry_data", this.params.data);
      this.activePrompt = true;
      this.form.first_name = this.params.data.first_name;
      this.form.last_name = this.params.data.last_name;
      this.form.mobile_number = this.params.data.mobile_number;
      this.form.email = this.params.data.email;
      this.form.last_qualification = this.params.data.last_qualification;
      this.form.province_id = this.params.data.province_id;
      this.form.social_source = this.params.data.social_source;
      this.form.user_id = this.params.data.user_id;
      this.form.branch_id = this.params.data.branch_id;
      this.form.leadtype = this.params.data.type;
      this.form.study_destination = this.params.data.study_destination;
      this.form.description = this.params.data.descrp;
      this.fetchCountries();
      this.getBranches();
    },
    confirmMoveToMaster() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Move",
        text: "You are about to move trash enquiry to master leads.",
        accept: this.moveRecordToMaster,
        acceptText: "Confirm",
      });
    },
    moveRecordToMaster() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(route("admin.enquiry.process.status"), {
          id: this.params.data.id,
          process_status: "None",
        })
        .then((resp) => {
          if (resp.data.status === true) {
            this.removeSelected();
            this.ToasterSuccess(resp.data.message);
          } else {
            this.ToasterFailed("Something went wrong.");
          }
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.ToasterFailed(err.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Delete",
        text: "You are about to delete enquiry. This Action is irreversible",
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },
    confirmMoveToTarget() {
      this.$root.$emit("target-move", this.params.data);
    },

    confirmMoveToTrashed() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Move To Trash",
        text: "Are you sure you are about to move this enquiry to Trash section?",
        accept: this.moveToTrash,
        acceptText: "Move",
      });
    },
    moveToTrash() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(route("admin.enquiry.process.status"), {
          id: this.params.data.id,
          process_status: "trashed",
        })
        .then((resp) => {
          if (resp.data.status === true) {
            this.removeSelected();
            this.ToasterSuccess(resp.data.message);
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
    deleteRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(route("admin.enquiry.delete"), {
          id: this.params.data.id,
        })
        .then((resp) => {
          if (resp.data.status === true) {
            this.removeSelected();
            this.ToasterSuccess(resp.data.message);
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
    removeSelected() {
      const selectedData = this.params.api.getSelectedRows();
      this.params.api.updateRowData({ remove: selectedData });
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
