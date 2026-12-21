<template>
    <div class="vx-row">
        <div class="vx-col sm:w-2/3 mt-4"  v-permission="'permissions_edit_action'">
            <vx-card>
                <vs-button
                    style="display: inline-flex"
                    icon-pack="feather"
                    icon="icon-arrow-left"
                    to="/admin/permissions"
                    >Back to Permissions</vs-button
                >

                <ValidationObserver ref="form">
                    <form @keyup.enter="updatePermission()">
                        <div class="vx-row">
                            <div class="vx-col sm:w-1/1 w-full mt-4">
                                <ValidationProvider
                                    name="Name"
                                    v-slot="{ errors }"
                                    rules="required"
                                    vid="name"
                                >
                                    <vs-input
                                        class="w-full"
                                        label="Permission Name"
                                        v-model="name"
                                    />

                                    <span class="text-danger text-sm">{{
                                        errors[0]
                                    }}</span>
                                </ValidationProvider>
                            </div>
                        </div>

                        <div class="vx-row">
                            <div class="vx-col w-full">
                                <div
                                    class="mt-8 flex flex-wrap items-center justify-end"
                                >
                                    <vs-button
                                        class="button-with-loading vs-con-loading__container"
                                        @click.prevent="updatePermission()"
                                        >Save Permission</vs-button
                                    >

                                    <vs-button
                                        class="ml-4"
                                        type="border"
                                        color="warning"
                                        @click="clearFields"
                                        >Reset</vs-button
                                    >
                                </div>
                            </div>
                        </div>
                    </form>
                </ValidationObserver>
            </vx-card>
        </div>
    </div>
</template>
<script>
export default {
    components: {
    },
    data() {
        return {
            name: null,
            permissions: []
        };
    },

    methods: {
        updatePermission() {
            this.$vs.loading({
                container: ".button-with-loading",
                scale: 0.45
            });
            this.$refs.form.validate().then(success => {
                if (!success) {
                    this.$vs.loading.close(
                        ".button-with-loading > .con-vs-loading"
                    );
                    return;
                }

                axios
                    .put(
                        route("admin.permissions.update", this.$route.params.id),
                        { name: this.name }
                    )
                    .then(response => {
                        if (response.data.status === true) {
                            this.ToasterSuccess(response.data.message);
                        } else {
                            this.ToasterFailed("Something went wrong.");
                        }
                    })
                    .catch(error => {
                        if (error.response.status === 422) {
                            this.$refs.form.setErrors(
                                error.response.data.errors
                            );
                        }
                        this.ToasterFailed(error.response.data.message);
                    })
                    .finally(() => {
                        this.$vs.loading.close(
                            ".button-with-loading > .con-vs-loading"
                        );
                    });
            });
        },
        clearFields() {
           this.name = null;
        },
        fetchPermission() {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .get(route("admin.permissions.show", this.$route.params.id))
                .then(resp => {
                    this.name = resp.data.name
                })
                .finally(() => {
                    this.$vs.loading.close();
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
    },
    mounted: function() {
        this.fetchPermission();
    }
};
</script>
