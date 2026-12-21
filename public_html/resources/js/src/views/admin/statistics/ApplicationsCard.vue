<template>
  <router-link
    class="card-link"
    :to="{
      name: 'admin-applications',
      query: {
        status: 'Completed',
      },
    }"
  >
    <statistics-card-line
      hide-chart
      class="mb-base"
      :statistic="applications"
      statistic-title="Completed Applications"
      color="danger"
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
    applications: {
      type: Number,
      default: () => 0,
    },
  },
};
</script>
