<template>
  <vx-card title="Consultancy" class="mb-base">
    <div slot="no-body" class="p-6 pb-0">
      <vue-apex-charts
        v-if="isLoadedSales"
        type="bar"
        height="300"
        :options="chartOptions"
        :series="salesLine.series"
      />
    </div>
  </vx-card>
</template>

<script>
import VueApexCharts from "vue-apexcharts";
export default {
  components: {
    VueApexCharts,
  },
  props: {
    isLoadedSales: {
      type: Boolean,
    },
    salesLine: {
      type: Object,
      default: () => 0,
    },
  },
  watch: {
    isLoadedSales(newVal) {
      if (newVal && this.salesLine.categories && this.salesLine.categories.length) {
        let sortedMonths = this.getSortedMonths(this.salesLine.categories);
        console.log("Final Months:", sortedMonths); // Debugging
        this.chartOptions.xaxis.categories = sortedMonths;
      }
    },
  },

  mounted() {
    console.log("hello", this.salesLine.categories);

    // if (this.isLoadedSales) {
    //   this.chartOptions.xaxis.categories = this.salesLine.categories;
    // }
  },
  data() {
    return {
      chartOptions: {
        plotOptions: {
          bar: {
            dataLabels: {
              position: "top",
              // textAnchor:'start',
            },
          },
        },
        chart: {
          toolbar: { show: true },
          dropShadow: {
            enabled: true,
            top: 20,
            left: 2,
            blur: 6,
            opacity: 0.2,
          },
        },
        dataLabels: {
          enabled: true,
          style: {
            colors: ["#333"],
          },
        },
        stroke: {
          curve: "smooth",
          width: 4,
        },
        grid: {
          borderColor: "#ebebeb",
        },
        legend: {
          show: false,
        },
        colors: ["#df87f2"],
        fill: {
          type: "gradient",
          gradient: {
            shade: "dark",
            inverseColors: false,
            gradientToColors: ["#7367F0"],
            shadeIntensity: 1,
            type: "horizontal",
            opacityFrom: 1,
            opacityTo: 1,
            stops: [0, 100, 100, 100],
          },
        },
        markers: {
          size: 0,
          hover: {
            size: 5,
          },
        },
        xaxis: {
          labels: {
            show: true, // Ensure labels are visible
            rotate: -45, // Tilt labels to prevent overlap
            trim: false, // Ensure labels don't get shortened
            style: {
              fontSize: "12px", // Increase font size for better visibility
            },
          },
          tickPlacement: "on",
        },
        yaxis: {
          tickAmount: 5,
          labels: {
            style: {
              cssClass: "text-grey fill-current",
            },
            formatter(val) {
              return val > 999 ? `${(val / 1000).toFixed(1)}k` : val;
            },
          },
        },
        tooltip: {
          x: { show: true },
        },
      },
    };
  },
  methods: {
    getSortedMonths(months) {
      const monthOrder = [
        "January",
        "February",
        "March",
        "April",
        "May",
        "June",
        "July",
        "August",
        "September",
        "October",
        "November",
        "December",
      ];

      // Sort months in proper order
      let sortedMonths = months.sort(
        (a, b) => monthOrder.indexOf(a) - monthOrder.indexOf(b)
      );

      // Ensure we show exactly the last 12 months
      return sortedMonths;
    },
  },
};
</script>
