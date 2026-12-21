<template>
  <div>
    <vs-button @click="slipPrompt = true">Add New</vs-button>
    <vs-popup
      title="Add New Medical Allowance"
      :active.sync="slipPrompt"
      @close="close()"
    >
      <ValidationObserver ref="form">
        <form>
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
                    :value="counselor"
                    :text="counselor.first_name + ' ' + counselor.last_name"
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
                name="Refund Amount"
                vid="totalRefund"
              >
                <vs-input
                  v-model="totalRefund"
                  class="w-full"
                  label="Refund Amount"
                  :readonly="true"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:8 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Type"
                rules="required"
                vid="Select Type"
              >
                <vs-select
                  v-model="RefundType"
                  class="w-full select-large"
                  placeholder="Select Type"
                  autocomplete
                >
                  <vs-select-item value="Monthly" text="Monthly" class="w-full" />
                  <vs-select-item value="Full Pay" text="Full Pay" class="w-full" />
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
                name="Refund Deduction"
                vid="DeductAmount"
              >
                <vs-input
                  v-model="DeductAmount"
                  class="w-full"
                  label="Refund Deduction"
                  :readonly="true"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <div class="ml-auto float-right">
                  <vs-button id="button-with-loading" class="mt-2" @click="AddRegisRefund"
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
export default {
  data() {
    return {
      slipPrompt: false,
      totalRefund: "",
      user_id: "",
      counselors: [],
      username: [],
      RefundType: "",
      DeductAmount: "",
    };
  },
  watch: {
    slipPrompt() {
      if (this.slipPrompt === true) {
        this.EmployeeList();
      }
    },
    username() {
      console.log("username", this.username);
      this.user_id = this.username.user_id;
      console.log("user seperate", this.username.first_name);
      this.DeductAmount = "";
      this.RefundType = "";
      this.getEmpRefund();
    },
    RefundType() {
      if (this.RefundType === "Monthly") {
        this.DeductAmount = this.totalRefund / 6;
      } else {
        this.DeductAmount = this.totalRefund;
      }
    },
  },
  methods: {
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
    getEmpRefund() {
      axios
        .get(`/api/admin/getEmpRefund/${this.user_id}`)
        .then((response) => {
          console.log("total refund", response);

          this.totalRefund = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    AddRegisRefund() {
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
          .post(`/api/admin/AddEmpRefund`, {
            RefundType: this.RefundType,
            emp_id: this.username.emp_id,
            emp_name: this.username.first_name + " " + this.username.last_name,
            totalRefund: this.totalRefund,
            DeductAmount: this.DeductAmount,
          })
          .then((response) => {
            console.log("add", response);
            if (response.data.status == 200) {
              this.$vs.loading.close();
              this.$emit("regis-refund");
              this.medAllowance = "";
              this.slipPrompt = false;
              this.ToasterSuccess("Added Successfully");
            } else {
              this.$vs.loading.close();
              this.ToasterFailed("Something went wrong.");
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
