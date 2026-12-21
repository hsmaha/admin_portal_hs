<template>
  <vs-chip
    class="ag-grid-cell-chip"
    :color="chipColor(params.data.piority)"
  >
    <div
      v-for="(piority, index) in piorities"
      :key="index"
    >
      <span v-if="piority == params.data.piority">{{
        piority
      }}</span>
    </div>
  </vs-chip>
</template>

<script>
export default {
  name: 'CellRendererPiority',
  data () {
    return { 
      piorities: ['Normal', 'Urgent', 'Most Urgent']
    }
  },
  computed: {
    chipColor () {
      return value => {
        if (value === 'Normal') return 'success'
        else if (value === 'Urgent') return 'warning'
        else if (value === 'Most Urgent') return 'danger'
      }
    }
  }
}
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
