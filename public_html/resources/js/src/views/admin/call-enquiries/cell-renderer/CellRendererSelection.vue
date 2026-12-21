<template>
  <div>
    <select
      v-model="counselor_id"
      v-permission="'enquiry_assign_counselor'"
      @change="openConfirm()"
    >
      <option
        value=""
        disabled
      >
        Select
      </option>
      <option
        v-for="(counselor, index) in counselors"
        :key="index"
        :selected="counselor.id == counselor_id"
        :value="counselor.id"
      >{{ counselor.name }}</option>
    </select>
    <div
      v-for="(counselor, index) in counselors"
      :key="index"
      v-permission="'counselor_selection_view'"
    >
      <span v-if="counselor.id == params.data.user_id">{{
        counselor.name
      }}</span>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CellRendererSelection',
  components: {},
  data () {
    return {
      counselors: this.$store.state.activeCounselors,
      counselor_id: null
    }
  },
  mounted () {
    if (this.params.data.user) {
      this.counselor_id = this.params.data.user.id
    }
  },
  methods: {
    openConfirm () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm',
        text:
                    'Are you sure? This action will assign selected counselor to this Lead.',
        accept: this.assignCounselor
      })
    },
    assignCounselor () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .post(route('admin.enquiry.counselor.assign'), {
          enquiry_id: this.params.data.id,
          counselor_id: this.counselor_id
        })
        .then(response => {
          if (response.data.status === true) {
            this.ToasterSuccess(response.data.message)
            this.clearFields()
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
