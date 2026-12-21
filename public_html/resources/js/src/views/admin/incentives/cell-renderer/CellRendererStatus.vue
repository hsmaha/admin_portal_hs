<template>
    <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
        <template v-if="isAdmin">

            <vs-switch v-model="status" style="width: 90px" @input="updateStatus">
                <span slot="on">Paid</span>
                <span slot="off">UnPaid</span>
            </vs-switch>
        </template >
        <template v-else>
            {{ status ? 'Paid' : 'Unpaid' }}
        </template>
    </div>
</template>

<script>
export default {
    name: "CellRendererStatus",
    data() {
        return {
            status: "",
            isAdmin: false,
        };
    },

    methods: {
        updateStatus() {
            var status = 0;
            if (this.params.data.status == 0) {
                status = 1;
            }
            this.$vs.loading({
                scale: 0.9,
            });
            axios
                .post(route("admin.incentive.status"), {
                    id: this.params.data.id,
                    status: status,
                })
                .then((resp) => {
                    if (resp.data.status) {
                        this.ToasterSuccess(resp.data.message);
                    } else {
                        this.ToasterFailed("Something went wrong.");
                    }
                    this.$vs.loading.close();
                })
                .catch((err) => {
                    this.$vs.loading.close();
                    this.ToasterFailed(err.response.data.message);
                });
        },

        ToasterSuccess(message) {
            this.$vs.notify({
                title: "Success",
                text: message,
                color: "success",
                iconPack: "feather",
                position: "bottom-center",
                icon: "icon-check-circle",
            });
        },
        ToasterFailed(message) {
            this.$vs.notify({
                title: "Failed",
                text: message,
                color: "danger",
                iconPack: "feather",
                position: "bottom-center",
                icon: "icon-alert-circle",
            });
        },
    },
    mounted() {
        const role = JSON.parse(localStorage.getItem("roles"))[0];
        if (["Administrator", "SubAdmin"].includes(role)) {
            this.isAdmin = true;
        }
        this.status = this.params.data.status;
    },
};
</script>
<style lang="scss">
.vs-switch {
    width: 60px !important;
}
</style>
