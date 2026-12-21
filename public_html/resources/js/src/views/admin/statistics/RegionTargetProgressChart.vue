<template>
    <div>
        <div class="vx-row" v-for="(targetYear, year) in regionTargets">
            <div
            class="vx-col w-full md:w-1/1 mb-base">
                <h3>{{ year }} Targets</h3>
            </div>
            <div
                class="vx-col w-full md:w-1/3 lg:w-1/3 xl:w-1/3 mb-base"
                v-for="(regionTarget, index) in targetYear"
                :key="index"
            >
                <vx-card
                    :title="`${regionTarget.province.name} ${regionTarget.title} Target From ${regionTarget.start_month} To ${regionTarget.end_month}`"
                >
                    <div slot="no-body">
                        <div class="vx-row text-center">
                            <!-- Open Tickets Heading -->
                            <div
                                class="vx-col w-full lg:w-1/5 md:w-full sm:w-1/5 flex flex-col justify-between mb-4 lg:order-first md:order-last sm:order-first order-last"
                            >
                                <div
                                    class="lg:ml-6 lg:mt-6 md:mt-0 md:ml-0 sm:ml-6 sm:mt-6"
                                >
                                    <h1 class="font-bold text-5xl">
                                        {{ regionTarget.user_target }}
                                    </h1>
                                    <small>Leads</small>
                                </div>
                            </div>

                            <!-- Chart -->
                            <div
                                class="vx-col w-full lg:w-4/5 md:w-full sm:w-4/5 justify-center mx-auto lg:mt-0 md:mt-6 sm:mt-0 mt-6"
                            >
                                <vue-apex-charts
                                    type="radialBar"
                                    height="385"
                                    :options="
                                        supportTrackerRadialBar.chartOptions
                                    "
                                    :series="[regionTarget.regionRatio]"
                                />
                            </div>
                        </div>

                        <!-- Support Tracker Meta Data -->
                        <div
                            class="flex flex-row justify-between px-8 pb-4 mt-2"
                        >
                            <p
                                v-for="(val, key) in regionTarget.chartMeta"
                                :key="key"
                                class="text-center"
                            >
                                <span class="block">{{ key }}</span>
                                <span class="text-2xl font-semibold">{{
                                    val
                                }}</span>
                            </p>
                        </div>
                    </div>
                </vx-card>
            </div>
        </div>
    </div>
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
        regionTargets: {
            type: Object,
            default: [],
        },
    },
    mounted() {
        console.log(this.regionTargets);
    },
    data() {
        return {
            regionProgress: {
                analyticsData: {
                    meta: {
                        "Visa Grant": 1,
                        "Deposit Tuition Fees": 2,
                        "Visa Application Submit": 3,
                    },
                },
                series: [],
            },
            supportTrackerRadialBar: {
                chartOptions: {
                    plotOptions: {
                        radialBar: {
                            size: 158,
                            offsetY: -30,
                            startAngle: -150,
                            endAngle: 150,
                            hollow: {
                                size: "65%",
                            },
                            track: {
                                background: "rgba(0,0,0,0)",
                                strokeWidth: "100%",
                            },
                            dataLabels: {
                                value: {
                                    offsetY: 30,
                                    color: "#99a2ac",
                                    fontSize: "2rem",
                                },
                            },
                        },
                    },
                    colors: ["#EA5455"],
                    fill: {
                        type: "gradient",
                        gradient: {
                            // enabled: true,
                            shade: "dark",
                            type: "horizontal",
                            shadeIntensity: 0.5,
                            gradientToColors: ["#7367F0"],
                            inverseColors: true,
                            opacityFrom: 1,
                            opacityTo: 1,
                            stops: [0, 100],
                        },
                    },
                    stroke: {
                        dashArray: 8,
                    },
                    chart: {
                        sparkline: {},
                    },
                    labels: ["Completion"],
                },
            },
        };
    },
};
</script>
