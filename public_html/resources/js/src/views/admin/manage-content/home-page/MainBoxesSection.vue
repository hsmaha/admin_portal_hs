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
                        name="Icon Name"
                        v-slot="{ errors }"
                        rules="required"
                        vid="icon_name"
                    >
                        <vs-input
                            class="w-full"
                            label="Icon Name"
                            v-model="item.icon_name"
                        />
                        <span class="text-danger text-sm">{{ errors[0] }}</span>
                    </ValidationProvider>
                </div>
                <div class="flex-1 vx-col">
                    <ValidationProvider
                        name="Title"
                        v-slot="{ errors }"
                        rules="required"
                        vid="title"
                    >
                        <vs-input
                            class="w-full"
                            label="Title"
                            v-model="item.title"
                        />
                        <span class="text-danger text-sm">{{ errors[0] }}</span>
                    </ValidationProvider>
                </div>
                <div class="flex-1 vx-col">
                    <ValidationProvider
                        name="Description"
                        v-slot="{ errors }"
                        rules="required"
                        vid="name"
                    >
                        <vs-textarea
                            rows="4"
                            cols="6"
                            class="w-full mt-4"
                            label="Description"
                            v-model="item.description"
                        />
                        <span class="text-danger text-sm">{{ errors[0] }}</span>
                    </ValidationProvider>
                </div>
                  <div class="flex-1 vx-col">
                    <ValidationProvider
                        name="Link"
                        v-slot="{ errors }"
                        rules="required"
                        vid="name"
                    >
                        <vs-input
                            class="w-full"
                            label="Link"
                            type="link"
                            v-model="item.link"
                        />
                        <span class="text-danger text-sm">{{ errors[0] }}</span>
                    </ValidationProvider>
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
                            @click.prevent="saveData()"
                            >Save Main Boxes</vs-button
                        >
                    </div>
                </div>
            </div>
        </form>
    </ValidationObserver>
</template>
<script>

export default {
    data() {
        return {
            fileObject: null,
            reviews: [],
            items: [
                {
                    id: 1,
                    icon_name: null,
                    title: null,
                    description: null,
                    link: null,
                }
            ],
            nextBoxId: 2
        };
    },
    methods: {
        repeateAgain() {
            this.items.push({
                id: (this.nextBoxId += 1),
                    icon_name: null,
                    title: null,
                    description: null,
                    link: null,
            });
        },
        removeItem(index) {
            this.items.splice(index, 1);
        },
        saveData() {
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
                    .post(route("admin.home.static.mainboxes"), this.items)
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
        fetchMainBoxesSections() {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .get(
                    route("admin.home.static.singlecontent", {
                        key: "main-boxes"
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
        this.fetchMainBoxesSections();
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
