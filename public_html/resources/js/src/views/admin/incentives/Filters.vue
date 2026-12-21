<template>
    <vx-card
        ref="filterCard"
        class="user-list-filters mb-4"
        :filter-card="true"
        action-buttons
        @refresh="resetColFilters"
        @remove="resetColFilters"
    >
        <div class="vx-row">
            <div class="vx-col md:w-1/5 sm:w-1/2 w-full" v-if="counselorFilter">
                <v-select
                    v-model="filter.user_id"
                    class="w-full"
                    placeholder="Select User"
                    label-placeholder="Select User"
                    label="name"
                    :clearable="false" 
                    :reduce="(user) => user.id"
                    :options="users"
                    @input="updateQuery"
                />
            </div>

            <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
                <v-select
                    v-model="filter.country_id"
                    class="w-full"
                    placeholder="Select Country"
                    label-placeholder="Select Country"
                    label="name"
                    :clearable="false"
                    :reduce="(country) => country.id"
                    :options="countries"
                    @input="updateQuery"
                />
            </div>
            <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
                <vs-select
                    v-model="filter.type"
                    class="w-full select-large"
                    placeholder="Select Incentive Type"
                    autocomplete
                    @change="updateQuery"
                >
                    <vs-select-item
                        v-for="(incentive, index) in incentiveTypes"
                        :key="index"
                        :value="incentive.title"
                        :text="incentive.title"
                        class="w-full"
                    />
                </vs-select>
            </div>

            <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
                <vs-select
                    v-model="filter.refund"
                    class="w-full select-large"
                    placeholder="Select Refund Type"
                    autocomplete
                    @change="updateQuery"
                >
                    <vs-select-item
                        v-for="(refund, index) in refundTypes"
                        :key="index"
                        :value="refund.type"
                        :text="refund.type"
                        class="w-full"
                    />
                </vs-select>
            </div>
            <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
                <flat-pickr
                    v-model="dateRange"
                    :config="pickerConfigDate"
                    class="w-full"
                    label="Date Range"
                    placeholder="Date Range"
                    @on-change="filterDateRangeApplications"
                />
            </div>
            <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
                <vs-button @click="resetColFilters()"> Reset </vs-button>
            </div>
        </div>
    </vx-card>
</template>
<script>
import moment from "moment";
import vSelect from "vue-select";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import { incentiveTypes } from "../includes/incentiveTypes.js";

export default {
    components: {
        vSelect,
        flatPickr,
    },
    props: {
        counselorFilter: {
            type: Boolean,
            required: true,
        },
        countries: {
            type: Array,
            default: () => [],
        },
        users: {
            type: Array,
            default: () => [],
        },
    },
    data() {
        return {
            refundTypes:[{type:"true"},{type:"false"}],
            incentiveTypes,
            dateRange: null,
            applications: [],
            universities: [],
            filter: {},
            pickerConfigDate: {
                mode: "range",
                dateFormat: "Y-m-d",
            },
        };
    },
    methods: {
        updateQuery() {
            this.$emit("filter-change", this.filter);
        },
        filterDateRangeApplications(date) {
            if (date.length > 1) {
                const start_date = moment(date[0]).format("MM/DD/YYYY");
                const end_date = moment(date[1]).format("MM/DD/YYYY");
                this.filter.start_date = start_date;
                this.filter.end_date = end_date;
                this.$emit("filter-change", this.filter);
            }
        },
        resetColFilters() {
            this.filter = {};
            this.dateRange = null;
            this.$refs.filterCard.removeRefreshAnimation();
            this.$emit("filter-reset");
        },
    },
};
</script>

<style lang="scss" scoped></style>
