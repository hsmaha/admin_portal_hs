<template>
    <div>
        <vs-button
            color="primary"
            icon-pack="feather"
            icon="icon-plus"
            @click="activePrompt = true"
            icon-after
            >ADD OffICE UTILITY</vs-button
        >
        <vs-popup title="ADD OffICE UTILITY" :active.sync="activePrompt">
            <ValidationObserver ref="form">
                <form @keyup.enter="saveOfficeUtility()">
                    <div class="vx-col sm:w-1/1 w-full mt-4">
                        <ValidationProvider
                            name="Select Utility"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <vs-select
                                v-model="form.utility_id"
                                class="w-full select-large"
                                placeholder="Select Utility"
                                autocomplete
                            >
                                <vs-select-item
                                    :key="index"
                                    :value="utility.id"
                                    :text="utility.title"
                                    v-for="(utility,
                                    index) in utilities"
                                    class="w-full"
                                />
                            </vs-select>
                            <span class="text-danger text-sm">{{
                                errors[0]
                            }}</span>
                        </ValidationProvider>
                    </div>

                    <div class="vx-col sm:w-1/1 w-full mt-4">
                        <ValidationProvider
                            name="Utility Amount"
                            v-slot="{ errors }"
                            rules="required|double"
                            vid="amount"
                        >
                            <vs-input
                                class="w-full"
                                placeholder="Utility Amount"
                                v-model="form.amount"
                            />
                            <span class="text-danger text-sm">{{
                                errors[0]
                            }}</span>
                        </ValidationProvider>
                    </div>

                    <div class="vx-col sm:w-1/1 w-full mt-4">
                        <ValidationProvider
                            name="Select Payment Mode Type"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <vs-select
                                v-model="form.payment_mode"
                                class="w-full select-large"
                                placeholder="Select Payment Mode Type"
                                autocomplete
                            >
                                <vs-select-item
                                    :key="index"
                                    :value="paymentMode"
                                    :text="paymentMode"
                                    v-for="(paymentMode,
                                    index) in paymentModeTypes"
                                    class="w-full"
                                />
                            </vs-select>
                            <span class="text-danger text-sm">{{
                                errors[0]
                            }}</span>
                        </ValidationProvider>
                    </div>
                    <div class="vx-col sm:w-1/1 w-full mt-4">
                       
                            <vs-select
                                v-model="form.bank_id"
                                class="w-full select-large"
                                placeholder="Select Bank"
                                autocomplete
                            >
                                <vs-select-item
                                    :key="index"
                                    :value="bank.id"
                                    :text="bank.title"
                                    v-for="(bank, index) in banks"
                                    class="w-full"
                                />
                            </vs-select>
                        
                    </div>
                     <div class="vx-col sm:w-1/1 w-full mt-4">
                        <vs-select
                            v-model="form.province_id"
                            class="w-full select-large"
                            placeholder="Select Region"
                            autocomplete
                        >
                            <vs-select-item
                                :key="index"
                                :value="province.id"
                                :text="province.name"
                                v-for="(province, index) in provinces"
                                class="w-full"
                            />
                        </vs-select>
                    </div>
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
                    <div class="vx-row">
                        <div class="vx-col w-full">
                            <div
                                class="mt-8 flex flex-wrap items-center justify-end"
                            >
                                <vs-button
                                    class="button-with-loading vs-con-loading__container"
                                    @click.prevent="saveOfficeUtility()"
                                    >Save Entry</vs-button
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
export default {
    props: {
		banks: {
			required: true,
		},
	},
    components: {
        flatPickr
    },
    data() {
        return {
            activePrompt: false,
            paymentModeTypes: paymentModeTypes,
            date: null,
            provinces: [],
            utilities: [],
            studentPaymentDetails: true,
            selectEnquiry: null,
            form: {
                utility_id: null,
                amount: null,
                date: null,
                province_id: null,
                bank_id: null,
                payment_mode: null
            }
        };
    },
    methods: {
        saveOfficeUtility() {
            this.$vs.loading({
                container: ".button-with-loading",
                scale: 0.45
            });
            this.$refs.form.validate().then(success => {
                if (!success) {
                    this.$vs.loading.close(
                        ".button-with-loading > .con-vs-loading"
                    );
                    return;
                }
                axios
                    .post(route("admin.office-utilities.store"), this.form)
                    .then(response => {
                        if (response.data.status === true) {
                            this.ToasterSuccess(response.data.message);
                            this.activePrompt = false;
                            this.clearFields();
                            this.$emit("office-utilities-saved");
                        } else {
                            this.ToasterFailed("Something went wrong.");
                        }
                    })
                    .catch(error => {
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
         fetchUtilities() {
            axios
                .get(route("admin.utilities.index"))
                .then(resp => {
                    this.utilities = resp.data;
                })
                .catch(error => {
                    this.ToasterFailed(error.response.data.message);
                })
                .finally(() => {
                });
        },
        fetchProvinces() {
            axios
                .get(route("admin.provinces"))
                .then(response => {
                    this.provinces = response.data;
                })
                .finally(err => {});
        },
        clearFields() {
            this.form.amount = null;
            this.form.date = null;
            this.form.utility_id = null;
            this.form.province_id = null;
            this.form.bank_id = null;
            this.form.payment_mode = null;
        },
        ToasterSuccess(message) {
            this.$vs.notify({
                title: "Success",
                text: message,
                color: "success",
                iconPack: "feather",
                position: "bottom-center",
                icon: "icon-check-circle"
            });
        },
        ToasterFailed(message) {
            this.$vs.notify({
                title: "Failed",
                text: message,
                color: "danger",
                iconPack: "feather",
                position: "bottom-center",
                icon: "icon-alert-circle"
            });
        }
    },
    watch: {
        activePrompt() {
            if (this.activePrompt === true) {
                this.fetchProvinces();
                this.fetchUtilities();
            }
        }
    }
};
</script>
<style lang="scss">
.vs-switch {
    width: 160px !important;
}
</style>
