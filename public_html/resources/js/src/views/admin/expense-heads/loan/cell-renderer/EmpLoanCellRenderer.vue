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
            @click="editRecord()"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Edit</span>
          </li>
          <li
            v-permission="'allowance_delete_action'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmDeleteRecord()"
          >
            <feather-icon icon="Trash2Icon" svg-classes="w-4 h-4" />
            <span class="ml-2">Delete</span>
          </li>
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="changeStatus()"
          >
            <feather-icon icon="Trash2Icon" svg-classes="w-4 h-4" />
            <span class="ml-2">Change Status</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
    <vs-popup title="" :active.sync="modalShow" button-close-hidden @close="hiddenClose">
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <vs-select
                v-model="lstatus"
                class="w-full select-large mt-2 mb-2"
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
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <div class="ml-auto float-right">
                  <vs-button
                    id="button-with-loading"
                    class="mt-2"
                    @click="updateLoanStatus()"
                    >Update</vs-button
                  >
                </div>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
    <vs-popup title="Edit Record" :active.sync="EditPrompt">
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Updated Bonus"
                rules="required|integer"
                vid="updatedAnnualBonus"
              >
                <vs-input
                  v-model="updatedAnnualBonus"
                  class="w-full"
                  label="Enter Updated Bonus"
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
                    >Change Status</vs-button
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
export default {
  name: "AnnualBonusCellRenderer",
  components: {
    flatPickr,
    // ExportExcel,
  },
  data() {
    return {
      EditPrompt: false,
      modalShow: false,
      updatedAnnualBonus: "",
      statuses: [
        { id: 1, value: "Active" },
        { id: 2, value: "Skipped" },
        { id: 3, value: "Completed" },
      ],
      lstatus: null,
    };
  },
  mounted() {
    console.log("params.data", this.params.data);
  },
  watch: {},
  methods: {
    updateLoanStatus() {
      this.$vs.loading({
        scale: 0.9,
      });

      axios
        .post(`/api/admin/UpdateLoanStatus/${this.params.data.loan_id}`, {
          status: this.lstatus,
        })
        .then((resp) => {
          console.log(resp);
          if (resp.data.status == 200) {
            this.modalShow = false;
            this.ToasterSuccess("Updated Successfully");
            this.$root.$emit("emp-loan");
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
    changeStatus() {
      this.modalShow = true;
    },
    UpdateRecord() {
      this.$vs.loading({
        scale: 0.9,
      });

      axios
        .post(`/api/admin/UpdateAnnualBonus/${this.params.data.bonus_id}`, {
          bonus: this.updatedAnnualBonus,
        })
        .then((resp) => {
          console.log(resp);
          if (resp.data.status == 200) {
            this.EditPrompt = false;
            this.ToasterSuccess("Updated Successfully");
            this.$root.$emit("annual-bon");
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

    editRecord() {
      console.log(this.params.data);
      this.EditPrompt = true;
      this.updatedAnnualBonus = this.params.data.bonus;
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
        .delete(`/api/admin/DeleteBonus/${this.params.data.bonus_id}`)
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
