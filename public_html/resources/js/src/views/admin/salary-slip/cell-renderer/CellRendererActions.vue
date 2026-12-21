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
            @click="editSalRecord()"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Edit</span>
          </li>
          <li
            v-permission="'salary_add_view'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="$root.$emit('open-increment', params.data.emp_id)"
          >
            <feather-icon icon="TrendingUpIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Increment</span>
          </li>
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="
              $router.push({
                name: 'admin-salary-tax-report',
                query: { emp_id: params.data.emp_id },
              })
            "
          >
            <feather-icon icon="FileTextIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Salary &amp; Tax History</span>
          </li>
          <li
            v-permission="'payment_delete_action'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmDeleteRecord()"
          >
            <feather-icon icon="Trash2Icon" svg-classes="w-4 h-4" />
            <span class="ml-2">Delete</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
    <vs-popup title="Edit Salary" :active.sync="EditPrompt">
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Salary Amount"
                rules="required|integer"
                vid="updatedBasicSalary"
              >
                <vs-input
                  v-model="updatedBasicSalary"
                  class="w-full"
                  label="Enter Salary Amount"
                  @input="applySlab"
                />
                <small v-if="slabInfo" class="text-grey">{{ slabInfo }}</small>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Monthly Income Tax"
                rules="required|integer"
                vid="updatedIncomeTax"
              >
                <vs-input
                  v-model="updatedIncomeTax"
                  class="w-full"
                  label="Enter Monthly Income Tax"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <vs-input
                v-model="updatedAnnualTax"
                class="w-full"
                label="Enter Annual Income Tax"
              />
              <small class="text-grey">
                For a salary raise use "Increment" instead, so it is kept in the history.
              </small>
            </div>
          </div>
          <!-- <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Professional Tax"
                rules="required|integer"
                vid="updatedProfTax"
              >
                <vs-input
                  v-model="updatedProfTax"
                  class="w-full"
                  label="Enter Professional Tax"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div> -->
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <div class="ml-auto float-right">
                  <vs-button id="button-with-loading" class="mt-2" @click="UpdateRecord()"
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
import { loadTaxSlabs, calculateTax } from "../taxSlabs";

export default {
  name: "ExpenseCellRenderer",
  data() {
    return {
      EditPrompt: false,
      updatedBasicSalary: "",
      updatedIncomeTax: "",
      updatedAnnualTax: "",
      updatedProfTax: "",
      slabs: [],
      slabInfo: "",
    };
  },
  mounted() {
    console.log("params.data", this.params.data);
  },
  methods: {
    // Salary changed -> recalculate tax from slabs (can still be overwritten by hand)
    applySlab() {
      if (this.updatedBasicSalary === "") return;
      const annualSalary = Number(this.updatedBasicSalary) * 12;
      const { tax, rate } = calculateTax(annualSalary, this.slabs);
      this.updatedAnnualTax = tax;
      this.updatedIncomeTax = Math.round(tax / 12);
      this.slabInfo = `Annual salary ${annualSalary.toLocaleString()} - tax slab ${rate}%`;
    },
    UpdateRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/UpdateSalary/${this.params.data.sal_id}`, {
          updatedBasicSalary: this.updatedBasicSalary,
          updatedIncomeTax: this.updatedIncomeTax,
          updatedAnnualTax: this.updatedAnnualTax,
          // updatedProfTax: this.updatedProfTax,
        })
        .then((resp) => {
          console.log(resp);
          if (resp.data.status == 200) {
            this.EditPrompt = false;
            this.ToasterSuccess("Updated Successfully");
            this.$root.$emit("update-salary");
          } else {
            this.ToasterFailed("Something went wrong.");
          }
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          this.ToasterFailed(err.response.data.message);
        });
    },

    editSalRecord() {
      console.log(this.params.data.sal_id, this.params.data);
      this.EditPrompt = true;
      this.slabInfo = "";
      loadTaxSlabs().then((slabs) => (this.slabs = slabs));
      this.updatedBasicSalary = this.params.data.basic_salary;
      this.updatedIncomeTax = this.params.data.income_tax_deduction;
      this.updatedAnnualTax = this.params.data.annual_tax;
      // this.updatedProfTax = this.params.data.prof_tax;
    },
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Delete",
        text: "You are about to delete an entry. This Action is irreversible",
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },
    deleteRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .delete(`/api/admin/DeleteSalary/${this.params.data.sal_id}`)
        .then((resp) => {
          if (resp.data.status == 200) {
            this.removeSelected();
            this.ToasterSuccess(resp.data.message);
          } else {
            this.ToasterFailed("Something went wrong.");
          }
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          this.ToasterFailed(err.response.data.message);
        });
    },
    removeSelected() {
      const selectedData = this.params.api.getSelectedRows();
      this.params.api.updateRowData({ remove: selectedData });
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
