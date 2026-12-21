<template>
  <div id="invoice-page" style="display: flex">
    <div class="vx-row mt-4" style="margin: 0 auto">
      <div class="w-1/1 sm:w-1/1">
        <div class="flex flex-wrap items-center justify-between">
          <vx-input-group class="mb-base mr-3">
            <vs-input v-model="mailTo" placeholder="Email" />
            <template slot="append">
              <div class="append-text btn-addon">
                <vs-button
                  type="border"
                  class="whitespace-no-wrap button-with-loading vs-con-loading__container"
                  @click="sendInvoiceToStudent"
                  >Send Invoice</vs-button
                >
              </div>
            </template>
          </vx-input-group>
          <div class="flex items-center">
            <vs-input
              v-model="program_applied"
              placeholder="Enter Program Applied For"
              class="mb-base mr-3"
            />
          </div>
          <div class="flex items-center">
            <vs-button
              class="mb-base mr-3"
              icon-pack="feather"
              icon="icon icon-file"
              @click="printInvoice"
              >Print</vs-button
            >
          </div>
        </div>

        <vx-card id="invoice-container">
          <!-- INVOICE METADATA -->
          <div class="vx-row leading-loose">
            <div class="vx-col w-full w-1/1 text-center mt-base">
              <img
                src="@assets/images/logo/logo.png"
                style="width: 320px; display: initial"
              />
            </div>
          </div>
          <div class="vx-row leading-loose mt-6">
            <div class="vx-col w-1/2">
              <div class="invoice__recipient-info my-4">
                <h5>Recipient</h5>
                <p>Name: {{ recipientDetails.name }}</p>
                <p>Lead ID: {{ recipientDetails.id }}</p>
                <p>
                  Mobile No:
                  {{ recipientDetails.mobile_number }}
                </p>
              </div>
              <div class="invoice__recipient-info my-4">
                <h5>Program Applied For</h5>
                <p>{{ program_applied }}</p>
              </div>

              <div v-if="recipientDetails.user" class="invoice__recipient-info my-4">
                <h5>Counselor</h5>
                <p>{{ recipientDetails.user.name }}</p>
              </div>
            </div>
            <div class="vx-col w-1/2 text-right">
              <div class="invoice__invoice-detail">
                <h6>Invoice NO.</h6>
                <p>{{ $route.params.id }}</p>
                <h6 class="mt-4">Invoice Date</h6>
                <p>
                  {{ invoiceDetails.invoiceDate | date(true) }}
                </p>
              </div>
            </div>
          </div>
          <!-- INVOICE CONTENT -->
          <div class="pt-6">
            <!-- INVOICE TASKS TABLE -->
            <vs-table hover-flat :data="fees">
              <!-- HEADER -->
              <template slot="thead">
                <vs-th>Description</vs-th>
                <vs-th>Date</vs-th>
                <vs-th>Amount</vs-th>
                <vs-th>Created By</vs-th>
              </template>
              <template slot-scope="{ data }">
                <vs-tr v-for="(tr, index) in data" :key="index">
                  <vs-td :data="data[index].purpose">{{ data[index].purpose }}</vs-td>
                  <vs-td :data="data[index].date">{{ data[index].date }}</vs-td>
                  <vs-td :data="data[index].amount"> PKR {{ data[index].amount }} </vs-td>
                  <vs-td v-if="data[index].user" :data="data[index].user">
                    {{ data[index].user.name }}</vs-td
                  >
                  <vs-td v-else :data="data[index].enquiry.user">
                    {{ data[index].enquiry.user.name }}</vs-td
                  >
                </vs-tr>
              </template>
            </vs-table>

            <!-- INVOICE SUMMARY TABLE -->
            <div class="vx-row leading-loose" style="justify-content: end">
              <div class="vx-col mt-base">
                <vs-table hover-flat class="mt-2 overflow-auto" :data="fees">
                  <vs-tr>
                    <th>Total Fees</th>
                    <td>PKR {{ recipientDetails.total_fees }}</td>
                  </vs-tr>
                  <vs-tr>
                    <th>Discount</th>
                    <td v-if="recipientDetails.discount != null">
                      PKR {{ recipientDetails.discount }}
                    </td>
                    <td
                      v-if="
                        recipientDetails.discount == null &&
                        recipientDetails.waveoff != null
                      "
                    >
                      {{ recipientDetails.waveoff }}
                    </td>
                    <td
                      v-if="
                        recipientDetails.discount == null &&
                        recipientDetails.waveoff == null
                      "
                    >
                      PKR 0.00
                    </td>
                  </vs-tr>
                  <vs-tr v-if="recipientDetails.remaining_fees > 0">
                    <th>Total Remaining</th>
                    <td>
                      PKR
                      {{ recipientDetails.remaining_fees }}
                    </td>
                  </vs-tr>
                  <vs-tr>
                    <th>After Discount</th>
                    <td v-if="recipientDetails.waveoff != null">PKR 0.000</td>
                    <td v-if="recipientDetails.waveoff == null">
                      PKR
                      {{ recipientDetails.total_fees - recipientDetails.discount }}.00
                    </td>
                  </vs-tr>
                </vs-table>
              </div>
            </div>
            <div
              class="vx-row leading-loose mt-20 justify-content-end"
              style="justify-content: end"
            >
              <div class="vx-col w-1/3">
                <p style="border-top: 1px solid rgba(0, 0, 0, 0.5)">Recieved By</p>
              </div>
            </div>
          </div>

          <div class="invoice-print-bottom footer">
            <div
              class="invoice__footer text-left text-xs"
              style="padding-bottom: 0px !important"
            >
              <p class="mb-2">
                This is a computer generated receipt. Amount received is non-refundable,
                the information contain in this documents computer generated with no legal
                validity.
              </p>
              <p class="mb-2">
                Thank you for acquiring our services. For any feedback and query write us
                at
                {{ companyDetails.feedback }}
              </p>
            </div>

            <div class="invoice__footer text-left text-xs">
              <p class="mb-2">
                Head Office: {{ companyDetails.name }}
                {{ companyDetails.addressLine1 }}
              </p>
              <p class="mb-2">Phone: {{ companyDetails.mobile }}</p>
              <p class="mb-2">Website:{{ companyDetails.website }}</p>
            </div>
          </div>
        </vx-card>
      </div>
    </div>
  </div>
</template>

<script>
import moment from "moment";
export default {
  components: {},
  data() {
    return {
      fees: [],
      recipientDetails: [],
      mailTo: "",
      program_applied: "",
      companyDetails: {
        name: "HS Consultants (Pvt) Ltd.",
        addressLine1:
          "92-C, Mezzanine Floor, Phase-II, Extension Khayaban-e-Ithehad، Karachi",
        website: "www.hsconsultants.net",
        mobile: "(021) 35317836",
        feedback: "info@hsconsultants.net",
        facebook: "facebook.com/hsconsultant",
      },
      invoiceDetails: {
        invoiceNo: "001/2019",
        invoiceDate: moment(),
      },
    };
  },
  computed: {},
  mounted() {
    this.enquiryViewData();
    this.enquiryFees();
    this.$emit("setAppClasses", "invoice-page");
  },
  methods: {
    printInvoice() {
      window.print();
    },
    generateReport() {
      this.$refs.html2Pdf.generatePdf();
    },
    enquiryFees() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.payments.show", [this.$route.params.id]))
        .then((response) => {
          this.fees = response.data;
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          if (err.response.status === 404) {
            this.ToasterFailed("Enquiry not found.");
          }
        });
    },

    formatPrice(value) {
      const val = (value / 1).toFixed(2).replace(".", ",");
      return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    },
    enquiryViewData() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.enquiry.view", [this.$route.params.id]))
        .then((response) => {
          this.recipientDetails = response.data;
          this.mailTo = response.data.email;
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          if (err.response.status === 404) {
            this.ToasterFailed("Enquiry not found.");
          }
        });
    },
    sendInvoiceToStudent() {
      if (this.mailTo == "") {
        this.ToasterFailed("Please enter an email");
        return;
      }
      this.$vs.loading({
        container: ".button-with-loading",
        scale: 0.45,
      });
      axios
        .post(route("admin.enquiry.sendinvoice"), {
          enquiry_id: this.$route.params.id,
          email: this.mailTo,
        })
        .then((response) => {
          if (response.data.status === true) {
            this.ToasterSuccess(response.data.message);
          } else {
            this.ToasterFailed("Something went wrong.");
          }
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close(".button-with-loading > .con-vs-loading");
        });
    },
    ToasterSuccess(message) {
      this.$vs.notify({
        title: "Success",
        text: message,
        color: "success",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-check-circle",
      });
    },
    ToasterFailed(message) {
      this.$vs.notify({
        title: "Failed",
        text: message,
        color: "danger",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-alert-circle",
      });
    },
  },
};
</script>

<style lang="scss">
.vs-con-table table {
  border-collapse: inherit !important;
}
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
    .footer {
      position: fixed;
      bottom: 20px;
      left: 0px;
      width: 100%;
      background: gray;
    }
  }
}
@page {
  size: auto;
}
</style>
