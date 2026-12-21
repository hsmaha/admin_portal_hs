<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <vs-dropdown
      vs-custom-content
      vs-trigger-click
      vs-drop-right
      class="cursor-pointer"
    >
      <feather-icon
        icon="SettingsIcon"
        svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      />
      <vs-dropdown-menu>
        <ul style="min-width: 11rem">
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="editCreditCardLog()"
          >
            <feather-icon
              icon="TargetIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">Edit</span>
          </li>
          <li
            v-if="params.data.is_student_payment"
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="viewEnquiry()"
          >
            <feather-icon
              icon="EyeIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">View Enquiry</span>
          </li>
          <li
            v-if="params.data.is_student_payment"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="generateSlip()"
          >
            <feather-icon
              icon="PrinterIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">Generate Slip</span>
          </li>
          <vs-divider class="m-1" />
          <li
            v-permission="'payment_delete_action'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmDeleteRecord()"
          >
            <feather-icon
              icon="Trash2Icon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">Delete</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
  </div>
</template>

<script>
export default {
  name: 'CellRendererActions',
  methods: {
    generateSlip () {
      this.$router.push({
        name: 'admin-cred-card-slip',
        params: {
          id: this.params.data.id
        }
      })
    },
    viewEnquiry () {
      const routeData = this.$router.resolve({
        name: 'admin-view-enquiry',
        params: {
          id: this.params.data.enquiry.id
        },
        query: {
          leftPath: `applications/${  this.params.data.enquiry.id}`,
          leftDisk: 'public'
        }
      })
      window.open(routeData.href, '_blank')
    },
    editCreditCardLog () {
      this.$root.$emit('edit-credit-log', this.params.data)
    },
    confirmDeleteRecord () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Delete',
        text: 'You are about to delete payment entry. This Action is irreversible',
        accept: this.deleteRecord,
        acceptText: 'Delete'
      })
    },
    deleteRecord () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .delete(route('admin.credit-card.destroy', [this.params.data.id]))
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
