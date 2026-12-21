<template>
    <div>
        <vs-popup
            title="EDIT PAYMENT"
            :active.sync="activePrompt"
            @close="$emit('close')"
        >
            <ValidationObserver ref="form">
                <form>
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                name="Select Enquiry"
                                v-slot="{ errors }"
                                rules="required"
                                vid="enquiry_id"
                            >
                                <v-select
                                    v-model="selectEnquiry"
                                    class="w-full"
                                    placeholder="Type here to search student"
                                    label-placeholder="Type here to search student"
                                    :clearable="false"
                                    :options="enquiries"
                                    @input="enquiryInput"
                                    @search="fetchOptions"
                                    :filterable="false"
                                >
                                    <template slot="no-options">
                                        type to search leads..
                                    </template>
                                    <template #option="{ id, name }">
                                        {{ name }} {{ id }}
                                    </template>
                                    <template #selected-option="{ id, name }">
                                        {{ name }} {{ id }}
                                    </template>
                                </v-select>
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                name="Date"
                                v-slot="{ errors }"
                                rules="required"
                                vid="start_date"
                            >
                                <flat-pickr
                                    class="w-full"
                                    label="Date"
                                    placeholder="Date"
                                    v-model="form.date"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                name="Select Payment Mode"
                                v-slot="{ errors }"
                                rules="required"
                                vid="payment_mode"
                            >
                                <vs-select
                                    v-model="form.payment_mode"
                                    class="w-full select-large"
                                    placeholder="Select Payment Mode"
                                    autocomplete
                                >
                                    <vs-select-item
                                        :key="index"
                                        :value="paymentMode"
                                        :text="paymentMode"
                                        v-for="(
                                            paymentMode, index
                                        ) in paymentModeTypes"
                                        class="w-full"
                                    />
                                </vs-select>
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                v-slot="{ errors }"
                                name="Select Country"
                                rules="required"
                                vid="country_id"
                            >
                                <vs-select
                                    v-model="form.country_id"
                                    class="w-full select-large"
                                    placeholder="Select Country"
                                    autocomplete
                                >
                                    <vs-select-item
                                        v-for="(item, index) in countries"
                                        :key="index"
                                        :value="item.id"
                                        :text="item.name"
                                        class="w-full"
                                    />
                                </vs-select>
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <vs-select
                                v-model="form.bank_id"
                                class="w-full select-large"
                                placeholder="Select Bank"
                                autocomplete

                            >
                                <vs-select-item
                                    v-for="(bank, index) in banks"
                                    :key="index"
                                    :value="bank.id"
                                    :text="bank.title"
                                    class="w-full"
                                />
                            </vs-select>
                        </div>
                    </div>
                    <div class="vx-row" v-if="selectEnquiry">
                        <div class="vx-col sm:w-1/1 w-full mt-4 flex">
                            What Consultancy you are going to charge from
                            student / for other amount please click here
                            <vs-checkbox v-model="total_amount_check">
                            </vs-checkbox>
                        </div>
                    </div>
                    <div class="vx-row" v-if="!total_amount_check">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                name="What Consultancy you are going to charge from student"
                                v-slot="{ errors }"
                                rules="required"
                                vid="total_fees"
                            >
                                <vs-select
                                    v-model="form.total_fees"
                                    class="w-full select-large"
                                    placeholder="What Consultancy you are going to charge from student"
                                    autocomplete
                                >
                                    <vs-select-item
                                        :key="index"
                                        :value="totalAmount"
                                        :text="totalAmount"
                                        v-for="(totalAmount, index) in [
                                            5000, 10000, 15000, 20000, 25000,
                                            30000, 35000, 40000,
                                        ]"
                                        class="w-full"
                                    />
                                </vs-select>
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                        </div>
                    </div>

                    <div class="vx-row" v-if="total_amount_check">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                name="What Consultancy you are going to charge from student"
                                v-slot="{ errors }"
                                rules="required|integer"
                                vid="total_fees"
                            >
                                <vs-input
                                    class="w-full"
                                    label="What Consultancy you are going to charge from student"
                                    v-model="form.total_fees"
                                />
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4 flex">
                            How much amount student paid / for other amount
                            please click here
                            <vs-checkbox v-model="paid_amount_check">
                            </vs-checkbox>
                        </div>
                    </div>
                    <div class="vx-row" v-if="!paid_amount_check">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                name="Select How much amount student paid"
                                v-slot="{ errors }"
                                rules="required"
                                vid="amount"
                            >
                                <vs-select
                                    v-model="form.amount"
                                    class="w-full select-large"
                                    placeholder="Select How much amount student paid"
                                    autocomplete
                                >
                                    <vs-select-item
                                        :key="index"
                                        :value="paidAmount"
                                        :text="paidAmount"
                                        v-for="(paidAmount, index) in [
                                            5000, 10000, 15000, 20000, 25000,
                                            30000, 35000, 40000,
                                        ]"
                                        class="w-full"
                                    />
                                </vs-select>
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                        </div>
                    </div>

                    <div class="vx-row" v-if="paid_amount_check">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                name="How much amount student paid"
                                v-slot="{ errors }"
                                rules="required|integer"
                                vid="amount"
                            >
                                <vs-input
                                    class="w-full"
                                    label="How much amount student paid"
                                    v-model="form.amount"
                                />
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                v-slot="{ errors }"
                                name="Select Payment Installment"
                                rules="required"
                                vid="installment"
                            >
                                <vs-select
                                    v-model="form.installment"
                                    class="w-full select-large"
                                    placeholder="Select Payment Installment"
                                    autocomplete
                                >
                                    <vs-select-item
                                        v-for="(
                                            installment, index
                                        ) in paymentInstallments"
                                        :key="index"
                                        :value="installment"
                                        :text="installment"
                                        class="w-full"
                                    />
                                </vs-select>
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                v-slot="{ errors }"
                                name="Select Payment Purpose"
                                rules="required"
                                vid="purpose"
                            >
                                <vs-select
                                    v-model="form.purpose"
                                    class="w-full select-large"
                                    placeholder="Select Payment Purpose"
                                    autocomplete
                                >
                                    <vs-select-item
                                        v-for="(
                                            purpose, index
                                        ) in paymentPurposes"
                                        :key="index"
                                        :value="purpose"
                                        :text="purpose"
                                        class="w-full"
                                    />
                                </vs-select>
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                        </div>
                    </div>

                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                v-slot="{ errors }"
                                name="Description"
                                vid="description"
                            >
                                <vs-textarea
                                    v-model="form.description"
                                    class="w-full"
                                    label="Description"
                                />
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <p v-if="selectEnquiry">
                        Total Remaining:
                        {{ totalRemainingAmount }}
                    </p>
                    <p v-if="selectEnquiry">
                        Total Paid:
                        {{ totalPaidAmount }}
                    </p>
                    <div class="vx-row">
                        <div class="vx-col w-full">
                            <div
                                class="mt-8 flex flex-wrap items-center justify-end"
                            >
                                <vs-button
                                    class="button-with-loading vs-con-loading__container"
                                    @click.prevent="saveFees()"
                                    >Update Fees</vs-button
                                >
                            </div>
                        </div>
                    </div>
                </form>
            </ValidationObserver>
        </vs-popup>
    </div>
</template>
<script>
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import { paymentModeTypes } from "../../includes/paymentModeTypes.js";
import { paymentPurposes } from "../../includes/paymentPurposes.js";
import { paymentInstallments } from "../../includes/paymentInstallments.js";
import debounce from "lodash/debounce";
import vSelect from "vue-select";
export default {
    props: {
        editPaymentDialogActive: {
            required: true,
        },
        editPaymentData: {
            required: true,
        },
    },
    components: {
        flatPickr,
        vSelect
    },
    data() {
        return {
            activePrompt: false,
            paid_amount_check: false,
            total_amount_check: false,
            enquiries: [],
            banks: [],
            countries: [],
            paymentModeTypes,
            paymentPurposes,
            paymentInstallments,
            totalRemainingAmount: 0,
            totalPaidAmount: 0,
            selectEnquiry: {},
            paymentAmount: 0,
            form: {
                amount: null,
                date: null,
                purpose: null,
                description: null,
                enquiry_id: null,
                country_id: null,
                payment_mode: null,
                bank_id: null,
                total_fees: null,
                installment: null,
            },
        };
    },
    watch: {
        editPaymentDialogActive(val) {
            this.activePrompt = val;
            if (val) {
                // this.fetchEnquiries();
                this.fetchBanks();
                this.fetchCountries();
            }
        },
        editPaymentData(obj) {
            this.form = obj
            this.paymentAmount = obj.amount
            this.form.total_fees = obj.enquiry.total_fees;
            this.totalPaidAmount = obj.enquiry.payments_sum_amount;
            this.selectEnquiry = obj.enquiry;
        },
        "form.amount"(amount) {
                this.totalRemainingAmount = this.selectEnquiry.remaining_fees;
                const newAmount = amount - this.paymentAmount
                if (newAmount > this.totalRemainingAmount) {
                    this.ToasterFailed( "Entered amount is larger than remaining amount." );
                    return;
                }
                if(newAmount > 0){
                    this.totalRemainingAmount = this.totalRemainingAmount - newAmount;
                }else{
                    this.totalRemainingAmount = this.selectEnquiry.remaining_fees;
                }
        },
    },
    methods: {
        enquiryInput(enquiry) {
            this.totalRemainingAmount = enquiry.remaining_fees;
            this.form.enquiry_id = enquiry.id;
            this.form.total_fees = enquiry.total_fees;
        },
        fetchOptions(search, loading) {
            if (search.length) {
                loading(true);
                this.searchEnquiries(loading, search, this);
            }
        },
        searchEnquiries: debounce((loading, search, vm) => {
            vm.fetchEnquiries(search);
            loading(false);
        }),
        fetchCountries() {
            this.$vs.loading({
                scale: 0.9,
            });
            axios
                .get(route("admin.courses.countries"))
                .then((response) => {
                    this.countries = response.data;
                })
                .finally(() => {
                    this.$vs.loading.close();
                });
        },
        fetchBanks() {
            axios
                .get(route("admin.banks.index"))
                .then((resp) => {
                    this.banks = resp.data;
                })
                .catch((error) => {
                    this.ToasterFailed(error.response.data.message);
                })
                .finally(() => {});
        },
        saveFees() {
            this.$vs.loading({
                container: ".button-with-loading",
                scale: 0.45,
            });
            this.$refs.form.validate().then((success) => {
                if (!success) {
                    this.$vs.loading.close(
                        ".button-with-loading > .con-vs-loading"
                    );
                    return;
                }
                if (
                    this.totalRemainingAmount > 0 &&
                    this.totalRemainingAmount < this.form.amount
                ) {
                    this.ToasterFailed(
                        "Entered amount is larger than remaining amount."
                    );
                    this.$vs.loading.close(
                        ".button-with-loading > .con-vs-loading"
                    );
                    return;
                }
                axios
                    .put(
                        route("admin.payments.update", { id: this.form.id }),
                        this.form
                    )
                    .then((response) => {
                        if (response.data.status) {
                            this.ToasterSuccess(response.data.message);
                            this.clearFields();
                            this.activePrompt = false,
                            this.enquiries = []
                            this.$emit('close')
                            this.$emit("fees_saved");
                        } else {
                            this.ToasterFailed("Something went wrong.");
                        }
                    })
                    .catch((error) => {
                        if (error.response.status === 422) {
                            this.$refs.form.setErrors(
                                error.response.data.errors
                            );
                        }
                        this.ToasterFailed(error.response.data.message);
                    })
                    .finally(() => {
                        this.$vs.loading.close(
                            ".button-with-loading > .con-vs-loading"
                        );
                    });
            });
        },
        fetchEnquiries(searchQuery) {
          
            axios
                .get(route("admin.selection.enquiries"), {
                    params: {
                        process_status: ["target", "visa-center"],
                        search: searchQuery,
                    },
                })
                .then((response) => {
                    this.enquiries = response.data;
                });
        },

        clearFields() {
            this.form.amount = 0;
            this.form.date = null;
            this.form.purpose = null;
            this.form.enquiry_id = null;
            this.form.total_fees = null;
            this.selectEnquiry = null;
            this.totalRemainingAmount = 0;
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
