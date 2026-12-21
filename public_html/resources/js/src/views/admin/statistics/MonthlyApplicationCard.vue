<template>
    <!-- <router-link
        class="card-link"
        :to="{
            name: 'admin-applications',
            query: {
                start_date: dateMoment(30),
                end_date: dateMoment(0),
                status: 'Completed',
            },
        }"
    >
       
    </router-link> -->
    <vx-tooltip text="Monthly Applications" position="bottom">
            <statistics-card-line
                hide-chart
                class="mb-base mt-3"
                icon="FileTextIcon"
                statistic-title="Monthly Applications"
                :statistic="monthlyApplications"
                color="danger"
            />
        </vx-tooltip>
</template>

<script>
import StatisticsCardLine from "@/components/statistics-cards/StatisticsCardLine.vue";

export default {
    components: {
        StatisticsCardLine,
    },
    props: {
      monthlyApplications: {
            type: Number,
            default: () => 0,
        },
    },
};
</script>
