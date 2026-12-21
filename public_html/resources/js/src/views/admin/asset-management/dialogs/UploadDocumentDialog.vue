<template>
    <div>
        <vs-button
            color="primary"
            icon-pack="feather"
            icon="icon-upload"
            @click="activePrompt = true"
            icon-after
            v-permission="'asset.documents'"
            >Upload Document</vs-button
        >
        <vs-popup title="Upload Document" :active.sync="activePrompt">
            <ValidationObserver ref="form">
                <form>
                    <div class="vx-col w-full mt-4">
                        <ValidationProvider name="Document Type" v-slot="{ errors }" rules="required">
                            <vs-select v-model="form.document_type" class="w-full select-large" placeholder="Document Type">
                                <vs-select-item :key="index" :value="type.value" :text="type.label" v-for="(type, index) in documentTypes" />
                            </vs-select>
                            <span class="text-danger text-sm">{{ errors[0] }}</span>
                        </ValidationProvider>
                    </div>
                    <div class="vx-col w-full mt-4">
                        <ValidationProvider name="File" v-slot="{ errors }" rules="required">
                            <input type="file" ref="fileInput" @change="onFileChange" />
                            <span class="text-danger text-sm">{{ errors[0] }}</span>
                        </ValidationProvider>
                    </div>
                    <div class="vx-col w-full mt-4">
                        <vs-textarea label="Remarks" v-model="form.remarks" />
                    </div>
                    <div class="vx-row">
                        <div class="vx-col w-full">
                            <div class="mt-8 flex flex-wrap items-center justify-end">
                                <vs-button
                                    class="button-with-loading vs-con-loading__container"
                                    @click.prevent="uploadDocument()"
                                    >Upload</vs-button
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
const defaultForm = () => ({
    document_type: null,
    remarks: null
});

export default {
    props: {
        assetId: {
            required: true
        }
    },
    data() {
        return {
            activePrompt: false,
            file: null,
            documentTypes: [
                { value: "purchase_invoice", label: "Purchase Invoice" },
                { value: "warranty_card", label: "Warranty Card" },
                { value: "asset_image", label: "Asset Image" },
                { value: "signed_agreement", label: "Signed Agreement" },
                { value: "other", label: "Other" }
            ],
            form: defaultForm()
        };
    },
    methods: {
        onFileChange(e) {
            this.file = e.target.files[0];
        },
        uploadDocument() {
            this.$vs.loading({
                container: ".button-with-loading",
                scale: 0.45
            });
            this.$refs.form.validate().then(success => {
                if (!success || !this.file) {
                    this.$vs.loading.close(".button-with-loading > .con-vs-loading");
                    return;
                }
                const formData = new FormData();
                formData.append("document_type", this.form.document_type);
                formData.append("file", this.file);
                if (this.form.remarks) formData.append("remarks", this.form.remarks);

                axios
                    .post(route("admin.assets.documents.store", { asset: this.assetId }), formData, {
                        headers: { "Content-Type": "multipart/form-data" }
                    })
                    .then(response => {
                        if (response.data.status === true) {
                            this.ToasterSuccess(response.data.message);
                            this.activePrompt = false;
                            this.form = defaultForm();
                            this.file = null;
                            this.$refs.fileInput.value = "";
                            this.$emit("document-uploaded");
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
