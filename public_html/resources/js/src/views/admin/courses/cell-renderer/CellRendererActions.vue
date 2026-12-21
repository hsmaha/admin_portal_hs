<template>
    <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
        <feather-icon
             v-permission="'courses_edit_action'"
            icon="Edit3Icon"
            svgClasses="h-5 w-5 mr-4 hover:text-primary cursor-pointer"
            @click="editRecord"
        />
        <feather-icon
            @click="viewCourse()"
            icon="EyeIcon"
            svgClasses="h-5 w-5 mr-4 hover:text-primary cursor-pointer"
        />
        <feather-icon
         v-permission="'courses_delete_action'"
            icon="Trash2Icon"
            svgClasses="h-5 w-5 hover:text-danger cursor-pointer"
            @click="confirmDeleteRecord"
        />
    </div>
</template>

<script>
export default {
    name: "CellRendererActions",
    methods: {
        viewCourse() {
            window.open("/course/" + this.params.data.slug, "_blank");
        },
        editRecord() {
            this.$router
                .push("/admin/course/edit/" + this.params.data.id)
                .catch(() => {});
        },
        confirmDeleteRecord() {
            this.$vs.dialog({
                type: "confirm",
                color: "danger",
                title: `Confirm Delete`,
                text: `You are about to delete "${this.params.data.title}"`,
                accept: this.deleteRecord,
                acceptText: "Delete"
            });
        },
        deleteRecord() {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .delete(route("admin.courses.destroy", [this.params.data.id]))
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
