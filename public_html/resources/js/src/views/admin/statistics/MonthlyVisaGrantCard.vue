<template>
    <!-- <router-link
        class="card-link"
        :to="{
            name: 'admin-visa-centers',
            query: {
                updated_start_date: dateMoment(30),
                updated_end_date: dateMoment(0),
                visa_status: 'Visa Grant',
            },
        }"
    >
        
    </router-link> -->
    <vx-tooltip text="Monthly Visa Grant" position="bottom">
            <statistics-card-line
                hide-chart
                class="mb-base mt-3"
                icon="FileTextIcon"
                statistic-title="Monthly Visa Grant"
                :statistic="monthlyVisaGrants"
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
        monthlyVisaGrants: {
            type: Number,
            default: () => 0,
        },
    },
};
</script>
