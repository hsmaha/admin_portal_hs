<template>
  <div>
    <vs-select
      v-model="status"
      class="w-full select-small"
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
</template>

<script>
export default {
  name: "walkInStatus",
  components: {},
  data() {
    return {
      status: null,
      statuses: [
        { id: 1, value: "Potential" },
        { id: 2, value: "Non-Potential" },
        { id: 3, value: "Waiting" },
      ],
    };
  },
  watch: {
    status(newValue, oldValue) {
      if (oldValue !== null && newValue !== oldValue) {
        this.openConfirm();
      }
    },
  },
  mounted() {
    this.status = this.params.data.status === 0 ? "None" : "Wait";
  },
  methods: {
    openConfirm() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm",
        text: "Are you sure? This action will change the status",
        accept: this.changeStatus,
      });
    },
    changeStatus() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/UpdateLeadStatus/${this.params.data.id}`, {
          status: this.status,
        })
        .then((response) => {
          console.log("add", response);
          this.slipPrompt = false;
          this.$root.$emit("walkin-leads");
          this.status = "";
          this.ToasterSuccess("Updated Successfully");
        })
        .finally(() => {
          this.$vs.loading.close();
        });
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
