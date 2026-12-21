<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <feather-icon
      v-permission="'qrcodes_leads_details'"
      class="mr-4"
      icon="EyeIcon"
      svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      @click="view"
    />
    <feather-icon
      v-permission="'qrcodes_leads_delete_action'"
      icon="Trash2Icon"
      svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      @click="confirmDeleteRecord"
    />
  </div>
</template>
<script>
export default {
  name: 'CellRendererActions',
  methods: {
    view () {
      this.$router.push({
        name: 'admin-qrcode-lead',
        params: {
          id: this.params.data.id
        },
        query: {
          leftPath: `applications/${  this.params.data.id}`,
          leftDisk: 'public'
        }
      })
    },
    confirmDeleteRecord () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Delete',
        text: 'You are about to delete enquiry. This will also delete it\'s data.',
        accept: this.deleteRecord,
        acceptText: 'Delete'
      })
    },
    deleteRecord () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .post(route('admin.enquiry.delete'), {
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
          this.$vs.loading.close()
          this.ToasterFailed(err.response.data.message)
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
