<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <feather-icon
      icon="Edit3Icon"
      svg-classes="h-5 w-5 mr-4 hover:text-primary cursor-pointer"
      @click="editRecord"
    />
    <feather-icon
      icon="Trash2Icon"
      svg-classes="h-5 w-5 mr-4 hover:text-danger cursor-pointer"
      @click="confirmDeleteRecord"
    />
    <feather-icon
      icon="RefreshCwIcon"
      svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      @click="confirmRestore"
    />
  </div>
</template>

<script>
export default {
  name: 'CellRendererRestoreActions',
  methods: {
    confirmDeleteRecord () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Delete',
        text: `You are about to permanently delete "${this.params.data.title}" university, This will also delete all of it's courses.`,
        accept: this.deleteRecord,
        acceptText: 'Delete'
      })
    },
    deleteRecord () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.universities.permanenet.delete'), {
          params: {
            id: this.params.data.id
          }
        })
        .then(resp => {
          if (resp.data.status === true) {
            this.removeSelected()
            this.ToasterSuccess(resp.data.message)
          } else {
            this.ToasterFailed('Something went wrong.')
          }
          this.$vs.loading.close()
        })
        .catch(err => {
          this.ToasterFailed(err.response.data.message)
          this.$vs.loading.close()
        })
    },
    editRecord () {
      this.$router
        .push(`/admin/university/edit/${  this.params.data.id}`)
        .catch(() => {})
    },
    confirmRestore () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Restore',
        text: `You are about to restore "${this.params.data.title}"`,
        accept: this.restoreRecord,
        acceptText: 'Restore'
      })
    },
    restoreRecord () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .post(route('admin.universities.restore'), {
          id: this.params.data.id
        })
        .then(resp => {
          if (resp.data.status === true) {
            this.removeSelected()
            this.ToasterSuccess(resp.data.message)
          } else {
            this.ToasterFailed('Something went wrong.')
          }
          this.$vs.loading.close()
        })
        .catch(err => {
          this.ToasterFailed(err.response.data.message)
          this.$vs.loading.close()
        })
    },
    removeSelected () {
      const selectedData = this.params.api.getSelectedRows()
      this.params.api.updateRowData({ remove: selectedData })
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
