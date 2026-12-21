<template>
    <div id="employee-asset-history" v-if="employee">
        <vx-card class="mb-4">
            <h3>{{ employee.name }} <small>({{ employee.emp_id }})</small></h3>
            <p>{{ employee.designation }} &mdash; {{ employee.department || '-' }} &mdash; {{ employee.branch || '-' }}</p>
            <p>{{ employee.email }}</p>
        </vx-card>

        <vx-card class="mb-4">
            <h5 class="mb-2">Current Assets</h5>
            <table width="100%" v-if="current.length">
                <thead>
                    <tr>
                        <th>Asset Code</th>
                        <th>Type</th>
                        <th>Brand / Model</th>
                        <th>Assigned Date</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="a in current" :key="a.id">
                        <td>{{ a.asset ? a.asset.asset_code : '-' }}</td>
                        <td>{{ a.asset ? a.asset.asset_type : '-' }}</td>
                        <td>{{ a.asset ? a.asset.brand + ' ' + a.asset.model : '-' }}</td>
                        <td>{{ a.assigned_date }}</td>
                        <td>{{ a.duration_days }} days</td>
                    </tr>
                </tbody>
            </table>
            <p v-else>No assets currently held.</p>
        </vx-card>

        <vx-card>
            <h5 class="mb-2">Previous Assets</h5>
            <table width="100%" v-if="previous.length">
                <thead>
                    <tr>
                        <th>Asset Code</th>
                        <th>Type</th>
                        <th>Assigned</th>
                        <th>Returned</th>
                        <th>Duration</th>
                        <th>Return Condition</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="a in previous" :key="a.id">
                        <td>{{ a.asset ? a.asset.asset_code : '-' }}</td>
                        <td>{{ a.asset ? a.asset.asset_type : '-' }}</td>
                        <td>{{ a.assigned_date }}</td>
                        <td>{{ a.returned_at }}</td>
                        <td>{{ a.duration_days }} days</td>
                        <td>{{ a.returned_condition || '-' }}</td>
                    </tr>
                </tbody>
            </table>
            <p v-else>No previous assets.</p>
        </vx-card>
    </div>
</template>
<script>
export default {
    data() {
        return {
            employee: null,
            current: [],
            previous: []
        };
    },
    methods: {
        fetchHistory() {
            this.$vs.loading({ scale: 0.9 });
            axios
                .get(route("admin.asset-employees.assets", { hsEmployee: this.$route.params.id }))
                .then(response => {
                    this.employee = response.data.employee;
                    this.current = response.data.current;
                    this.previous = response.data.previous;
                    this.$vs.loading.close();
                })
                .catch(() => {
                    this.$vs.loading.close();
                });
        }
    },
    mounted() {
        this.fetchHistory();
    }
};
</script>
