<template>
  <div>
    <vs-card>
      <div class="button-container">
        <button
          @click="initialQuery"
          class="square-button"
          :class="{ active: activeDiv === 0 }"
        >
          Master Leads
        </button>
        <button
          @click="initialtargetQuery"
          class="square-button"
          :class="{ active: activeDiv === 1 }"
        >
          Targets
        </button>
        <button
          @click="activeDiv = 2"
          class="square-button"
          :class="{ active: activeDiv === 2 }"
        >
          Applications
        </button>
      </div>

      <div v-if="activeDiv === 0" class="content-box">
        <vx-card title="Master Leads Analysis" class="mb-base">
          <vs-card
            ref="filterCard"
            title="Filters"
            class="user-list-filters mb-4"
            action-buttons
            :filter-card="true"
            @refresh="resetColFilters"
            @remove="resetColFilters"
          >
            <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
              <flat-pickr
                v-model="date"
                :config="pickerConfig"
                class="w-full"
                label="Date"
                placeholder="Date"
                @on-change="filterDateRangeEnquiries"
              />
            </div>
          </vs-card>
          <div class="p-4 m-4">
            <!-- Bar Chart for Status -->
            <vue-apex-charts
              v-if="isLoadedSales"
              type="bar"
              height="300"
              :options="statusChartOptions"
              :series="statusSeries"
            />
          </div>
          <div class="p-4">
            <!-- Pie Chart for Social Source -->
            <vue-apex-charts
              v-if="isLoadedSales"
              type="pie"
              height="300"
              :options="sourceChartOptions"
              :series="sourceSeries"
            />
          </div>
        </vx-card>
      </div>
      <div v-if="activeDiv === 1" class="content-box">
        <vs-card
          ref="filterCard"
          title="Filters"
          class="user-list-filters mb-4"
          action-buttons
          :filter-card="true"
          @refresh="resetColFilters"
          @remove="resetColFilters"
        >
          <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
            <flat-pickr
              v-model="targetdate"
              :config="pickerConfig"
              class="w-full"
              label="Date"
              placeholder="Date"
              @on-change="filterDateRangeEnquiries"
            />
          </div>
        </vs-card>
        <vx-card title="Target Analysis" class="mb-base">
          <div slot="no-body" class="p-4">
            <!-- Bar Chart for Status -->
            <vue-apex-charts
              v-if="isLoadedSales"
              type="bar"
              height="300"
              :options="targetstatusChartOptions"
              :series="targetstatusSeries"
            />

            <!-- Pie Chart for Social Source -->
            <!-- <vue-apex-charts
              v-if="isLoadedSales"
              type="pie"
              height="300"
              :options="targetsourceChartOptions"
              :series="targetsourceSeries"
            />  -->
          </div>
        </vx-card>
      </div>
      <div v-if="activeDiv === 2" class="content-box">This is Div 3</div>
    </vs-card>
  </div>
</template>

<script>
import Vue from "vue";
import VueApexCharts from "vue-apexcharts";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import moment from "moment";

export default {
  components: {
    VueApexCharts,
    flatPickr,
  },
  data() {
    return {
      activeDiv: "",
      masterQuery: {},
      targetQuery: {},
      buttons: [{ label: "Square 1" }, { label: "Square 2" }, { label: "Square 3" }],
      isLoadedSales: false,
      mastertotalLeads: 0,
      pickerConfig: {
        mode: "range",
        dateFormat: "Y-m-d",
      },
      date: null,
      // Pie chart for social_source

      sourceSeries: [],
      targetsourceSeries: [],
      targetsourceChartOptions: {
        chart: {
          id: "treemap",
          toolbar: {
            show: true,
            tools: {
              download: true,
              selection: true,
              zoom: true,
              zoomin: true,
              zoomout: true,
              pan: true,
              reset: true,
              customIcons: [],
            },
          },
          animations: {
            enabled: true,
            easing: "easeinout",
            speed: 800,
            animateGradually: {
              enabled: true,
              delay: 150,
            },
            dynamicAnimation: {
              enabled: true,
              speed: 350,
            },
          },
        },
        // title: {
        //   text: "Target Leads (Total: )",
        //   align: "center",
        //   style: {
        //     fontSize: "16px",
        //     fontWeight: "bold",
        //     color: "#333",
        //   },
        // },
        labels: [
          /* your labels */
        ],
        legend: {
          position: "right",
          fontSize: "14px",
        },
        dataLabels: {
          enabled: true,
          formatter: function (val, opts) {
            return opts.w.globals.labels[opts.seriesIndex] + ": " + val.toFixed(1) + "%";
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + " enquiries";
            },
          },
        },
        colors: [
          "#008FFB",
          "#00E396",
          "#FEB019",
          "#FF4560",
          "#775DD0",
          "#3F51B5",
          "#546E7A",
          "#D4526E",
          "#8D5B4C",
          "#F86624",
        ],
      },
      targetstatusSeries: [
        {
          name: "Enquiries",
          data: [],
        },
      ],
      targetstatusChartOptions: {
        chart: {
          id: "status-bar",
          toolbar: {
            show: true,
            tools: {
              download: true,
              selection: true,
              zoom: true,
              zoomin: true,
              zoomout: true,
              pan: true,
              reset: true,
              customIcons: [],
            },
          },
          animations: {
            enabled: true,
            easing: "easeinout",
            speed: 800,
            animateGradually: {
              enabled: true,
              delay: 150,
            },
            dynamicAnimation: {
              enabled: true,
              speed: 350,
            },
          },
        },
        title: {
          text: "Process Status (Total: )",
          align: "center",
          style: {
            fontSize: "16px",
            fontWeight: "bold",
            color: "#333",
          },
        },
        colors: ["#546E7A"],
        plotOptions: {
          bar: {
            borderRadius: 4,
            horizontal: false,
            dataLabels: {
              position: "top",
            },
            columnWidth: "50%",
          }, 
        },
        dataLabels: {
          enabled: true,
          offsetY: -20,
          style: {
            fontSize: "12px",
            colors: ["#304758"],
          },
        },
        xaxis: {
          categories: [
            /* your categories */
          ],
          labels: {
            rotate: -45,
            trim: true,
            style: {
              fontSize: "12px",
            },
          },
        },
        yaxis: {
          title: {
            text: "Count",
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + " Enquiries";
            },
          },
        },
      },
      sourceChartOptions: {
        chart: {
          id: "social-pie",
          toolbar: {
            show: true,
            tools: {
              download: true,
              selection: true,
              zoom: true,
              zoomin: true,
              zoomout: true,
              pan: true,
              reset: true,
              customIcons: [],
            },
          },
          animations: {
            enabled: true,
            easing: "easeinout",
            speed: 800,
            animateGradually: {
              enabled: true,
              delay: 150,
            },
            dynamicAnimation: {
              enabled: true,
              speed: 350,
            },
          },
        },
        title: {
          text: "Lead Status (Total: )",
          align: "center",
          style: {
            fontSize: "16px",
            fontWeight: "bold",
            color: "#333",
          },
        },
        labels: [
          /* your labels */
        ],
        legend: {
          position: "right",
          fontSize: "14px",
          formatter: function (seriesName, opts) {
            let series = opts.w.globals.series;
            let total = series.reduce((a, b) => a + b, 0);
            let value = series[opts.seriesIndex];
            let percent = ((value / total) * 100).toFixed(1);
            return seriesName + ": " + percent + "%";
          },
        },
        dataLabels: {
          enabled: true,
          formatter: function (val) {
            return val.toFixed(1) + "%";
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + " enquiries";
            },
          },
        },
        colors: [
          "#008FFB",
          "#00E396",
          "#FEB019",
          "#FF4560",
          "#775DD0",
          "#3F51B5",
          "#546E7A",
          "#D4526E",
          "#8D5B4C",
          "#F86624",
        ],
      },
      // Bar chart for status
      statusSeries: [
        {
          name: "Enquiries",
          data: [],
        },
      ],
      statusChartOptions: {
        chart: {
          id: "status-bar",
          toolbar: {
            show: true,
            tools: {
              download: true,
              selection: true,
              zoom: true,
              zoomin: true,
              zoomout: true,
              pan: true,
              reset: true,
              customIcons: [],
            },
          },
          animations: {
            enabled: true,
            easing: "easeinout",
            speed: 800,
            animateGradually: {
              enabled: true,
              delay: 150,
            },
            dynamicAnimation: {
              enabled: true,
              speed: 350,
            },
          },
        },
        colors: ["#546E7A"],
        plotOptions: {
          bar: {
            borderRadius: 4,
            horizontal: false,
            dataLabels: {
              position: "top",
            },
            columnWidth: "50%",
          },
        },
        dataLabels: {
          enabled: true,
          offsetY: -20,
          style: {
            fontSize: "12px",
            colors: ["#304758"],
          },
        },
        title: {
          text: "Social Source (Total: " + this.mastertotalLeads + ")",
          align: "center",
          style: {
            fontSize: "16px",
            fontWeight: "bold",
            color: "#333",
          },
        },
        xaxis: {
          categories: [
            /* your categories */
          ],
          labels: {
            rotate: -45,
            trim: true,
            style: {
              fontSize: "12px",
            },
          },
        },
        yaxis: {
          title: {
            text: "Count",
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + " Enquiries";
            },
          },
        },
      },
    };
  },
  mounted() {
    this.initialQuery();
  },
  computed: {
    mastertotalLeads() {
      // Sum all leads from your series
      return this.statusSeries[0].data.reduce((a, b) => a + b, 0);
    },
  },
  methods: {
    masterFetch() {
      console.log("master fetch");
      this.activeDiv = 0;

      const queryString = this.$helpers.convertObjectToQueryString({
        ...this.masterQuery,
      });
      axios
        .get(`/api/admin/enquiry-summary?${queryString}`) // or use axios if you prefer
        .then((res) => {
          console.log("pop", res.data);

          //   // Pie chart (social source)
          //   this.sourceChartOptions.labels = Object.keys(res.data.status_counts);
          //   this.sourceSeries = Object.values(res.data.status_counts);

          //   // Bar chart (status)
          //   this.statusChartOptions.xaxis.categories = Object.keys(res.data.social_sources);
          //   this.statusSeries[0].data = Object.values(res.data.social_sources);
          //   // this.mastertotalLeads = 158750;
          //   this.isLoadedSales = true;
          // });
          this.sourceChartOptions.labels = Object.keys(res.data.status_counts);
          this.sourceSeries = Object.values(res.data.status_counts);

          // Social Source (bar)
          this.statusChartOptions.xaxis.categories = Object.keys(res.data.social_sources);
          this.statusSeries[0].data = Object.values(res.data.social_sources);

          const totalStatus = this.sourceSeries.reduce((a, b) => a + b, 0);
          const totalSocial = this.statusSeries[0].data.reduce((a, b) => a + b, 0);

          this.sourceChartOptions = {
            ...this.sourceChartOptions,
            title: {
              text: `Lead Status (Total: ${totalStatus})`,
              align: "center",
              style: { fontSize: "16px", fontWeight: "bold", color: "#333" },
            },
          };

          this.statusChartOptions = {
            ...this.statusChartOptions,
            title: {
              text: `Social Source (Total: ${totalSocial})`,
              align: "center",
              style: { fontSize: "16px", fontWeight: "bold", color: "#333" },
            },
          };

          this.isLoadedSales = true;
        });
    },
    targetFetch() {
      console.log("targets fetch");
      this.activeDiv = 1;
      const queryString = this.$helpers.convertObjectToQueryString({
        ...this.targetQuery,
      });
      axios
        .get(`/api/admin/target-summary?${queryString}`) // or use axios if you prefer
        .then((res) => {
          console.log("pop3", res.data);
          const labels = Object.keys(res.data.targets);
          const values = Object.values(res.data.targets);
          const total = values.reduce((a, b) => a + b, 0);

          this.targetstatusChartOptions = {
            ...this.targetstatusChartOptions,
            xaxis: {
              categories: labels,
              type: "category", // Force string labels instead of numeric
            },
            title: {
              text: `Target Status (Total: ${total})`,
              align: "center",
              style: {
                fontSize: "16px",
                fontWeight: "bold",
              },
            },
          };

          this.targetstatusSeries = [
            {
              name: "Count",
              data: values,
            },
          ];
          // // Pie chart (social source)
          // this.targetsourceChartOptions.labels = Object.keys(res.data.targets.targets);
          // this.targetsourceSeries = Object.values(res.data.targets.targets);

          // // Bar chart (status)
          // this.targetstatusChartOptions.xaxis.categories = Object.keys(
          //   res.data.targets.targets
          // );
          // this.targetstatusSeries[0].data = Object.values(res.data.targets.targets);

          this.isLoadedSales = true;
        });
    },
    filterDateRangeEnquiries(date) {
      if (date.length > 1) {
        console.log("this is date", date);
        // const start_date = moment(date[0]).format("MM/DD/YYYY");
        // const end_date = moment(date[1]).format("MM/DD/YYYY");
        // const [startDateString, endDateString] = date.split(" to ");
        const startDate = moment(date[0], "YYYY-MM-DD");
        const endDate = moment(date[1], "YYYY-MM-DD");

        // Format the dates as "Mar 5th, 2024" and "Mar 31st, 2024"
        const start_date = startDate.format("MMM Do, YYYY");
        const end_date = endDate.format("MMM Do, YYYY");
        if (this.activeDiv === 0) {
          this.masterQuery = {
            ...this.masterQuery,
            start_date,
            end_date,
          };
          this.masterFetch();
        } else if (this.activeDiv === 1) {
          this.targetQuery = {
            ...this.targetQuery,
            start_date,
            end_date,
          };
          this.targetFetch();
        }
      }
    },

    initialQuery() {
      this.masterQuery = {};
      this.date = null;
      this.masterFetch();
    },
    initialtargetQuery() {
      this.targetQuery = {};
      this.date = null;
      this.targetFetch();
    },
  },
};
</script>

<style scoped>
.button-container {
  display: flex;
  gap: 20px;
  margin-bottom: 20px;
}

.square-button {
  width: 150px;
  height: 150px;
  font-size: 18px;
  border: 2px solid #ccc;
  background-color: white;
  cursor: pointer;
  transition: 0.3s;
}

.square-button:hover {
  background-color: #ddd;
}

.square-button.active {
  background-color: #4caf50;
  color: white;
  border-color: #4caf50;
}

.content-box {
  /* border: 1px solid #ccc;  */
  padding: 35px;
  background: #fefefe;
}
</style>
