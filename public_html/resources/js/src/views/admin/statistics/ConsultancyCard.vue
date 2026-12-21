<template>
  <router-link class="card-link" :to="{ name: 'admin-payments' }">
    <statistics-card-line
      hide-chart
      class="mb-base"
      :statistic="consultancy"
      statistic-title="Consultancy"
      color="success"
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
    consultancy: {
      type: String,
      default: () => 0,
    },
  },
};
</script>
