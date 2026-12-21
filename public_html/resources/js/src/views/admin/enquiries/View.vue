<template>
  <div id="page-user-view">
    <div v-if="enquiry" id="user-data" v-permission="'enqueries_leads_details'">
      <div class="vx-row">
        <div class="vx-col md:w-1/2 sm:w-1/2 w-full">
          <vs-button
            style="display: inline-flex"
            icon-pack="feather"
            icon="icon-arrow-left"
            @click="$router.push({ name: 'admin-enquiries' })"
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
          <change-status-dialog :enquiry-status="enquiry.status" />
          <bond-agent
            @bond-data="updateEnquiry()"
            :enquiry-details="enquiry"
            :target-details="enquiry.target_enquiry"
          />
        </div>
      </vx-card>
      <div class="vx-row">
        <div class="vx-col lg:w-1/2 w-full mt-2">
          <enquiry-details v-if="enquiry" :enquiry="enquiry" />
          <edit-enquiry-dialog @enquiry-updated="updateEnquiry()" />
          <vx-card title="Student Timeline" class="mt-2">
            <vx-timeline :data="enquiry.remarks" @remarks_deleted="fetchTimeline()" />
          </vx-card>
        </div>
        <div class="vx-col lg:w-1/2 w-full mt-2">
          <enquiry-completed-applications />
          <enquiry-fees :fees="fees" @enquiry-refresh="enquiryFees()" />
        </div>
      </div>
      <vx-card class="mt-3">
        <file-manager :settings="settings" />
      </vx-card>
    </div>
  </div>
</template>

<script>
import VxTimeline from "@/components/timeline/VxTimeline";
import AddRemarksDialog from "./AddRemarksDialog";
import ClosingDialog from "./ClosingDialog";
import EditEnquiryDialog from "./EditEnquiryDialog";
import SendOfficeLocation from "./SendOfficeLocation";
import ChangeStatusDialog from "./ChangeStatusDialog";
import EnquiryDetails from "./components/EnquiryDetails";
import EnquiryFees from "./components/EnquiryFees";
import BondAgent from "./BondAgent.vue";

import EnquiryCompletedApplications from "./components/EnquiryCompletedApplications.vue";
export default {
  components: {
    VxTimeline,
    AddRemarksDialog,
    ClosingDialog,
    EditEnquiryDialog,
    SendOfficeLocation,
    ChangeStatusDialog,
    EnquiryDetails,
    EnquiryFees,
    EnquiryCompletedApplications,
    BondAgent,
  },
  data() {
    return {
      total_receipt_fees: 0,
      total_remaining_fees: 0,
      fees: [],
      locations: [],
      settings: {
        // axios headers
        headers: {
          "X-Requested-With": "XMLHttpRequest",
          Authorization: `Bearer ${window.localStorage.getItem("token")}`,
        },
        baseUrl: `${window.location.origin}/file-manager`,
        windowsConfig: 1, // overwrite config
      },

      enquiry: {
        first_name: null,
        last_name: null,
        email: null,
        mobile_number: null,
        study_destination: null,
        last_qualification: null,
        year_completion: null,
        is_done_ielts: null,
        study_sponsor: null,
        source_of_visit: null,
        social_source: null,
        location: null,
        created_at: null,
      },
    };
  },
  created() {
    this.enquiryFees();
    this.enquiryViewData();
    this.fetchLocations();
  },

  methods: {
    fetchTimeline() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.enquiry.view", [this.$route.params.id]))
        .then((response) => {
          this.enquiry = response.data;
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
          this.calculateTotalRemaining();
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
          this.calculateTotal(this.fees);
          this.calculateTotalRemaining();
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          if (err.response.status === 404) {
            this.ToasterFailed("Enquiry not found.");
          }
        });
    },
    updateTimelineAndFees() {
      this.fetchTimeline();
      this.enquiryFees();
      this.enquiryViewData();
      this.calculateTotal(this.fees);
    },
    updateEnquiry() {
      this.enquiryViewData();
    },
    calculateTotal(fees) {
      const that = this;
      this.total_receipt_fees = 0;
      fees.forEach(function (fee) {
        that.total_receipt_fees += Number(fee.amount);
      });
    },
    calculateTotalRemaining() {
      this.total_remaining_fees = this.enquiry.total_fees - this.total_receipt_fees;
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
          if (response.data.status) {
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
          if (response.data.status) {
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

<style lang="scss" scoped>
@import "https://use.fontawesome.com/releases/v5.7.0/css/all.css";
@import "https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css";
.vx-card__body {
  overflow: auto;
}
.fm {
  height: 600px;
}
</style>
