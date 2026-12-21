<template>
  <div id="invoice-page" style="display: flex">
    <div class="vx-row mt-4" style="margin: 0 auto">
      <div class="vx-col md:w-1/1 sm:w-1/1">
        <div class="flex flex-wrap items-center justify-between">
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

        <vx-card v-if="Expense" id="invoice-container">
          <div class="vx-row leading-loose">
            <div class="vx-col w-full md:w-1/1 text-center mt-base">
              <img
                src="@assets/images/logo/logo.png"
                style="width: 320px; display: initial"
              />
            </div>
            <div class="vx-col w-full md:w-1/1 text-right">
              <div class="invoice__invoice-detail mt-6">
                <p>VOUCHER NO.: {{ "VOUCH" + $route.params.id }}</p>
                <!-- <p class="mt-4">DATE {{ date() }}</p> -->
              </div>
            </div>
          </div>
          <div class="vx-row leading-loose">
            <div class="vx-col w-full md:w-1/1 text-center mt-base"></div>
            <div class="vx-col w-full md:w-1/1 text-right">
              <div class="mt-6">
                <h4>{{ this.Expense.heads }}</h4>
              </div>
            </div>
          </div>
          <div class="p-base mt-5">
            <vs-table hover-flat :data="Expense">
              <template slot="thead">
                <vs-th>NO</vs-th>
                <vs-th>DESCRIPTION</vs-th>
                <vs-th>AMOUNT</vs-th>
              </template>
              <template slot-scope="{ data }">
                <vs-tr v-for="(tr, index) in data" :key="index">
                  <vs-td :data="index">
                    {{ index + 1 }}
                  </vs-td>
                  <vs-td :data="data[index].purpose">
                    {{ data[index].description }}
                  </vs-td>
                  <vs-td :data="data[index].amount"> PKR {{ data[index].amount }} </vs-td>
                </vs-tr>
              </template>
            </vs-table>
            <!-- <vs-table
                            :data="Expense"
                        >
                            <vs-tr >
                                <th>TOTAL</th>
                                <td>
                                    PKR
                                    {{ Expense[0].amount }}.00
                                </td>
                            </vs-tr>
                        </vs-table> -->
            <p
              class="signature"
              style="
                text-align: left;
                margin-top: 150px;
                border-top: 1px solid rgba(0, 0, 0, 0.5);
                float: left;
                width: 200px;
              "
            >
              Prepared By
            </p>
            <p
              class="signature"
              style="
                text-align: right;
                margin-top: 150px;
                border-top: 1px solid rgba(0, 0, 0, 0.5);
                float: right;
                width: 200px;
              "
            >
              Recieved By
            </p>
          </div>
          <hr />
          <div class="invoice-print-bottom">
            <div
              class="invoice__footer text-left p-base"
              style="padding-top: 0px !important"
            >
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
      Expense: [],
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
    console.log("id", this.$route.params.id);
    this.fetchExpenses();
    this.$emit("setAppClasses", "invoice-page");
  },
  methods: {
    printInvoice() {
      window.print();
    },
    generateReport() {
      this.$refs.html2Pdf.generatePdf();
    },
    formatPrice(value) {
      const val = (value / 1).toFixed(2).replace(".", ",");
      return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    },
    fetchExpenses() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/showExpense/${this.$route.params.id}`)
        .then((response) => {
          console.log("vouch", response);
          this.Expense = [response.data.data];
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          if (err.response.status === 404) {
            this.ToasterFailed("Enquiry not found.");
          }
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
    .invoice-print-bottom {
      position: fixed;
      bottom: 0;
    }
    .signature {
      text-align: right;
      margin-top: 90px;
      border-top: 1px solid rgba(0, 0, 0, 0.5);
      float: right;
      width: 200px;
    }
    h5 {
      font-size: 25px !important;
    }
    p {
      font-size: 20px !important;
    }
    .vs-table td {
      font-size: 20px !important;
    }
    .vs-table th {
      font-size: 20px !important;
    }
  }
}
</style>
