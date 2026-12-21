<template>
  <div>
    <div class="vx-row text-center">
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full"><vx-card>DHA</vx-card></div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full"><vx-card>Gulshan</vx-card></div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full"><vx-card>Lahore</vx-card></div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full"><vx-card>Islamabad</vx-card></div>
    </div>

    <vx-card class="mt-4">
      <div class="vx-row">
        <div class="vx-col md:w-1/3 sm:w-1/2 w-full">
          <vs-select
            v-model="branchFilter"
            class="w-full select-large"
            placeholder="Select Branch"
            autocomplete
          >
            <vs-select-item
              v-for="(branch, index) in branches"
              :key="index"
              :value="branch.id"
              :text="branch.name"
              class="w-full"
            />
          </vs-select>
        </div>
        <div class="vx-col md:w-1/3 sm:w-1/2 w-full">
          <flat-pickr
            v-model="date"
            :config="pickerConfig"
            class="w-full"
            label="Date"
            placeholder="Date"
            @on-change="filterDateRangeEnquiries"
          />
        </div>
        <div class="vx-col md:w-1/3 sm:w-1/2 w-full">
          <vs-select
            v-model="userFilter"
            class="w-full select-large"
            placeholder="Select Type"
            autocomplete
          >
            <vs-select-item
              v-for="(user, index) in users"
              :key="index"
              :value="user.id"
              :text="user.name"
              class="w-full"
            />
          </vs-select>
        </div>
      </div>
    </vx-card>
    <vx-card class="mt-4">
      <div class="mt-4 mb-4 divBor" v-if="this.targetChart == true">
        <apexchart
          type="bar"
          :options="chartOptionsTarget"
          :series="chartSeriesTarget"
          height="400"
        ></apexchart>
      </div>
      <div class="mt-4 mb-4 divBor" v-if="this.masterChart == true">
        <apexchart
          type="bar"
          :options="chartOptions"
          :series="chartSeries"
          height="400"
        ></apexchart>
      </div>
    </vx-card>
  </div>
</template>
<script>
import flatPickr from "vue-flatpickr-component";
import { AgGridVue } from "ag-grid-vue";
import "flatpickr/dist/flatpickr.css";
import VueApexCharts from "vue-apexcharts";

export default {
  components: {
    AgGridVue,
    flatPickr,
    apexchart: VueApexCharts,
  },

  data() {
    return {
      targetChart: "",
      masterChart: "",
      types: ["pages", "qrcode"],
      date: null,
      pickerConfig: {
        mode: "range",
        dateFormat: "Y-m-d",
      },
      branches: [],
      branchFilter: "",
      users: [],
      userFilter: "",
      chartOptions: {
        chart: {
          id: "realtime-bar",
          animations: {
            enabled: true,
            easing: "linear",
            dynamicAnimation: {
              speed: 1500, // Speed of the animation
            },
          },
          toolbar: {
            show: true,
          },
        },
        title: {
          text: "Main Chart Title", // Main title
          align: "center", // Align options: 'left', 'center', 'right'
          style: {
            fontSize: "20px",
            fontWeight: "bold",
          },
        },
        subtitle: {
          text: "Additional Description or Context", // Subtitle/description
          align: "center",
          style: {
            fontSize: "14px",
            fontWeight: "normal",
          },
        },
        plotOptions: {
          bar: {
            vertical: true, // For horizontal bar chart
          },
        },
        xaxis: {
          // max: 5000, // Set maximum value for x-axis

          categories: ["A", "B", "C", "D", "E"], // Reactive update for categories
        },
        yaxis: {
          max: 30000,
          categories: ["A", "B", "C", "D", "E"],
        },
      },
      chartSeries: [
        {
          name: "Series 1",
          data: [0, 0, 0, 0, 0],
        },
      ],

      chartOptionsTarget: {
        chart: {
          id: "realtime-bar",
          animations: {
            enabled: true,
            easing: "linear",
            dynamicAnimation: {
              speed: 1500, // Speed of the animation
            },
          },
          toolbar: {
            show: true,
          },
        },
        title: {
          text: "Main Target Chart", // Main title
          align: "center", // Align options: 'left', 'center', 'right'
          style: {
            fontSize: "20px",
            fontWeight: "bold",
          },
        },
        subtitle: {
          text: "Additional Description or Context", // Subtitle/description
          align: "center",
          style: {
            fontSize: "14px",
            fontWeight: "normal",
          },
        },
        plotOptions: {
          bar: {
            vertical: true, // For horizontal bar chart
          },
        },
        xaxis: {
          // max: 5000, // Set maximum value for x-axis

          categories: ["A", "B", "C", "D", "E"], // Reactive update for categories
        },
        yaxis: {
          max: 30000,
          categories: ["A", "B", "C", "D", "E"],
        },
      },
      chartSeriesTarget: [
        {
          name: "Series 1",
          data: [0, 0, 0, 0, 0],
        },
      ],
    };
  },
  watch: {
    branchFilter(value) {
      this.getUserByBranch(value);
    },
    userFilter(newValue) {
      console.log("report");
      this.chartSeries = [
        {
          name: "Series 1",
          data: [0, 0, 0, 0, 0],
        },
      ];
      this.getReport(newValue);
    },
  },
  mounted() {
    this.getBranches();
  },
  methods: {
    getBranches() {
      axios
        .get(`/api/admin/getBranches`)
        .then((response) => {
          console.log(response.data.data);
          this.branches = response.data.data;
        })
        .catch((error) => {
          this.ToasterFailed(error);
        })
        .finally(() => {});
    },
    getUserByBranch(val) {
      axios
        .get(`/api/admin/getUserByBranch/${val}`)
        .then((response) => {
          console.log(response.data.data);
          this.users = response.data.data;
        })
        .catch((error) => {
          this.ToasterFailed(error);
        })
        .finally(() => {});
    },

    getReport(val) {
      axios
        .get(`/api/admin/getReport/${val}`)
        .then((response) => {
          // const fetchedData = response.data;
          // const categories = response.categories;

          console.log("API Response:", response.data);
          this.targetChart = response.data.target;
          this.masterChart = response.data.master;
          const { data, categories } = response.data;

          this.updateChartData(data, categories);
        })
        .catch((error) => {
          this.ToasterFailed(error);
        })
        .finally(() => {});
    },

    updateChartData(data, categories) {
      // Log fetched data and categories for debugging
      console.log("Updating Chart Data:", data, categories);

      // Update the chart series dynamically
      this.chartSeries = [
        {
          name: "Series 1", // Adjust this name as needed
          data: [...data], // Ensure reactivity
        },
      ];

      // Update the chart options with new categories
      this.chartOptions = {
        ...this.chartOptions, // Retain existing options
        xaxis: {
          ...this.chartOptions.xaxis,
          categories: [...categories], // Reactive update for categories
        },
      };

      this.chartSeriesTarget = [
        {
          name: "Series 1", // Adjust this name as needed
          data: [...data], // Ensure reactivity
        },
      ];

      // Update the chart options with new categories
      this.chartOptionsTarget = {
        ...this.chartOptionsTarget, // Retain existing options
        xaxis: {
          ...this.chartOptionsTarget.xaxis,
          categories: [...categories], // Reactive update for categories
        },
      };
    },

    // Method to update chart data and trigger animation
    // updateChartData(data, categories) {
    //   // Log fetched data and categories
    //   console.log("Updating Chart Data:", data, categories);

    //   // Update the chart series dynamically
    //   this.chartSeries = [
    //     {
    //       name: "Series 1", // Adjust this name based on your context
    //       data: [...data], // Ensure it's reactive by creating a new array
    //     },
    //   ];

    //   // Update the chart options with new categories
    //   this.chartOptions = {
    //     ...this.chartOptions, // Keep other options intact
    //     yaxis: {
    //       ...this.chartOptions.yaxis,
    //       categories: [...categories], // Ensure categories are reactive
    //     },
    //   };
    // },
  },
};
</script>
<style>
.divBor {
  border: rgb(101, 97, 97);
}
</style>
