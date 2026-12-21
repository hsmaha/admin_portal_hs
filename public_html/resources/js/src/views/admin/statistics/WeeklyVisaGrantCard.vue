<template>
    <!-- <router-link
        class="card-link"
        :to="{
            name: 'admin-visa-centers',
            query: {
                updated_start_date: dateMoment(7),
                updated_end_date: dateMoment(0),
                visa_status: 'Visa Grant',
            },
        }"
    >
       
    </router-link> -->
    <vx-tooltip text="Weekly Visa Grant" position="bottom">
            <statistics-card-line
                hide-chart
                class="mb-base mt-3"
                icon="FileTextIcon"
                statistic-title="Weekly Visa Grant"
                :statistic="weeklyVisaGrants"
                color="primary"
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
        weeklyVisaGrants: {
            type: Number,
            default: () => 0,
        },
    },
};
</script>
