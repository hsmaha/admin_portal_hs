<template>
  <!-- <router-link
        class="card-link"
        :to="{
            name: 'admin-payments',
            query: {
                start_date: dateMoment(0),
                end_date: dateMoment(0),
            },
        }"
    >
        
    </router-link> -->
  <statistics-card-line
    hide-chart
    class="md:mb-0 mb-base"
    :statistic="weeklyConsultancyTotal"
    statistic-title="Weekly Consultancy Collection"
    :chart-data="weeklyConsultancy.series"
    color="success"
  />
</template>

<script>
import StatisticsCardLine from "@/components/statistics-cards/StatisticsCardLine.vue";

export default {
  components: {
    StatisticsCardLine,
  },
  props: {
    weeklyConsultancy: {
      type: Object,
      default: () => {},
    },
  },
  methods: {
    formatMoney(n) {
      return `PKR ${n.toLocaleString("en-US")}`;
    },
    arraySum(array) {
      let total = 0,
        len = array.length;
      for (let i = 0; i < len; i++) {
        total += parseInt(array[i]);
      }
      return total;
    },
  },

  computed: {
    weeklyConsultancyTotal() {
      return this.formatMoney(this.arraySum(this.weeklyConsultancy.series[0].data));
    },
  },
};
</script>
