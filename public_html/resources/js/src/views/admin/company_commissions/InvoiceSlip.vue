<template>
    <div id="invoice-page" style="display: flex">
        <div class="vx-row mt-4" style="margin: 0 auto">
             <div class="vx-col md:w-1/1 sm:w-1/1">
                <div class="flex flex-wrap items-center justify-between">
                    <!-- <vx-input-group class="mb-base mr-3">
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
                            placeholder="Enter Program Applied For"
                            class="mb-base mr-3"
                        />
                    </div> -->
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
                            <h2 class="mt-3">Incentive Slip</h2>
                        </div>
                    </div>
                    <div class="vx-row leading-loose mt-6">
                        <div class="vx-col w-1/2">
                            <div
                                class="invoice__recipient-info my-4"
                                v-if="incentive.enquiry"
                            >
                                <h5>Counselor</h5>
                                <p>Name: {{ incentive.enquiry.user.name }}</p>
                                <p>
                                    Mobile No:
                                    {{ incentive.enquiry.user.personal_mobile }}
                                </p>
                            </div>
                        </div>
                        <div class="vx-col w-1/2 text-right">
                            <div class="invoice__invoice-detail"  v-if="incentive.enquiry">
                                <h6>Student Details.</h6>
                                <p>ID: {{ incentive.enquiry.id }}</p>
                                <p>Name: {{ incentive.enquiry.name }}</p>
                                <p>Email: {{ incentive.enquiry.email }}</p>
                            </div>
                             <div class="invoice__invoice-detail"  >
                                <p>Date: {{invoiceDetails.invoiceDate | date(true)}}</p>
                             </div>
                        </div>
                    </div>
                    <!-- INVOICE CONTENT -->
                    <div class="pt-6">
                        <!-- INVOICE TASKS TABLE -->
                        <vs-table hover-flat no-data-text="" :data="incentive" v-if="incentive.user">
                         
                            <template slot="thead">
                                <vs-th>Requested By</vs-th>
                                <vs-th>Amount</vs-th>
                                <vs-th>Incentive Type</vs-th>
                                <vs-th>Status</vs-th>
                                <vs-th>Purpose</vs-th>
                            </template>
                                <vs-tr :key="1">
                                    <vs-td >{{ incentive.user.name }}</vs-td>
                                    <vs-td >{{ formatPrice(incentive.amount) }}</vs-td>
                                    <vs-td >{{ incentive.type }}</vs-td>
                                    <vs-td >{{ incentive.status ? 'Paid' : 'Unpaid' }}</vs-td>
                                    <vs-td >{{ incentive.purpose }}</vs-td>
                                </vs-tr>
                        </vs-table>
                        <div
                            class="vx-row leading-loose mt-20 justify-content-end"
                            style="justify-content: end"
                        >
                            <div class="vx-col w-1/3">
                                <p
                                    style="
                                        border-top: 1px solid rgba(0, 0, 0, 0.5);
                                    "
                                >
                                    Recieved By
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="invoice-print-bottom footer">
                        <div
                            class="invoice__footer text-left text-xs"
                            style="padding-bottom: 0px !important"
                        >
                            <p class="mb-2">
                                This is a computer generated receipt. the
                                information contain in this documents computer
                                generated with no legal validity.
                            </p>
                        </div>

                        <div class="invoice__footer text-left text-xs">
                            <p class="mb-2">
                                Head Office: {{ companyDetails.name }}
                                {{ companyDetails.addressLine1 }}
                            </p>
                            <p class="mb-2">
                                Phone: {{ companyDetails.mobile }}
                            </p>
                            <p class="mb-2">
                                Website:{{ companyDetails.website }}
                            </p>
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
            incentive: [],
            recipientDetails: [],
            mailTo: "",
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
        this.fetchIncentiveDetails();
        this.$emit("setAppClasses", "invoice-page");
    },
    methods: {
        printInvoice() {
            window.print();
        },
        generateReport() {
            this.$refs.html2Pdf.generatePdf();
        },
        fetchIncentiveDetails() {
            this.$vs.loading({
                scale: 0.9,
            });
            axios
                .get(route("admin.incentive.show", [this.$route.params.id]))
                .then((response) => {
                    this.incentive = response.data;

                    this.$vs.loading.close();
                })
                .catch((err) => {
                    this.$vs.loading.close();
                    if (err.response.status === 404) {
                        this.ToasterFailed("Record not found.");
                    }
                });
        },

        formatPrice(value) {
            const val = (value / 1).toFixed(2).replace(".", ",");
            return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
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
