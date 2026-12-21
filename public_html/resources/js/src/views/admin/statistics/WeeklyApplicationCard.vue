<template>
    <!-- <router-link
        class="card-link"
        :to="{
            name: 'admin-applications',
            query: {
                start_date: dateMoment(7),
                end_date: dateMoment(0),
                status: 'Completed',
            },
        }"
    >
      
    </router-link> -->
    <vx-tooltip text="Weekly Applications" position="bottom">
            <statistics-card-line
                hide-chart
                class="mb-base mt-3"
                icon="FileTextIcon"
                statistic-title="Weekly Applications"
                :statistic="weeklyApplications"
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
      weeklyApplications: {
            type: Number,
            default: () => 0,
        },
    },
};
</script>
