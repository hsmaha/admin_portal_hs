<template>
  <div id="page-user-view">
    <div
      v-if="enquiry"
      id="user-data"
      v-permission="'qrcodes_leads_details'"
    >
      <div class="vx-row">
        <div class="vx-col md:w-1/2 sm:w-1/2 w-full">
          <vs-button
            style="display: inline-flex"
            icon-pack="feather"
            icon="icon-arrow-left"
            @click="$router.push({ name: 'admin-qrcodes-leads' })"
          >Back to Leads</vs-button>
        </div>
        <div
          v-if="enquiry.status == 'Closed'"
          class="vx-col md:w-1/1 sm:w-1/1 w-full mt-4"
        >
          <vs-alert
            icon-pack="feather"
            con="icon-info"
            color="danger"
            close-icon="icon-x"
          >
            This enquiry has been closed.
            <br>
            "<span><b>{{ enquiry.status_remarks }}</b></span>"
          </vs-alert>
          <vs-button
            color="success"
            icon-pack="feather"
            icon="icon-plus"
            icon-after
            class="mt-3"
            @click="openEnquiryConfirmation()"
          >OPEN ENQUIRY</vs-button>
        </div>
      </div>

      <vx-card
        v-if="enquiry.status != 'Closed'"
        class="mb-base mt-4"
      >
        <div class="vx-row">
          <add-remarks-dialog
            @remarksaved="fetchTimeline()"
          />
          <vs-button
              color="primary"
              type="flat"
              icon-pack="feather"
              icon="icon-plus"
              icon-after
              @click="$router.push({ name: 'admin-payments' })"
              >ADD FEES</vs-button>
         

          <closing-dialog
            @closing="updateEnquiry()"
          />
          <vs-button
            color="primary"
            type="flat"
            icon-pack="feather"
            icon="icon-plus"
            icon-after
            @click="openApplication"
          >APPLY NOW</vs-button>
          <change-status-dialog :enquiry-status="enquiry.status" />
        </div>
      </vx-card>
      <div class="vx-row">
        <div class="vx-col lg:w-1/2 w-full mt-2">
          <vx-card
            title="Enquiry Information"
            class="mb-base"
          >
            <table class="vs-table vs-table--tbody-table">
              <tr>
                <td>
                  <span><vs-icon
                    icon="person"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>First Name
                </td>
                <td>{{ enquiry.first_name }}</td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="person"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Last Name
                </td>
                <td>{{ enquiry.last_name }}</td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="email"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Email
                </td>
                <td>{{ enquiry.email }}</td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="smartphone"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Mobile
                </td>
                <td>
                  {{ enquiry.mobile_number }}
                </td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="explore"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Study Destination
                </td>
                <td>{{ enquiry.study_destination }}</td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="school"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Last Qualification
                </td>
                <td>{{ enquiry.last_qualification }}</td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="today"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Year Completioin
                </td>
                <td>{{ enquiry.year_completion }}</td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="import_contacts"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Have you done IELTS?
                </td>
                <td>{{ enquiry.is_done_ielts }}</td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="tv"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Sponsor
                </td>
                <td>{{ enquiry.study_sponsor }}</td>
              </tr>

              <tr v-if="enquiry.province">
                <td>
                  <span><vs-icon
                    icon="place"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Region
                </td>
                <td>
                  {{ enquiry.province.name }}
                </td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="near_me"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Source Of Visit
                </td>
                <td>
                  {{ enquiry.source_of_visit }}
                </td>
              </tr>

              <tr
                v-if="enquiry.source_of_visit == 'Any Referral'"
              >
                <td>
                  <span><vs-icon
                    icon="person_pin"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Any Referral Comment
                </td>
                <td>
                  {{ enquiry.referral_comment }}
                </td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="public"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Social Source
                </td>
                <td>
                  {{ enquiry.social_source }}
                </td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="today"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>DateTime
                </td>
                <td>
                  {{ enquiry.created_at }}
                </td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="person"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Assigned Counselor
                </td>
                <td v-if="enquiry.user">
                  {{ enquiry.user.name }}
                </td>
                <td v-else>
                  No Counselor Assigned.
                </td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="public"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Link Source
                </td>
                <td>
                  {{ enquiry.source_link }}
                </td>
              </tr>
            </table>
                        
            <edit-enquiry-dialog
              :qrlead="true"
              @enquiry-updated="updateEnquiry()"
            />
          </vx-card>
          <vx-card
            v-if="enquiry.target"
            title="Target Information"
            class="mb-base"
          >
            <table class="vs-table vs-table--tbody-table">
              <tr>
                <td>
                  <span><vs-icon
                    icon="person"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Target Name
                </td><td>{{ enquiry.target.target }}</td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="person"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Intake Year
                </td>
                <td>{{ enquiry.target.intake_year }}</td>
              </tr>
              <tr>
                <td>
                  <span><vs-icon
                    icon="email"
                    size="22px"
                    color="primary"
                    class="mr-3"
                  /></span>Intake Month
                </td>
                <td>{{ targetMonthDisplay(enquiry.target.intake_month) }}</td>
              </tr>
            </table>
         
          </vx-card>
        </div>
        <edit-enquiry-target
              :target-id="enquiry.target.id"
              @enquiry-updated="updateEnquiry()"
            />
        <div class="vx-col lg:w-1/2 w-full mt-2">
          <vx-card title="Student Timeline">
            <vx-timeline
              :data="enquiry.remarks"
              @remarks_deleted="fetchTimeline()"
            />
          </vx-card>
          <vx-card
            class="mb-base mt-4"
            title="Fees Entries"
          >
            <vs-table
              pagination
              stripe
              :data="fees"
              :search="true"
            >
              <template slot="thead">
                <vs-th>ID</vs-th>
                <vs-th>Amount</vs-th>
                <vs-th>Date</vs-th>
                <vs-th>Purpose</vs-th>
                <vs-th>Created At</vs-th>
                <vs-th>Actions</vs-th>
              </template>

              <template slot-scope="{ data }">
                <vs-tr
                  v-for="(tr, index) in data"
                  :key="index"
                >
                  <vs-td :data="data[index].id">
                    {{ data[index].id }}
                  </vs-td>
                  <vs-td :data="data[index].amount">
                    {{ data[index].amount }}
                  </vs-td>
                  <vs-td :data="data[index].date">
                    {{ data[index].date }}
                  </vs-td>
                  <vs-td :data="data[index].purpose">
                    {{ data[index].purpose }}
                  </vs-td>
                  <vs-td :data="data[index].created_at">
                    <timeago
                      :datetime="
                        Date.parse(
                          data[index].created_at
                        )
                      "
                    />
                  </vs-td>
                  <vs-td :data="data[index].purpose">
                    <vs-button
                      color="danger"
                      type="flat"
                      icon-pack="feather"
                      icon="icon-trash"
                      @click="
                        deleteFeesConfirmation(
                          data[index].id
                        )
                      "
                    />
                  </vs-td>
                </vs-tr>
              </template>
            </vs-table>
            <vs-button
              size="small"
              type="border"
              style="display: inline-flex"
              :to="`/admin/enquiry/slip/` + $route.params.id"
            >GENERATE RECIEPT</vs-button>
          </vx-card>
        </div>
      </div>
      <vx-card>
        <file-manager :settings="settings" />
      </vx-card>
    </div>
  </div>
</template>

<script>
import VxTimeline from '@/components/timeline/VxTimeline'
import AddRemarksDialog from './../enquiries/AddRemarksDialog'
import ClosingDialog from './../enquiries/ClosingDialog'
import EditEnquiryDialog from './../enquiries/EditEnquiryDialog'
import ChangeStatusDialog from './../enquiries/ChangeStatusDialog'
import EditEnquiryTarget from './../enquiries/EditEnquiryTarget'
export default {
  components: {
    VxTimeline,
    AddRemarksDialog,
    ClosingDialog,
    EditEnquiryDialog,
    ChangeStatusDialog,
    EditEnquiryTarget
  },
  data () {
    return {
      fees: [],
      total_receipt_fees: 0,
      total_remaining_fees: 0,
      assesstments: [],
      assesstmentId: null,
      settings: {
        // axios headers
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Authorization': `Bearer ${window.localStorage.getItem(
            'token'
          )}`
        },
        baseUrl:
                    `${window.location.origin   }/file-manager`,
        // baseUrl: "https://hsconsultants.net/file-manager",
        windowsConfig: 1 // overwrite config
      },
      targetMonths : {
        '1': 'January',
        '2': 'February',
        '3': 'March',
        '4': 'April',
        '5': 'May',
        '6': 'June',
        '7': 'July',
        '8': 'August',
        '9': 'September',
        '10': 'October',
        '11': 'November',
        '12': 'December'
      },
      enquiry: {
        first_name: null,
        last_name: null,
        email: null,
        mobile_number: null,
        study_destination: null,
        last_qualification: null,
        year_completion: null,
        is_done_ielts: null,
        study_sponsor: null,
        source_of_visit: null,
        social_source: null,
        location: null,
        created_at: null
      }
    }
  },
  created () {
    this.enquiryFees()
    this.enquiryViewData()
    this.enquiryAssesstments()
  },

  methods: {
    fetchTimeline () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.enquiry.view', [this.$route.params.id]))
        .then(response => {
          this.enquiry = response.data
          // this.remarks = response.data.remarks;
          this.$vs.loading.close()
        })
        .catch(err => {
          this.$vs.loading.close()
          if (err.response.status === 404) {
            this.ToasterFailed('Enquiry not found.')
          }
        })
    },
    enquiryViewData () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.enquiry.view', [this.$route.params.id]))
        .then(response => {
          this.enquiry = response.data
          this.calculateTotalRemaining()
          this.$vs.loading.close()
        })
        .catch(err => {
          this.$vs.loading.close()
          if (err.response.status === 404) {
            this.ToasterFailed('Enquiry not found.')
          }
        })
    },
    enquiryFees () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.payments.show', [this.$route.params.id]))
        .then(response => {
          this.fees = response.data
          this.calculateTotal(this.fees) 
          this.calculateTotalRemaining()
          this.$vs.loading.close()
        })
        .catch(err => {
          this.$vs.loading.close()
          if (err.response.status === 404) {
            this.ToasterFailed('Enquiry not found.')
          }
        })
    },
    enquiryAssesstments () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.assesstments.show', [this.$route.params.id]))
        .then(response => {
          this.assesstments = response.data
          this.$vs.loading.close()
        })
        .catch(err => {
          this.$vs.loading.close()
          if (err.response.status === 404) {
            this.ToasterFailed('Enquiry not found.')
          }
        })
    },
    confirmDeleteAssesstment (assesstmentId) {
      this.assesstmentId = assesstmentId
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Delete',
        text: 'You are about to delete student assesstment, This action is parmanent. ',
        accept: this.deleteAssesstmentRecord,
        acceptText: 'Delete'
      })
    },
    deleteAssesstmentRecord () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .delete(
          route('admin.assesstments.destroy', [this.assesstmentId])
        )
        .then(resp => {
          if (resp.data.status === true) {
            this.enquiryAssesstments()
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
    deleteFeesConfirmation (feesId) {
      this.feesId = feesId
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Delete',
        text: 'You are about to delete fees, This action is parmanent. ',
        accept: this.deletFees,
        acceptText: 'Delete'
      })
    },
    deletFees () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .delete(route('admin.fees.destroy', [this.feesId]))
        .then(resp => {
          if (resp.data.status === true) {
            this.enquiryFees()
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
    targetMonthDisplay (month) {
      return this.targetMonths[month]
    },
    calculateTotal (fees) {
      const that = this
      this.total_receipt_fees = 0
      fees.forEach(function (fee) {
        that.total_receipt_fees += Number(fee.amount)
      })
    },
    calculateTotalRemaining () {
      this.total_remaining_fees =
                this.enquiry.total_fees - this.total_receipt_fees
    },
    updateTimelineAndFees () {
      this.fetchTimeline()
      this.enquiryFees()
      this.calculateTotal(this.fees)
    },
    updateEnquiry () {
      this.enquiryViewData()
    },
    openApplication () {
      this.$router.push({
        name: 'admin-enquiry-application',
        params: {
          id: this.enquiry.id
        },
        query: {
          leftPath: `applications/${  this.enquiry.id}`,
          leftDisk: 'public'
        }
      })
    },
    openEnquiryConfirmation () {
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Open',
        text: 'You are about to open closed enquiry. Are you sure?',
        accept: this.openEnquiry,
        acceptText: 'Open'
      })
    },

    openEnquiry () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .post(route('admin.enquires.open'), {
          enquiry_id: this.$route.params.id
        })
        .then(response => {
          if (response.data.status === true) {
            this.ToasterSuccess(response.data.message)
            this.enquiryViewData()
          } else {
            this.ToasterFailed('Something went wrong.')
          }
        })
        .catch(error => {
          if (error.response.status === 422) {
            this.$refs.form.setErrors(error.response.data.errors)
          }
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

<style lang="scss">
.vx-card__body {
    overflow: auto;
}
</style>
