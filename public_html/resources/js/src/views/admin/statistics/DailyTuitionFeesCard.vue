<template>
     <!-- <router-link
              class="card-link"
              :to="{
                name: 'admin-payments',
                query: {
                  start_date: dateMoment(0),
                  end_date: dateMoment(0)
                }
              }"
            >
             
            </router-link> -->
            <vx-tooltip
                text="Daily Tuition Fees Deposit"
                position="bottom"
              >
                <statistics-card-line
                  hide-chart
                  class="mb-base mt-3"
                  icon="UsersIcon"
                  statistic-title="Daily Tuition Fees Deposit"
                  :statistic="dailyDeposit"
                  color="warning"
                />
              </vx-tooltip>
</template>

<script>
import StatisticsCardLine from '@/components/statistics-cards/StatisticsCardLine.vue'

export default {
    components: {
        StatisticsCardLine,
    },
    props: {
      dailyDeposit: {
            type: Number,
            default: () => 0
        },
    },
};
</script>
