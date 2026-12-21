<template>
  <vs-popup title="Request Your Incentive" :active.sync="activePrompt" @close="close()">
    <ValidationObserver ref="form">
      <form>
        <h3 v-if="paymentData">
          ({{ paymentData.enquiry.id }}) - {{ paymentData.enquiry.first_name }}
          {{ paymentData.enquiry.last_name }}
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
</template>

<script>
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import monthSelectPlugin from "flatpickr/dist/plugins/monthSelect/index.js";
import "flatpickr/dist/plugins/monthSelect/style.css";
export default {
  components: {
    flatPickr,
  },
  props: {
    requestIncentiveDialogActive: {
      type: Boolean,
    },
    paymentData: {
      required: true,
    },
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
  watch: {
    requestIncentiveDialogActive(val) {
      this.activePrompt = val;
      console.log("dataar", this.paymentData);
    },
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
          .post(route("admin.incentive.request"), {
            incentive_month_year: this.incentive_month_year,
            enquiryId: this.paymentData.enquiry.id,
            paymentId: this.paymentData.id,
            img: this.paymentData.img,
            uid: this.paymentData.user_id,
          })
          .then((response) => {
            if (response.data.status === true) {
              this.activePrompt = false;
              this.$root.$emit("incentive-claimed");
              this.$root.$emit("application-added");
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
    close() {
      this.activePrompt = false;
      (this.incentive_month_year = null), this.$emit("close");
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
