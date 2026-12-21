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

                <vx-card v-if="officeUtility" id="invoice-container">
                    <div class="vx-row leading-loose">
                        <div class="vx-col w-full md:w-1/1 text-center mt-base">
                            <img
                                src="@assets/images/logo/logo.png"
                                style="width: 320px; display: initial"
                            />
                             <h3 class="mt-3">Office Utility Voucher</h3>
                        </div>
                        <div class="vx-col w-full md:w-1/1 text-right">
                            <div class="invoice__invoice-detail mt-6">
                                <p>Voucher #. {{ $route.params.id }}</p>
                                <p class="mt-4">
                                    Date
                                    {{
                                        invoiceDetails.invoiceDate | date(true)
                                    }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5">
                        <vs-table hover-flat :data="officeUtility">
                            <template slot="thead">
                                <vs-th>NO</vs-th>
                                <vs-th>UTILITY</vs-th>
                                <vs-th>PAYMENT MODE</vs-th>
                                <vs-th>BANK</vs-th>
                                <vs-th>AMOUNT</vs-th>
                            </template>
                            <template slot-scope="{ data }">
                                <vs-tr
                                    v-for="(item, index) in data"
                                    :key="index"
                                >
                                    <vs-td>{{ index + 1 }}</vs-td>
                                    <vs-td>{{ item.utility.title }}</vs-td>
                                    <vs-td>{{ item.payment_mode }}</vs-td>
                                    <vs-td>{{ item.bank.title }}</vs-td>
                                    <vs-td>PKR {{ item.amount }}</vs-td>
                                </vs-tr>
                            </template>
                        </vs-table>
                        <div
                            class="vx-row leading-loose mt-20 justify-content-end"
                            style="justify-content: start"
                        >
                           
                        </div>
                        <div
                            class="vx-row leading-loose mt-20"
                            style="justify-content:space-between"
                        >
                         <div class="vx-col w-1/3 ">
                                <p
                                    style="
                                        border-top: 1px solid rgba(0, 0, 0, 0.5);
                                    "
                                >
                                    Prepared By
                                </p>
                            </div>
                            <div class="vx-col w-1/3 ">
                                <p
                                    style="
                                        border-top: 1px solid rgba(0, 0, 0, 0.5);
                                    "
                                >
                                    Recieved By
                                </p>
                            </div>
                        </div>
                        <!-- <vs-table
                            :data="officeUtility"
                        >
                            <vs-tr >
                                <th>TOTAL</th>
                                <td>
                                    PKR
                                    {{ officeUtility[0].amount }}.00
                                </td>
                            </vs-tr>
                        </vs-table> -->
                      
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
            officeUtility: [],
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
        this.fetchOfficeUtility();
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
        fetchOfficeUtility() {
            this.$vs.loading({
                scale: 0.9,
            });
            axios
                .get(
                    route("admin.office-utilities.show", [
                        this.$route.params.id,
                    ])
                )
                .then((response) => {
                    this.officeUtility = [response.data];
                    this.$vs.loading.close();
                })
                .catch((err) => {
                    this.$vs.loading.close();
                    if (err.response.status === 404) {
                        this.ToasterFailed("Record not found.");
                    }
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
