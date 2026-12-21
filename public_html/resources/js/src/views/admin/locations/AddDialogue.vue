<template>
    <div>
        <vs-button
            class="bg-primary-gradient w-full"
            icon-pack="feather"
            icon="icon-edit"
            @click="activePrompt = true"
            >Add New Location</vs-button
        >
        <vs-popup title="Add New Location" :active.sync="activePrompt">
            <ValidationObserver ref="form">
                <form>
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4 ">
                            <ValidationProvider
                                name="Name"
                                v-slot="{ errors }"
                                rules="required"
                                vid="name"
                            >
                                <vs-input
                                    class="w-full"
                                    label="Name"
                                    v-model="form.name"
                                />
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                            <ValidationProvider
                                name="Website Link"
                                v-slot="{ errors }"
                                rules="required"
                                vid="link"
                            >
                                <vs-input
                                    class="w-full"
                                    label="Website Link"
                                    v-model="form.url"
                                    type="url"
                                />
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                            <ValidationProvider
                                name="Mobile 1"
                                vid="mobile1"
                                v-slot="{ errors }"
                                rules="numeric|required"
                            >
                                <vs-input
                                    class="w-full mt-4"
                                    label="Mobile 1"
                                    v-model="form.mobile1"
                                    type="number"
                                    name="mobile1"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                            <ValidationProvider
                                name="Mobile 2"
                                vid="mobile2"
                                v-slot="{ errors }"
                                rules="numeric"
                            >
                                <vs-input
                                    class="w-full mt-4"
                                    label="Mobile 2"
                                    v-model="form.mobile2"
                                    type="number"
                                    name="mobile2"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                            <ValidationProvider
                                name="Phone 1"
                                vid="phone1"
                                v-slot="{ errors }"
                                rules="numeric|required|max:20"
                            >
                                <vs-input
                                    class="w-full mt-4"
                                    label="Phone 1"
                                    v-model="form.phone1"
                                    type="number"
                                    name="phone1"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                            <ValidationProvider
                                name="Phone 2"
                                vid="phone"
                                v-slot="{ errors }"
                                rules="numeric|max:20"
                            >
                                <vs-input
                                    class="w-full mt-4"
                                    label="Phone 2"
                                    v-model="form.phone2"
                                    type="number"
                                    name="phone"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                            <ValidationProvider
                                name="Address"
                                vid="address"
                                v-slot="{ errors }"
                                rules="required|max:150"
                            >
                                <vs-input
                                    class="w-full mt-4"
                                    label="Address"
                                    v-model="form.address"
                                    type="text"
                                    name="address"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                            <ValidationProvider
                                name="City"
                                vid="city"
                                v-slot="{ errors }"
                                rules="required|max:30"
                            >
                                <vs-input
                                    class="w-full mt-4"
                                    label="City"
                                    v-model="form.city"
                                    type="text"
                                    name="city"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                            <ValidationProvider
                                name="Postal Code"
                                vid="postal_code"
                                v-slot="{ errors }"
                                rules="required|max:10"
                            >
                                <vs-input
                                    class="w-full mt-4"
                                    label="Postal Code"
                                    v-model="form.postal_code"
                                    type="text"
                                    name="postal_code"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                            <ValidationProvider
                                name="Email"
                                vid="email"
                                v-slot="{ errors }"
                                rules="required|email|max:50"
                            >
                                <vs-input
                                    class="w-full mt-4"
                                    label="Email"
                                    v-model="form.email"
                                    type="email"
                                    name="email"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                            <ValidationProvider
                                name="Latitude"
                                vid="latitude"
                                v-slot="{ errors }"
                                rules="required|max:30"
                            >
                                <vs-input
                                    class="w-full mt-4"
                                    label="Latitude"
                                    v-model="form.latitude"
                                    type="latitude"
                                    name="latitude"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                            <ValidationProvider
                                name="Longitude"
                                vid="longitude"
                                v-slot="{ errors }"
                                rules="required|max:30"
                            >
                                <vs-input
                                    class="w-full mt-4"
                                    label="Longitude"
                                    v-model="form.longitude"
                                    type="longitude"
                                    name="longitude"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4 ">
                            <ValidationProvider
                                name="Google Map Link"
                                v-slot="{ errors }"
                                rules="required"
                                vid="google_map_link"
                            >
                                <label class="text-sm">Google Map Link</label>
                                <vs-textarea
                                    type="text"
                                    class="w-full"
                                    label="Google Map Link"
                                    v-model="form.google_map_link"
                                >
                                </vs-textarea>
                                <span class="text-danger text-sm">{{
                                    errors[0]
                                }}</span>
                            </ValidationProvider>
                        </div>
                    </div>
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4 ">
                            <ValidationProvider
                                name="Openings"
                                v-slot="{ errors }"
                                rules="required"
                                vid="openings"
                            >
                                <label class="text-sm">Openings</label>
                                <vs-textarea
                                    type="text"
                                    class="w-full"
                                    label="Openings"
                                    v-model="form.openings"
                                >
                                </vs-textarea>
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
                                    @click.prevent="saveLocation()"
                                    >Save Location</vs-button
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
    components: {
    },
    data() {
        return {
            activePrompt: false,
            form: {
                name: null,
                url: null,
                phone1: null,
                phone2: null,
                mobile1: null,
                mobile2: null,
                address: null,
                city: null,
                postal_code: null,
                email: null,
                latitude: null,
                longitude: null,
                google_map_link: null,
                openings: null
            }
        };
    },

    methods: {
        saveLocation() {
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
                    .post(route("admin.locations.store"), this.form)
                    .then(response => {
                        if (response.data.status === true) {
                            this.ToasterSuccess(response.data.message);
                            this.$vs.loading.close(
                                ".button-with-loading > .con-vs-loading"
                            );
                            this.$emit("location-added");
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
                        this.$vs.loading.close(
                            ".button-with-loading > .con-vs-loading"
                        );
                    });
            });
        },
        clearFields() {
            var self = this;
            Object.keys(this.form).forEach(function(key, index) {
                self.form[key] = null;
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
<style lang="scss">
.con-input-upload {
    height: 2.5rem;
    padding: 0px;
    margin: 0px;
    width: 100%;
}
.con-img-upload {
    padding: 0px;
    margin: 0px;
}
.vs-popup {
    width: 800px !important;
}
</style>
