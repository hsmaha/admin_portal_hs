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
    <vs-popup title="Edit Head" :active.sync="EditPrompt">
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Name"
                rules="required"
                vid="headName"
              >
                <vs-input v-model="headName" class="w-full" label="Enter Name" />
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
  name: "HeadCellRenderer",
  data() {
    return {
      EditPrompt: false,
      headName: "",
    };
  },
  mounted() {
    console.log("params.data", this.params.data);
    console.log("params.value", this.params.value);
  },
  methods: {
    UpdateRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/UpdateHeadList/${this.params.data.head_id}`, {
          headName: this.headName,
        })
        .then((resp) => {
          console.log(resp);
          if (resp.data.status == 200) {
            this.EditPrompt = false;
            this.ToasterSuccess("Updated Successfully");
            this.$root.$emit("create-head");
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

    editPettyCash() {
      console.log(this.params.data.head_id, this.params.data);
      this.EditPrompt = true;
      this.headName = this.params.data.name;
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
        .delete(`/api/admin/DeleteHead/${this.params.data.head_id}`)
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
