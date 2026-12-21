<template>
  <div>
    <vs-button class="m-4" @click="slipPrompt = true"
      >Request Leave Application</vs-button
    >
    <vs-popup
      title="Request Leave Application"
      :active.sync="slipPrompt"
      @close="close()"
    >
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Day(s)"
                vid="days"
                rules="required"
              >
                <vs-select
                  v-model="day"
                  class="w-full select-large"
                  placeholder="Select Day(s)"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(day, index) in Days"
                    :key="index"
                    :value="day.id"
                    :text="day.day"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row" v-if="day == 2">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <flat-pickr
                v-model="dateRange"
                :config="pickerConfigDate"
                class="w-full"
                label="Date Range"
                placeholder="Date Range"
                @on-change="filterDateRangeApplications"
              />
            </div>
          </div>

          <div class="vx-row" v-if="day == 1">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider v-slot="{ errors }" name="Select Date">
                <label class="vs-select--label">Select Date</label>
                <flat-pickr
                  v-model="singleDate"
                  class="w-full"
                  label="Select Date"
                  placeholder="Select Date"
                  :config="configFromdateTimePicker"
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
                name="Leave Type"
                vid="leavetype"
                rules="required"
              >
                <vs-select
                  v-model="leaveType"
                  class="w-full select-large"
                  placeholder="Select Leave Type"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(leave, index) in leaveTypes"
                    :key="index"
                    :value="leave.id"
                    :text="leave.leave"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row" v-if="leaveType == 6">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="desc"
                rules="required"
                vid="desc"
              >
                <vs-input
                  v-model="desc"
                  class="w-full"
                  label="Tell us your reason"
                  placeholder="Write Full Email Here...."
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <div class="ml-auto float-right">
                  <vs-button id="button-with-loading" class="mt-2" @click="AddLeaveApp"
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
import vSelect from "vue-select";
import moment from "moment";

export default {
  components: {
    flatPickr,
    vSelect,
  },
  data() {
    return {
      dateRange: null,
      pickerConfigDate: {
        mode: "range",
        dateFormat: "Y-m-d",
      },
      slipPrompt: false,
      day: "",
      desc: "",
      singleDate: null,
      Days: [
        { id: 1, day: "Single" },
        { id: 2, day: "Multiple" },
      ],
      leaveTypes: [
        { id: 1, leave: "Sick Leave" },
        { id: 2, leave: "Casual Leave" },
        { id: 3, leave: "Emergency Leave" },
        { id: 4, leave: "Maternity Leave" },
        { id: 5, leave: "Vacation Leave" },
        { id: 6, leave: "Other" },
      ],
      leaveType: null,
    };
  },
  methods: {
    AddLeaveApp() {
      console.log(
        "dateD:",
        this.dateRange,
        "dayType:",
        this.day,
        "others:",
        this.desc,
        "dateS:",
        this.singleDate,
        "LeaveType:",
        this.leaveType
      );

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
          .post(`/api/admin/addLeaveApp`, {
            dateRange: this.dateRange,
            day: this.day,
            otherType: this.desc,
            singleDate: this.singleDate,
            leaveType: this.leaveType,
          })
          .then((response) => {
            console.log("add", response.data);
            if (response.data.status === 200) {
              this.slipPrompt = false;
              this.leaveType = null;
              this.day = "";
              this.desc = "";
              this.singleDate = null;
              this.dateRange = null;
              this.ToasterSuccess(response.data.message);
            } else {
              this.ToasterFailed(response.data.message);
            }
          })
          .finally(() => {
            this.$vs.loading.close();
          });
      });
    },
    filterDateRangeApplications(date) {
      console.log("date", date);
      if (date.length >= 1) {
        const start_date = moment(date[0]).format("YYYY-MM-DD");
        console.log("start date", start_date);
        const end_date = moment(date[1]).format("YYYY-MM-DD");
        this.filter.start_date = start_date;
        this.filter.end_date = end_date;
        this.$emit("filter-change", this.filter);
      }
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
