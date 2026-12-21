<template>
    <div>
        <vs-button
            class="bg-primary-gradient mr-2 w-full"
            icon-pack="feather"
            icon="icon-edit"
            @click="activePrompt = true"
            >Add New Permission</vs-button
        >
        <vs-popup title="Add New Permission" :active.sync="activePrompt">
            <ValidationObserver ref="form" >
                <form @submit.prevent="savePermission(onSubmit)" @reset.prevent="reset">
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                name="Name"
                                v-slot="{ errors }"
                                rules="required|alpha_dash"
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
                                    @click.prevent="savePermission()"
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
        </vs-popup>
    </div>
</template>
<script>
export default {
    data() {
        return {
            activePrompt: false,
            name: null,
        };
    },

    methods: {
        savePermission() {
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
                    .post(route("admin.permissions.store"), { name: this.name })
                    .then(response => {
                        if (response.data.status === true) {
                            this.ToasterSuccess(response.data.message);
                            this.$emit("permissionsaved");
                            this.clearFields();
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
