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
          <!-- <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="editRecord()"
          >
            <feather-icon
              icon="Edit3Icon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">Edit</span>
          </li> -->
          <li
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="openApplication()"
          >
            <feather-icon
              icon="EyeIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">View Task</span>
          </li>

          <!-- <li
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="openEnquiry()"
          >
            <feather-icon
              icon="EyeIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">View Enquiry</span>
          </li> -->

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
          <!-- <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmMoveToHold()"
          >
            <feather-icon
              icon="AlertCircleIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">Move to Hold {{this.params.data.task_id}}</span>
          </li> -->

          <!-- <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="composeEmail()"
          >
            <feather-icon
              icon="SendIcon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">Compose Email</span>
          </li> -->

          <!-- <vs-divider class="m-1" />
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmDeleteRecord()"
          >
            <feather-icon
              icon="Trash2Icon"
              svg-classes="w-4 h-4"
            />
            <span class="ml-2">Delete</span>
          </li> -->
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
     
  </div>
</template>

<script>

export default {
  name: 'NewCellRendererActions',
  data () {
    return {
      activePrompt: false
    }
  },
   
  mounted () {
    this.application = this.params.data

    if (this.application.province.name === 'Karachi') {
      this.ccTo = ['contact@hsconsultants.net', 'masroor@hsconsultants.net']
    } else if (this.application.province.name === 'Islamabad') {
      this.ccTo = ['afshan@hsconsultants.net']
    } else if (this.application.province.name === 'Lahore') {
      this.ccTo = ['shahnaz@hsconsultants.net']
    }
    this.mailTo = [...new Set(['humail@hsconsultants.net', this.params.data.enquiry.user.email, this.params.data.operation.email])]

    // application email compose context
    this.mailMessage += `Care of ${  this.application.enquiry.user.name}`
    this.mailMessage += '<br/>'
    this.mailMessage += 'Dear Sir '
    this.mailMessage +=
            '<br/>New Application submitted at portal or website. Please find attached Application Confirmation or Paper Base Application Attached.'
    this.mailMessage += `<br/>Application ID: ${  this.application.id}`
    this.mailMessage += `<br/>University ID: ${  this.application.external_uni_id}` 
    this.mailMessage +=
            `<br/>University Name: ${  this.application.university.title}`
    this.mailMessage +=
            `<br/>Student Name: ${  this.application.enquiry.name}`
    this.mailMessage += `<br/>Program Name: ${  this.application.program}`
    this.mailMessage +=
            `<br/>Program Study: ${  this.application.program_study}`
    this.mailMessage += `<br/>Pathways: ${  this.application.pathways}`
    this.mailMessage += `<br/>Intake: ${  this.application.intake}`
    this.mailMessage += `<br/>Agent: ${  this.application.agent_details}`
    this.mailMessage += `<br/>Region: ${  this.application.province.name}`
    this.mailMessage += '<br/>'

    this.mailSubject =
            `New  Application id ${ 
              this.application.id 
            } -- Uni ID ${ 
              this.application.external_uni_id 
            } -- ${ 
              this.application.enquiry.name 
            } -- ${ 
              this.application.program 
            } -- ${ 
              this.application.pathways 
            } in ${ 
              this.application.program_study 
            } -- ${ 
              this.application.university.title 
            } -- ${ 
              this.application.province.name}`
  },
  methods: {
    composeEmail () {
      this.$root.$emit('email-compose-application', {
        application: this.params.data
      })
    },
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
        .get(`/api/admin/updatetask/${this.params.data.task_id}`)
        .then(resp => {
          console.log("logss",resp.data.status);
          if (resp.data.status === 200) {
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
    openApplication () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(`/api/admin/viewtask/${this.params.data.task_id}`)
        .then(resp => {
          console.log("data response",resp.data.data[0].task_desc);
          this.$vs.loading.close()
          this.$vs.dialog({
          // type: 'confirm',
          color: 'primary',
          title: 'Task Details',
          text: resp.data.data[0].task_desc,
          // accept: this.moveToCompleted,
          acceptText: 'Cancel'
      })
        })
        .catch(err => {
          this.$vs.loading.close()
          this.ToasterFailed(err.response.data.message)
        })
    },
    confirmMoveToHold () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Move',
        text: 'You are about to move application to Hold section?',
        accept: this.moveRecordToHold,
        acceptText: 'Confirm'
      })
    },
    moveRecordToHold () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .post(route('admin.application.status'), {
          id: this.params.data.id,
          status: 'Hold'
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
