<template>
  <div>
    <select
      v-model="status"
      @change="openConfirm()"
    >
      <option
        value=""
        disabled
      >
        Select
      </option>
      <option
        v-for="(status, index) in statuses"
        :key="index"
        :value="status"
      >{{ status }}</option>
    </select>
  </div>
</template>

<script>
export default {
  name: 'CellRendererStatusSelection',
  components: {},
  data () {
    return {
      status: null,
      statuses: [
        'Open',
        'Follow Up',
        'Important',
        'Not Attend Call',
        'Mobile Off',
        'Most Urgent',
        'No Response',
        'Future Student',
        'Visited',
        '2nd Follow Up',
        '3rd Follow Up',
        '4th Follow Up',
        'Closed'
      ]
    }
  },
  computed: {
    chipColor () {
      return value => {
        if (value === 1 || value === 3) return 'success'
        else if (value === 4 || value === 5) return 'warning'
        else if (value === 6) return 'dark'
        else if (value === 7) return 'danger'
        else if (value === 8) return 'danger'
        else if (value === 9) return 'danger'
        else if (value === 2 || value === 10 || value === 11 || value === 12) return 'primary'
        else if (value === 0) return 'danger'
      }
    }
  },
  mounted () {
    this.status = this.params.data.status
  },
  methods: {
    openConfirm () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm',
        text: 'Are you sure? This action will change the status',
        accept: this.changeStatus
      })
    },
    changeStatus () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .post(route('admin.enquiry.status'), {
          enquiry_id: this.params.data.id,
          status: this.status
        })
        .then(response => {
          if (response.data.status === true) {
            this.$root.$emit('status')
            this.ToasterSuccess(response.data.message)
          } else {
            this.ToasterFailed('Something went wrong.')
          }
        })
        .catch(error => {
          this.ToasterFailed(error.response.data.message)
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    ToasterSuccess (message) {
      this.$vs.notify({
        title: 'Success',
        text: message,
        color: 'success',
        iconPack: 'feather',
        position: 'bottom-center',
        icon: 'icon-check-circle'
      })
    },
    ToasterFailed (message) {
      this.$vs.notify({
        title: 'Failed',
        text: message,
        color: 'danger',
        iconPack: 'feather',
        position: 'bottom-center',
        icon: 'icon-alert-circle'
      })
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