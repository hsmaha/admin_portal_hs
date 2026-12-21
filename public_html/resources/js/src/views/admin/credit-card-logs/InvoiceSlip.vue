<template>
    <div id="invoice-page" style="display: flex">
        <div class="vx-row mt-4" style="margin: 0 auto">
            <div class="vx-col md:w-1/1 sm:w-1/1">
                <div class="flex flex-wrap items-center justify-between">
                    <!-- <div class="flex items-center">
                        <vs-input
                            v-model="program_applied"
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
                            <h3 class="mt-3">Credit Card Slip</h3>
                        </div>
                    </div>
                     <div class="vx-row leading-loose mt-6">
                        
                        <div class="vx-col w-1/2 ">
                            <div class="invoice__invoice-detail"  v-if="creditCardPayment.enquiry">
                                <h6>Student Details.</h6>
                                <p>ID: {{ creditCardPayment.enquiry.id }}</p>
                                <p>Name: {{ creditCardPayment.enquiry.name }}</p>
                                <p>Email: {{ creditCardPayment.enquiry.email }}</p>
                                <p>Mobile: {{ creditCardPayment.enquiry.mobile_number }}</p>
                                <p>University: {{ creditCardPayment.university.title }}</p>
                                <p>Program: {{ creditCardPayment.enquiry.program }}</p>
                            </div>
                        </div>
                        <div class="vx-col w-1/2 text-right">
                            <div
                                class="invoice__recipient-info my-4"
                            >
                               <p>Invoice #: {{creditCardPayment.id}}</p>
                               <p>Date: {{invoiceDetails.invoiceDate | date(true)}}</p>
                            </div>
                        </div>
                    </div>

                    <!-- INVOICE CONTENT -->
                    <div class="pt-6">
                        <!-- INVOICE TASKS TABLE -->
                        <p >
                            I {{ creditCardPayment.name }} having CNIC #
                            {{ creditCardPayment.cnic_number }} hereby
                            authorized Mr Muhammad Humail Jaleel khan <br />
                            to Pay my {{ creditCardPayment.currency }}
                            {{ creditCardPayment.amount }}
                            {{ creditCardPayment.payment_for }} for
                            {{ creditCardPayment.payment_received }} on my
                            Behalf using his Credit Card.
                        </p>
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
                                    Student Signature
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- INVOICE FOOTER -->
                    <div class="invoice-print-bottom footer">
                      <hr />
                        <div
                            class="invoice__footer text-left text-xs"
                            style="padding-bottom: 0px !important"
                        >
                            <p class="mb-2">
                                This is a computer generated receipt. Amount
                                received is non-refundable, the information
                                contain in this documents computer generated
                                with no legal validity.
                            </p>
                            <p class="mb-2">
                                Thank you for acquiring our services. For any
                                feedback and query write us at
                                {{ companyDetails.feedback }}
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
            creditCardPayment: null,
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
    mounted  () {
        this.fetchCreditCardPayment();
       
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
        fetchCreditCardPayment() {
            this.$vs.loading({
                scale: 0.9,
            });
            axios
                .get(route("admin.credit-card.show", [this.$route.params.id]))
                .then((response) => {
                    this.creditCardPayment = response.data;
                    // this.mailTo = response.data.email;
                    this.$vs.loading.close();
                })
                .catch((err) => {
                    this.$vs.loading.close();
                    if (err.response.status === 404) {
                        this.ToasterFailed("Enquiry not found.");
                    }
                });
        },
        // sendInvoiceToStudent() {
        //     if (this.mailTo == "") {
        //         this.ToasterFailed("Please enter an email");
        //         return;
        //     }
        //     this.$vs.loading({
        //         container: ".button-with-loading",
        //         scale: 0.45
        //     });
        //     axios
        //         .post(route("admin.enquiry.sendinvoice"), {
        //             enquiry_id: this.$route.params.id,
        //             email: this.mailTo
        //         })
        //         .then(response => {
        //             if (response.data.status === true) {
        //                 this.ToasterSuccess(response.data.message);
        //             } else {
        //                 this.ToasterFailed("Something went wrong.");
        //             }
        //         })
        //         .catch(error => {
        //             this.ToasterFailed(error.response.data.message);
        //         })
        //         .finally(() => {
        //             this.$vs.loading.close(
        //                 ".button-with-loading > .con-vs-loading"
        //             );
        //         });
        // },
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
