<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <vs-dropdown vs-custom-content vs-trigger-click vs-drop-right class="cursor-pointer">
      <feather-icon
        icon="SettingsIcon"
        svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      />
      <vs-dropdown-menu>
        <ul style="min-width: 11rem">
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="moveToTarget()"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Move to target</span>
          </li>
          <!-- <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="ChangeLeadStatus()"
          >
            <feather-icon icon="Trash2Icon" svg-classes="w-4 h-4" />
            <span class="ml-2">Change Status</span>
          </li> -->
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
    <vs-popup title="Move To Target" :active.sync="EditPrompt">
      <ValidationObserver ref="targetemail">
        <form>
          <div class="vx-row" v-if="!this.params.data.email">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Email Address"
                vid="email"
                rules="email|required"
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
        </form>
      </ValidationObserver>
      <ValidationObserver ref="targetform">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Intake Year"
                rules="required"
                vid="intake_year"
              >
                <vs-select
                  v-model="intake_year"
                  class="w-full select-large"
                  placeholder="Select Intake Year"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(intakeYear, index) in intakeYears"
                    :key="index"
                    :value="intakeYear"
                    :text="intakeYear"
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
                name="Target Name"
                rules="required"
                vid="address"
              >
                <vs-select
                  v-model="target_id"
                  class="w-full select-large"
                  placeholder="Select Target Name"
                  autocomplete
                  :no-data="`No Targets Available for ${intake_year} `"
                >
                  <vs-select-item
                    v-for="(target, index) in targets"
                    :key="index"
                    :value="target.id"
                    :text="target.title"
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
                name="Intake Month"
                rules="required"
                vid="intake_month"
              >
                <vs-select
                  v-model="intake_month"
                  class="w-full select-large"
                  placeholder="Select Intake Month"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(intakeMonth, key) in intakeMonths"
                    :key="key"
                    :value="intakeMonth.id"
                    :text="intakeMonth.name"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <div class="ml-auto float-right">
                  <vs-button
                    id="button-with-loading"
                    class="mt-2"
                    @click="SubmitMoveToTarget()"
                    >Update</vs-button
                  >
                </div>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>

    <vs-popup title="Change Status" :active.sync="StatusPrompt">
      <ValidationObserver ref="statusform">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Status"
                rules="required"
                vid="Select Status"
              >
                <vs-select
                  v-model="status"
                  class="w-full select-large"
                  placeholder="Select Status"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(status, index) in statuses"
                    :key="index"
                    :value="status.id"
                    :text="status.value"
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
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <div class="ml-auto float-right">
                  <vs-button id="button-with-loading" class="mt-2" @click="UpdateLead()"
                    >Update</vs-button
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
import { targetMonths } from "./../../includes/targetMonths.js";

export default {
  name: "cellRenderer",
  components: {
    flatPickr,
    targetMonths,
    // ExportExcel,
  },
  data() {
    return {
      intakeMonths: [],
      months: targetMonths,
      EditPrompt: false,
      updatedAllowance: "",
      statuses: [
        { id: 1, value: "Potential" },
        { id: 2, value: "non-Potential" },
        { id: 3, value: "Waiting" },
      ],
      StatusPrompt: false,
      status: "",
      intake_year: null,
      target_id: null,
      intake_month: null,
      targets: [],
      email: "",
    };
  },
  computed: {
    intakeYears() {
      var years = [];
      var startYear = new Date().getFullYear() - 2;
      for (let i = startYear; i < startYear + 10; i++) {
        years.push(i);
      }
      return years;
    },
  },
  mounted() {
    console.log("params.data", this.params.data);
  },
  watch: {
    intake_year(intakeYear) {
      this.targetFetch(intakeYear);
    },
    target_id(targetId) {
      // const activeTarget  = this.findById(this.targets, targetId)
      // this.generateMonths(activeTarget)
      if ((this.targets.length > 0) & (targetId > 0)) {
        const activeTarget = this.findById(this.targets, targetId);
        this.intake_month = null;
        this.generateMonths(activeTarget);
      }
    },
  },
  methods: {
    findById(source, id) {
      for (let i = 0; i < source.length; i++) {
        if (source[i].id === id) {
          return source[i];
        }
      }
      throw `Couldn't find object with id: ${id}`;
    },
    UpdateLead() {
      this.$vs.loading({
        scale: 0.9,
      });
      this.$refs.statusform.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }

        axios
          .post(`/api/admin/UpdateLeadStatus/${this.params.data.id}`, {
            status: this.status,
          })
          .then((response) => {
            console.log("add", response);
            this.slipPrompt = false;
            this.$root.$emit("walkin-leads");
            this.status = "";
            this.ToasterSuccess("Updated Successfully");
          })
          .finally(() => {
            this.$vs.loading.close();
          });
      });
    },
    generateMonths(target) {
      const startMonthIndex = new Date(target.start_month).getMonth();
      const endMonthIndex = new Date(target.end_month).getMonth();
      this.intakeMonths = this.monthsArray(startMonthIndex, endMonthIndex);
    },

    moveToTarget() {
      console.log(this.params.data);
      this.EditPrompt = true;
      // this.updatedAllowance = this.params.data.allowance;
    },
    monthsArray(startMonthIndex, endMonthIndex) {
      const monthsArr = [];
      for (let index = startMonthIndex; index <= endMonthIndex; index++) {
        monthsArr.push(this.findById(this.months, index));
      }
      return monthsArr;
    },
    targetFetch(year) {
      this.targets = [];
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.target.fetch", [this.params.data.region, year]))
        .then((response) => {
          this.targets = response.data;
        })
        .catch((err) => {
          if (err.response.status === 404) {
            this.ToasterFailed("Target not found.");
          }
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },

    SubmitMoveToTarget() {
      this.$vs.loading({
        scale: 0.9,
      });
      this.$refs.targetform.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }
        if (!this.params.data.email) {
          this.$refs.targetemail.validate().then((success) => {
            if (!success) {
              this.$vs.loading.close();
              return;
            }
            console.log("axios with email");
            axios
              .post(`/api/admin/MoveLead`, {
                email: this.email,
                intake_year: this.intake_year,
                target_id: this.target_id,
                intake_month: this.intake_month,
                data: this.params.data,
              })
              .then((response) => {
                console.log("add", response);
                this.slipPrompt = false;
                this.$root.$emit("walkin-leads");
                this.email = "";
                this.intake_year = null;
                this.target_id = null;
                this.intake_month = null;
                this.ToasterSuccess("Updated Successfully");
              })
              .finally(() => {
                this.$vs.loading.close();
              });
          });
        } else {
          console.log("axios without email");
          axios
            .post(`/api/admin/MoveLead`, {
              email: this.email,
              intake_year: this.intake_year,
              target_id: this.target_id,
              intake_month: this.intake_month,
              data: this.params.data,
            })
            .then((response) => {
              console.log("add", response);
              this.slipPrompt = false;
              this.$root.$emit("walkin-leads");
              this.email = "";
              this.intake_year = null;
              this.target_id = null;
              this.intake_month = null;
              this.ToasterSuccess("Updated Successfully");
            })
            .finally(() => {
              this.$vs.loading.close();
            });
        }
      });
    },
    ChangeLeadStatus() {
      this.StatusPrompt = true;
      // const selectedData = this.params.api.getSelectedRows();
      // this.params.api.updateRowData({ remove: selectedData });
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
