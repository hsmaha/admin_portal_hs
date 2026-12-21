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
        <form>
          <div class="vx-row">
            <div
              v-if="this.params.data.region != null"
              class="vx-col sm:w-1/1 w-full mt-4"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Region"
                vid="province_id"
                rules="required"
              >
                <vs-select
                  v-model="province_id"
                  class="w-full select-large"
                  placeholder="Select Region"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(province, index) in provinces"
                    :key="index"
                    :value="province.name"
                    :text="province.name"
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
  name: "ExpenseCellRenderer",
  data() {
    return {
      EditPrompt: false,
      province_id: "",
      expenseAmount: "",
      expenseDesc: "",
      provinces: [],
    };
  },
  mounted() {
    this.fetchProvinces();
    console.log("params.data", this.params.data);
    console.log("params.value", this.params.value);
  },
  methods: {
    UpdateRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/UpdateExpense/${this.params.data.exp_id}`, {
          expenseAmount: this.expenseAmount,
          province_id: this.province_id,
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
    fetchProvinces() {
      axios
        .get(route("admin.provinces"))
        .then((response) => {
          console.log("province fetch", response);
          this.provinces = response.data;
          this.provinces.push({ id: 6, name: "Karachi(Gulshan)" });
        })
        .finally(() => {});
    },
    generateVoucher() {
      this.$router.push({
        name: "admin-voucher",
        params: {
          id: this.params.data.exp_id,
        },
      });
    },
    editPettyCash() {
      console.log(this.params.data.exp_id, this.params.data);
      this.EditPrompt = true;
      this.province_id = this.params.data.region;
      this.expenseAmount = this.params.data.amount;
      this.expenseDesc = this.params.data.description;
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
        .delete(`/api/admin/DeleteExpense/${this.params.data.exp_id}`)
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
