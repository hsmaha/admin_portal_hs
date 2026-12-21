<template>
    <div id="asset-show" v-if="asset">
        <vx-card class="mb-4">
            <div class="flex flex-wrap justify-between items-center mb-4">
                <h3>{{ asset.asset_code }} &mdash; {{ asset.brand }} {{ asset.model }}</h3>
                <vs-chip :color="statusColor(asset.status)">{{ asset.status }}</vs-chip>
            </div>

            <div class="vx-row">
                <div class="vx-col md:w-1/2 w-full">
                    <h5 class="mb-2">Basic Information</h5>
                    <table width="100%">
                        <tr><td><strong>Asset Type:</strong></td><td>{{ asset.asset_type }}</td></tr>
                        <tr><td><strong>Serial Number:</strong></td><td>{{ asset.serial_number }}</td></tr>
                        <tr v-if="asset.imei"><td><strong>IMEI:</strong></td><td>{{ asset.imei }}</td></tr>
                        <tr><td><strong>Company Asset Tag:</strong></td><td>{{ asset.company_asset_tag || '-' }}</td></tr>
                        <tr><td><strong>Condition:</strong></td><td>{{ asset.condition }}</td></tr>
                        <tr><td><strong>Accessories:</strong></td><td>{{ (asset.accessories || []).join(', ') || '-' }}</td></tr>
                        <tr><td><strong>Remarks:</strong></td><td>{{ asset.remarks || '-' }}</td></tr>
                    </table>
                </div>
                <div class="vx-col md:w-1/2 w-full">
                    <h5 class="mb-2">Purchase &amp; Warranty</h5>
                    <table width="100%">
                        <tr><td><strong>Purchase Date:</strong></td><td>{{ asset.purchase_date || '-' }}</td></tr>
                        <tr><td><strong>Purchase Price:</strong></td><td>{{ asset.purchase_price || '-' }}</td></tr>
                        <tr><td><strong>Vendor:</strong></td><td>{{ asset.vendor || '-' }}</td></tr>
                        <tr><td><strong>Warranty Expiry:</strong></td><td>{{ asset.warranty_expiry || '-' }}</td></tr>
                    </table>
                </div>
            </div>
        </vx-card>

        <vx-card class="mb-4">
            <h5 class="mb-2">Current Holder</h5>
            <div v-if="asset.current_assignment">
                <table width="100%">
                    <tr><td><strong>Employee:</strong></td><td>{{ asset.current_assignment.employee_name }}</td></tr>
                    <tr><td><strong>Designation:</strong></td><td>{{ asset.current_assignment.designation || '-' }}</td></tr>
                    <tr><td><strong>Department:</strong></td><td>{{ asset.current_assignment.department || '-' }}</td></tr>
                    <tr><td><strong>Branch:</strong></td><td>{{ asset.current_assignment.branch || '-' }}</td></tr>
                    <tr><td><strong>Assigned Date:</strong></td><td>{{ asset.current_assignment.assigned_date }}</td></tr>
                    <tr><td><strong>Policy Accepted:</strong></td><td>{{ asset.current_assignment.policy_accepted ? 'Yes' : 'No' }}</td></tr>
                </table>
                <div class="mt-4 flex flex-wrap items-center">
                    <accept-policy-dialog
                        v-if="!asset.current_assignment.policy_accepted"
                        :assignmentId="asset.current_assignment.id"
                        v-on:policy-accepted="fetchAsset()"
                    />
                    <vs-button
                        class="ml-2"
                        type="border"
                        @click="viewEmployeeHistory(asset.current_assignment.hs_employee_id)"
                        >View Employee Asset History</vs-button
                    >
                </div>
            </div>
            <p v-else>This asset is not currently assigned.</p>
        </vx-card>

        <vx-card class="mb-4">
            <h5 class="mb-2">Ownership Timeline</h5>
            <table width="100%" class="asset-timeline">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Assigned</th>
                        <th>Returned</th>
                        <th>Duration</th>
                        <th>Condition on Return</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="a in asset.assignments" :key="a.id">
                        <td>{{ a.employee_name }}</td>
                        <td>{{ a.assigned_date }}</td>
                        <td>{{ a.returned_at || 'Current Holder' }}</td>
                        <td>{{ a.duration_days }} days</td>
                        <td>{{ a.returned_condition || '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </vx-card>

        <vx-card class="mb-4">
            <div class="flex flex-wrap justify-between items-center mb-2">
                <h5>Documents</h5>
                <upload-document-dialog :assetId="asset.id" v-on:document-uploaded="fetchAsset()" />
            </div>
            <table width="100%">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>File</th>
                        <th>Uploaded By</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="doc in asset.documents" :key="doc.id">
                        <td>{{ doc.document_type }}</td>
                        <td><a :href="doc.file_url" target="_blank">{{ doc.original_filename }}</a></td>
                        <td>{{ doc.uploaded_by ? doc.uploaded_by.name : '-' }}</td>
                        <td>{{ doc.created_at }}</td>
                    </tr>
                </tbody>
            </table>
        </vx-card>

        <vx-card>
            <div class="flex flex-wrap justify-between items-center mb-2">
                <h5>Email History</h5>
                <vs-button
                    v-permission="'asset.send-email'"
                    v-if="asset.current_assignment"
                    @click="resendEmail()"
                    >Resend Policy Email</vs-button
                >
            </div>
            <table width="100%">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Sent At</th>
                        <th>Error</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="log in asset.email_logs" :key="log.id">
                        <td>{{ log.type }}</td>
                        <td>{{ log.status }}</td>
                        <td>{{ log.sent_at || '-' }}</td>
                        <td>{{ log.error_message || '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </vx-card>
    </div>
</template>
<script>
import AcceptPolicyDialog from "./dialogs/AcceptPolicyDialog.vue";
import UploadDocumentDialog from "./dialogs/UploadDocumentDialog.vue";

export default {
    components: {
        AcceptPolicyDialog,
        UploadDocumentDialog
    },
    data() {
        return {
            asset: null
        };
    },
    methods: {
        viewEmployeeHistory(hsEmployeeId) {
            this.$router.push({
                name: "admin-asset-management-employee-history",
                params: { id: hsEmployeeId }
            });
        },
        fetchAsset() {
            this.$vs.loading({ scale: 0.9 });
            axios
                .get(route("admin.assets.show", { asset: this.$route.params.id }))
                .then(response => {
                    this.asset = response.data;
                    this.$vs.loading.close();
                })
                .catch(error => {
                    this.$vs.loading.close();
                    this.ToasterFailed(
                        (error.response && error.response.data && error.response.data.message) ||
                            "Failed to load asset details."
                    );
                });
        },
        resendEmail() {
            this.$vs.loading({ scale: 0.9 });
            axios
                .post(route("admin.assets.resend-policy-email", { asset: this.asset.id }))
                .then(response => {
                    this.ToasterSuccess(response.data.message);
                    this.fetchAsset();
                })
                .catch(error => {
                    this.ToasterFailed(error.response.data.message);
                })
                .finally(() => {
                    this.$vs.loading.close();
                });
        },
        statusColor(status) {
            const colors = {
                available: "success",
                assigned: "primary",
                under_repair: "warning",
                lost: "danger",
                damaged: "danger",
                retired: "grey"
            };
            return colors[status] || "grey";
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
    mounted() {
        this.fetchAsset();
    }
};
</script>
<style scoped>
.asset-timeline th,
.asset-timeline td {
    text-align: left;
    padding: 6px;
    border-bottom: 1px solid #e0e0e0;
}
</style>
