<template>
    <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
        <vs-dropdown vs-custom-content vs-trigger-click class="cursor-pointer">
            <feather-icon
                icon="SettingsIcon"
                svgClasses="h-5 w-5 hover:text-danger cursor-pointer"
            />
            <vs-dropdown-menu>
                <ul style="min-width: 11rem">
                    <li
                        class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
                        @click="editUtility()"
                    >
                        <feather-icon icon="TargetIcon" svgClasses="w-4 h-4" />
                        <span class="ml-2">Edit</span>
                    </li>
                      <li
						class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
						@click="generateVoucher()"
					>
						<feather-icon icon="PrinterIcon" svgClasses="w-4 h-4" />
						<span class="ml-2">Generate Voucher</span>
					</li>
                    <li
                        v-permission="'payment_delete_action'"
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
         generateVoucher() {
			this.$router.push({
				name: 'admin-office-utility-voucher',
				params: {
					id: this.params.data.id,
				},
			});
		},
        editUtility() {
            this.$root.$emit("edit-office-utility", this.params.data);
        },
        confirmDeleteRecord() {
            this.$vs.dialog({
                type: "confirm",
                color: "danger",
                title: `Confirm Delete`,
                text: `You are about to delete payment entry. This Action is irreversible`,
                accept: this.deleteRecord,
                acceptText: "Delete"
            });
        },
        deleteRecord() {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .delete(
                    route("admin.office-utilities.destroy", [
                        this.params.data.id
                    ])
                )
                .then(resp => {
                    if (resp.data.status === true) {
                        this.removeSelected();
                        this.ToasterSuccess(resp.data.message);
                    } else {
                        this.ToasterFailed("Something went wrong.");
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
