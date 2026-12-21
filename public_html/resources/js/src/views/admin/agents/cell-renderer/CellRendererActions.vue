<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <feather-icon
      v-permission="'agents_edit_action'"
      icon="Edit3Icon"
      svg-classes="h-5 w-5 mr-4 hover:text-primary cursor-pointer"
      @click="editRecord"
    />
    <feather-icon
      v-permission="'agents_view_action'"
      icon="EyeIcon"
      svg-classes="h-5 w-5 mr-4 hover:text-primary cursor-pointer"
      @click="viewUser()"
    />
    <feather-icon
      v-permission="'agents_delete_action'"
      icon="Trash2Icon"
      svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      @click="confirmDeleteRecord"
    />
  </div>
</template>

<script>
export default {
  name: "CellRendererActions",
  methods: {
    viewUser() {
      this.$router.push(`/admin/agents/view/${this.params.data.ag_id}`);
    },
    editRecord() {
      this.$router.push(`/admin/agents/edit/${this.params.data.ag_id}`).catch(() => {});
    },
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Delete",
        text: `You are about to delete record "${this.params.data.ag_id}"`,
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },
    deleteRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/deleteAgent/${this.params.data.ag_id}`)
        .then((resp) => {
          if (resp.data.status === 200) {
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
