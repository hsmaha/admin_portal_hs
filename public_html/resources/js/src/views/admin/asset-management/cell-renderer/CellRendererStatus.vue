<template>
  <vs-chip class="ag-grid-cell-chip" :color="color">
    <span>{{ label }}</span>
  </vs-chip>
</template>

<script>
export default {
  name: "CellRendererStatus",
  computed: {
    status() {
      return this.params.value;
    },
    label() {
      const labels = {
        available: "Available",
        assigned: "Assigned",
        under_repair: "Under Repair",
        lost: "Lost",
        damaged: "Damaged",
        retired: "Retired",
      };
      return labels[this.status] || this.status;
    },
    color() {
      const colors = {
        available: "success",
        assigned: "primary",
        under_repair: "warning",
        lost: "danger",
        damaged: "danger",
        retired: "grey",
      };
      return colors[this.status] || "grey";
    },
  },
};
</script>

<style lang="scss" scoped>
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
