<template>
  <div>
    <select v-model="visa_status" @change="openConfirm()">
      <option value="">Select</option>
      <option v-for="(status, index) in statuses" :key="index" :value="status">
        {{ status }}
      </option>
    </select>

    <vs-popup
      v-if="this.visa_status == 'Visa Grant'"
      title="Move to Visa Grant?"
      :active.sync="activeProm"
    >
      <ValidationObserver ref="form">
        <div class="vx-row">
          <!-- <div class="vx-col sm:w-1/1 w-full">
            <ValidationProvider
              v-slot="{ errors }"
              name="Enrollment number"
              rules="required"
              vid="enrollment_number"
            >
              <vs-input
                v-model="enrollment_number"
                class="w-full"
                label-placeholder="Enrollment number"
                name="enrollment_number"
              />
              <span class=""
                >Note: Leave blank if enrollment number is not available!</span
              >
              <span class="text-danger text-sm">{{ errors[0] }}</span>
            </ValidationProvider>
          </div> -->
          <div
            class="vx-col sm:w-1/1 w-full mt-4"
            v-if="this.params.data.country.name == 'UK'"
          >
            <ValidationProvider name="CAS Number" rules="required" vid="reference_number">
              <vs-input
                v-model="reference_number"
                class="w-full"
                label-placeholder="CAS Number"
                name="reference_number"
              />
            </ValidationProvider>
          </div>
          <div
            class="vx-col sm:w-1/1 w-full mt-4"
            v-if="this.params.data.country.name == 'Australia'"
          >
            <ValidationProvider name="COE Number" rules="required" vid="reference_number">
              <vs-input
                v-model="reference_number"
                class="w-full"
                label-placeholder="COE Number"
                name="reference_number"
              />
            </ValidationProvider>
          </div>
          <div class="vx-col sm:w-1/1 w-full mt-4">
            <ValidationProvider name="Visa Date" rules="required" vid="visa_date">
              <label>Visa Date</label>
              <vs-input v-model="visa_date" class="w-full" name="visa_date" type="date" />
            </ValidationProvider>
          </div>
        </div>
        <div class="vx-row">
          <!-- <div class="vx-col"></div>
          <div class="vx-col"></div> -->

          <div class="vx-col w-full">
            <div class="mt-8 flex flex-wrap items-center justify-end">
              <vs-button @click="movetovisa()">Save & Move</vs-button>
              <a href="javascript:void(0)" class="ml-4 mr-4" @click="activeProm = false"
                >Cancel</a
              >
            </div>
          </div>
        </div>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>

<script>
import { Statuses } from "../../includes/VisaCenterStatus.js";
export default {
  name: "CellRendererVisaStatusSelection",
  components: {},
  data() {
    return {
      activeProm: false,
      visa_status: null,
      statuses: Statuses,
      enrollment_number: null,
      reference_number: null,
      visa_date: null,
    };
  },
  mounted() {
    this.visa_status = this.params.data.visa_status;
    console.log("visa data", this.params.data);
  },
  methods: {
    openConfirm() {
      console.log(this.visa_status);
      if (this.visa_status == "Visa Grant") {
        this.activeProm = true;
      } else {
        this.$vs.dialog({
          type: "confirm",
          color: "danger",
          title: "Confirm",
          text: "Are you sure? This action will change the status",
          accept: this.changeStatus,
        });
      }
    },
    movetovisa() {
      if (this.visa_date != "") {
        if (
          this.params.data.country.name == "Australia" ||
          this.params.data.country.name == "UK"
        ) {
          if (this.cas_number != "" || this.coe_number != "") {
            if (!this.visa_status) {
              return;
            }
            this.$vs.loading({
              scale: 0.9,
            });
            axios
              .post(route("admin.enquiry.visa-status"), {
                enquiry_id: this.params.data.id,
                visa_status: this.visa_status,
              })
              .then((response) => {
                if (response.data.status === true) {
                  const formData = {
                    enrollment_number: this.enrollment_number,
                    reference_number: this.reference_number,
                    visa_date: this.visa_date,
                  };
                  axios
                    .post(`/api/admin/movetoVisaGrant/${this.params.data.id}`, formData)
                    .then((response) => {
                      if (response.data.status === 200) {
                        console.log("sb chala");
                        this.$root.$emit("visa-status");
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
                  // this.$root.$emit('visa-status')
                  // this.ToasterSuccess(response.data.message)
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
          } else {
            if (this.params.data.country.name == "UK") {
              this.ToasterFailed("CAS number should be provided");
            } else {
              this.ToasterFailed("COE number should be provided");
            }
          }
        } else {
          if (!this.visa_status) {
            return;
          }
          this.$vs.loading({
            scale: 0.9,
          });
          axios
            .post(route("admin.enquiry.visa-status"), {
              enquiry_id: this.params.data.id,
              visa_status: this.visa_status,
            })
            .then((response) => {
              if (response.data.status === true) {
                const formData = {
                  enrollment_number: this.enrollment_number,
                  reference_number: this.reference_number,
                  visa_date: this.visa_date,
                };
                axios
                  .post(`/api/admin/movetoVisaGrant/${this.params.data.id}`, formData)
                  .then((response) => {
                    if (response.data.status === 200) {
                      console.log("sb chala");
                      this.$root.$emit("visa-status");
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
                // this.$root.$emit('visa-status')
                // this.ToasterSuccess(response.data.message)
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
        }
      } else {
        this.ToasterFailed("Visa Date should be provided");
      }
    },
    changeStatus() {
      if (!this.visa_status) {
        return;
      }
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(route("admin.enquiry.visa-status"), {
          enquiry_id: this.params.data.id,
          visa_status: this.visa_status,
        })
        .then((response) => {
          if (response.data.status === true) {
            this.$root.$emit("visa-status");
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
