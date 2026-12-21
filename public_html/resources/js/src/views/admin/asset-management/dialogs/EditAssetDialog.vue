<template>
    <div>
        <vs-popup title="Edit Asset" :active.sync="activePrompt" @close="close()">
            <ValidationObserver ref="form">
                <form @keyup.enter="saveAsset()">
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <ValidationProvider name="Asset Type" v-slot="{ errors }" rules="required">
                                <vs-select v-model="form.asset_type" class="w-full select-large" placeholder="Asset Type">
                                    <vs-select-item :key="index" :value="type" :text="type" v-for="(type, index) in assetTypes" />
                                </vs-select>
                                <span class="text-danger text-sm">{{ errors[0] }}</span>
                            </ValidationProvider>
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <ValidationProvider name="Condition" v-slot="{ errors }" rules="required">
                                <vs-select v-model="form.condition" class="w-full select-large" placeholder="Condition">
                                    <vs-select-item :key="index" :value="condition" :text="condition" v-for="(condition, index) in conditions" />
                                </vs-select>
                                <span class="text-danger text-sm">{{ errors[0] }}</span>
                            </ValidationProvider>
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4" v-if="form.status !== 'assigned'">
                            <vs-select v-model="form.status" class="w-full select-large" placeholder="Status">
                                <vs-select-item :key="index" :value="status" :text="status" v-for="(status, index) in editableStatuses" />
                            </vs-select>
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <ValidationProvider name="Brand" v-slot="{ errors }" rules="required">
                                <vs-input class="w-full" placeholder="Brand" v-model="form.brand" />
                                <span class="text-danger text-sm">{{ errors[0] }}</span>
                            </ValidationProvider>
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <ValidationProvider name="Model" v-slot="{ errors }" rules="required">
                                <vs-input class="w-full" placeholder="Model" v-model="form.model" />
                                <span class="text-danger text-sm">{{ errors[0] }}</span>
                            </ValidationProvider>
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <ValidationProvider name="Serial Number" v-slot="{ errors }" rules="required">
                                <vs-input class="w-full" placeholder="Serial Number" v-model="form.serial_number" />
                                <span class="text-danger text-sm">{{ errors[0] }}</span>
                            </ValidationProvider>
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4" v-if="form.asset_type === 'mobile'">
                            <ValidationProvider name="IMEI" v-slot="{ errors }" rules="required">
                                <vs-input class="w-full" placeholder="IMEI" v-model="form.imei" />
                                <span class="text-danger text-sm">{{ errors[0] }}</span>
                            </ValidationProvider>
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <vs-input class="w-full" placeholder="Company Asset Tag" v-model="form.company_asset_tag" />
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <vs-input class="w-full" placeholder="Vendor" v-model="form.vendor" />
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <label class="vs-input--label">Purchase Date</label>
                            <flat-pickr class="w-full" placeholder="Purchase Date" v-model="form.purchase_date" />
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <vs-input type="number" class="w-full" placeholder="Purchase Price" v-model="form.purchase_price" />
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <label class="vs-input--label">Warranty Expiry</label>
                            <flat-pickr class="w-full" placeholder="Warranty Expiry" v-model="form.warranty_expiry" />
                        </div>
                        <div class="vx-col w-full mt-4">
                            <label class="vs-input--label">Accessories</label><br />
                            <vs-checkbox
                                class="mr-2"
                                v-for="item in accessoryOptions"
                                :key="item"
                                v-model="form.accessories"
                                :vs-value="item"
                                >{{ item }}</vs-checkbox
                            >
                        </div>
                        <div class="vx-col w-full mt-4">
                            <vs-textarea label="Remarks" v-model="form.remarks" />
                        </div>
                    </div>
                    <div class="vx-row">
                        <div class="vx-col w-full">
                            <div class="mt-8 flex flex-wrap items-center justify-end">
                                <vs-button
                                    class="button-with-loading vs-con-loading__container"
                                    @click.prevent="saveAsset()"
                                    >Update Asset</vs-button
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

export default {
    props: {
        isAssetEditActive: {
            type: Boolean
        },
        editAsset: {
            required: true
        }
    },
    components: {
        flatPickr
    },
    data() {
        return {
            activePrompt: false,
            assetTypes: ["laptop", "mobile"],
            conditions: ["new", "good", "fair", "damaged"],
            editableStatuses: ["available", "under_repair", "lost", "damaged", "retired"],
            accessoryOptions: ["Charger", "Bag", "Mouse", "Dock", "Cable", "Other"],
            form: {}
        };
    },
    methods: {
        saveAsset() {
            this.$vs.loading({
                container: ".button-with-loading",
                scale: 0.45
            });
            this.$refs.form.validate().then(success => {
                if (!success) {
                    this.$vs.loading.close(".button-with-loading > .con-vs-loading");
                    return;
                }
                axios
                    .put(route("admin.assets.update", { asset: this.form.id }), this.form)
                    .then(response => {
                        if (response.data.status === true) {
                            this.ToasterSuccess(response.data.message);
                            this.activePrompt = false;
                            this.close();
                            this.$emit("asset-saved");
                        } else {
                            this.ToasterFailed(response.data.message || "Something went wrong.");
                        }
                    })
                    .catch(error => {
                        if (error.response.status === 422 && error.response.data.errors) {
                            this.$refs.form.setErrors(error.response.data.errors);
                        }
                        this.ToasterFailed(error.response.data.message);
                    })
                    .finally(() => {
                        this.$vs.loading.close(".button-with-loading > .con-vs-loading");
                    });
            });
        },
        close() {
            this.$emit("close");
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
        editAsset(obj) {
            this.form = { ...obj, accessories: obj.accessories || [] };
        },
        isAssetEditActive(val) {
            this.activePrompt = val;
        }
    }
};
</script>
