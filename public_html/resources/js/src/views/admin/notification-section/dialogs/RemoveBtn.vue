<template>
  <div>
    <vs-button
      v-if="this.params.data.status == 1"
      size="small"
      type="filled"
      color="primary"
      @click="confirmUpdateRecord"
      >Deactivate</vs-button
    >
    <vs-button
      v-else
      size="small"
      type="filled"
      color="success"
      @click="confirmUpdateRecord"
      >Activate</vs-button
    >
  </div>
</template>
<script>
import Vue from "vue";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

export default {
  name: "RemoveBtn",
  data() {
    return {};
  },
  methods: {
    confirmUpdateRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "success",
        title: "Confirm Update",
        text: `You are about to change status of task no. "${this.params.data.id}"`,
        accept: this.UpdateRecord,
        acceptText: "Update",
      });
    },
    UpdateRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/updateNotifStatus/${this.params.data.id}`, {
          status: this.params.data.status,
        })
        .then((response) => {
          this.ToasterSuccess("Updated");
          this.$root.$emit("update-task-status");
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {});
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
