<template>
   <router-link
          class="card-link"
          :to="{ name: 'admin-qrcodes-leads' }"
        >
          <statistics-card-line
            hide-chart
            class="mb-base"
            icon="AlertOctagonIcon"
            icon-right
            :statistic="qrLeads"
            statistic-title="QR Visited"
            color="warning"
          />
        </router-link>
</template>

<script>
import StatisticsCardLine from '@/components/statistics-cards/StatisticsCardLine.vue'

export default {
    components: {
        StatisticsCardLine,
    },
    props: {
      qrLeads: {
            type: Number,
            default: () => 0
        },
    },
};
</script>
