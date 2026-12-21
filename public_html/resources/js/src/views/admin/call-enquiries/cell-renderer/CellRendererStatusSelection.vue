<template>
  <div>
    <select
      v-permission="'enquiry_status_change'"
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
        
        v-for="(statusVar, index) in statuses"
        :key="index"
        :value="statusVar"
      >{{ statusVar }}</option>
    </select>
  </div>
</template>

<script>
import { Statuses } from '../../includes/LeadStatuses.js'

export default {
  name: 'CellRendererStatusSelection',
  components: {},
  data () {
    return {
      status: null,
      statuses: Statuses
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
            this.$root.$emit('master-status')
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
