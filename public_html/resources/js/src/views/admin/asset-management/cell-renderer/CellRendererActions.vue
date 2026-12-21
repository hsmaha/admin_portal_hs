<template>
    <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
        <vs-dropdown vs-custom-content vs-trigger-click class="cursor-pointer">
            <feather-icon
                icon="SettingsIcon"
                svgClasses="h-5 w-5 hover:text-danger cursor-pointer"
            />
            <vs-dropdown-menu>
                <ul style="min-width: 12rem">
                    <li
                        class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
                        @click="viewAsset()"
                    >
                        <feather-icon icon="EyeIcon" svgClasses="w-4 h-4" />
                        <span class="ml-2">View Details</span>
                    </li>
                    <li
                        v-permission="'asset.edit'"
                        class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
                        @click="editAsset()"
                    >
                        <feather-icon icon="EditIcon" svgClasses="w-4 h-4" />
                        <span class="ml-2">Edit</span>
                    </li>
                    <li
                        v-if="params.data.status === 'available'"
                        v-permission="'asset.assign'"
                        class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
                        @click="assignAsset()"
                    >
                        <feather-icon icon="UserPlusIcon" svgClasses="w-4 h-4" />
                        <span class="ml-2">Assign</span>
                    </li>
                    <li
                        v-if="params.data.status === 'assigned'"
                        v-permission="'asset.transfer'"
                        class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
                        @click="transferAsset()"
                    >
                        <feather-icon icon="RepeatIcon" svgClasses="w-4 h-4" />
                        <span class="ml-2">Transfer</span>
                    </li>
                    <li
                        v-if="params.data.status === 'assigned'"
                        v-permission="'asset.return'"
                        class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
                        @click="returnAsset()"
                    >
                        <feather-icon icon="CornerUpLeftIcon" svgClasses="w-4 h-4" />
                        <span class="ml-2">Return</span>
                    </li>
                    <li
                        v-permission="'asset.delete'"
                        class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
                        @click="confirmDeleteRecord()"
                    >
                        <feather-icon icon="Trash2Icon" svgClasses="w-4 h-4" />
                        <span class="ml-2">Delete</span>
                    </li>
                </ul>
            </vs-dropdown-menu>
        </vs-dropdown>
    </div>
</template>

<script>
export default {
    name: "CellRendererActions",
    methods: {
        viewAsset() {
            this.$router.push({
                name: "admin-asset-management-show",
                params: { id: this.params.data.id }
            });
        },
        editAsset() {
            this.$root.$emit("edit-asset", this.params.data);
        },
        assignAsset() {
            this.$root.$emit("assign-asset", this.params.data);
        },
        transferAsset() {
            this.$root.$emit("transfer-asset", this.params.data);
        },
        returnAsset() {
            this.$root.$emit("return-asset", this.params.data);
        },
        confirmDeleteRecord() {
            this.$vs.dialog({
                type: "confirm",
                color: "danger",
                title: `Confirm Delete`,
                text: `You are about to delete asset ${this.params.data.asset_code}. This Action is irreversible`,
                accept: this.deleteRecord,
                acceptText: "Delete"
            });
        },
        deleteRecord() {
            this.$vs.loading({ scale: 0.9 });
            axios
                .delete(route("admin.assets.destroy", [this.params.data.id]))
                .then(resp => {
                    if (resp.data.status === true) {
                        this.removeSelected();
                        this.ToasterSuccess(resp.data.message);
                    } else {
                        this.ToasterFailed(resp.data.message || "Something went wrong.");
                    }
                    this.$vs.loading.close();
                })
                .catch(err => {
                    this.$vs.loading.close();
                    this.ToasterFailed(err.response.data.message);
                });
        },
        removeSelected() {
            var selectedData = this.params.api.getSelectedRows();
            this.params.api.updateRowData({ remove: selectedData });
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
