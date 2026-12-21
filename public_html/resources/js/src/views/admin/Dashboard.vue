<template>
  <div>
    <div class="vx-row" v-permission="'dashboard_admin_view'">
      <div class="vx-col w-full sm:w-1/3 md:w-1/3 lg:w-1/3 xl:w-1/3">
        <ConsultancyCard :consultancy="String(data.consultancy)" />
      </div>
      <div class="vx-col w-full sm:w-1/3 md:w-1/3 lg:w-1/3 xl:w-1/3">
        <ApplicationsCard :applications="Number(data.completed_applications)" />
      </div>
      <div class="vx-col w-full sm:w-1/3 md:w-1/3 lg:w-1/3 xl:w-1/3">
        <LeadsCard :leads="Number(data.leads)" />
      </div>
      <!-- <div class="vx-col w-full sm:w-1/5 md:w-1/5 lg:w-1/5 xl:w-1/5">
        <QRVisitedCard :qr-leads="Number(data.qr_visited)"/>
      </div> -->
    </div>

    <div class="vx-row">
      <div class="vx-col w-full md:w-1/4 lg:w-1/4 xl:w-1/4">
        <AttendanceDailySummaryCard
          :punctual="punctualUsers"
          :late="lateUsers"
          :absent="absentUsers"
        />
      </div>
      <div class="vx-col w-full md:w-1/4 lg:w-1/4 xl:w-1/4">
        <VuePerfectScrollbar :key="$vs.rtl" :settings="settings">
          <PunctualUsersCard :punctual-users="punctualUsers" />
        </VuePerfectScrollbar>
      </div>
      <div class="vx-col w-full md:w-1/4 lg:w-1/4 xl:w-1/4">
        <VuePerfectScrollbar :key="$vs.rtl" :settings="settings">
          <LateUsersCard :late-users="lateUsers" />
        </VuePerfectScrollbar>
      </div>
      <div class="vx-col w-full md:w-1/4 lg:w-1/4 xl:w-1/4">
        <VuePerfectScrollbar :key="$vs.rtl" :settings="settings">
          <AbsentUsersCard :absent-users="absentUsers" />
        </VuePerfectScrollbar>
      </div>
    </div>
    <div
      v-permission="'dashboard_admin_view'"
      v-if="role == 'Administrator'"
      class="vx-row mt-5"
    >
      <div class="vx-col w-full md:w-full lg:w-full">
        <ConsultancyChart :sales-line="salesLine" :is-loaded-sales="isLoadedSales" />
      </div>
      <!-- <div class="vx-col w-full md:w-full lg:w-full">
        <TopUniversityChart
          :top-universities="topUniversities"
          :is-loaded-sales="isLoadedSales"
        />
      </div> -->
    </div>

    <div class="vx-row mt-5">
      <div class="vx-col w-full md:w-1/3 lg:w-1/3 xl:w-1/3">
        <TodayOfficeActivityCard :daily-leads="dailyLeads" />
      </div>
      <div class="vx-col w-full md:w-1/3 lg:w-1/3 xl:w-1/3">
        <WeeklyOfficeActivityCard :weekly-leads="weeklyLeads" />
      </div>
      <div class="vx-col w-full md:w-1/3 lg:w-1/3 xl:w-1/3">
        <MonthlyOfficeActivityCard :monthly-leads="monthlyLeads" v-if="isLoadedSales" />
      </div>
    </div>
    <div class="vx-row mt-5">
      <div class="vx-col w-full md:w-1/3 lg:w-1/3 xl:w-1/3">
        <div class="vx-row">
          <div
            class="vx-col w-full md:w-1/1 lg:w-1/1 xl:w-1/1 p-1"
            v-permission="'dashboard_admin_view'"
          >
            <h5 class="mb-2">Daily Payments & Invoices</h5>
            <TodayConsultancyChart
              v-if="isLoadedSales"
              :daily-consultancy="dailyConsultancy"
            />
          </div>
          <div class="vx-col w-1/2 md:w-1/2 xl:w-1/2 p-1">
            <DailyTuitionFeesCard :daily-deposit="dailyDepositVisaCenter" />
          </div>
          <div class="vx-col w-1/2 md:w-1/2 xl:w-1/2 p-1">
            <DailyApplicationCard :daily-applications="dailyApplications" />
          </div>
          <!-- <div class="vx-col w-1/3 md:w-1/3 xl:w-1/3 p-1">
            <DailyVisaGrantCard :daily-visa-grants="dailyVisaGrants" />
          </div> -->
        </div>
      </div>
      <div class="vx-col w-full md:w-1/3 lg:w-1/3 xl:w-1/3">
        <div class="vx-row">
          <div
            class="vx-col w-full md:w-1/1 lg:w-1/1 xl:w-1/1 p-1"
            v-permission="'dashboard_admin_view'"
          >
            <h5 class="mb-2">Weekly Payments & Invoices</h5>
            <WeeklyConsultancyChart
              v-if="isLoadedSales"
              :weekly-consultancy="weeklyConsultancy"
            />
          </div>
          <div class="vx-col w-1/2 md:w-1/2 xl:w-1/2 p-1">
            <WeeklyTuitionFeesCard :weekly-deposit="weeklyDepositVisaCenter" />
          </div>
          <div class="vx-col w-1/2 md:w-1/2 xl:w-1/2 p-1">
            <WeeklyApplicationCard :weekly-applications="weeklyApplications" />
          </div>
          <!-- <div class="vx-col w-1/3 md:w-1/3 xl:w-1/3 p-1">
            <WeeklyVisaGrantCard :weekly-visa-grants="weeklyVisaGrants" />
          </div> -->
        </div>
      </div>
      <div class="vx-col w-full md:w-1/3 lg:w-1/3 xl:w-1/3">
        <div class="vx-row">
          <div
            class="vx-col w-full md:w-1/1 lg:w-1/1 xl:w-1/1 p-1"
            v-permission="'dashboard_admin_view'"
          >
            <h5 class="mb-2">Monthly Payments & Invoices</h5>
            <MonthlyConsultancyChart
              v-if="isLoadedSales"
              :monthly-consultancy="monthlyConsultancy"
            />
          </div>
          <div class="vx-col w-1/2 md:w-1/2 xl:w-1/2 p-1">
            <MonthlyTuitionFeesCard :monthly-deposit="monthlyDepositVisaCenter" />
          </div>
          <div class="vx-col w-1/2 md:w-1/2 xl:w-1/2 p-1">
            <MonthlyApplicationCard :monthly-applications="monthlyApplications" />
          </div>
          <!-- <div class="vx-col w-1/3 md:w-1/3 xl:w-1/3 p-1">
            <MonthlyVisaGrantCard :monthly-visa-grants="monthlyVisaGrants" />
          </div> -->
        </div>
      </div>
    </div>
    <!-- <RegionTargetProgressChart :region-targets="regionTargets" :is-loaded-sales="isLoadedSales" v-if="isLoadedSales"/> -->
  </div>
</template>
<script>
import VueApexCharts from "vue-apexcharts";
import ConsultancyCard from "./statistics/ConsultancyCard.vue";
import ApplicationsCard from "./statistics/ApplicationsCard.vue";
import LeadsCard from "./statistics/LeadsCard.vue";
import QRVisitedCard from "./statistics/QRVisitedCard.vue";
import AttendanceDailySummaryCard from "./statistics/AttendanceDailySummaryCard.vue";
import PunctualUsersCard from "./statistics/PunctualUsersCard.vue";
import LateUsersCard from "./statistics/LateUsersCard.vue";
import AbsentUsersCard from "./statistics/AbsentUsersCard.vue";
import ConsultancyChart from "./statistics/ConsultancyChart.vue";
import TopUniversityChart from "./statistics/TopUniversityChart.vue";
import TodayOfficeActivityCard from "./statistics/TodayOfficeActivityCard.vue";
import WeeklyOfficeActivityCard from "./statistics/WeeklyOfficeActivityCard.vue";
import MonthlyOfficeActivityCard from "./statistics/MonthlyOfficeActivityCard.vue";
import TodayConsultancyChart from "./statistics/TodayConsultancyChart.vue";
import WeeklyConsultancyChart from "./statistics/WeeklyConsultancyChart.vue";
import DailyTuitionFeesCard from "./statistics/DailyTuitionFeesCard.vue";
import DailyVisaGrantCard from "./statistics/DailyVisaGrantCard.vue";
import DailyApplicationCard from "./statistics/DailyApplicationCard.vue";

import WeeklyTuitionFeesCard from "./statistics/WeeklyTuitionFeesCard.vue";
import WeeklyVisaGrantCard from "./statistics/WeeklyVisaGrantCard.vue";
import WeeklyApplicationCard from "./statistics/WeeklyApplicationCard.vue";

import MonthlyTuitionFeesCard from "./statistics/MonthlyTuitionFeesCard.vue";
import MonthlyVisaGrantCard from "./statistics/MonthlyVisaGrantCard.vue";
import MonthlyApplicationCard from "./statistics/MonthlyApplicationCard.vue";
import MonthlyConsultancyChart from "./statistics/MonthlyConsultancyChart.vue";

// import RegionTargetProgressChart from './statistics/RegionTargetProgressChart.vue'
import StatisticsCardLine from "@/components/statistics-cards/StatisticsCardLine.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";

export default {
  components: {
    LeadsCard,
    QRVisitedCard,
    VueApexCharts,
    ConsultancyCard,
    ApplicationsCard,
    StatisticsCardLine,
    PunctualUsersCard,
    LateUsersCard,
    TodayConsultancyChart,
    AbsentUsersCard,
    ConsultancyChart,
    TopUniversityChart,
    VuePerfectScrollbar,
    TodayOfficeActivityCard,
    WeeklyOfficeActivityCard,
    MonthlyOfficeActivityCard,
    WeeklyConsultancyChart,
    DailyTuitionFeesCard,
    DailyVisaGrantCard,
    DailyApplicationCard,
    WeeklyTuitionFeesCard,
    WeeklyVisaGrantCard,
    WeeklyApplicationCard,
    MonthlyTuitionFeesCard,
    MonthlyVisaGrantCard,
    MonthlyApplicationCard,
    MonthlyConsultancyChart,
    // RegionTargetProgressChart,
    AttendanceDailySummaryCard,
  },
  data: () => ({
    user: JSON.parse(localStorage.getItem("admin_user")),
    // targetMonths,
    isLoadedSales: false,
    settings: {
      maxScrollbarLength: 60,
      wheelSpeed: 0.7,
    },
    salesLine: {},
    topUniversities: {},

    role: null,
    punctualUsers: null,
    absentUsers: null,
    lateUsers: null,
    // daily
    dailyApplications: 0,
    dailyDepositVisaCenter: 0,
    dailyVisaGrants: 0,
    dailyConsultancy: {},
    dailyLeads: [],
    weeklyLeads: [],
    monthlyLeads: [],
    regionTargets: [],
    // weekly
    weeklyApplications: 0,
    weeklyDepositVisaCenter: 0,
    weeklyVisaGrants: 0,
    weeklyConsultancy: null,
    // monthly
    monthlyApplications: 0,
    monthlyDepositVisaCenter: 0,
    monthlyVisaGrants: 0,
    monthlyConsultancy: null,
    data: {},
  }),
  created() {
    this.role = JSON.parse(localStorage.getItem("roles"))[0];
    this.getStatiticsData();
  },
  mounted() {},
  methods: {
    getStatiticsData() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.dashboard.statistics"))
        .then((resp) => {
          const respData = resp.data;
          console.log("titless", respData.application_top_universities_titles);
          console.log("ranks", respData);
          this.data = respData;
          this.isLoadedSales = true;
          this.salesLine.categories = respData.consultancyYears;
          console.log("thiss", this.salesLine.categories);

          this.salesLine.series = [
            {
              name: "Consultancy",
              data: respData.consultancyTotal,
            },
          ];
          console.log("thiss", this.salesLine.series);

          // Daily Attendance Stats

          this.punctualUsers = respData.punctual_users;
          this.absentUsers = respData.absent_users;
          this.lateUsers = respData.late_users;
          this.punctualUsers = respData.punctual_users;

          // Daily stats
          this.dailyLeads = respData.daily_leads;
          this.dailyApplications = respData.daily_applications;
          this.dailyVisaGrants = respData.daily_vsia_grants;
          this.dailyDepositVisaCenter = respData.daily_deposit_visacenter;
          this.dailyConsultancy = {
            series: [
              {
                name: "Consultancy",
                data: respData.daily_consultancy,
              },
            ],
          };

          this.weeklyLeads = respData.weekly_leads;
          this.weeklyApplications = respData.weekly_applications;
          this.weeklyVisaGrants = respData.weekly_vsia_grants;
          this.weeklyDepositVisaCenter = respData.weekly_deposit_visacenter;
          this.weeklyConsultancy = {
            series: [
              {
                name: "Consultancy",
                data: respData.weekly_consultancy,
              },
            ],
          };

          // Monthly stats
          this.monthlyLeads = respData.monthly_leads;
          this.monthlyApplications = respData.monthly_applications;
          this.monthlyVisaGrants = respData.monthly_vsia_grants;
          this.monthlyDepositVisaCenter = respData.monthly_deposit_visacenter;
          this.monthlyConsultancy = {
            series: [
              {
                name: "Consultancy",
                data: respData.monthly_consultancy,
              },
            ],
          };
          // this.regionTargets = respData.regions_targets

          // top university
          this.topUniversities.series = [
            {
              name: "Universities",
              data: respData.application_top_universities_ranks,
            },
          ];
          this.topUniversities.chartOptions.xaxis.categories =
            respData.application_top_universities_titles;
        })
        .catch((err) => {})
        .finally(() => {
          this.$vs.loading.close();
        });
    },
  },
};
</script>

<style lang="scss">
.card-link {
  color: #333 !important;
}
.attendance-users {
  height: 260px;
}
.vs-list--item {
  background: #fff;
}
</style>
