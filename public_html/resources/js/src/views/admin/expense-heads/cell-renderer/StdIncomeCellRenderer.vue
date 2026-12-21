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
            @click="editPettyCash()"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Edit</span>
          </li>
          <!-- <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="generateVoucher()"
          >
            <feather-icon icon="PrinterIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Generate Voucher</span>
          </li> -->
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
    <vs-popup title="Edit Expense" :active.sync="EditPrompt">
      <ValidationObserver ref="form">
        <form @keyup.enter="saveIncentive()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Agent"
                rules="required"
                vid="Select Agent"
              >
                <vs-select
                  v-model="agent_id"
                  class="w-full select-large"
                  placeholder="Select Agent"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(agent, index) in agents"
                    :key="index"
                    :value="agent.manager_name"
                    :text="
                      agent.company_name +
                      ' | ' +
                      agent.manager_name +
                      ' - ' +
                      agent.company_city +
                      (agent.branch_add ? ' - ' + agent.branch_add : '')
                    "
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
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Country"
                rules="required"
              >
                <label><small>Country</small></label>

                <vs-select
                  v-model="country"
                  class="w-full select-large"
                  placeholder="Select Country"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(item, index) in countries"
                    :key="index"
                    :value="item.id"
                    :text="item.name"
                    class="w-full mt-4"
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
                name="Select University"
                rules="required"
              >
                <vs-select
                  v-model="university"
                  class="w-full select-large"
                  placeholder="Select University"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(university, index) in universities"
                    :key="index"
                    :value="university.title"
                    :text="university.title"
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
                name="Enter Amount"
                rules="required|integer"
                vid="expenseAmount"
              >
                <vs-input v-model="expenseAmount" class="w-full" label="Enter Amount" />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Description"
                rules="required"
                vid="expenseDesc"
              >
                <vs-input
                  v-model="expenseDesc"
                  class="w-full"
                  label="Enter Description"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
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
export default {
  name: "StdIncomeCellRenderer",
  data() {
    return {
      EditPrompt: false,
      expenseAmount: "",
      expenseDesc: "",
      universities: [],
      countries: [],
      country: "",
      university: "",
      agent_id: "",
    };
  },
  watch: {
    country(newValue, oldValue) {
      this.fetchUniversities();
    },
  },
  mounted() {
    this.fetchCountries();
    this.fetchUniversities();
    this.fetchAgent();
    console.log("params.data", this.params.data);
    console.log("params.value", this.params.value);
  },
  methods: {
    UpdateRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/UpdateStdComInc/${this.params.data.income_id}`, {
          agent: this.agent_id,
          university: this.university,
          expenseAmount: this.expenseAmount,
          country: this.country,
          expenseDesc: this.expenseDesc,
        })
        .then((resp) => {
          console.log(resp);
          if (resp.data.status == 200) {
            this.EditPrompt = false;
            this.ToasterSuccess("Updated Successfully");
            this.$root.$emit(this.params.value);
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
    fetchAgent() {
      axios
        .get(`/api/admin/allAgents`)
        .then((response) => {
          console.log("agents", response.data.data);
          this.agents = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {});
    },
    fetchCountries() {
      axios
        .get(route("admin.courses.countries"))
        .then((response) => {
          console.log("country");
          this.countries = response.data;
        })
        .finally(() => {});
    },
    fetchUniversities() {
      axios
        .get(route("admin.application.universities"), {
          params: {
            country_id: this.country,
          },
        })
        .then((response) => {
          this.universities = response.data;
          console.log("uni", this.universities);
        });
    },
    generateVoucher() {
      this.$router.push({
        name: "admin-voucher",
        params: {
          id: this.params.data.income_id,
        },
      });
    },
    editPettyCash() {
      console.log(this.params.data.income_id, this.params.data);
      this.EditPrompt = true;
      this.expenseAmount = this.params.data.amount;
      this.expenseDesc = this.params.data.description;
      this.agent_id = this.params.data.agent;
      this.university = this.params.data.university;
      this.country = this.params.data.country_id;
      //   this.$root.$emit("edit-petty-cash", this.params.data);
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
        .delete(`/api/admin/DeleteStdComInc/${this.params.data.income_id}`)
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
