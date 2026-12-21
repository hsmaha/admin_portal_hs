<template>
    <vx-card
        ref="filterCard"
        class="user-list-filters mb-4"
        @refresh="resetColFilters"
        @remove="resetColFilters"
        :filterCard="true"
         actionButtons
    >
        <div class="vx-row">
           
          
            <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
                <v-select
					class="w-full"
					v-on:input="updateQuery"
					placeholder="Select Bank"
					label-placeholder="Select Bank"
					v-model="filter.bank_id"
					label="title"
					:clearable="false"
					:reduce="(bank) => bank.id"
					:options="banks"
				/>
            </div>
            <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
                <v-select
                    class="w-full"
                    v-on:input="updateQuery"
                    placeholder="Select Region"
                    label-placeholder="Select Region"
                    v-model="filter.province_id"
                    label="name"
                    :clearable="false"
                    :reduce="province => province.id"
                    :options="provinces"
                />
            </div>
            <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
                <v-select
                    class="w-full"
                    v-on:input="updateQuery"
                    placeholder="Select Payment Mode"
                    label-placeholder="Select Payment Mode"
                    v-model="filter.payment_for"
                    :clearable="false"
                    :options="paymentModeTypes"
                />
            </div>
            <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
                <flat-pickr
                    :config="pickerConfigDate"
                    class="w-full"
                    label="Date Range"
                    placeholder="Date Range"
                    v-model="dateRange"
                    @on-change="filterDateRangeApplications"
                />
            </div>
            <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
                <vs-button @click="resetColFilters()">Reset</vs-button>
            </div>
        </div>
    </vx-card>
</template>
<script>
import moment from "moment";
import vSelect from "vue-select";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import { paymentModeTypes } from "../includes/paymentModeTypes.js";

export default {
    props: {
		banks: {}
	},
    components: {
        vSelect,
        flatPickr,
      
    },
    data() {
        return {
            paymentModeTypes: paymentModeTypes,
            dateRange: null,
            provinces: [],
            filter: {},
            pickerConfigDate: {
                mode: "range",
                dateFormat: "Y-m-d"
            },
        };
    },
    methods: {

        updateQuery() {
            this.$emit("filter-change", this.filter);
        },
        filterDateRangeApplications(date) {
            if (date.length > 1) {
                let start_date = moment(date[0]).format("MM/DD/YYYY");
                let end_date = moment(date[1]).format("MM/DD/YYYY");
                this.filter.start_date = start_date;
                this.filter.end_date = end_date;
                this.$emit("filter-change", this.filter);
            }
        },
        fetchProvinces() {
            axios
                .get(route("admin.provinces"))
                .then(response => {
                    this.provinces = response.data;
                })
                .finally(err => {});
        },
        resetColFilters() {
            this.filter = {};
            this.dateRange = null;
            this.$refs.filterCard.removeRefreshAnimation();
            this.$emit("filter-reset");
        }
    },
};
</script>

<style lang="scss" scoped></style>
