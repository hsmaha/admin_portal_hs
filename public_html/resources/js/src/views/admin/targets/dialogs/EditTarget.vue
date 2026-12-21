<template>
    <div>
        <vs-popup
            title="UPDATE TARGET"
            :active.sync="activePrompt"
            @close="close()"
        >
            <ValidationObserver ref="form">
                <form @keyup.enter="saveForm()">
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                v-slot="{ errors }"
                                name="Intake Year"
                                rules="required"
                                vid="intake_year"
                            >
                                <vs-select
                                    v-model="form.intake_year"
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
                                name="Target Name"
                                rules="required"
                                vid="address"
                            >
                                <vs-select
                                    v-model="form.target_id"
                                    class="w-full select-large"
                                    placeholder="Select Target Name"
                                    autocomplete
                                    :no-data="`No Targets Available for ${form.intake_year} `"
                                >
                                    <vs-select-item
                                        v-for="(target, index) in targets"
                                        :key="index"
                                        :value="target.id"
                                        :text="target.title"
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
                                name="Intake Month"
                                rules="required"
                                vid="intake_month"
                            >
                                <vs-select
                                    v-model="form.intake_month"
                                    class="w-full select-large"
                                    placeholder="Select Intake Month"
                                    autocomplete
                                >
                                    <vs-select-item
                                        v-for="(
                                            intakeMonth, key
                                        ) in intakeMonths"
                                        :key="key"
                                        :value="intakeMonth.id"
                                        :text="intakeMonth.name"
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
                        <div class="vx-col w-full">
                            <div
                                class="mt-8 flex flex-wrap items-center justify-end"
                            >
                                <vs-button
                                    id="button-with-loading"
                                    @click.prevent="saveForm()"
                                    >Update Target</vs-button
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
import { targetMonths } from "./../../includes/targetMonths.js";
export default {
    components: {},
    props: {
        isTargetActive: {
            type: Boolean,
        },
        target: {
            required: true,
        },
        enquiry: {
            required: true,
        },
    },
    data() {
        return {
            activePrompt: false,
            intakeMonths: [],
            months: targetMonths,
            targets: [],
            activeTarget: null,
            form: {
                intake_year: null,
                target_id: null,
                intake_month: null,
            },
        };
    },
    watch: {
        "form.intake_year"(intakeYear) {
          if(intakeYear){
            this.targetFetch(intakeYear);
          }
        },
        "form.target_id"(targetId) {
            if (this.targets.length > 0) {
                const activeTarget = this.findById(this.targets, targetId);
                this.generateMonths(activeTarget);
            }
        },
        isTargetActive(state) {
            this.activePrompt = state;
        },
        target(target) {
          if(target){
            this.targetFetch(target.intake_year);
            setTimeout( ( ) => {
              this.form.target_id = target.target_id;
              this.form.intake_year = target.intake_year;
              this.form.intake_month = target.intake_month;
              this.generateMonths(target.target);
           }, 1000)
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
        findById(source, id) {
            for (let i = 0; i < source.length; i++) {
                if (source[i].id === id) {
                    return source[i];
                }
            }
            throw `Couldn't find object with id: ${id}`;
        },
        close() {
            this.$emit("close");
            this.activePrompt = false;
            // this.clearFields()
        },
        saveForm() {
            this.$vs.loading({
                scale: 0.9,
            });

            this.$refs.form.validate().then((success) => {
                if (!success) {
                    this.$vs.loading.close();
                    return;
                }
                if (this.target) {
                    this.updateTarget();
                } else {
                    this.saveTarget();
                }
            });
        },
        saveTarget() {
            axios
                .post(route("admin.target.new"), {
                    ...this.form,
                    ...{ enquiry_id: this.enquiry.id },
                })
                .then((response) => {
                    if (response.data.status) {
                        this.$emit("enquiries-refresh");
                        this.close();
                        this.clearFields();
                        this.ToasterSuccess(response.data.message);
                    } else {
                        this.ToasterFailed(response.data.message);
                    }
                })
                .catch((error) => {
                    this.ToasterFailed(error.response.data.message);
                })
                .finally(() => {
                    this.$vs.loading.close();
                });
        },
        updateTarget() {
            axios
                .post(route("admin.target.update", this.target.id), {
                    ...this.form,
                })
                .then((response) => {
                    if (response.data.status) {
                        this.$emit("enquiries-refresh");
                        this.close();
                        this.clearFields();
                        this.ToasterSuccess(response.data.message);
                    } else {
                        this.ToasterFailed(response.data.message);
                    }
                })
                .catch((error) => {
                    this.ToasterFailed(error.response.data.message);
                })
                .finally(() => {
                    this.$vs.loading.close();
                });
        },
        targetFetch(year) {
          if(!this.enquiry.province_id){
            this.ToasterFailed("Enquiry Regions is not valid, please update enquiry region.");
            return;
          }
          this.$vs.loading({
                scale: 0.9,
            });
            this.targets = [];
            axios
                .get(
                    route("admin.target.fetch", [
                        this.enquiry.province_id,
                        year,
                    ])
                )
                .then((response) => {
                    this.targets = response.data;
                })
                .catch((err) => {
                    if (err.response.status === 404) {
                        this.ToasterFailed("Target not found.");
                    }
                })
                .finally(() => {
                  this.$vs.loading.close();
                });
        },
        generateMonths(target) {
            const startMonthIndex = new Date(target.start_month).getMonth();
            const endMonthIndex = new Date(target.end_month).getMonth();
            this.intakeMonths = this.monthsArray(
                startMonthIndex,
                endMonthIndex
            );
        },

        monthsArray(startMonthIndex, endMonthIndex) {
            const monthsArr = [];
            for (let index = startMonthIndex; index <= endMonthIndex; index++) {
                monthsArr.push(this.findById(this.months, index));
            }
            return monthsArr;
        },
        clearFields() {
            this.targets = [];
            this.form.intake_year = null;
            this.form.target_id = null;
            this.form.intake_month = null;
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
