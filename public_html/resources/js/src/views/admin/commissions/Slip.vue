<template>
  <div
    id="invoice-page"
    class="invoice-page"
  >
    <div
      class="flex flex-wrap items-center  mt-4"
      style="justify-content: right;"
    >
      <!-- <vx-input-group class="mb-base mr-3">
        <vs-input
          v-model="mailTo"
          placeholder="Email"
        />

        <template slot="append">
          <div class="append-text btn-addon">
            <vs-button
              type="border"
              class="whitespace-no-wrap"
              @click="sendInvoice"
            >
              Send Invoice
            </vs-button>
          </div>
        </template>
      </vx-input-group> -->
      <div class="flex items-center">
        <vs-button
          class="mb-base mr-3"
          icon-pack="feather"
          icon="icon icon-file"
          @click="printInvoice"
        >
          Print
        </vs-button>
      </div>
    </div>
    <vx-card id="invoice-container">
      <div class="vx-row leading-loose ">
        <div class="vx-col w-full md:w-1/1 text-center ">
          <img
            src="@assets/images/logo/logo.png"
            style="width:320px;display: initial;"
          >
        </div>
      </div>
      <div
        v-if="commission.enquiry"
        class="p-base"
      >
        <h3 class="pb-4 text-center">
          Commission Slip
        </h3>
        <vs-table
          stripe
          :data="commission"
          :no-data-text="''"
        >
          <vs-tr>
            <vs-th>Name</vs-th>
            <vs-td>
              {{ commission.enquiry.first_name }} {{ commission.enquiry.last_name }}
            </vs-td>
          </vs-tr>
          <vs-tr>
            <vs-th>Assigned</vs-th>
            <vs-td>
              {{ commission.reprsentative }} 
            </vs-td>
          </vs-tr>
          <vs-tr>
            <vs-th>University</vs-th>
            <vs-td>
              {{ commission.enquiry.university.title }} 
            </vs-td>
          </vs-tr>
          <vs-tr>
            <vs-th>Payer Details</vs-th>
            <vs-td>
              {{ commission.payer_details }} 
            </vs-td>
          </vs-tr>
          <vs-tr>
            <vs-th>Transaction Mode</vs-th>
            <vs-td>
              {{ transactionGetter(commission) }} 
            </vs-td>
          </vs-tr>
          <vs-tr>
            <vs-th>Country</vs-th>
            <vs-td>
              {{ commission.enquiry.country.name }} 
            </vs-td>
          </vs-tr>
          <vs-tr>
            <vs-th>Commission</vs-th>
            <vs-td>
              {{ `${commission.commission} ${commission.tuition_fees_currency}` }} 
            </vs-td>
          </vs-tr>
          <vs-tr>
            <vs-th>Tax</vs-th>
            <vs-td>
              {{ `${commission.commission_tax_percent} ${commission.tuition_fees_currency}` }} 
            </vs-td>
          </vs-tr>
          <vs-tr>
            <vs-th>After Tax</vs-th>
            <vs-td>
              {{ `${commission.commission_after_tax} ${commission.tuition_fees_currency}` }} 
            </vs-td>
          </vs-tr>
          <vs-tr>
            <vs-th>Commission PKR</vs-th>
            <vs-td>
              {{ commission.commission_in_rupees }} 
            </vs-td>
          </vs-tr>
          <vs-tr>
            <vs-th>Tax PKR</vs-th>
            <vs-td>
              {{ commission.commission_rupees_tax }} 
            </vs-td>
          </vs-tr>
          <vs-tr>
            <vs-th>After Tax PKR</vs-th>
            <vs-td>
              {{ commission.commission_in_rupees_after_tax }} 
            </vs-td>
          </vs-tr>
          <vs-tr>
            <vs-th>Program Study</vs-th>
            <vs-td>
              {{ commission.enquiry.program_study }} 
            </vs-td>
          </vs-tr>
        </vs-table>
      </div>
   
      <div class="invoice-print-bottom mt-5">
        <p class="mb-2 text-right">
          Generated Date: {{ invoiceDate }}
        </p>
        <div
          class="invoice__footer text-center "
          style="padding-top: 0px !important;"
        >
         
          <p class="mb-2">
            Head Office: {{ companyDetails.name }}
            {{ companyDetails.addressLine1 }}
          </p>
          <p class="mb-2">
            Phone: {{ companyDetails.mobile }} Website:{{ companyDetails.website }}
          </p>
        </div>
      </div>
    </vx-card>
  </div>
</template>

<script>
import moment from 'moment'
export default {
  components: {},
  data () {
    return {
      commission: [],
      mailTo: '',
      companyDetails: {
        name: 'HS Consultants (Pvt) Ltd.',
        addressLine1:
          '92-C, Mezzanine Floor, Phase-II, Extension Khayaban-e-Ithehad، Karachi',
        website: 'www.hsconsultants.net',
        mobile: '(021) 35317836',
        feedback: 'info@hsconsultants.net',
        facebook: 'facebook.com/hsconsultant'
      },
      invoiceDate: moment()
    }
  },
  computed: {},
  mounted () {
    this.fetchCommissionDetails()
    this.$emit('setAppClasses', 'invoice-page')
  },
  methods: {
    transactionGetter  (commission) {
      const  transactionModes = [
        { label: 'Bank', value: 'bank' },
        { label: 'Easy Paisa', value: 'easy_paisa' },
        { label: 'Cash On Hand', value: 'cash_on_hand' }
      ]
      if (commission.transaction_mode === 'bank') {
        return commission.bank.title
      } else {
        return transactionModes.find(transactionMode => transactionMode.value === commission.transaction_mode).label
      }
    },
    printInvoice () {
      window.print()
    },
    generateReport () {
      this.$refs.html2Pdf.generatePdf()
    },
    formatPrice (value) {
      const val = (value / 1).toFixed(2).replace('.', ',')
      return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')
    },
    fetchCommissionDetails () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.commissions.show', [this.$route.params.id]))
        .then(response => {
          this.commission = response.data
          if (response.data.enquiry.is_agent_enquiry) {
            this.commission.reprsentative = response.data.enquiry.agent_details
          } else {
            this.commission.reprsentative = `${response.data.enquiry.user.name} ${response.data.enquiry.user.sur_name}`
          }
          this.$vs.loading.close()
        })
        .catch(err => {
          this.$vs.loading.close()
          if (err.response.status === 404) {
            this.ToasterFailed('Record not found.')
          }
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
// tr td{
//   font-weight: 700;
// }
@media print {
  .invoice-page {
    * {
      visibility: hidden;
    }

    #content-area {
      margin: 0 !important;
    }

    #invoice-container,
    #invoice-container * {
      visibility: visible;
    }
    #invoice-container {
      position: absolute;
      left: 0;
      top: 0;
      box-shadow: none;
    }
    .invoice-print-bottom p{
      font-size: 9px;
    }
    .vs-con-table .vs-con-tbody .vs-table--tbody-table .tr-values .vs-table--td {
    padding: 5px 10px;
}
.vs-con-table .vs-con-tbody{
  overflow: hidden;
}
  }
}
</style>
