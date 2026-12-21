<template>
    <div>
        <vs-popup :title="'Return Asset - ' + (asset ? asset.asset_code : '')" :active.sync="activePrompt" @close="close()">
            <ValidationObserver ref="form">
                <form @keyup.enter="returnAsset()">
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <label class="vs-input--label">Return Date</label>
                            <flat-pickr class="w-full" placeholder="Return Date" v-model="form.return_date" />
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <ValidationProvider name="Returned Condition" v-slot="{ errors }" rules="required">
                                <vs-select v-model="form.returned_condition" class="w-full select-large" placeholder="Returned Condition">
                                    <vs-select-item :key="index" :value="condition" :text="condition" v-for="(condition, index) in conditions" />
                                </vs-select>
                                <span class="text-danger text-sm">{{ errors[0] }}</span>
                            </ValidationProvider>
                        </div>
                        <div class="vx-col w-full mt-4">
                            <label class="vs-input--label">Accessories Returned</label><br />
                            <vs-checkbox
                                class="mr-2"
                                v-for="item in accessoryOptions"
                                :key="item"
                                v-model="form.accessories_returned"
                                :vs-value="item"
                                >{{ item }}</vs-checkbox
                            >
                        </div>
                        <div class="vx-col w-full mt-4">
                            <vs-input class="w-full" placeholder="Missing Accessories" v-model="form.missing_accessories" />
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
                                    @click.prevent="returnAsset()"
                                    >Return Asset</vs-button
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

const defaultForm = () => ({
    return_date: null,
    returned_condition: null,
    accessories_returned: [],
    missing_accessories: null,
    remarks: null
});

export default {
    props: {
        isReturnActive: {
            type: Boolean
        },
        asset: {
            required: true
        }
    },
    components: {
        flatPickr
    },
    data() {
        return {
            activePrompt: false,
            conditions: ["new", "good", "fair", "damaged"],
            accessoryOptions: ["Charger", "Bag", "Mouse", "Dock", "Cable", "Other"],
            form: defaultForm()
        };
    },
    methods: {
        returnAsset() {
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
                    .post(route("admin.assets.return", { asset: this.asset.id }), this.form)
                    .then(response => {
                        if (response.data.status === true) {
                            this.ToasterSuccess(response.data.message);
                            this.activePrompt = false;
                            this.close();
                            this.$emit("asset-returned");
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
            this.form = defaultForm();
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
        isReturnActive(val) {
            this.activePrompt = val;
        }
    }
};
</script>
