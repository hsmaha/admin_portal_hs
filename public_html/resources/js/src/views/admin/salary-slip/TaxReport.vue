<template>
  <div v-permission="'salary_slip_view'" class="tax-report">
    <!-- Employee list: click a row to open that employee's tax details under it -->
    <vx-card class="mb-4">
      <div class="flex flex-wrap items-center justify-between mb-4">
        <div>
          <h4>Employee Tax Report</h4>
          <p v-if="overview" class="text-grey text-sm">{{ overview.tax_year }} &middot; click an employee to see their tax history</p>
        </div>
        <vs-button
          icon-pack="feather"
          icon="icon-download"
          :disabled="!overview || !overview.rows.length"
          @click="exportOverview()"
          >Export to Excel</vs-button
        >
      </div>

      <div v-if="overview" ref="tableWrap" class="overflow-x-auto">
        <table class="report-table">
          <thead>
            <tr>
              <th class="arrow-col"></th>
              <th v-for="col in overviewCols" :key="col.key" :class="{ num: col.num }">{{ col.title }}</th>
            </tr>
          </thead>
          <tbody>
            <template v-for="row in overview.rows">
              <tr
                :key="'r' + row.emp_id"
                :ref="'row' + row.emp_id"
                class="clickable"
                :class="{ open: openId === row.emp_id }"
                @click="toggle(row.emp_id)"
              >
                <td class="arrow-col">
                  <feather-icon
                    :icon="openId === row.emp_id ? 'ChevronDownIcon' : 'ChevronRightIcon'"
                    svg-classes="h-4 w-4"
                  />
                </td>
                <td v-for="col in overviewCols" :key="col.key" :class="{ num: col.num }">
                  {{ col.num ? fmt(row[col.key]) : row[col.key] }}
                </td>
              </tr>

              <!-- Details of the opened employee -->
              <tr v-if="openId === row.emp_id" :key="'d' + row.emp_id" class="detail-row">
                <td :colspan="overviewCols.length + 1">
                  <div v-if="!details[row.emp_id]" class="p-4 text-grey">Loading&hellip;</div>
                  <div v-else class="detail-box" :style="{ width: panelWidth }">
                    <!-- 1. This year at a glance -->
                    <div class="figures">
                      <div v-for="f in figures(row)" :key="f.label" class="figure">
                        <span>{{ f.label }}</span>
                        <strong>{{ fmt(f.value) }}</strong>
                      </div>
                    </div>

                    <div class="detail-cols">
                      <!-- 2. Tax paid per tax year -->
                      <div class="col-years">
                        <h6 class="mb-1">Tax Paid by Year</h6>
                        <p class="text-grey text-xs mb-2">Tax year runs July to June. Slips = salary slips generated in that year.</p>
                        <div class="overflow-x-auto">
                        <table class="report-table small">
                          <thead>
                            <tr>
                              <th>Tax Year</th>
                              <th class="num">Slips</th>
                              <th class="num">Salary Paid</th>
                              <th class="num">Tax Paid</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr v-for="y in details[row.emp_id].years" :key="y.tax_year">
                              <td>
                                {{ yearRange(y.tax_year) }}
                                <span v-if="y.tax_year === overview.tax_year" class="current-tag">current</span>
                                <div class="text-grey text-xs">{{ y.tax_year.split(" (")[0] }}</div>
                              </td>
                              <td class="num">{{ y.months }}</td>
                              <td class="num">{{ fmt(y.total_pay) }}</td>
                              <td class="num">{{ fmt(y.income_tax) }}</td>
                            </tr>
                            <tr v-if="!details[row.emp_id].years.length">
                              <td colspan="4" class="text-center text-grey">No salary slips yet.</td>
                            </tr>
                          </tbody>
                        </table>
                        </div>
                      </div>

                      <!-- 3. Month by month -->
                      <div class="col-months">
                        <div class="flex items-center justify-between mb-2">
                          <h6>
                            Monthly Tax History
                            <span class="text-grey text-sm font-normal">({{ details[row.emp_id].records.length }} months)</span>
                          </h6>
                          <vs-button
                            v-if="details[row.emp_id].records.length"
                            size="small"
                            type="border"
                            icon-pack="feather"
                            icon="icon-download"
                            @click="exportEmployee(row)"
                            >Export</vs-button
                          >
                        </div>
                        <div class="overflow-x-auto">
                          <table class="report-table small">
                            <thead>
                              <tr>
                                <th>Month</th>
                                <th class="num">Basic</th>
                                <th class="num">Total Pay</th>
                                <th class="num">Tax Deducted</th>
                                <th class="num">Net Salary</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr v-for="r in visibleRecords(row.emp_id)" :key="r.rec_id">
                                <td>{{ monthLabel(r.salary_month) }}</td>
                                <td class="num">{{ fmt(r.basic_salary) }}</td>
                                <td class="num">{{ fmt(r.total_pay) }}</td>
                                <td class="num">{{ fmt(r.income_tax) }}</td>
                                <td class="num">{{ fmt(r.net_salary) }}</td>
                              </tr>
                              <tr v-if="!details[row.emp_id].records.length">
                                <td colspan="5" class="text-center text-grey">No salary slips yet.</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                        <vs-button
                          v-if="details[row.emp_id].records.length > 12"
                          size="small"
                          type="flat"
                          class="mt-2"
                          @click="showAll = !showAll"
                          >{{ showAll ? "Show last 12 months only" : "Show all " + details[row.emp_id].records.length + " months" }}</vs-button
                        >
                      </div>
                    </div>

                    <!-- 4. This employee's increments -->
                    <h6 class="mb-2">Increments</h6>
                    <increment-table
                      :rows="details[row.emp_id].increments"
                      :show-employee="false"
                      @delete="confirmDelete"
                    />
                  </div>
                </td>
              </tr>
            </template>

            <tr v-if="!overview.rows.length">
              <td :colspan="overviewCols.length + 1" class="text-center text-grey">No employee salaries added yet.</td>
            </tr>
          </tbody>
          <tfoot v-if="overview.rows.length">
            <tr>
              <th></th>
              <th colspan="2">Total</th>
              <th v-for="col in overviewCols.slice(2)" :key="col.key" class="num">
                {{ fmt(overview.totals[col.key]) }}
              </th>
            </tr>
          </tfoot>
        </table>
      </div>
      <p class="text-grey text-sm mt-2">
        "Deducted This Year" counts only salary slips generated in the portal.
      </p>
    </vx-card>

    <!-- All increments -->
    <vx-card class="mb-4">
      <div class="flex flex-wrap items-center justify-between mb-4">
        <h4>Increment History</h4>
        <vs-button
          type="border"
          icon-pack="feather"
          icon="icon-download"
          :disabled="!increments.length"
          @click="exportIncrements()"
          >Export to Excel</vs-button
        >
      </div>
      <increment-table :rows="increments" :show-employee="true" @delete="confirmDelete" />
    </vx-card>
  </div>
</template>

<script>
const MONTHS = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
const fmt = (v) => Number(v || 0).toLocaleString();
const monthLabel = (m) => {
  if (!m) return "";
  const [y, mo] = m.split("-");
  return `${MONTHS[Number(mo) - 1]} ${y}`;
};

// Increment table, used for one employee and for everyone
const IncrementTable = {
  props: { rows: { type: Array, default: () => [] }, showEmployee: Boolean },
  methods: { fmt, monthLabel },
  render(h) {
    const cols = this.showEmployee ? 9 : 8;
    const head = [
      "Effective",
      ...(this.showEmployee ? ["Employee"] : []),
      "Old Salary",
      "New Salary",
      "Increment",
      "Old Tax (Month / Year)",
      "New Tax (Month / Year)",
      "Remarks",
      "",
    ];
    const body = this.rows.length
      ? this.rows.map((inc) =>
          h("tr", { key: inc.id }, [
            h("td", monthLabel(inc.effective_month)),
            ...(this.showEmployee ? [h("td", inc.employee_name)] : []),
            h("td", fmt(inc.previous_salary)),
            h("td", fmt(inc.new_salary)),
            h("td", `${fmt(inc.increment_amount)} (${inc.increment_percent}%)`),
            h("td", `${fmt(inc.previous_monthly_tax)} / ${fmt(inc.previous_annual_tax)}`),
            h("td", `${fmt(inc.new_monthly_tax)} / ${fmt(inc.new_annual_tax)}`),
            h("td", inc.remarks),
            h("td", [
              inc.can_delete
                ? h("feather-icon", {
                    props: { icon: "Trash2Icon", svgClasses: "h-4 w-4 hover:text-danger cursor-pointer" },
                    attrs: { title: "Delete (reverts salary and tax to the old values)" },
                    directives: [{ name: "permission", value: "salary_add_view" }],
                    on: { click: () => this.$emit("delete", inc) },
                  })
                : null,
            ]),
          ])
        )
      : [h("tr", [h("td", { attrs: { colspan: cols }, class: "text-center text-grey" }, "No increments recorded.")])];

    return h("div", { class: "overflow-x-auto" }, [
      h("table", { class: "report-table small" }, [
        h("thead", [h("tr", head.map((t) => h("th", t)))]),
        h("tbody", body),
      ]),
    ]);
  },
};

export default {
  components: { IncrementTable },
  data() {
    return {
      overview: null,
      overviewCols: [
        { key: "name", title: "Employee" },
        { key: "designation", title: "Designation" },
        { key: "basic_salary", title: "Basic Salary", num: true },
        { key: "monthly_tax", title: "Monthly Tax", num: true },
        { key: "net_salary", title: "Net Salary", num: true },
        { key: "annual_tax", title: "Annual Tax", num: true },
        { key: "tax_deducted", title: "Deducted This Year", num: true },
        { key: "tax_remaining", title: "Remaining Tax", num: true },
      ],
      openId: null,
      showAll: false,
      panelWidth: "auto",
      details: {}, // emp_id -> { records, years, increments }
      increments: [],
    };
  },
  mounted() {
    // opened from an employee's "Salary & Tax History": open that employee straight away
    const empId = this.$route.query.emp_id ? Number(this.$route.query.emp_id) : null;
    this.loadOverview().then(() => {
      if (empId) {
        this.toggle(empId);
        this.$nextTick(() => {
          const el = this.$refs["row" + empId];
          if (el && el[0]) el[0].scrollIntoView({ block: "start", behavior: "smooth" });
        });
      }
    });
    this.loadIncrements();
    window.addEventListener("resize", this.measure);
  },
  beforeDestroy() {
    window.removeEventListener("resize", this.measure);
  },
  methods: {
    fmt,
    monthLabel,
    loadOverview() {
      this.$vs.loading({ scale: 0.9 });
      return axios
        .get(`/api/admin/salary/tax-overview`)
        .then((response) => {
          this.overview = response.data.data;
        })
        .catch(() => this.notify("Failed", "Could not load the report.", "danger"))
        .finally(() => this.$vs.loading.close());
    },
    loadIncrements() {
      return axios.get(`/api/admin/salary/increments`).then((response) => {
        this.increments = response.data.data;
      });
    },
    // keep the details panel inside the visible part of the table (no sideways scrolling)
    measure() {
      const el = this.$refs.tableWrap;
      if (el) this.panelWidth = el.clientWidth + "px";
    },
    visibleRecords(empId) {
      const records = this.details[empId].records;
      return this.showAll ? records : records.slice(0, 12);
    },
    yearRange(label) {
      const m = /\((.*)\)/.exec(label);
      return m ? m[1].replace(" - ", " – ") : label;
    },
    toggle(empId) {
      this.openId = this.openId === empId ? null : empId;
      this.showAll = false;
      this.$nextTick(this.measure);
      if (this.openId && !this.details[empId]) this.loadDetails(empId);
    },
    loadDetails(empId) {
      const params = { emp_id: empId };
      Promise.all([
        // whole history: every slip ever generated for this employee
        axios.get(`/api/admin/salary/tax-report`, { params: { ...params, from: "2000-01", to: "2099-12" } }),
        axios.get(`/api/admin/salary/increments`, { params }),
      ])
        .then(([report, increments]) => {
          const records = report.data.data.records; // newest month first
          const years = [];
          records.forEach((r) => {
            let y = years.find((x) => x.tax_year === r.tax_year);
            if (!y) years.push((y = { tax_year: r.tax_year, months: 0, total_pay: 0, income_tax: 0 }));
            y.months += 1;
            y.total_pay += r.total_pay;
            y.income_tax += r.income_tax;
          });
          this.$set(this.details, empId, { records, years, increments: increments.data.data });
        })
        .catch(() => {
          this.openId = null;
          this.notify("Failed", "Could not load this employee's history.", "danger");
        });
    },
    figures(row) {
      return [
        { label: "Monthly Tax", value: row.monthly_tax },
        { label: "Annual Tax", value: row.annual_tax },
        { label: "Deducted This Year", value: row.tax_deducted },
        { label: "Remaining Tax", value: row.tax_remaining },
      ];
    },
    today() {
      const d = new Date();
      return [d.getFullYear(), String(d.getMonth() + 1).padStart(2, "0"), String(d.getDate()).padStart(2, "0")].join("-");
    },
    exportOverview() {
      const rows = [...this.overview.rows, { name: "Total", designation: "", ...this.overview.totals }];
      this.$helpers.exportToExcel(
        rows,
        this.overviewCols.map((c) => c.key),
        `employee-tax-report-${this.today()}`,
        true,
        this.overviewCols.map((c) => c.title),
        "xlsx"
      );
    },
    exportEmployee(row) {
      const rows = this.details[row.emp_id].records.map((r) => ({ ...r, month: monthLabel(r.salary_month) }));
      this.$helpers.exportToExcel(
        rows,
        ["month", "tax_year", "basic_salary", "total_pay", "income_tax", "total_deductions", "net_salary"],
        `tax-history-${row.name.replace(/\s+/g, "-").toLowerCase()}-${this.today()}`,
        true,
        ["Month", "Tax Year", "Basic", "Total Pay", "Tax Deducted", "Total Deductions", "Net Salary"],
        "xlsx"
      );
    },
    exportIncrements() {
      this.$helpers.exportToExcel(
        this.increments,
        ["effective_month", "employee_name", "previous_salary", "new_salary", "increment_amount", "increment_percent",
          "previous_monthly_tax", "new_monthly_tax", "previous_annual_tax", "new_annual_tax", "remarks"],
        `increment-history-${this.today()}`,
        true,
        ["Effective Month", "Employee", "Old Salary", "New Salary", "Increment", "Increment %",
          "Old Monthly Tax", "New Monthly Tax", "Old Annual Tax", "New Annual Tax", "Remarks"],
        "xlsx"
      );
    },
    confirmDelete(inc) {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Delete Increment",
        text: `Delete the ${monthLabel(inc.effective_month)} increment of ${inc.employee_name}? Salary and tax will go back to ${fmt(inc.previous_salary)} / ${fmt(inc.previous_monthly_tax)} per month.`,
        acceptText: "Delete",
        accept: () => {
          axios
            .delete(`/api/admin/salary/increments/${inc.id}`)
            .then((response) => {
              this.notify("Success", response.data.message, "success");
              const reopen = this.openId;
              this.details = {};
              this.openId = null;
              this.loadOverview().then(() => reopen && this.toggle(reopen));
              this.loadIncrements();
            })
            .catch((err) => {
              const msg = (err.response && err.response.data && err.response.data.message) || "Something went wrong.";
              this.notify("Failed", msg, "danger");
            });
        },
      });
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

<style>
/* not scoped: the increment table is a child component; everything is under .tax-report */
.tax-report .report-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.9rem;
}
.tax-report .report-table th,
.tax-report .report-table td {
  padding: 0.55rem 0.75rem;
  border-bottom: 1px solid rgba(0, 0, 0, 0.08);
  text-align: left;
  white-space: nowrap;
}
.tax-report .report-table thead th,
.tax-report .report-table tfoot th {
  background: rgba(0, 0, 0, 0.03);
  font-weight: 600;
}
.tax-report .report-table th.num,
.tax-report .report-table td.num {
  text-align: right;
}
.tax-report .report-table.small {
  font-size: 0.85rem;
  background: #fff;
}
.tax-report .report-table.small th,
.tax-report .report-table.small td {
  padding: 0.4rem 0.6rem;
}
.tax-report .arrow-col {
  width: 2rem;
  padding-right: 0 !important;
}
.tax-report .report-table tr.clickable {
  cursor: pointer;
}
.tax-report .report-table tr.clickable:hover,
.tax-report .report-table tr.open {
  background: rgba(var(--vs-primary), 0.06);
}
.tax-report .report-table tr.open td {
  font-weight: 600;
}
.tax-report .detail-row > td {
  background: rgba(var(--vs-primary), 0.03);
  padding: 0 !important;
  white-space: normal;
}
.tax-report .detail-box {
  position: sticky;
  left: 0;
  box-sizing: border-box;
  padding: 1rem 1.25rem 1.25rem;
  border-left: 3px solid rgba(var(--vs-primary), 1);
}
.tax-report .figures {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
  margin-bottom: 1rem;
}
.tax-report .figure {
  background: #fff;
  border-radius: 6px;
  padding: 0.6rem 1rem;
  min-width: 160px;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
}
.tax-report .figure span {
  display: block;
  font-size: 0.75rem;
  color: #888;
}
.tax-report .figure strong {
  font-size: 1.15rem;
}
.tax-report .detail-cols {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-start;
  gap: 1.5rem;
  margin-bottom: 1rem;
}
/* tax-year table takes the width it needs; monthly table gets the rest, or moves below on narrow screens */
.tax-report .col-years {
  flex: 0 1 auto;
  max-width: 100%;
  min-width: 0;
}
.tax-report .col-months {
  flex: 1 1 480px;
  min-width: 0;
}
.tax-report .current-tag {
  background: rgba(var(--vs-success), 0.15);
  color: rgba(var(--vs-success), 1);
  border-radius: 999px;
  padding: 0 0.5rem;
  font-size: 0.7rem;
  margin-left: 0.3rem;
}
</style>
