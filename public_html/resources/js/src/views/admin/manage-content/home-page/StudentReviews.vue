<template>
    <ValidationObserver ref="form">
        <form>
            <div
                class="flex vx-row"
                v-for="(item, index) in items"
                :id="item.id"
                :key="index"
            >
                <div class="flex-1 vx-col">
                    <ValidationProvider
                        name="Student Name"
                        v-slot="{ errors }"
                        rules="required"
                        vid="name"
                    >
                        <vs-input
                            class="w-full"
                            label="Student Name"
                            v-model="item.name"
                        />
                        <span class="text-danger text-sm">{{ errors[0] }}</span>
                    </ValidationProvider>
                </div>
                <div class="flex-1 vx-col">
                    <ValidationProvider
                        name="Student Review"
                        v-slot="{ errors }"
                        rules="required"
                        vid="name"
                    >
                        <vs-textarea
                            rows="4"
                            cols="6"
                            class="w-full mt-4"
                            label="Review"
                            v-model="item.review"
                            name="Review"
                        />
                        <span class="text-danger text-sm">{{ errors[0] }}</span>
                    </ValidationProvider>
                </div>
                <div class="flex-1 vx-col">
                      <div class="mt-8 flex flex-wrap items-center justify-end">
                    <vs-button
                        v-model="item.image"
                        class="mr-4 sm:mb-0 mb-2 p-1 mt-4"
                        :id="'pickavatar' + item.id+item.name"
                        >Update Photo</vs-button
                    >
                    <avatar-cropper
                        :labels="{ submit: 'Submit', cancel: 'Cancel' }"
                        :cropper-options="cropperOptions"
                        :output-options="cropperOutputOptions"
                        :output-quality="0.8"
                        :upload-handler="cropperHandler"
                        :trigger="'#pickavatar' + item.id+item.name"
                        @changed="setFileObject"
                        @error="handleUploadError"
                    />
                </div>
                </div>
                <div class="flex-1 vx-col">
                    <vs-avatar
                        :id="'pickavatar' + item.id"
                        v-if="item.image_change"
                        :src="item.image"
                        size="120px"
                        class="mr-4 mb-4"
                        style="display: block;"
                    />
                    <vs-avatar
                        :id="'pickavatar' + item.id"
                        v-else
                        :src="'/uploads/content/' + item.image"
                        size="120px"
                        class="mr-4 mb-4 base"
                        style="display: block;"
                    />
                </div>
                <div class="vx-col sm:w-1/4 w-full mt-4 ">
                    <vs-button
                        class="mt-4"
                        type="border"
                        color="danger"
                        icon-pack="feather"
                        icon="icon-minus"
                        icon-after
                        @click="removeItem(index)"
                    ></vs-button>
                </div>
            </div>
            <div class="vx-col  w-full mt-4 ">
                <hr />
                <vs-button
                    class="mt-4"
                    type="border"
                    color="success"
                    icon-pack="feather"
                    icon="icon-plus"
                    icon-after
                    @click="repeateAgain"
                ></vs-button>
            </div>
            <div class="vx-row">
                <div class="vx-col w-full">
                    <div class="mt-8 flex flex-wrap items-center justify-end">
                        <vs-button
                            class="button-with-loading"
                            @click.prevent="saveReview()"
                            >Save Revew</vs-button
                        >
                    </div>
                </div>
            </div>
        </form>
    </ValidationObserver>
</template>
<script>
import AvatarCropper from "vue-avatar-cropper";

export default {
    components: { AvatarCropper },
    data() {
        return {
            banner_image: null,
            fileObject: null,
            images: [],
            reviews: [],
            cropperOutputOptions: {
                width: 150,
                height: 150
            },
            cropperOptions: {
                autoCropArea: 1,
                viewMode: 0,
                movable: true,
                zoomable: true
            },
            items: [
                {
                    id: 1,
                    name: null,
                    review: null,
                    image: null,
                    image_change : false,
                }
            ],
            nextReviewId: 2
        };
    },
    methods: {
        cropperHandler(cropper) {
            let index = this.items.length;
            this.items[index -  1].image_change = true;
            this.items[index - 1].image = cropper
                .getCroppedCanvas()
                .toDataURL(this.cropperOutputMime);
        },
        setFileObject(file) {
            this.fileObject = file;
        },
        handleUploadError(message, type, xhr) {},
        repeateAgain() {
            this.items.push({
                id: (this.nextReviewId += 1),
                name: null,
                review: null,
                image_change: false,
            });
        },
        removeItem(index) {
            this.items.splice(index, 1);
        },
        saveReview() {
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
                    .post(route("admin.home.static.reviews"), this.items)
                    .then(response => {
                        if (response.data.status === true) {
                            this.ToasterSuccess(response.data.message);
                            this.$vs.loading.close(
                                ".button-with-loading > .con-vs-loading"
                            );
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
        successUpload() {
            this.$vs.notify({
                color: "success",
                title: "Upload Success",
                text: "Content sucessfuly updated"
            });
            // this.fetchBanner();
        },
        failedUpload() {
            this.$vs.notify({
                color: "error",
                title: "Upload Failed",
                text: "Content updating failed."
            });
        },
        fetchReviews() {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .get(
                    route("admin.home.static.singlecontent", {
                        key: "reviews"
                    })
                )
                .then(response => {
                    // this.items = response.data.value;
                    if(response.data.value){
                        this.items = JSON.parse(response.data.value);
                    }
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
    mounted() {
        this.fetchReviews();
    }
};
</script>
<style lang="scss" scoped>
.con-img-upload .con-input-upload {
    height: 2.5rem !important;
    width: 100%;
}
.con-img-upload .img-upload {
    margin-right: 1.5rem;
}
.img-upload {
    margin: 0;
    margin-bottom: 0.5rem;
}
</style>
