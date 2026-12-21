<template>
    <div>
        <vs-button
            class="bg-primary-gradient"
            icon-pack="feather"
            icon="icon-edit"
            @click="activePrompt = true"
            >Add New Target</vs-button
        >

        <vs-popup title="Add New Target" :active.sync="activePrompt">
            <ValidationObserver ref="form">
                <form @keyup.enter="saveTarget()">
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                v-slot="{ errors }"
                                name="Title"
                                rules="required"
                                vid="title"
                            >
                                <vs-input
                                    v-model="form.title"
                                    class="w-full"
                                    label="Title"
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
                                name="Intake Year"
                                rules="required"
                                vid="intake_year"
                            >
                                <vs-select
                                    v-model="form.year"
                                    class="w-full select-large"
                                    placeholder="Select Intake Year"
                                    autocomplete
                                >
                                    <vs-select-item
                                        v-for="(
                                            intakeYear, index
                                        ) in intakeYears"
                                        :key="index"
                                        :value="intakeYear"
                                        :text="intakeYear"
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
                                name="Start Month"
                                rules="required"
                                vid="start_month"
                            >
                                <flat-pickr
                                    v-model="form.start_month"
                                    :config="pickerConfig"
                                    class="w-full"
                                    label="Start Month"
                                    placeholder="Start Month"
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
                                v-slot="{ errors }"
                                name="End Month"
                                rules="required"
                                vid="end_month"
                            >
                                <flat-pickr
                                    v-model="form.end_month"
                                    :config="pickerConfig"
                                    class="w-full"
                                    label="End Month"
                                    placeholder="End Month"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <div class="vx-row">
                        <div class="vx-col md:w-1/1 w-full mt-5">
                            <ValidationProvider
                                v-slot="{ errors }"
                                name="Branch"
                                vid="province"
                                rules="required"
                            >
                                <label class="text-sm"
                                    >Select Office Branch</label
                                >
                                <v-select
                                    v-model="form.province_id"
                                    :options="branches"
                                    name="branches"
                                    :clearable="false"
                                    label="name"
                                    :reduce="(province) => province.id"
                                    :dir="$vs.rtl ? 'rtl' : 'ltr'"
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
                                v-slot="{ errors }"
                                name="User Target"
                                rules="required"
                                vid="user_target"
                            >
                                <vs-input
                                    v-model="form.user_target"
                                    type="number"
                                    class="w-full"
                                    label="User Target"
                                />
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <div class="vx-row mt-3">
                        <div class="vx-col md:w-1/1 w-full">
                            <ValidationProvider
                                v-slot="{ errors }"
                                name="Status"
                                vid="status"
                                rules="required"
                            >
                                <label
                                    class="vs-input--label"
                                    style="display: block"
                                    >Status</label
                                >

                                <vs-radio
                                    v-model="form.status"
                                    vs-name="status"
                                    vs-value="1"
                                    >Active</vs-radio
                                >
                                <vs-radio
                                    v-model="form.status"
                                    vs-name="status"
                                    vs-value="0"
                                    >Deactive</vs-radio
                                >
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <div class="vx-row mt-3">
                        <div class="vx-col md:w-1/1 w-full">
                            <ValidationProvider
                                v-slot="{ errors }"
                                name="Dashboard Status"
                                vid="dashboard_active"
                                rules="required"
                            >
                                <label
                                    class="vs-input--label"
                                    style="display: block"
                                    >Show this target on dashboard</label
                                >

                                <vs-radio
                                    v-model="form.dashboard_active"
                                    vs-name="dashboard_active"
                                    vs-value="1"
                                    >Active</vs-radio
                                >
                                <vs-radio
                                    v-model="form.dashboard_active"
                                    vs-name="dashboard_active"
                                    vs-value="0"
                                    >Deactive</vs-radio
                                >
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <div class="vx-row">
                        <div class="vx-col w-full">
                            <div
                                class="mt-8 flex flex-wrap items-center justify-end"
                            >
                                <vs-button
                                    class="button-with-loading vs-con-loading__container"
                                    @click.prevent="saveTarget()"
                                    >Save Target</vs-button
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
import monthSelectPlugin from "flatpickr/dist/plugins/monthSelect/index.js";
import "flatpickr/dist/plugins/monthSelect/style.css";
import vSelect from "vue-select";

export default {
    components: {
        flatPickr,
        vSelect,
    },
    data() {
        return {
            form: {
                title: null,
                start_month: null,
                end_month: null,
                province_id: null,
                user_target: null,
                status: 1,
                dashboard_active: 1,
                year: null,
            },
            branches: [],
            activePrompt: false,
            pickerConfig: {
                dateFormat: 'Y-m-d'
            },
        };
    },
    watch: {
        activePrompt(val) {
            if (val) {
                this.fetchBranches();
            }
        },
    },
    computed: {
        intakeYears() {
            var years = [];
            var startYear = new Date().getFullYear() - 2;
            for (let i = startYear; i < startYear + 10; i++) {
                years.push(i);
            }
            return years;
        },
    },
    methods: {
        saveTarget() {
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
                axios
                    .post(route("admin.settings.target.store"), this.form)
                    .then((response) => {
                        if (response.data.status === true) {
                            this.ToasterSuccess(response.data.message);
                            this.$emit("target-refresh");
                            this.clearFields();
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
        fetchBranches() {
            this.$vs.loading({
                scale: 0.9,
            });
            axios
                .get(route("admin.provinces"))
                .then((response) => {
                    this.branches = response.data;
                })
                .finally(() => {
                    this.$vs.loading.close();
                });
        },

        clearFields() {
            this.form.title = null;
            this.form.start_month = null;
            this.form.end_month = null;
            this.form.province_id = null;
            this.form.user_target = null;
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
