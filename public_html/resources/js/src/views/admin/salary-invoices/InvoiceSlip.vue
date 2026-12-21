<template>
    <div id="invoice-page" style="display: flex">
        <div class="vx-row mt-4" style="margin: 0 auto">
            <div class="w-1/1 sm:w-1/1">
                <div class="flex flex-wrap items-center justify-between">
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
                    <div class="vx-row leading-loose">
                        <div class="vx-col w-full md:w-1/1 text-center">
                            <img
                                src="@assets/images/logo/logo.png"
                                style="width: 320px; display: initial"
                            />
                        </div>
                    </div>
                    <h3 class="pb-4 text-center">Salary Slip</h3>
                    <vs-table stripe :data="salaryDetails" :no-data-text="''">
                        <vs-tr>
                            <vs-th>Salary Month Of</vs-th>
                            <vs-td>
                                {{ salaryDetails.salary_month }}
                            </vs-td>
                        </vs-tr>
                        <vs-tr>
                            <vs-th>Date</vs-th>
                            <vs-td>
                                {{ invoiceDate }}
                            </vs-td>
                        </vs-tr>
                        <vs-tr>
                            <vs-th>Name</vs-th>
                            <vs-td>
                                {{ salaryDetails.user.name }}
                                {{ salaryDetails.user.sur_name }}
                            </vs-td>
                        </vs-tr>
                        <vs-tr>
                            <vs-th>CNIC</vs-th>
                            <vs-td>
                                {{ salaryDetails.user.nic_number }}
                            </vs-td>
                        </vs-tr>
                        <vs-tr>
                            <vs-th>Designation</vs-th>
                            <vs-td>
                                {{ salaryDetails.user.designation }}
                            </vs-td>
                        </vs-tr>
                    </vs-table>
                    <vs-table :no-data-text="''" stripe :data="salaryDetails">
                        <vs-tr>
                            <vs-th>Basic Salary</vs-th>
                            <vs-td>
                                {{ salaryDetails.basic_salary }}
                            </vs-td>
                        </vs-tr>
                        <vs-tr>
                            <vs-th>Extra Duty</vs-th>
                            <vs-td>
                                {{ salaryDetails.extra_duty }}
                            </vs-td>
                        </vs-tr>
                        <vs-tr>
                            <vs-th>Incentive</vs-th>
                            <vs-td>
                                {{ salaryDetails.incentive }}
                            </vs-td>
                        </vs-tr>
                        <vs-tr>
                            <vs-th>Late Deduction</vs-th>
                            <vs-td>
                                {{ salaryDetails.late_deduction }}
                            </vs-td>
                        </vs-tr>
                        <vs-tr>
                            <vs-th>Less Deduction</vs-th>
                            <vs-td>
                                {{ salaryDetails.less_deduction }}
                            </vs-td>
                        </vs-tr>
                        <vs-tr>
                            <vs-th> Additional Amount</vs-th>
                            <vs-td>
                                {{ salaryDetails.additional_amount }}
                            </vs-td>
                        </vs-tr>
                        <vs-tr>
                            <vs-th>Commission</vs-th>
                            <vs-td>
                                {{ salaryDetails.commission }}
                            </vs-td>
                        </vs-tr>
                        <vs-tr>
                            <vs-th>Gross Payable</vs-th>
                            <vs-td>
                                {{ salaryDetails.gross_payable }}
                            </vs-td>
                        </vs-tr>
                        <vs-tr>
                            <vs-th>Income Tax Deduction</vs-th>
                            <vs-td>
                                {{ salaryDetails.income_tax_deduction }}
                            </vs-td>
                        </vs-tr>
                        <vs-tr>
                            <vs-th>Total Amount</vs-th>
                            <vs-td>{{ salaryDetails.total_amount }}</vs-td>
                        </vs-tr>
                    </vs-table>
                    <vs-table
                        :no-data-text="''"
                        class="w-1/2 ml-auto"
                        :data="salaryDetails"
                    >
                        <vs-tr class="scroll">
                            <vs-th>TOTAL</vs-th>
                            <vs-td>{{ salaryDetails.total_amount }} PKR</vs-td>
                        </vs-tr>
                    </vs-table>
                    <div
                        class="vx-row leading-loose mt-20 justify-content-end"
                        style="justify-content: end"
                    >
                        <div class="vx-col w-1/3">
                            <p style="border-top: 1px solid rgba(0, 0, 0, 0.5)">
                                Recieved By
                            </p>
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
            salaryDetails: [],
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
            invoiceDate: moment(),
        };
    },
    computed: {},
    mounted() {
        this.fetchSalaryDetails();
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
        fetchSalaryDetails() {
            this.$vs.loading({
                scale: 0.9,
            });
            axios
                .get(
                    route("admin.salary.invoice.details", [
                        this.$route.params.id,
                    ])
                )
                .then((response) => {
                    this.salaryDetails = response.data;
                    this.$vs.loading.close();
                })
                .catch((err) => {
                    this.$vs.loading.close();
                    if (err.response.status === 404) {
                        this.ToasterFailed("Record not found.");
                    }
                });
        },
        sendInvoice() {
            if (this.mailTo === "") {
                this.ToasterFailed("Please enter an email");
                return;
            }
            this.$vs.loading({
                container: ".button-with-loading",
                scale: 0.45,
            });
            axios
                .post(route("admin.salary.sendinvoice"), {
                    enquiry_id: this.$route.params.id,
                    email: this.mailTo,
                })
                .then((response) => {
                    if (response.data.status) {
                        this.ToasterSuccess(response.data.message);
                    } else {
                        this.ToasterFailed("Something went wrong.");
                    }
                })
                .catch((error) => {
                    this.ToasterFailed(error.response.data.message);
                })
                .finally(() => {
                    this.$vs.loading.close(
                        ".button-with-loading > .con-vs-loading"
                    );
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
        .invoice-print-bottom p {
            font-size: 9px;
        }
         .footer {
            position: fixed;
            bottom: 20px;
            left: 0px;
            width: 100%;
            background: gray;
        }
        .vs-con-table
            .vs-con-tbody
            .vs-table--tbody-table
            .tr-values
            .vs-table--td {
            padding: 5px 10px;
        }
        .vs-con-table .vs-con-tbody {
            overflow: hidden;
        }
    }
}
</style>
