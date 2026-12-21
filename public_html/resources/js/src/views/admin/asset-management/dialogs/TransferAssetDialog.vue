<template>
    <div>
        <vs-popup :title="'Transfer Asset - ' + (asset ? asset.asset_code : '')" :active.sync="activePrompt" @close="close()">
            <ValidationObserver ref="form">
                <form @keyup.enter="transferAsset()">
                    <div class="vx-row">
                        <div class="vx-col w-full mt-4">
                            <ValidationProvider name="New Employee" v-slot="{ errors }" rules="required">
                                <label class="vs-input--label">Search New Employee</label>
                                <v-select
                                    v-model="selectedEmployee"
                                    :options="employeeOptions"
                                    label="name"
                                    :filterable="false"
                                    @search="onSearch"
                                    placeholder="Search by name, email, employee ID"
                                >
                                    <template #no-options>Type to search employees...</template>
                                    <template #option="option">
                                        <div>{{ option.name }} <small>({{ option.emp_id }})</small></div>
                                        <small>{{ option.designation }} &mdash; {{ option.email }}</small>
                                    </template>
                                </v-select>
                                <span class="text-danger text-sm">{{ errors[0] }}</span>
                            </ValidationProvider>
                        </div>

                        <div class="vx-col w-full mt-4" v-if="selectedEmployee">
                            <vx-card class="bg-primary-gradient">
                                <table width="100%">
                                    <tr>
                                        <td><strong>Designation:</strong></td>
                                        <td>{{ selectedEmployee.designation || '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Department:</strong></td>
                                        <td>{{ selectedEmployee.department || '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Branch:</strong></td>
                                        <td>{{ selectedEmployee.branch || '-' }}</td>
                                    </tr>
                                </table>
                            </vx-card>
                        </div>

                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <ValidationProvider name="Assigned Date" v-slot="{ errors }" rules="required">
                                <label class="vs-input--label">New Assigned Date</label>
                                <flat-pickr class="w-full" placeholder="Assigned Date" v-model="form.assigned_date" />
                                <span class="text-danger text-sm">{{ errors[0] }}</span>
                            </ValidationProvider>
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <label class="vs-input--label">Expected Return Date</label>
                            <flat-pickr class="w-full" placeholder="Expected Return Date" v-model="form.expected_return_date" />
                        </div>

                        <div class="vx-col w-full mt-4">
                            <h5>Closing the current assignment</h5>
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <vs-select v-model="form.returned_condition" class="w-full select-large" placeholder="Returned Condition">
                                <vs-select-item :key="index" :value="condition" :text="condition" v-for="(condition, index) in conditions" />
                            </vs-select>
                        </div>
                        <div class="vx-col sm:w-1/2 w-full mt-4">
                            <vs-input class="w-full" placeholder="Missing Accessories" v-model="form.missing_accessories" />
                        </div>

                        <div class="vx-col w-full mt-4">
                            <label class="vs-input--label">Accessories Issued (to new employee)</label><br />
                            <vs-checkbox
                                class="mr-2"
                                v-for="item in accessoryOptions"
                                :key="item"
                                v-model="form.accessories_issued"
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
                                    @click.prevent="transferAsset()"
                                    >Transfer Asset</vs-button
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
import vSelect from "vue-select";

const defaultForm = () => ({
    hs_employee_id: null,
    assigned_date: null,
    expected_return_date: null,
    accessories_issued: [],
    returned_condition: null,
    missing_accessories: null,
    remarks: null
});

export default {
    props: {
        isTransferActive: {
            type: Boolean
        },
        asset: {
            required: true
        }
    },
    components: {
        flatPickr,
        vSelect
    },
    data() {
        return {
            activePrompt: false,
            conditions: ["new", "good", "fair", "damaged"],
            accessoryOptions: ["Charger", "Bag", "Mouse", "Dock", "Cable", "Other"],
            employeeOptions: [],
            selectedEmployee: null,
            form: defaultForm()
        };
    },
    methods: {
        onSearch(search, loading) {
            if (!search) {
                this.employeeOptions = [];
                return;
            }
            loading(true);
            this.search(search, loading, this);
        },
        search: _debounce((search, loading, vm) => {
            axios
                .get(route("admin.asset-employees.search"), { params: { q: search } })
                .then(response => {
                    vm.employeeOptions = response.data;
                    loading(false);
                })
                .catch(() => {
                    loading(false);
                });
        }, 400),
        transferAsset() {
            this.$vs.loading({
                container: ".button-with-loading",
                scale: 0.45
            });
            this.$refs.form.validate().then(success => {
                if (!success || !this.selectedEmployee) {
                    this.$vs.loading.close(".button-with-loading > .con-vs-loading");
                    return;
                }
                this.form.hs_employee_id = this.selectedEmployee.id;
                axios
                    .post(route("admin.assets.transfer", { asset: this.asset.id }), this.form)
                    .then(response => {
                        if (response.data.status === true) {
                            this.ToasterSuccess(response.data.message);
                            this.activePrompt = false;
                            this.close();
                            this.$emit("asset-transferred");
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
            this.selectedEmployee = null;
            this.employeeOptions = [];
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
        isTransferActive(val) {
            this.activePrompt = val;
        }
    }
};

function _debounce(fn, delay) {
    let timer = null;
    return function(...args) {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
}
</script>
