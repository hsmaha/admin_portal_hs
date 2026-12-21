<template>
  <div>
    <vs-popup
      :title="'Assign Asset - ' + (asset ? asset.asset_code : '')"
      :active.sync="activePrompt"
      @close="close()"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="assignAsset()">
          <div class="vx-row">
            <div class="vx-col w-full mt-4">
              <ValidationProvider name="Employee" v-slot="{ errors }" rules="required">
                <label class="vs-input--label">Search Employee</label>
                <v-select
                  v-model="selectedEmployee"
                  :options="employeeOptions"
                  label="name"
                  placeholder="Search by name, email, employee ID"
                >
                  <template #no-options>No employees found.</template>
                  <template #option="option">
                    <div>
                      {{ option.name }} <small>({{ option.emp_id }})</small>
                    </div>
                    <small>{{ option.designation }} &mdash; {{ option.email }}</small>
                  </template>
                </v-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>

            <div class="vx-col w-full mt-4" v-if="selectedEmployee">
              <vx-card class="employee-preview-card">
                <div class="flex items-center mb-4">
                  <vs-avatar
                    size="50px"
                    :text="employeeInitials"
                    color="rgba(255,255,255,0.25)"
                    class="mr-3 employee-avatar"
                  />
                  <div>
                    <h5 class="mb-0 text-white">{{ selectedEmployee.name }}</h5>
                    <small class="text-white opacity-75"
                      >Employee ID: {{ selectedEmployee.emp_id || "-" }}</small
                    >
                  </div>
                </div>
                <div class="employee-detail-grid">
                  <div class="employee-detail-item">
                    <span class="employee-detail-label">Designation</span>
                    <span class="employee-detail-value">{{
                      selectedEmployee.designation || "-"
                    }}</span>
                  </div>
                  <div class="employee-detail-item">
                    <span class="employee-detail-label">Department</span>
                    <span class="employee-detail-value">{{
                      selectedEmployee.department || "-"
                    }}</span>
                  </div>
                  <div class="employee-detail-item">
                    <span class="employee-detail-label">Branch</span>
                    <span class="employee-detail-value">{{
                      selectedEmployee.branch || "-"
                    }}</span>
                  </div>
                  <div class="employee-detail-item">
                    <span class="employee-detail-label">Email</span>
                    <span class="employee-detail-value">{{
                      selectedEmployee.email || "-"
                    }}</span>
                  </div>
                </div>
              </vx-card>
            </div>

            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                name="Assigned Date"
                v-slot="{ errors }"
                rules="required"
              >
                <label class="vs-input--label">Assigned Date</label>
                <flat-pickr
                  class="w-full"
                  placeholder="Assigned Date"
                  v-model="form.assigned_date"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <label class="vs-input--label">Expected Return Date</label>
              <flat-pickr
                class="w-full"
                placeholder="Expected Return Date"
                v-model="form.expected_return_date"
              />
            </div>

            <div class="vx-col w-full mt-4">
              <label class="vs-input--label">Accessories Issued</label><br />
              <vs-checkbox
                class="mr-2"
                v-for="item in accessoryOptions"
                :key="item"
                v-model="form.accessories_issued"
                :vs-value="item"
                >{{ item }}</vs-checkbox
              >
            </div>

            <div class="vx-col w-full mt-4">
              <vs-textarea label="Remarks" v-model="form.remarks" />
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="assignAsset()"
                  >Assign Asset</vs-button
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
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import vSelect from "vue-select";

const defaultForm = () => ({
  hs_employee_id: null,
  assigned_date: null,
  expected_return_date: null,
  accessories_issued: [],
  remarks: null,
});

export default {
  props: {
    isAssignActive: {
      type: Boolean,
    },
    asset: {
      required: true,
    },
  },
  components: {
    flatPickr,
    vSelect,
  },
  data() {
    return {
      activePrompt: false,
      accessoryOptions: ["Charger", "Bag", "Mouse", "Dock", "Cable", "Other"],
      employeeOptions: [],
      selectedEmployee: null,
      form: defaultForm(),
    };
  },
  computed: {
    employeeInitials() {
      if (!this.selectedEmployee || !this.selectedEmployee.name) return "?";
      return this.selectedEmployee.name
        .split(" ")
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0].toUpperCase())
        .join("");
    },
  },
  mounted() {
    this.loadEmployees();
  },
  methods: {
    loadEmployees() {
      axios
        .get(route("admin.asset-employees.search"))
        .then((response) => {
          this.employeeOptions = response.data;
        })
        .catch(() => {
          this.ToasterFailed("Failed to load employee list.");
        });
    },
    assignAsset() {
      this.$vs.loading({
        container: ".button-with-loading",
        scale: 0.45,
      });
      this.$refs.form.validate().then((success) => {
        if (!success || !this.selectedEmployee) {
          this.$vs.loading.close(".button-with-loading > .con-vs-loading");
          return;
        }
        if (!this.selectedEmployee.id) {
          this.$vs.loading.close(".button-with-loading > .con-vs-loading");
          this.ToasterFailed("Selected employee is missing an ID. Please reselect.");
          return;
        }
        this.form.hs_employee_id = this.selectedEmployee.id;
        axios
          .post(route("admin.assets.assign", { asset: this.asset.id }), this.form)
          .then((response) => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message);
              this.activePrompt = false;
              this.close();
              this.$emit("asset-assigned");
            } else {
              this.ToasterFailed(response.data.message || "Something went wrong.");
            }
          })
          .catch((error) => {
            if (error.response.status === 422 && error.response.data.errors) {
              this.$refs.form.setErrors(error.response.data.errors);
            }
            this.ToasterFailed(error.response.data.message);
          })
          .finally(() => {
            this.$vs.loading.close(".button-with-loading > .con-vs-loading");
          });
      });
    },
    close() {
      this.form = defaultForm();
      this.selectedEmployee = null;
      this.$emit("close");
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
  watch: {
    isAssignActive(val) {
      this.activePrompt = val;
    },
  },
};
</script>
<style scoped>
.employee-preview-card >>> .vx-card__body {
  background: linear-gradient(118deg, #6957e6, #a389f4);
  border-radius: 6px;
  padding: 1.25rem;
}
.employee-avatar >>> span {
  font-weight: 600;
}
.employee-detail-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 0.85rem 1.5rem;
}
.employee-detail-item {
  display: flex;
  flex-direction: column;
}
.employee-detail-label {
  font-size: 0.72rem;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  color: rgba(255, 255, 255, 0.7);
  margin-bottom: 0.15rem;
}
.employee-detail-value {
  color: #fff;
  font-weight: 600;
  word-break: break-word;
}
@media (max-width: 480px) {
  .employee-detail-grid {
    grid-template-columns: 1fr;
  }
}
</style>
