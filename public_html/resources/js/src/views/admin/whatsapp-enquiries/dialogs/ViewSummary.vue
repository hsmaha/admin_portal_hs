<template>
  <div>
    <vs-button @click="ViewSummary()">View Summary</vs-button>

    <vs-popup title="View Summary" :active.sync="activePrompt">
      <ValidationObserver ref="form">
        <form @keyup.enter="submitForm()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <flat-pickr
                v-model="date"
                :config="pickerConfig"
                class="w-full"
                label="Date"
                placeholder="Date"
                @on-change="filterDateRangeEnquiries"
              />
            </div>
          </div>
          <div>
            <div class="vx-row ml-4 mr-4 mt-4">
              <div class="vx-col w-1/2">Total Records</div>
              <div class="vx-col w-1/2" style="text-align: right">
                {{ this.majorCounts }}
              </div>
            </div>
          </div>
          <!-- <div class="vx-row">
            <div
              class="vx-col w-1/3 md:w-1/3 xl:w-1/3"
              v-for="(item, index) in Totalcounts"
              :key="index"
            >
              <statistics-card-line
                v-if="item.source"
                hide-chart
                class="mb-base mt-3"
                :statistic-title="item.source"
                :statistic="item.count"
                color="warning"
              />
              <statistics-card-line
                v-else-if="item.unknownSource"
                hide-chart
                class="mb-base mt-3"
                :statistic-title="item.unknownSource"
                :statistic="item.count"
                color="warning"
              />
            </div>

            <!-- {{ this.Totalcounts }} -->
          <!-- <ul class="m-4">
              <li class="m-2" v-for="(item, index) in Totalcounts" :key="index">
                <span v-if="item.source"
                  ><b>{{ item.source }}:</b> {{ item.count }} record(s) found!</span
                >
                <span v-else-if="item.unknownSource"
                  ><b>{{ item.unknownSource }} :</b> {{ item.count }} record(s)
                  found!</span
                >
              </li> 
            </ul> 
          </div> -->
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>
<script>
import "flatpickr/dist/flatpickr.css";
import moment from "moment";
import flatPickr from "vue-flatpickr-component";
import StatisticsCardLine from "@/components/statistics-cards/StatisticsCardLine.vue";

export default {
  props: {
    rowData: Array,
    monthlyDeposit: {
      type: Number,
      default: () => 0,
    },
  },
  components: {
    flatPickr,
    StatisticsCardLine,
  },
  data() {
    return {
      activePrompt: false,
      date: null,
      pickerConfig: {
        mode: "range",
        dateFormat: "Y-m-d",
      },
      startDate: null,
      endDate: null,
      Datafiltered: [],
      majorCounts: "",
      Totalcounts: [],
      sourceList: [
        "WhatsApp (Self/Counselor)",
        "WhatsApp (Marketing)",
        // "Website",
        "Referral",
        "Visit Visa",
        "Sign Board",
        "Google Search",
        "Social Media/Facebook/Instagram/Tiktok",
        "HS Website",
        "Friends and Family",
        "Others",
      ],
      sourceCounts: {},
      finalList: [],
      unknownSourceCounts: {},
      statusList: [
        "Open",
        "Follow Up",
        "WhatsApp Follow Up",
        "Important",
        "Not Attend Call",
        "Mobile Off",
        "Most Urgent",
        "No Response",
        "Future Student",
        "Visited",
        "WhatsApp 2nd Follow Up",
        "WhatsApp 3rd Follow Up",
        "WhatsApp 4th Follow Up",
        "Closed",
      ],
    };
  },
  mounted() {},
  watch: {
    rowData() {
      this.majorCounts = this.rowData.length;

      this.rowData.forEach((item) => {
        const source = item.social_source ? item.social_source : item.source_of_visit;

        if (this.sourceList.includes(source)) {
          // Increment count for known sources
          this.sourceCounts[source] = (this.sourceCounts[source] || 0) + 1;
        } else {
          // Increment count for unknown sources
          this.unknownSourceCounts[source] = (this.unknownSourceCounts[source] || 0) + 1;
        }
      });
      console.log("know", this.sourceCounts);
      console.log("unknow", this.unknownSourceCounts);

      // Add counts for known sources to the final list
      for (const source in this.sourceCounts) {
        this.finalList.push({ source, count: this.sourceCounts[source] });
      }
      console.log("final1", this.finalList);
      // Add unique unknown sources with total counts to the final list
      for (const source in this.unknownSourceCounts) {
        this.finalList.push({
          unknownSource: source,
          count: this.unknownSourceCounts[source],
        });
      }

      console.log("Final List:", this.finalList);
      console.log("Source Counts:", this.sourceCounts);
      this.Totalcounts = this.finalList;
      // this.majorCounts = this.rowData.length;
      // ---------------------------------------------
      const sourceStatusCounts = {};

      // Initialize status counts for each source
      this.sourceList.forEach((source) => {
        sourceStatusCounts[source] = {};
        this.statusList.forEach((status) => {
          sourceStatusCounts[source][status] = 0;
        });
      });

      // Initialize status counts for unknown source
      sourceStatusCounts["Unknown Source"] = {};
      this.statusList.forEach((status) => {
        sourceStatusCounts["Unknown Source"][status] = 0;
      });

      // Count the occurrences
      this.rowData.forEach((item) => {
        const source = item.social_source ? item.social_source : item.source_of_visit;
        const status = item.status; // Assuming status is a property in your rowData

        if (this.sourceList.includes(source) && this.statusList.includes(status)) {
          // Increment count for known sources and status
          sourceStatusCounts[source][status]++;
        } else if (
          !this.sourceList.includes(source) &&
          this.statusList.includes(status)
        ) {
          // Increment count for unknown source and status
          sourceStatusCounts["Unknown Source"][status]++;
        }
      });

      // Print the sourceStatusCounts object
      console.log("Source Status Counts:", sourceStatusCounts);
      // console.log("Final List:", this.finalList);
    },
    date(newDate) {
      if (newDate.length > 1) {
        this.sourceCounts = {};
        this.finalList = [];
        this.unknownSourceCounts = {};
        const [startDateString, endDateString] = this.date.split(" to ");

        // Parse the dates using moment or any other date library
        const startDate = moment(startDateString, "YYYY-MM-DD");
        const endDate = moment(endDateString, "YYYY-MM-DD");

        // Format the dates as "Mar 5th, 2024" and "Mar 31st, 2024"
        const formattedStartDate = startDate.format("MMM Do, YYYY");
        const formattedEndDate = endDate.format("MMM Do, YYYY");
        this.startDate = formattedStartDate;
        this.endDate = formattedEndDate;

        console.log("Formatted Start Date:", this.startDate);
        console.log("Formatted End Date:", this.endDate);

        // const filteredData = this.rowData.filter((item) => {
        //   const createdAtDate = item.created_at;
        //   return (
        //     createdAtDate >= this.startDate && createdAtDate <= this.endDate

        //     // return (
        //     //   createdAtDate.isSameOrAfter(this.startDate) &&
        //     //   createdAtDate.isSameOrBefore(this.endDate)
        //     // );
        //   );
        // });
        this.Datafiltered = this.filterDataByDateRange(this.startDate, this.endDate);
        // Now filteredData contains only items within the specified date range
        console.log(this.Datafiltered);
        this.majorCounts = this.Datafiltered.length;

        // return (
        //   (!this.startDate || createdAtDate >= new Date(this.startDate)) &&
        //   (!this.endDate || createdAtDate <= new Date(this.endDate))
        // );
        // const this.sourceCounts = {};

        this.Datafiltered.forEach((entry) => {
          const source = entry.social_source
            ? entry.social_source
            : entry.source_of_visit;
          if (this.sourceList.includes(source)) {
            this.sourceCounts[source] = (this.sourceCounts[source] || 0) + 1;
          } else {
            // Increment count for unknown sources
            this.unknownSourceCounts[source] =
              (this.unknownSourceCounts[source] || 0) + 1;
          }
        });
        // Add counts for known sources to the final list
        for (const source in this.sourceCounts) {
          this.finalList.push({ source, count: this.sourceCounts[source] });
        }

        // Add unique unknown sources with total counts to the final list
        for (const source in this.unknownSourceCounts) {
          this.finalList.push({
            unknownSource: source,
            count: this.unknownSourceCounts[source],
          });
        }

        console.log("Final List:", this.finalList);
        console.log("Source Counts:", this.sourceCounts);
        this.Totalcounts = this.finalList;
      }
    },
  },
  methods: {
    ViewSummary() {
      console.log("data large ", this.rowData);
      // this.majorCounts = this.rowData.length;
      this.activePrompt = true;
    },
    filterDataByDateRange(startDate1, endDate1) {
      const startDate = moment(startDate1, "MMM Do, YYYY");
      const endDate = moment(endDate1, "MMM Do, YYYY");

      const filteredData = this.rowData.filter((item) => {
        const createdAtDate = moment(item.created_at, "MMM Do, YYYY");
        return (
          createdAtDate.isSameOrAfter(startDate, "day") &&
          createdAtDate.isSameOrBefore(endDate, "day")
        );
      });

      // Now filteredData contains only items within the specified date range
      return filteredData;
    },
  },
};
</script>
