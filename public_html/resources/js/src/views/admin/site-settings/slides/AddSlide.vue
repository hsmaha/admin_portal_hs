<template>
    <div>
        <vs-button
            class="bg-primary-gradient"
            icon-pack="feather"
            icon="icon-edit"
            @click="activePrompt = true"
            >Add New Slide</vs-button
        >
        <vs-popup title="Add New Slide" :active.sync="activePrompt">
            <ValidationObserver ref="form">
                <form @keyup.enter="saveSlide()">
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <template v-if="slidePreview">
                                <div class="img-container w-100">
                                    <img
                                        :src="slidePreview"
                                        alt="img"
                                        class="responsive"
                                    />
                                </div>

                                <!-- Image upload Buttons -->
                                <div class="modify-img flex mt-5">
                                    <input
                                        ref="updateImgInput"
                                        type="file"
                                        class="hidden"
                                        accept="image/*"
                                        @change="updateCurrImg"
                                    />
                                    <vs-button
                                        class="vs-button-danger mt-3 mb-4"
                                        size="small"
                                        icon-pack="feather"
                                        icon="icon-trash"
                                        @click="removeImage()"
                                        >Remove Image</vs-button
                                    >
                                </div>
                            </template>
                            <label class="text-sm">Upload Slide Image</label>
                            <div class="upload-img mt-5">
                                <input
                                    ref="uploadImgInput"
                                    type="file"
                                    class="hidden"
                                    accept="image/*"
                                    @change="updateCurrImg"
                                />
                                <vs-button
                                    @click="$refs.uploadImgInput.click()"
                                >
                                    Upload Image
                                </vs-button>
                            </div>
                        </div>
                    </div>
                    <div class="vx-row">
                        <div class="vx-col sm:w-1/1 w-full mt-4">
                            <ValidationProvider
                                v-slot="{ errors }"
                                name="Select Slide Tab"
                                rules="required"
                            >
                                <vs-select
                                    v-model="slideTab"
                                    class="w-full select-large"
                                    label="Select Slide Tab"
                                    placeholder="Select Slide Tab"
                                    autocomplete
                                >
                                    <vs-select-item
                                        v-for="(item, index) in SlideTabs"
                                        :key="index"
                                        :value="item"
                                        :text="item"
                                        class="w-full"
                                    />
                                </vs-select>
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
                                    @click.prevent="saveSlide()"
                                    >Save Slide</vs-button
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
import {SlideTabs} from '../../includes/SlideTabs'
export default {
    data() {
        return {
            slieImage: null,
            slideTab: null,
            slidePreview: null,
            activePrompt: false,
            SlideTabs,
        };
    },
    methods: {
        removeImage() {
            this.slieImage = null;
            this.slidePreview = null;
        },
        updateCurrImg(input) {
            if (input.target.files && input.target.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.slieImage = input.target.files[0];
                    this.slidePreview = e.target.result;
                };
                reader.readAsDataURL(input.target.files[0]);
            }
        },
        saveSlide() {
            this.$vs.loading({
                container: ".button-with-loading",
                scale: 0.45,
            });
            this.$refs.form.validate().then((success) => {
                if (!success) {
                    this.$vs.loading.close(
                        ".button-with-loading > .con-vs-loading"
                    );
                    return;
                }
                const formData = new FormData();
                formData.append("slide", this.slieImage, this.slieImage.name);
                formData.append("slidetab", this.slideTab);
                axios
                    .post(route("admin.slides.store"), formData)
                    .then((response) => {
                        if (response.data.status === true) {
                            this.ToasterSuccess(response.data.message);
                            this.$emit("slides-refresh");
                            this.clearFields();
                        } else {
                            this.ToasterFailed("Something went wrong.");
                        }
                    })
                    .catch((error) => {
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
            this.form.title = null;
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
};
</script>
<style lang="scss" scoped>
.con-vs-popup .vs-popup {
    width: 800px !important;
}
</style>
