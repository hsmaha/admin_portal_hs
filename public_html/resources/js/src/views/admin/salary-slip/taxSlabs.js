// Tax slabs shared by the salary dialogs. Same formula as App\TaxSlab::calculate():
// tax = fixed_tax + rate% of the annual income above min_income.

let cache = null;

export function loadTaxSlabs(force = false) {
  if (cache && !force) return Promise.resolve(cache);
  return axios.get(`/api/admin/salary/tax-slabs`).then((response) => {
    cache = response.data.data || [];
    return cache;
  });
}

export function clearTaxSlabCache() {
  cache = null;
}

export function calculateTax(annualIncome, slabs) {
  const income = Number(annualIncome) || 0;
  for (const slab of slabs || []) {
    const min = Number(slab.min_income);
    const max = slab.max_income === null || slab.max_income === "" ? null : Number(slab.max_income);
    if (income > min && (max === null || income <= max)) {
      return {
        tax: Math.round(Number(slab.fixed_tax) + ((income - min) * Number(slab.rate)) / 100),
        rate: Number(slab.rate),
      };
    }
  }
  return { tax: 0, rate: 0 };
}

// Pakistan tax year runs July-June: "FY 2026-27" for Jul 2026 - Jun 2027
export function fiscalYearLabel(date = new Date()) {
  const start = date.getMonth() + 1 >= 7 ? date.getFullYear() : date.getFullYear() - 1;
  return `FY ${start}-${String(start + 1).slice(-2)}`;
}
