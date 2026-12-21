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
            v-permission="'universities_edit_action'"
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
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="viewUniversity()"
          >
            <feather-icon
              icon="EyeIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">View University</span>
          </li>
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="documentsUpload()"
          >
            <feather-icon
              icon="GlobeIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">Documents</span>
          </li>
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="websiteLink()"
          >
            <feather-icon
              icon="GlobeIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">Website Link</span>
          </li>
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="applyLink()"
          >
            <feather-icon
              icon="GlobeIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">Apply Link</span>
          </li>

          <vs-divider class="m-1" />
          <li
            v-permission="'universities_delete_action'"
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
    viewUniversity () {
      window.open(`/university/${  this.params.data.slug}`, '_blank')
    },
    websiteLink () {
      window.open(this.params.data.website_link, '_blank')
    },
    applyLink () {
      window.open(this.params.data.apply_link, '_blank')
    },
    documentsUpload () {
      this.$root.$emit('uni-documents', {
        id: this.params.data.id
      })
    },
    editRecord () {

      this.$router.push({
        name: 'admin-universites-edit',
        params: {
          id: this.params.data.id
        },
        query: {
          leftPath: `universities/${  this.params.data.id}`,
          leftDisk: 'public'
        }
      })
    },
    confirmDeleteRecord () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Delete',
        text: `You are about to delete "${this.params.data.title}", You still will be able to restore it.`,
        accept: this.deleteRecord,
        acceptText: 'Delete'
      })
    },
    deleteRecord () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .delete(
          route('admin.universities.destroy', [this.params.data.id])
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
