<template>
  <div>
    <vs-button @click="slipPrompt = true">Add New</vs-button>
    <vs-popup title="Add New Annual Loan" :active.sync="slipPrompt" @close="close()">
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
          <div class="vx-col sm:w-1/1 w-full mt-4">
            <flat-pickr
              v-model="dateRange"
              :config="pickerConfigDate"
              class="w-full"
              label="Created Date Range"
              placeholder="Created Date Range"
              @on-change="filterCreatedDateRange"
            />
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Loan Amount"
                rules="required|integer"
                vid="EmpLoan"
              >
                <vs-input v-model="EmpLoan" class="w-full" label="Enter Loan Amount" />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Recovered Amount"
                rules="required|integer"
                vid="RecoveredAmt"
              >
                <vs-input
                  v-model="RecoveredAmt"
                  class="w-full"
                  label="Enter Recovered Amount"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Recovery Amount"
                rules="required|integer"
                vid="Recoveryamount"
              >
                <vs-input
                  v-model="Recoveryamount"
                  class="w-full"
                  label="Enter Recovery Amount"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <div class="ml-auto float-right">
                  <vs-button id="button-with-loading" class="mt-2" @click="AddEmpLoan"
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
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import "flatpickr/dist/plugins/monthSelect/style.css";
export default {
  components: {
    flatPickr,
  },
  data() {
    return {
      slipPrompt: false,
      EmpLoan: "",
      counselors: [],
      username: [],
      dateRange: null,
      postingDate: null,
      pickerConfigDate: {
        mode: "range",
        dateFormat: "Y-m-d",
      },
      RecoveredAmt: "",
      Recoveryamount: "",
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
      console.log("user seperate", this.username.first_name);
    },
  },
  methods: {
    filterCreatedDateRange(date) {
      if (date.length > 1) {
        const start_date = moment(date[0]).format("MM/DD/YYYY");
        const end_date = moment(date[1]).format("MM/DD/YYYY");
        this.start_date = start_date;
        this.end_date = end_date;
      }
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
    AddEmpLoan() {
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
          .post(`/api/admin/AddEmpLoan`, {
            emp_id: this.username.emp_id,
            emp_name: this.username.first_name + " " + this.username.last_name,
            loan_period: this.dateRange,
            loan: this.EmpLoan,
            recovered: this.RecoveredAmt,
            recovery: this.Recoveryamount,
          })
          .then((response) => {
            console.log("add", response);
            if (response.data.status == 200) {
              this.$vs.loading.close();
              this.$emit("emp-loan");
              this.EmpLoan = "";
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
