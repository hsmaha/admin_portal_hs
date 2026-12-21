<template>
  <div>
    <vs-button icon-pack="feather" icon="icon-plus" @click="activePrompt = true">Add Salary</vs-button>
    <vs-popup title="Add Employee Salary" :active.sync="activePrompt" @close="close()">
      <div class="vx-row">
        <div class="vx-col w-full mt-4">
          <vs-select
            v-model="username"
            class="w-full select-large"
            placeholder="Select Employee"
            autocomplete
          >
            <vs-select-item
              v-for="(counselor, index) in counselors"
              :key="index"
              :value="counselor.emp_id"
              :text="counselor.first_name + ' ' + counselor.last_name"
              class="w-full"
            />
          </vs-select>
        </div>
      </div>
      <div class="vx-row">
        <div class="vx-col w-full mt-4">
          <label class="vs-input--label">Basic Salary</label>
          <vs-input
            v-model="basic_salary"
            type="number"
            class="w-full"
            placeholder="Monthly basic salary"
            name="basic_salary"
          />
        </div>
      </div>

      <div v-if="tax" class="tax-box mt-4">
        <div class="flex items-center justify-between mb-3">
          <span class="font-semibold">
            <span class="mr-1">%</span> Income Tax (auto calculated)
          </span>
          <span class="fy-badge">{{ fyLabel }}</span>
        </div>
        <div class="tax-row">
          <span>Annual Salary</span><span>Rs {{ fmt(tax.annualSalary) }}</span>
        </div>
        <div class="tax-row">
          <span>Annual Tax</span><span>Rs {{ fmt(tax.annualTax) }}</span>
        </div>
        <div class="tax-row">
          <span>Tax Slab / Effective Rate</span>
          <span>{{ tax.rate }}% / {{ tax.effectiveRate }}%</span>
        </div>
        <div class="tax-row font-bold text-dark">
          <span>Monthly Tax Deduction</span><span>Rs {{ fmt(tax.monthlyTax) }}</span>
        </div>
        <div class="tax-row">
          <span>Net Monthly (after tax)</span><span>Rs {{ fmt(tax.netMonthly) }}</span>
        </div>
      </div>
      <p v-if="slabsMissing" class="text-danger text-sm mt-3">
        No tax slabs found. Add them with the "Tax Slabs" button first.
      </p>

      <div class="mt-4 flex justify-end">
        <vs-button :disabled="!canSubmit" @click="ConfirmAdd">Submit</vs-button>
      </div>
    </vs-popup>
  </div>
</template>
<script>
import { loadTaxSlabs, calculateTax, fiscalYearLabel } from "../taxSlabs";

export default {
  data() {
    return {
      activePrompt: false,
      counselors: [],
      username: "",
      basic_salary: "",
      slabs: [],
      slabsMissing: false,
      fyLabel: fiscalYearLabel(),
    };
  },
  computed: {
    // Annual tax from the slabs on (basic x 12); monthly deduction = annual / 12
    tax() {
      const basic = Number(this.basic_salary);
      if (!basic || basic <= 0) return null;
      const annualSalary = basic * 12;
      const { tax, rate } = calculateTax(annualSalary, this.slabs);
      const monthlyTax = Math.round(tax / 12);
      return {
        annualSalary,
        annualTax: tax,
        rate,
        effectiveRate: ((tax / annualSalary) * 100).toFixed(2),
        monthlyTax,
        netMonthly: basic - monthlyTax,
      };
    },
    canSubmit() {
      return this.username !== "" && this.tax !== null;
    },
  },
  watch: {
    activePrompt() {
      if (this.activePrompt === true) {
        loadTaxSlabs().then((slabs) => {
          this.slabs = slabs;
          this.slabsMissing = !slabs.length;
        });
        this.EmployeeList();
      }
    },
  },
  methods: {
    fmt(v) {
      return Number(v || 0).toLocaleString();
    },
    close() {
      this.username = "";
      this.basic_salary = "";
    },
    ConfirmAdd() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/AddSalary`, {
          user_id: this.username,
          basic_salary: this.basic_salary,
          // the server recalculates these from the same slabs
          income_tax_deduction: this.tax.monthlyTax,
          annual_tax: this.tax.annualTax,
        })
        .then((response) => {
          this.ToasterSuccess(response.data.message);
          this.$emit("add-salary");
          this.activePrompt = false;
          this.close();
        })
        .catch((err) => {
          const msg =
            (err.response && err.response.data && err.response.data.message) || err;
          this.ToasterFailed(msg);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    EmployeeList() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/employeeList`)
        .then((response) => {
          this.counselors = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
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

<style scoped>
.tax-box {
  border: 1px dashed rgba(var(--vs-primary), 0.5);
  background: rgba(var(--vs-primary), 0.05);
  border-radius: 6px;
  padding: 0.9rem 1rem;
  font-size: 0.85rem;
}
.tax-row {
  display: flex;
  justify-content: space-between;
  padding: 0.2rem 0;
  color: #626262;
}
.tax-row.text-dark {
  color: #2c2c2c;
}
.fy-badge {
  background: #10163a;
  color: #fff;
  border-radius: 999px;
  padding: 0.15rem 0.7rem;
  font-size: 0.75rem;
  font-weight: 600;
}
</style>
