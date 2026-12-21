<template>
  <vs-chip class="ag-grid-cell-chip" :color="chipColor(params.data.target_status)">
    <span>{{ params.data.target_status }}</span>
  </vs-chip>
</template>

<script>
export default {
  name: "CellRendererTargetStatus",
  data() {
    return {
      activePrompt: false,
      statuses: [
        { key: 1, value: "Application Launched" },
        { key: 2, value: "Condition Met" },
        { key: 3, value: "GS Docs/Bank Statement Arrange" },
        { key: 4, value: "Payment Required" },
        { key: 5, value: "Cas/I-20 Stage/Coe" },
        { key: 6, value: "Visa Letter" },
        { key: 6, value: "Visa Decission" },
        { key: 7, value: "Refused" },
        // { key: 8, value: 'Unconditional Offer Letter' },
        // { key: 9, value: 'Acceptance Send' },
        // { key: 10, value: 'Payment Process' },
        // { key: 11, value: 'Awaiting SOP' },
        // { key: 12, value: 'Awaiting for GTE Documents' },
        // { key: 13, value: 'Recommandations Letter' }
      ],
    };
  },
  computed: {
    chipColor() {
      return (value) => {
        if (value == "Refused") {
          return "danger";
        } else {
          return "success";
        }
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
}
</style>
