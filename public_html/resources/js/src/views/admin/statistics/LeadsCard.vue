<template>
  <router-link
    class="card-link"
    :to="{
      name: 'admin-all-enquiries',
      query: {
        process_status: 'None',
      },
    }"
  >
    <statistics-card-line
      hide-chart
      class="mb-base"
      :statistic="leads"
      statistic-title="Leads"
      color="warning"
    />
  </router-link>
</template>

<script>
import StatisticsCardLine from "@/components/statistics-cards/StatisticsCardLine.vue";

export default {
  components: {
    StatisticsCardLine,
  },
  props: {
    leads: {
      type: Number,
      default: () => 0,
    },
  },
};
</script>
