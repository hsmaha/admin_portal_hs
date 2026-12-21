<template>
    <vx-card title="Home Page Content" class="mb-base" v-permission="'manage_content'">
        <vs-tabs
            :position="isSmallerScreen ? 'top' : 'left'"
            class="tabs-shadow-none"
            id="profile-tabs"
            :key="isSmallerScreen"
        >
            <!-- GENERAL -->
            <vs-tab
                icon-pack="feather"
                icon="icon-image"
                :label="!isSmallerScreen ? 'Main Banner' : ''"
            >
                <div class="tab-general md:ml-4 md:mt-0 mt-4 ml-0">
                    <main-banner />
                </div>
            </vs-tab>

             <vs-tab
                icon-pack="feather"
                icon="icon-image"
                :label="!isSmallerScreen ? 'Main Boxes Section' : ''"
            >
                <div class="tab-general md:ml-4 md:mt-0 mt-4 ml-0">
                    <main-boxes-section />
                </div>
            </vs-tab>
            <vs-tab
                icon-pack="feather"
                icon="icon-user"
                :label="!isSmallerScreen ? 'Student Reviews' : ''"
            >
                <div class="tab-general md:ml-4 md:mt-0 mt-4 ml-0">
                    <student-reviews />
                </div>
            </vs-tab>
            <vs-tab
                icon-pack="feather"
                icon="icon-bar-chart"
                :label="!isSmallerScreen ? 'Top Ranked Universities' : ''"
            >
                <div class="tab-general md:ml-4 md:mt-0 mt-4 ml-0">
                    <top-ranked-universities />
                </div>
            </vs-tab>

             <vs-tab
                icon-pack="feather"
                icon="icon-book-open"
                :label="!isSmallerScreen ? 'Top Education Providers' : ''"
            >
                <div class="tab-general md:ml-4 md:mt-0 mt-4 ml-0">
                    <top-education-providers />
                </div>
            </vs-tab>
        </vs-tabs>
    </vx-card>
</template>

<script>
import MainBanner from "./MainBanner.vue";
import StudentReviews from "./StudentReviews.vue";
import TopRankedUniversities from "./TopRankedUniversities.vue";
import TopEducationProviders from "./TopEducationProviders.vue";
import MainBoxesSection from "./MainBoxesSection.vue";

export default {
    components: {
        MainBanner,
        StudentReviews,
        TopRankedUniversities,
        TopEducationProviders,
        MainBoxesSection
    },
    data() {
        return {};
    },
    computed: {
        isSmallerScreen() {
            return this.$store.state.windowWidth < 768;
        }
    }
};
</script>

<style lang="scss">
#profile-tabs {
    .vs-tabs--content {
        padding: 0;
    }
}
</style>
