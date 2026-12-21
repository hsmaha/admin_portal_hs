<template>
  <div id="page-user-view">
    <div v-if="enquiry" id="user-data" v-permission="'enqueries_leads_details'">
      <div class="vx-row">
        <div class="vx-col md:w-1/2 sm:w-1/2 w-full">
          <vs-button
            style="display: inline-flex"
            icon-pack="feather"
            icon="icon-arrow-left"
            @click="$router.push({ name: 'admin-targets' })"
            >Back to Leads</vs-button
          >
        </div>
        <div
          v-if="enquiry.status == 'Closed'"
          class="vx-col md:w-1/1 sm:w-1/1 w-full mt-4"
        >
          <vs-alert
            icon-pack="feather"
            con="icon-info"
            color="danger"
            close-icon="icon-x"
          >
            This enquiry has been closed.
            <br />
            "<span
              ><b>{{ enquiry.status_remarks }}</b></span
            >"
          </vs-alert>
          <vs-button
            color="success"
            icon-pack="feather"
            icon="icon-plus"
            icon-after
            class="mt-3"
            @click="openEnquiryConfirmation()"
            >OPEN ENQUIRY</vs-button
          >
        </div>
      </div>

      <vx-card v-if="enquiry.status != 'Closed'" class="mb-base mt-4">
        <div class="vx-row">
          <add-remarks-dialog @remarksaved="fetchTimeline()" />
          <vs-button
            color="primary"
            type="flat"
            icon-pack="feather"
            icon="icon-plus"
            icon-after
            @click="$router.push({ name: 'admin-payments' })"
            >ADD FEES</vs-button
          >

          <closing-dialog @closing="updateEnquiry()" />
          <send-office-location @address-sent="updateTimelineAndFees()" />
          <edit-target-enquiry-dialog
            :enquiry-details="enquiry"
            :target-details="enquiry.target_enquiry"
            @target-enquiry-updated="updateEnquiry()"
          /> 
          <bond-agent
            @bond-agent="updateEnquiry()"
            :enquiry-details="enquiry"
            :target-details="enquiry.target_enquiry"
          />
        </div>
      </vx-card>
      <div class="vx-row">
        <div class="vx-col lg:w-1/2 w-full mt-2">
          <enquiry-details :enquiry="enquiry" />
          <vx-card title="Target Information" class="mb-base">
            <table class="vs-table vs-table--tbody-table">
              <tr>
                <td>
                  <span
                    ><vs-icon
                      icon="person"
                      size="22px"
                      color="primary"
                      class="mr-3" /></span
                  >Target Name
                </td>

                <td v-if="enquiry.target_enquiry">
                  {{ enquiry.target_enquiry.target.title }}
                </td>
              </tr>
              <tr>
                <td>
                  <span
                    ><vs-icon
                      icon="person"
                      size="22px"
                      color="primary"
                      class="mr-3" /></span
                  >Intake Year
                </td>
                <td v-if="enquiry.target_enquiry">
                  {{ enquiry.target_enquiry.intake_year }}
                </td>
              </tr>
              <tr>
                <td>
                  <span
                    ><vs-icon
                      icon="email"
                      size="22px"
                      color="primary"
                      class="mr-3" /></span
                  >Intake Month
                </td>
                <td v-if="enquiry.target_enquiry">
                  {{ enquiry.target_enquiry.intake_month_name }}
                </td>
              </tr>
            </table>
          </vx-card>

          <enquiry-fees :fees="fees" />
        </div>
        <div class="vx-col lg:w-1/2 w-full mt-2">
          <enquiry-completed-applications />
          <vx-card title="Student Timeline">
            <vx-timeline :data="enquiry.remarks" @remarks_deleted="fetchTimeline()" />
          </vx-card>
        </div>
      </div>
      <vx-card>
        <file-manager :settings="settings" />
      </vx-card>
    </div>
  </div>
</template>

<script>
import VxTimeline from "@/components/timeline/VxTimeline";
import AddRemarksDialog from "./../enquiries/AddRemarksDialog";
import ClosingDialog from "./../enquiries/ClosingDialog";
import SendOfficeLocation from "./../enquiries/SendOfficeLocation";
import { targetMonths } from "./../includes/targetMonths.js";
import EditTargetEnquiryDialog from "./dialogs/EditTargetEnquiryDialog";
import EnquiryDetails from "../enquiries/components/EnquiryDetails.vue";
import BondAgent from "./dialogs/BondAgent.vue";
import EnquiryFees from "../enquiries/components/EnquiryFees.vue";
import EnquiryCompletedApplications from "../enquiries/components/EnquiryCompletedApplications.vue";

export default {
  components: {
    VxTimeline,
    AddRemarksDialog,
    ClosingDialog,
    SendOfficeLocation,
    EditTargetEnquiryDialog,
    EnquiryDetails,
    EnquiryFees,
    EnquiryCompletedApplications,
    BondAgent,
  },
  data() {
    return {
      months: targetMonths,
      total_receipt_fees: 0,
      total_remaining_fees: 0,
      locations: [],
      fees: [],
      settings: {
        // axios headers
        headers: {
          "X-Requested-With": "XMLHttpRequest",
          Authorization: `Bearer ${window.localStorage.getItem("token")}`,
        },
        baseUrl: `${window.location.origin}/file-manager`,
        windowsConfig: 1, // overwrite config
      },
      enquiry: {},
    };
  },
  created() {
    this.enquiryFees();
    this.enquiryViewData();
    this.fetchLocations();
  },

  methods: {
    monthsNames(monthIndex) {
      return this.findById(this.months, monthIndex);
    },
    findById(source, id) {
      for (let i = 0; i < source.length; i++) {
        if (source[i].id === id) {
          return source[i];
        }
      }
      throw `Couldn't find object with id: ${id}`;
    },
    fetchTimeline() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.enquiry.view", [this.$route.params.id]))
        .then((response) => {
          this.enquiry = response.data;
          console.log("ye pata nhi");
          // this.remarks = response.data.remarks;
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          if (err.response.status === 404) {
            this.ToasterFailed("Enquiry not found.");
          }
        });
    },
    enquiryViewData() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.enquiry.view", [this.$route.params.id]))
        .then((response) => {
          this.enquiry = response.data;
          console.log("ye chala", this.enquiry);
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          if (err.response.status === 404) {
            this.ToasterFailed("Enquiry not found.");
          }
        });
    },
    enquiryFees() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.payments.show", [this.$route.params.id]))
        .then((response) => {
          this.fees = response.data;
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          if (err.response.status === 404) {
            this.ToasterFailed("Enquiry not found.");
          }
        });
    },

    targetMonthDisplay(month) {
      return this.targetMonths[month];
    },
    updateTimelineAndFees() {
      this.fetchTimeline();
      this.enquiryFees();
      this.enquiryViewData();
    },
    updateEnquiry() {
      this.enquiryViewData();
    },
    openApplication() {
      this.$router.push({
        name: "admin-enquiry-application",
        params: {
          id: this.enquiry.id,
        },
        query: {
          leftPath: `applications/${this.enquiry.id}`,
          leftDisk: "public",
        },
      });
    },
    sendAddressConfirmation() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Are you sure?",
        text: "You are about send office location",
        accept: this.sendOfficeAddress,
        acceptText: "Send It",
      });
    },
    openEnquiryConfirmation() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Open",
        text: "You are about to open closed enquiry. Are you sure?",
        accept: this.openEnquiry,
        acceptText: "Open",
      });
    },
    fetchLocations() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios.get(route("admin.locations.index")).then((response) => {
        this.locations = response.data;
        this.$vs.loading.close();
      });
    },

    sendOfficeAddress() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(route("admin.sendofficeaddress"), {
          enquiry_id: this.$route.params.id,
        })
        .then((response) => {
          if (response.data.status === true) {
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
    },

    openEnquiry() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(route("admin.enquires.open"), {
          enquiry_id: this.$route.params.id,
        })
        .then((response) => {
          if (response.data.status === true) {
            this.ToasterSuccess(response.data.message);
            this.enquiryViewData();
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
@import "https://use.fontawesome.com/releases/v5.7.0/css/all.css";
@import "https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css";
.vx-card__body {
  overflow: auto;
}
.fm {
  height: 600px;
}
</style>
