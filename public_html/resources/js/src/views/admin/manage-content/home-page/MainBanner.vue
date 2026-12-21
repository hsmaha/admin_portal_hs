<template>
    <div class="vx-row">
        <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
            <vs-upload
                :limit="1"
                action="/api/admin/site-content/home/banner"
                @on-success="successUpload"
                @on-error="failedUpload"
                :single-upload="true"
                :headers="header"
                file-name="banner_image"
                :data="uploadImage"
            />
        </div>
        <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
            <img
                :src="'/uploads/content/' + banner_image"
                alt=""
                srcset=""
                height="300"
            />
        </div>
    </div>
</template>
<script>
export default {
    data() {
        return {
            banner_image: null,
            uploadImage: null,
            header: {
                Authorization: "Bearer " + localStorage.getItem("token"),
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                Accept: "application/json",
            },
        };
    },
    methods: {
        successUpload() {
            this.$vs.notify({
                color: "success",
                title: "Upload Success",
                text: "Content sucessfuly updated",
            });
            this.fetchBanner();
        },
        failedUpload() {
            this.$vs.notify({
                color: "error",
                title: "Upload Failed",
                text: "Content updating failed.",
            });
        },
        saveBanner() {
            let formData = new FormData()
            formData.append(
            'banner_image',
            this.library.picture,
            this.library.picture.name
          )
            formData.append('banner_image', )
            axios
                .post(route("admin.home.static.banner"), this.items)
                .then((response) => {
                    if (response.data.status === true) {
                        this.ToasterSuccess(response.data.message);
                        this.$vs.loading.close(
                            ".button-with-loading > .con-vs-loading"
                        );
                    } else {
                        this.ToasterFailed("Something went wrong.");
                    }
                })
                .catch((error) => {
                    if (error.response.status === 422) {
                        this.$refs.form.setErrors(error.response.data.errors);
                    }
                    this.ToasterFailed(error.response.data.message);
                    this.$vs.loading.close(
                        ".button-with-loading > .con-vs-loading"
                    );
                });
        },
        fetchBanner() {
            this.$vs.loading({
                scale: 0.9,
            });
            axios
                .get(
                    route("admin.home.static.singlecontent", {
                        key: "banner_image",
                    })
                )
                .then((response) => {
                    this.banner_image = response.data.value;
                    this.$vs.loading.close();
                });
        },
    },
    mounted() {
        this.fetchBanner();
    },
};
</script>
<style lang="scss" scoped></style>
