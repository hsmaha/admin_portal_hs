<template>
  <vs-chip
    class="ag-grid-cell-chip"
    :color="chipColor(params.data.status, params.data.adjust_status)"
  >
    <span>{{
      params.data.status == true
        ? "Approved"
        : params.data.adjust_status == "1"
        ? "Adjusted"
        : "Unpaid"
    }}</span>
  </vs-chip>
</template>

<script>
export default {
  name: "IncentiveStatus",
  data() {
    return {
      activePrompt: false,
    };
  },
  computed: {
    chipColor() {
      return (value, value2) => {
        if (value === true) return "success";
        else if (value2 === "1") {
          return "warning";
        }
        // else if (value === "Not Attend Call" || value === "Mobile Off") return "warning";
        // else if (value === "Most Urgent") return "dark";
        // else if (value === "No Response") return "danger";
        // else if (value === "Future Student") return "danger";
        // else if (value === "Visited") return "danger";
        // else if (
        //   value === "Follow Up" ||
        //   value === "WhatsApp Follow Up" ||
        //   value === "WhatsApp 2nd Follow Up" ||
        //   value === "WhatsApp 3rd Follow Up" ||
        //   value === "WhatsApp 4th Follow Up"
        // )
        //   return "primary";
        // else return "danger";
      };
    },
  },
};
</script>

<style lang="scss" scpoped>
.ag-grid-cell-chip {
  &.vs-chip-success {
    background: rgba(var(--vs-success), 0.15);
    color: rgba(var(--vs-success), 1) !important;
    font-weight: 500;
  }
  &.vs-chip-warning {
    background: rgba(var(--vs-warning), 0.15);
    color: rgba(var(--vs-warning), 1) !important;
    font-weight: 500;
  }
  &.vs-chip-danger {
    background: rgba(var(--vs-danger), 0.15);
    color: rgba(var(--vs-danger), 1) !important;
    font-weight: 500;
  }
  &.vs-chip-primary {
    background: rgba(var(--vs-primary), 0.15);
    color: rgba(var(--vs-primary), 1) !important;
    font-weight: 500;
  }
  &.vs-chip-dark {
    background: rgba(var(--vs-dark), 0.15);
    color: rgba(var(--vs-dark), 1) !important;
    font-weight: 500;
  }
}
</style>
