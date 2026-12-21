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
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="viewEnquiry()"
          >
            <feather-icon icon="EyeIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">View Enquiry</span>
          </li>
          <li
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="editEnquiry()"
          >
            <feather-icon icon="EyeIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Edit Visa Center Information</span>
          </li>
          <li
            v-permission="'enquiry_move_to_target'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmMoveToTarget()"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Move to Target</span>
          </li>
          <li
            v-permission="'visa_center_delete_action'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmDeleteRecord()"
          >
            <feather-icon icon="Trash2Icon" svg-classes="w-4 h-4" />
            <span class="ml-2">Delete</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
  </div>
</template>

<script>
export default {
  name: "CellRendererActions",
  methods: {
    editEnquiry() {
      this.$root.$emit("edit-visa-enquiry", this.params.data);
    },
    viewEnquiry() {
      const routeData = this.$router.resolve({
        name: "admin-view-visa-center",
        params: {
          id: this.params.data.id,
        },
        query: {
          leftPath: `applications/${this.params.data.id}`,
          leftDisk: "public",
        },
      });
      window.open(routeData.href, "_blank");
    },
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Delete",
        text: "You are about to delete enquiry. This will also delete it's data.",
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },
    confirmRevertBackToTarget() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Move",
        text: "You are about to revert this enquiry back to target sections?",
        accept: this.revertBackToTarget,
        acceptText: "Confirm",
      });
    },
    confirmMoveToTarget() {
      if (this.params.data.target_enquiry) {
        this.confirmRevertBackToTarget();
      } else {
        this.$root.$emit("target-move", this.params.data);
      }
    },
    revertBackToTarget() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(route("admin.visa-center.revert-back-to-target"), {
          enquiry_id: this.params.data.id,
        })
        .then((resp) => {
          if (resp.data.status === true) {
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
    deleteRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(route("admin.enquiry.delete"), {
          id: this.params.data.id,
        })
        .then((resp) => {
          if (resp.data.status === true) {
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
