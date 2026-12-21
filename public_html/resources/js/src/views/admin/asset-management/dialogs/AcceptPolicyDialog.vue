<template>
    <div>
        <vs-button
            color="success"
            icon-pack="feather"
            icon="icon-check"
            @click="activePrompt = true"
            icon-after
            v-permission="'asset.assign'"
            >Mark Policy Accepted</vs-button
        >
        <vs-popup title="Accept Company Asset Policy" :active.sync="activePrompt">
            <form>
                <p>
                    Confirm that the employee has read, signed, and returned the Company Asset
                    Issuance &amp; Responsibility Agreement. Optionally attach the scanned signed copy.
                </p>
                <div class="vx-col w-full mt-4">
                    <label class="vs-input--label">Signed Copy (optional)</label>
                    <input type="file" ref="fileInput" @change="onFileChange" />
                </div>
                <div class="vx-col w-full mt-4">
                    <vs-textarea label="Remarks" v-model="remarks" />
                </div>
                <div class="vx-row">
                    <div class="vx-col w-full">
                        <div class="mt-8 flex flex-wrap items-center justify-end">
                            <vs-button
                                class="button-with-loading vs-con-loading__container"
                                @click.prevent="acceptPolicy()"
                                >Confirm Acceptance</vs-button
                            >
                        </div>
                    </div>
                </div>
            </form>
        </vs-popup>
    </div>
</template>
<script>
export default {
    props: {
        assignmentId: {
            required: true
        }
    },
    data() {
        return {
            activePrompt: false,
            file: null,
            remarks: null
        };
    },
    methods: {
        onFileChange(e) {
            this.file = e.target.files[0];
        },
        acceptPolicy() {
            this.$vs.loading({
                container: ".button-with-loading",
                scale: 0.45
            });
            const formData = new FormData();
            if (this.file) formData.append("signed_file", this.file);
            if (this.remarks) formData.append("remarks", this.remarks);

            axios
                .post(
                    route("admin.asset-assignments.accept-policy", { assetAssignment: this.assignmentId }),
                    formData,
                    { headers: { "Content-Type": "multipart/form-data" } }
                )
                .then(response => {
                    if (response.data.status === true) {
                        this.ToasterSuccess(response.data.message);
                        this.activePrompt = false;
                        this.file = null;
                        this.remarks = null;
                        this.$emit("policy-accepted");
                    } else {
                        this.ToasterFailed(response.data.message || "Something went wrong.");
                    }
                })
                .catch(error => {
                    this.ToasterFailed(error.response.data.message);
                })
                .finally(() => {
                    this.$vs.loading.close(".button-with-loading > .con-vs-loading");
                });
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
    }
};
</script>
