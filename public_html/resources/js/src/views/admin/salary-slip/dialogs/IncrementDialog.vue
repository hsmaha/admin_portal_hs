<template>
  <div style="display: contents">
    <vs-button v-if="showButton" type="border" icon-pack="feather" icon="icon-trending-up" @click="open()">Add Increment</vs-button>
    <vs-popup :title="editing ? 'Edit Scheduled Increment' : 'Salary Increment'" :active.sync="activePrompt" @close="reset()">
      <div class="vx-row">
        <div class="vx-col w-full mt-2">
          <label class="vs-input--label">Employee</label>
          <vs-select
            v-model="empId"
            class="w-full select-large"
            placeholder="Select Employee"
            :disabled="!!editing"
            autocomplete
          >
            <vs-select-item
              v-for="emp in employees"
              :key="emp.emp_id"
              :value="emp.emp_id"
              :text="emp.first_name + ' ' + emp.last_name"
              class="w-full"
            />
          </vs-select>
        </div>
        <div class="vx-col w-full mt-4">
          <label class="vs-input--label">Effective From (month)</label>
          <input v-model="effectiveMonth" type="month" class="w-full month-input" />
          <small class="text-grey">
            The salary stays the same until the slip for this month is generated; that slip and later ones use the new salary.
          </small>
        </div>
      </div>

      <div v-if="ctx" class="mt-4 p-3 rounded inc-box">
        <div class="flex justify-between">
          <span>Current Salary</span><b>{{ fmt(ctx.current_salary) }}</b>
        </div>
        <div class="flex justify-between">
          <span>Current Monthly Tax</span><b>{{ fmt(ctx.current_monthly_tax) }}</b>
        </div>
        <div class="flex justify-between">
          <span>Current Annual Tax</span><b>{{ fmt(ctx.current_annual_tax) }}</b>
        </div>
        <div class="flex justify-between mt-2">
          <span>{{ ctx.tax_year.split(" (")[0] }} &mdash; salary before this month</span>
          <b>{{ fmt(ctx.income_before) }}</b>
        </div>
        <div class="flex justify-between">
          <span>{{ ctx.tax_year.split(" (")[0] }} &mdash; tax before this month</span>
          <b>{{ fmt(ctx.tax_paid_before) }}</b>
        </div>
        <small class="text-grey block">Includes months with no slip yet, at the current salary and tax.</small>
        <div class="flex justify-between">
          <span>Months left in tax year (incl. effective month)</span>
          <b>{{ ctx.months_remaining }}</b>
        </div>
      </div>
      <p v-if="ctxError" class="text-danger mt-4">{{ ctxError }}</p>

      <template v-if="ctx">
        <div class="vx-row">
          <div class="vx-col sm:w-1/2 w-full mt-4">
            <vs-input
              v-model="newSalary"
              type="number"
              class="w-full"
              label="New Basic Salary"
              @input="applySlab"
            />
            <small v-if="incrementAmount !== null" class="text-success">
              Increment: {{ fmt(incrementAmount) }} ({{ incrementPercent }}%)
            </small>
            <small v-if="slabInfo" class="block text-grey">{{ slabInfo }}</small>
          </div>
          <div class="vx-col sm:w-1/2 w-full mt-4">
            <vs-input
              v-model="newAnnualTax"
              type="number"
              class="w-full"
              label="New Annual Tax (whole tax year)"
              @input="onAnnualInput"
            />
          </div>
        </div>
        <div class="vx-row">
          <div class="vx-col sm:w-1/2 w-full mt-4">
            <vs-input
              v-model="newMonthlyTax"
              type="number"
              class="w-full"
              label="New Monthly Tax"
              @input="onMonthlyInput"
            />
            <small class="text-grey">
              = (annual tax &minus; already deducted) / months left
            </small>
          </div>
          <div class="vx-col sm:w-1/2 w-full mt-4">
            <vs-input v-model="remarks" class="w-full" label="Remarks (optional)" />
          </div>
        </div>
        <div class="mt-6 flex justify-end">
          <vs-button :disabled="!canSave" @click="save()">{{ editing ? "Update Increment" : "Schedule Increment" }}</vs-button>
        </div>
      </template>
    </vs-popup>
  </div>
</template>

<script>
import { loadTaxSlabs, calculateTax } from "../taxSlabs";

export default {
  props: {
    showButton: { type: Boolean, default: true },
  },
  data() {
    return {
      activePrompt: false,
      editing: null, // increment being edited
      employees: [],
      empId: "",
      effectiveMonth: this.thisMonth(),
      ctx: null,
      ctxError: "",
      newSalary: "",
      newMonthlyTax: "",
      newAnnualTax: "",
      remarks: "",
      slabs: [],
      slabInfo: "",
    };
  },
  computed: {
    incrementAmount() {
      if (!this.ctx || this.newSalary === "") return null;
      return Number(this.newSalary) - Number(this.ctx.current_salary);
    },
    incrementPercent() {
      if (!this.ctx || !Number(this.ctx.current_salary)) return 0;
      return ((this.incrementAmount / Number(this.ctx.current_salary)) * 100).toFixed(2);
    },
    canSave() {
      return (
        this.ctx &&
        Number(this.newSalary) > 0 &&
        this.newMonthlyTax !== "" &&
        this.newAnnualTax !== ""
      );
    },
  },
  watch: {
    empId() {
      if (!this.editing) this.newSalary = "";
      this.loadContext();
    },
    effectiveMonth() {
      this.loadContext();
    },
  },
  mounted() {
    this.$root.$on("open-increment", this.openFor);
  },
  beforeDestroy() {
    this.$root.$off("open-increment", this.openFor);
  },
  methods: {
    thisMonth() {
      const d = new Date();
      return d.getFullYear() + "-" + String(d.getMonth() + 1).padStart(2, "0");
    },
    fmt(v) {
      return Number(v || 0).toLocaleString();
    },
    open() {
      this.activePrompt = true;
      loadTaxSlabs().then((slabs) => (this.slabs = slabs));
      if (!this.employees.length) this.loadEmployees();
    },
    // called by the report page: edit a scheduled increment
    openEdit(inc) {
      this.reset();
      this.editing = inc;
      this.open();
      this.effectiveMonth = inc.effective_month;
      this.empId = Number(inc.emp_id);
    },
    openFor(empId) {
      if (!this.showButton) return; // only the page-level instance handles row actions
      this.open();
      this.empId = Number(empId);
    },
    loadEmployees() {
      axios.get(`/api/admin/employeeList`).then((response) => {
        this.employees = response.data.data;
      });
    },
    loadContext() {
      this.ctx = null;
      this.ctxError = "";
      if (!this.empId || !this.effectiveMonth) return;
      axios
        .get(`/api/admin/salary/increment-context/${this.empId}`, {
          params: { month: this.effectiveMonth, exclude: this.editing ? this.editing.id : undefined },
        })
        .then((response) => {
          this.ctx = response.data.data;
          if (this.editing && this.newSalary === "") {
            // first load of an edit: show the saved values
            this.newSalary = this.editing.new_salary;
            this.newMonthlyTax = this.editing.new_monthly_tax;
            this.newAnnualTax = this.editing.new_annual_tax;
            this.remarks = this.editing.remarks || "";
          } else if (this.newSalary !== "") {
            this.applySlab(); // effective month changed: recalculate for the typed salary
          } else {
            this.newMonthlyTax = this.ctx.current_monthly_tax;
            this.newAnnualTax = this.ctx.current_annual_tax;
          }
        })
        .catch((err) => {
          this.ctxError =
            (err.response && err.response.data && err.response.data.message) ||
            "Could not load salary details.";
        });
    },
    // New salary typed -> income for the tax year = salary before the effective month
    // + new salary for the remaining months; annual tax comes from the slabs on that income.
    applySlab() {
      if (!this.ctx || this.newSalary === "") {
        this.slabInfo = "";
        return;
      }
      const left = this.ctx.months_remaining;
      const income = Number(this.ctx.income_before) + Number(this.newSalary) * left;
      const { tax, rate } = calculateTax(income, this.slabs);
      this.newAnnualTax = tax;
      this.onAnnualInput();
      this.slabInfo = `Income this tax year ${income.toLocaleString()} - tax slab ${rate}%`;
    },
    // Annual tax entered -> spread what is still unpaid over the remaining months
    onAnnualInput() {
      if (!this.ctx || this.newAnnualTax === "") return;
      const months = Math.max(1, this.ctx.months_remaining);
      const left = Math.max(0, Number(this.newAnnualTax) - Number(this.ctx.tax_paid_before));
      this.newMonthlyTax = Math.round(left / months);
    },
    // Monthly tax entered -> annual = already deducted + monthly x remaining months
    onMonthlyInput() {
      if (!this.ctx || this.newMonthlyTax === "") return;
      this.newAnnualTax = Math.round(
        Number(this.ctx.tax_paid_before) +
          Number(this.newMonthlyTax) * this.ctx.months_remaining
      );
    },
    save() {
      this.$vs.loading({ scale: 0.9 });
      const request = this.editing
        ? axios.put(`/api/admin/salary/increments/${this.editing.id}`, this.payload())
        : axios.post(`/api/admin/salary/increments`, this.payload());
      request
        .then((response) => {
          this.notify("Success", response.data.message, "success");
          this.activePrompt = false;
          this.reset();
          this.$root.$emit("update-salary");
        })
        .catch((err) => {
          const msg =
            (err.response && err.response.data && err.response.data.message) ||
            "Something went wrong.";
          this.notify("Failed", msg, "danger");
        })
        .finally(() => this.$vs.loading.close());
    },
    payload() {
      return {
          emp_id: this.empId,
          effective_month: this.effectiveMonth,
          new_salary: this.newSalary,
          new_monthly_tax: this.newMonthlyTax,
          new_annual_tax: this.newAnnualTax,
          remarks: this.remarks,
      };
    },
    reset() {
      this.editing = null;
      this.empId = "";
      this.effectiveMonth = this.thisMonth();
      this.ctx = null;
      this.ctxError = "";
      this.newSalary = "";
      this.newMonthlyTax = "";
      this.newAnnualTax = "";
      this.remarks = "";
      this.slabInfo = "";
    },
    notify(title, text, color) {
      this.$vs.notify({
        title,
        text,
        color,
        iconPack: "feather",
        position: "bottom-center",
        icon: color === "success" ? "icon-check-circle" : "icon-alert-circle",
      });
    },
  },
};
</script>

<style scoped>
.month-input {
  padding: 0.6rem;
  border: 1px solid rgba(0, 0, 0, 0.2);
  border-radius: 5px;
}
.inc-box {
  background: rgba(var(--vs-primary), 0.06);
  line-height: 1.9;
}
</style>
