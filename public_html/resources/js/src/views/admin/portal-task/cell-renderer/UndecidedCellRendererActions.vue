<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <vs-dropdown
      vs-custom-content
      vs-drop-right
      vs-trigger-click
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
            @click="editRecord()"
          >
            <feather-icon
              icon="Edit3Icon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">Edit</span>
          </li>
          <li
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="openApplication()"
          >
            <feather-icon
              icon="EyeIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">View Application</span>
          </li>

          <li
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="openEnquiry()"
          >
            <feather-icon
              icon="EyeIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">View Enquiry</span>
          </li>

          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmMoveNewApplication()"
          >
            <feather-icon
              icon="StarIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">Move to New Application</span>
          </li>
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmMoveCompleted()"
          >
            <feather-icon
              icon="StarIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">Move to Completed</span>
          </li>
          <vs-divider class="m-1" />
          <li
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
  name: 'UndecidedCellRendererActions',
  methods: {
    editRecord () {
      this.$root.$emit('edit-application', {
        id: this.params.data.id
      })
    },
       
    openEnquiry () {
      this.$router.push({
        name: 'admin-view-enquiry',
        params: {
          id: this.params.data.enquiry_id
        },
        query: {
          leftPath: `applications/${  this.params.data.enquiry_id}`,
          leftDisk: 'public'
        }
      })
    },
    openApplication () {
      this.$router.push({
        name: 'admin-enquiry-application',
        params: {
          id: this.params.data.enquiry_id
        },
        query: {
          leftPath: `applications/${  this.params.data.enquiry_id}`,
          leftDisk: 'public'
        }
      })
    },
    confirmDeleteRecord () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Delete',
        text: 'You are about to delete application. This Action is irreversible',
        accept: this.deleteRecord,
        acceptText: 'Delete'
      })
    },
    confirmMoveNewApplication () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Move To Completed',
        text: 'Are you sure you are about to move this task to completed section?',
        accept: this.moveToNewApplication,
        acceptText: 'Move'
      })
    },
    moveToNewApplication () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .post(route('admin.application.status'), {
          id: this.params.data.id,
          status: 'New'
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
    confirmMoveCompleted () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Move To Completed',
        text: 'Are you sure you are about to move this task to completed section?',
        accept: this.moveToCompleted,
        acceptText: 'Move'
      })
    },
    moveToCompleted () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .post(route('admin.application.status'), {
          id: this.params.data.id,
          status: 'Completed'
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

    confirmMoveToUndecided () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm MMove',
        text: 'You are about to move application to undecided section?',
        accept: this.moveRecordToUndecided,
        acceptText: 'Confirm'
      })
    },
    moveRecordToUndecided () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .post(route('admin.application.status'), {
          id: this.params.data.id,
          status: 'Undecided'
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
    deleteRecord () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .delete(
          route('admin.applications.destroy', [this.params.data.id])
        )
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
