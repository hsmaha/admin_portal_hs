<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <vs-dropdown vs-custom-content vs-trigger-click vs-drop-right class="cursor-pointer">
      <feather-icon
        icon="SettingsIcon"
        svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      />
      <vs-dropdown-menu>
        <ul style="min-width: 13rem">
          <li
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="viewEnquiry()"
          >
            <feather-icon icon="EyeIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">View Enquiry</span>
          </li>
          <li
            v-permission="'enquiry_target_edit'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="editTarget()"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Edit Target</span>
          </li>
          <li
            v-permission="'enquiry_move_to_visacenter'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmMoveToVisaCenter()"
          >
            <feather-icon icon="SendIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Move to Visa Center</span>
          </li>
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="sendOfficeAddress()"
          >
            <feather-icon icon="TrashIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Send Office Address</span>
          </li>
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="claimIncentive()"
          >
            <feather-icon icon="TrashIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Claim Incentive</span>
          </li>
          <vs-divider class="m-1" />
          <li
            v-permission="'enqueries_delete_action'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmDeleteRecord()"
          >
            <feather-icon icon="Trash2Icon" svg-classes="w-4 h-4" />
            <span class="ml-2">Delete</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
    <vs-popup title="Request Your Incentive" :active.sync="activePrompt" @close="close()">
      <ValidationObserver ref="form">
        <form>
          <h3 v-if="this.params.data.id">
            ({{ this.params.data.id }}) - {{ this.params.data.first_name }}
            {{ this.params.data.last_name }}
          </h3>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Incentive Year and Month"
                rules="required"
                vid="incentive_month_year"
              >
                <label>Select Year and Month</label>
                <flat-pickr
                  v-model="incentive_month_year"
                  :config="pickerConfig"
                  class="w-full"
                  label="Incentive Year and Month"
                  placeholder="Incentive Year and Month"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button class="mr-3" @click.prevent="requestIncentive()"
                  >Submit Request</vs-button
                >
                <vs-button class="" color="danger" @click="close()">Cancel</vs-button>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>

<script>
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import monthSelectPlugin from "flatpickr/dist/plugins/monthSelect/index.js";
import "flatpickr/dist/plugins/monthSelect/style.css";
export default {
  name: "CellRendererActions",
  components: {
    flatPickr,
  },
  data() {
    return {
      activePrompt: false,
      incentive_month_year: null,
      pickerConfig: {
        plugins: [
          new monthSelectPlugin({
            shorthand: true, //defaults to false
            dateFormat: "m/Y", //defaults to "F Y"
            altFormat: "F Y", //defaults to "F Y"
          }),
        ],
      },
    };
  },
  methods: {
    requestIncentive() {
      this.$vs.loading({
        container: ".button-with-loading",
        scale: 0.45,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close(".button-with-loading > .con-vs-loading");
          return;
        }
        this.$vs.loading({
          scale: 0.9,
        });
        axios
          .post(`/api/admin/VisaIncentive`, {
            incentive_month_year: this.incentive_month_year,
            enquiryId: this.params.data.id,
          })
          .then((response) => {
            console.log(response);
            if (response.data.status === true) {
              this.activePrompt = false;
              this.ToasterSuccess(response.data.message);
            } else {
              this.ToasterFailed("Something went wrong.");
            }
          })
          .catch((error) => {
            this.ToasterFailed(error.response.data.message);
          })
          .finally(() => {
            this.$vs.loading.close();
          });
      });
    },
    claimIncentive() {
      console.log("chala");
      this.activePrompt = true;
    },

    confirmMoveToVisaCenter() {
      this.$root.$emit("enquiry-move-center", this.params.data.id);
    },

    editTarget() {
      this.$root.$emit("target-edit", {
        target: this.params.data.target_enquiry,
        enquiry: this.params.data,
      });
    },
    sendOfficeAddress() {
      this.$root.$emit("send-location", { id: this.params.data.id });
    },
    viewEnquiry() {
      const routeData = this.$router.resolve({
        name: "admin-view-target",
        params: {
          id: this.params.data.id,
        },
        query: {
          leftPath: `applications/${this.params.data.id}`,
          leftDisk: "public",
        },
      });
      window.open(routeData.href, "_blank");
    },
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Delete",
        text: "You are about to delete enquiry. This will also delete it's data.",
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },
    confirmMoveToMaster() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm MMove",
        text: "You are about to move target enquiry to master.",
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
        })
        .catch((err) => {
          this.ToasterFailed(err.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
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
