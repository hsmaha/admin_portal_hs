<template>
    <div>
        <div class="vx-row">
            <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
                <vs-upload
                    multiple
                    text="Upload Multiple"
                    accept="image/*"
                    action="/api/admin/site-content/home/ranked-unversities"
                    @on-success="successUpload"
                    @on-error="failedUpload"
                    :headers="header"
                    automatic
                    fileName="photos[]"
                />
            </div>
            <!-- <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
            
            </div> -->
        </div>
        <div class="vx-row">
            <div
                class="vx-col md:w-4/2 sm:w-3/2 justify-center text-center mt-4"
                v-for="(photo, index) in photos"
                :key="index"
            >
                <img :src="'/uploads/ranked-universities/' + photo" />
                <div>
                    <feather-icon
                        icon="TrashIcon"
                        class="cursor-pointer mt-4"
                        svgClasses="w-5 h-5"
                        @click.stop="removeItem(photo, index)"
                    />
                </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    data() {
        return {
            photos: [],
            header: {
                Authorization: "Bearer " + localStorage.getItem("token"),
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                Accept: "application/json",
            },
        };
    },
    methods: {
        removeItem(name, index) {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .post(route("admin.home.static.delete.rankedunversities"), {
                    index: index,
                    name: name
                })
                .then(resp => {
                    if (resp.data.status === true) {
                        this.ToasterSuccess(resp.data.message);
                        this.photos.splice(index, 1);
                    } else {
                        this.ToasterFailed("Something went wrong.");
                    }
                    this.$vs.loading.close();
                })
                .catch(err => {
                    // this.ToasterFailed(err.response.data.message);
                    this.$vs.loading.close();
                });
        },
        successUpload() {
            this.$vs.notify({
                color: "success",
                title: "Upload Success",
                text: "Content sucessfuly updated"
            });
            this.fetchPhotos();
        },
        failedUpload() {
            this.$vs.notify({
                color: "error",
                title: "Upload Failed",
                text: "Content updating failed."
            });
        },
        fetchPhotos() {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .get(
                    route("admin.home.static.singlecontent", {
                        key: "ranked_universities"
                    })
                )
                .then(response => {
                    if(response.data.value){
                        this.photos = JSON.parse(response.data.value);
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
        this.fetchPhotos();
    }
};
</script>
<style lang="scss" scoped></style>
