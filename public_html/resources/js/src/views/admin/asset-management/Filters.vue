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
            <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
                <v-select
                    class="w-full"
                    v-on:input="updateQuery"
                    placeholder="Asset Type"
                    label-placeholder="Asset Type"
                    v-model="filter.asset_type"
                    :clearable="true"
                    :options="assetTypes"
                />
            </div>
            <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
                <v-select
                    class="w-full"
                    v-on:input="updateQuery"
                    placeholder="Status"
                    label-placeholder="Status"
                    v-model="filter.status"
                    :clearable="true"
                    :options="statuses"
                />
            </div>
            <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
                <v-select
                    class="w-full"
                    v-on:input="updateQuery"
                    placeholder="Select Branch"
                    label-placeholder="Select Branch"
                    v-model="filter.branch"
                    label="title"
                    :reduce="branch => branch.title"
                    :clearable="true"
                    :options="branches"
                />
            </div>
            <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
                <vs-input
                    class="w-full"
                    placeholder="Department"
                    v-model="filter.department"
                    @change="updateQuery"
                />
            </div>
            <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
                <vs-input
                    class="w-full"
                    placeholder="Brand"
                    v-model="filter.brand"
                    @change="updateQuery"
                />
            </div>
            <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
                <vs-button @click="resetColFilters()">Reset</vs-button>
            </div>
        </div>
    </vx-card>
</template>
<script>
import vSelect from "vue-select";

export default {
    components: {
        vSelect
    },
    data() {
        return {
            assetTypes: ["laptop", "mobile"],
            statuses: [
                "available",
                "assigned",
                "under_repair",
                "lost",
                "damaged",
                "retired"
            ],
            branches: [],
            filter: {}
        };
    },
    methods: {
        updateQuery() {
            this.$emit("filter-change", this.filter);
        },
        fetchBranches() {
            axios
                .get(route("admin.branches"))
                .then(response => {
                    this.branches = response.data;
                })
                .catch(() => {});
        },
        resetColFilters() {
            this.filter = {};
            this.$refs.filterCard.removeRefreshAnimation();
            this.$emit("filter-reset");
        }
    },
    mounted() {
        this.fetchBranches();
    }
};
</script>

<style lang="scss" scoped></style>
