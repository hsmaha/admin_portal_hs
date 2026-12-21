<template>
  <vs-switch
    v-model="is_active"
    icon-pack="feather"
    vs-icon-off="icon-x"
    vs-icon-on="icon-check"
    @input="changeStatus"
  />
</template>

<script>
export default {
  name: 'CellRendererStatus',
  data () {
    return {
      is_active: false
    }
  },
  computed: {
    chipColor () {
      return value => {
        if (value === true) return 'success'
        else if (value === false) return 'danger'
      }
    }
  },
  mounted () {
    this.is_active = this.isActive()
  },
  methods: {
    changeStatus (value) {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .post(route('admin.qrcodes.statuschange'), {
          is_active: value,
          id: this.params.data.id
        })
        .then(response => {
          if (response.data.status === true) {
            this.ToasterSuccess(response.data.message)
            this.$root.$emit('qrcodestatuschanged', {
              status: true
            })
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
    },
    isActive () {
      return this.params.data.is_active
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
}
</style>
