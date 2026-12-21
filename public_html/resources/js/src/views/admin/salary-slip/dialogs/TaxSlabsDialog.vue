<template>
  <div style="display: contents">
    <vs-button type="border" icon-pack="feather" icon="icon-percent" @click="open()">Tax Slabs</vs-button>
    <vs-popup title="Income Tax Slabs (annual income)" :active.sync="activePrompt">
      <p class="text-grey text-sm mb-3">
        Tax = fixed tax + rate % of the income above "From". Leave "To" empty for the last slab.
      </p>
      <table class="slab-table">
        <thead>
          <tr>
            <th>From (annual)</th>
            <th>To (annual)</th>
            <th>Fixed Tax</th>
            <th>Rate %</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(slab, i) in slabs" :key="i">
            <td><vs-input v-model="slab.min_income" type="number" class="w-full" /></td>
            <td><vs-input v-model="slab.max_income" type="number" class="w-full" placeholder="and above" /></td>
            <td><vs-input v-model="slab.fixed_tax" type="number" class="w-full" /></td>
            <td><vs-input v-model="slab.rate" type="number" class="w-full" /></td>
            <td>
              <feather-icon
                icon="Trash2Icon"
                svg-classes="h-4 w-4 hover:text-danger cursor-pointer"
                @click="slabs.splice(i, 1)"
              />
            </td>
          </tr>
        </tbody>
      </table>
      <vs-button type="border" size="small" class="mt-3" @click="addRow()">+ Add slab</vs-button>

      <div class="mt-6 flex justify-between flex-wrap">
        <vs-button color="danger" type="border" @click="confirmApply()">
          Apply slabs to all employees
        </vs-button>
        <vs-button @click="save()">Save Slabs</vs-button>
      </div>
    </vs-popup>
  </div>
</template>

<script>
import { loadTaxSlabs, clearTaxSlabCache } from "../taxSlabs";

export default {
  data() {
    return { activePrompt: false, slabs: [] };
  },
  methods: {
    open() {
      this.activePrompt = true;
      loadTaxSlabs(true).then((slabs) => {
        this.slabs = slabs.map((s) => ({ ...s, max_income: s.max_income === null ? "" : s.max_income }));
      });
    },
    addRow() {
      const last = this.slabs[this.slabs.length - 1];
      this.slabs.push({ min_income: last ? last.max_income || "" : 0, max_income: "", fixed_tax: 0, rate: 0 });
    },
    save() {
      this.$vs.loading({ scale: 0.9 });
      return axios
        .post(`/api/admin/salary/tax-slabs`, { slabs: this.slabs })
        .then((response) => {
          clearTaxSlabCache();
          this.notify("Success", response.data.message, "success");
          this.$root.$emit("update-salary");
          return true;
        })
        .catch((err) => {
          this.fail(err);
          return false;
        })
        .finally(() => this.$vs.loading.close());
    },
    confirmApply() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Apply tax slabs to all employees",
        text: "This saves the slabs, then recalculates the annual and monthly tax of every employee. Salary and tax already paid on this tax year's slips are counted, and the remaining tax is spread over the months left. Manually entered tax amounts will be replaced.",
        acceptText: "Apply",
        accept: () => {
          this.save().then((saved) => {
            if (!saved) return;
            axios
              .post(`/api/admin/salary/tax-slabs/apply`)
              .then((response) => {
                this.notify("Success", response.data.message, "success");
                this.$root.$emit("update-salary");
              })
              .catch((err) => this.fail(err));
          });
        },
      });
    },
    fail(err) {
      const msg = (err.response && err.response.data && err.response.data.message) || "Something went wrong.";
      this.notify("Failed", msg, "danger");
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
.slab-table {
  width: 100%;
  border-collapse: collapse;
}
.slab-table th {
  text-align: left;
  font-weight: 600;
  padding: 0.3rem;
}
.slab-table td {
  padding: 0.3rem;
}
</style>
