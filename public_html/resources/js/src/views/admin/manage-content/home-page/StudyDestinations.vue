<template>
         <div class="vx-row">
            <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
               <vs-upload
            :limit="1"
            :single-upload="true"
            action="/api/admin/site-content/home/banner"
            @on-success="successUpload"
            @on-error="failedUpload"
            :headers="header"
            file-name="banner_image"
        />
            </div>
        <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
     
        <img :src="'/uploads/content/' + banner_image" alt="" srcset="" height="300" />
    </div>
    </div>
</template>
<script>
export default {
    data() {
        return {
            banner_image: null,
            header: {
                Authorization: "Bearer " + localStorage.getItem("token")
            }
        };
    },
    methods: {
        successUpload() {
            this.$vs.notify({
                color: "success",
                title: "Upload Success",
                text: "Content sucessfuly updated"
            });
            this.fetchBanner();
        },
        failedUpload() {
            this.$vs.notify({
                color: "error",
                title: "Upload Failed",
                text: "Content updating failed."
            });
        },
        fetchBanner() {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .get(
                    route("admin.home.static.singlecontent", {
                        key: "banner_image"
                    })
                )
                .then(response => {
                    this.banner_image = response.data.value;
                    this.$vs.loading.close();
                });
        }
    },
    mounted() {
        this.fetchBanner();
    }
};
</script>
<style lang="scss" scoped></style>
