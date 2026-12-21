div<template>
  <vs-popup
    title="Compose Application"
    class="email-compose"
    :active.sync="activePrompt"
    @close="close()"
  >
    <VuePerfectScrollbar
      :key="$vs.rtl"
      class="scroll-area p-4"
      :settings="settings"
    >
      <ValidationObserver ref="form">
        <form @submit.prevent>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="To"
                rules="required"
                vid="to"
              >
                <label class="vs-select--label">To</label>
                <v-select
                  v-model="mailTo"
                  taggable
                  push-tags
                  placeholder="Enter multiple emails"
                  label-placeholder="Enter multiple emails"
                  multiple
                  label="email"
                  :dir="$vs.rtl ? 'rtl' : 'ltr'"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <label class="vs-select--label">CC</label>

              <v-select
                v-model="ccTo"
                taggable
                push-tags
                placeholder="Enter multiple emails"
                label-placeholder="Enter multiple emails"
                multiple
                label="email"
                :reduce="email => email.email"
                :options="ccEmails"
                :dir="$vs.rtl ? 'rtl' : 'ltr'"
              />
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Subject"
                rules="required"
                vid="subject"
              >
                <vs-input
                  v-model="mailSubject"
                  name="mailSubject"
                  label-placeholder="Subject"
                  class="w-full "
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <quill-editor
                v-model="mailMessage"
                :options="editorOption"
              />
            </div>
          </div>

          <div class="upload-img mt-5">
            <input
              ref="uploadFile"
              type="file"
              multiple="multiple"
            >
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div
                class="mt-8 flex flex-wrap items-center justify-end"
              >
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="sendMail()"
                >Send</vs-button>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </VuePerfectScrollbar>
  </vs-popup>
</template>

<script>
import 'quill/dist/quill.core.css'
import 'quill/dist/quill.snow.css'
import { quillEditor } from 'vue-quill-editor'
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import vSelect from 'vue-select'
export default {
  components: {
    quillEditor,
    VuePerfectScrollbar,
    vSelect
  },
  props: {
    application: {
      type: Object
    },
    isComposeEmailActive: {
      type: Boolean
    },
    subject: {}
  },

  data () {
    return {
      activePrompt: false,
      attachment: '',
      attachmentPreview: '',
      ccEmails: [],
      ccTo: [],
      mailTo: [],
      counselors: [],
      mailSubject: 'New Application',
      mailMessage: '',
      editorOption: {
        modules: {
          toolbar: [
            [
              'bold',
              'italic',
              'underline',
              'strike',
              'link',
              'blockquote',
              'code-block'
            ],
            [{ header: 1 }, { header: 2 }],
            [{ list: 'ordered' }, { list: 'bullet' }],
            [{ font: [] }]
          ]
        },
        placeholder: 'Message'
      },
      settings: {
        maxScrollbarLength: 60,
        wheelSpeed: 0.3
      }
    }
  },
  watch: {
    isComposeEmailActive (val) {
      this.activePrompt = val
      if (val) {
        this.counselors = this.$store.state.activeCounselors
        this.operationsManagers(this.counselors)
        this.initComposeEmail()
      }
    }
  },
  methods: {
    close () {
      this.$emit('close')
    },
    sendMail () {
      this.$vs.loading({
        scale: 0.9
      })
      this.$refs.form.validate().then(success => {
        if (!success) {
          return
        }

        const rawData = JSON.stringify({
          to: this.mailTo,
          cc: this.ccTo,
          message: this.mailMessage,
          subject: this.mailSubject
        })
        const formData = new FormData()

        for (let i = 0; i < this.$refs.uploadFile.files.length; i++) {
          const file = this.$refs.uploadFile.files[i]
          formData.append(`files[${  i  }]`, file)
        }
        formData.append('data', rawData)
        axios
          .post(route('admin.application.sendemail'), formData)
          .then(resp => {
            if (resp.data.status) {
              this.close()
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
      })
    },
    operationsManagers (users) {
      const operationsManagers = users.filter(function (el) {
        if (
          el.roles &&
          el.roles[0] &&
          [
            'Operations Manager',
            'Branch Manager',
            'Senior Operations Manager'
          ].includes(el.roles[0].name)
        ) {
          return true
        }
      })
      const operation_managers = operationsManagers
      this.ccEmails = operation_managers
      this.ccEmails.push('partners@hsconsultants.net')
    },
    initComposeEmail () {
      if (this.application.province.name === 'Karachi') {
        this.ccTo = [
          'contact@hsconsultants.net',
          'masroor@hsconsultants.net'
        ]
      } else if (this.application.province.name === 'Islamabad') {
        this.ccTo = ['afshan@hsconsultants.net', 'partners@hsconsultants.net']
      } else if (this.application.province.name === 'Lahore') {
        this.ccTo = ['shahnaz@hsconsultants.net']
      }
      if (this.application.enquiry.user.name !== 'Agent') {
        this.mailTo = [
          ...new Set([
            'humail@hsconsultants.net',
            this.application.enquiry.user.email,
            this.application.operation.email
          ])
        ]
      } else {
        this.mailTo = [
          ...new Set([
            'humail@hsconsultants.net',
            this.application.operation.email
          ])
        ]
      }
      this.mailMessage = ''
      // application email compose context
      this.mailMessage += `Care of ${  this.application.enquiry.user.name}`
      this.mailMessage += '<br/>'
      this.mailMessage += 'Dear Sir '
      this.mailMessage +=
                '<br/>New Application submitted at portal or website. Please find attached Application Confirmation or Paper Base Application Attached.'
      this.mailMessage += `<br/>Application ID: ${  this.application.id}`
      this.mailMessage +=
                `<br/>University ID: ${  this.application.external_uni_id}`
      this.mailMessage +=
                `<br/>University Name: ${  this.application.university.title}`
      this.mailMessage +=
                `<br/>Student Name: ${  this.application.enquiry.name}`
      this.mailMessage +=
                `<br/>Program Name: ${  this.application.program}`
      this.mailMessage +=
                `<br/>Program Study: ${  this.application.program_study}`
      this.mailMessage += `<br/>Pathways: ${  this.application.pathways}`
      this.mailMessage += `<br/>Intake: ${  this.application.intake}`
      this.mailMessage += `<br/>Agent: ${  this.application.agent_details}`
      this.mailMessage +=
                `<br/>Region: ${  this.application.province.name}`
      this.mailMessage +=
                `<br/>Operation Manager: ${  this.application.operation.name}`
      this.mailMessage += '<br/>'

      this.mailSubject =
                `${this.subject 
                } id ${ 
                  this.application.id 
                } -- Uni ID ${ 
                  this.application.external_uni_id 
                } -- ${ 
                  this.application.enquiry.name 
                } -- ${ 
                  this.application.operation.name 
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