<template>
    <vx-card title="Top 20 Universities" class="mb-base">
        <div slot="no-body" class="p-6 pb-0">
            <vue-apex-charts
                v-if="isLoadedSales"
                type="bar"
                height="300"
                :options="chartOptions"
                :series="topUniversities.series"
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
    data() {
        // console.log("propss",topUniversities.series);
        return {

            chartOptions: {
                colors: ["#7367F0", "#28C76F", "#EA5455", "#FF9F43", "#1E1E1E"],
                plotOptions: {
                    bar: {
                        horizontal: true,
                        dataLabels: {
                        position: 'top',
                    // textAnchor:'start',

                        }
                    },
                },
                dataLabels: {
                    enabled: false,
                    style: {
                        colors: ['red']
                    },
                    offsetX:30
                    // position: 'top',
                    // textAnchor:'start',
                    // background: {
                    //         // enabled: true,
                    //         foreColor: 'red',
                    //         // margin:40
                    //     },
                    //     formatter(val){
                    //         return val
                    //     },
                    },
                xaxis: {
                   
                    categories: ["Curtin",
                    "LaTrobe", 
                    "Wollongong", 
                    "Deakin", 
                    "Coventry", 
                    "Derby", 
                    "Edith Cowan", 
                    "Western Sydney", 
                    "Hertfordshire", 
                    "Central Queensland CQU", 
                    "Flinders", 
                    "London South Bank", 
                    "Kingston London", 
                    "Glasgow Caledonian", 
                    "Northampton", 
                    "Heriot Watt", 
                    "Middlesex London", 
                    "The of Wollongong College", 
                    "Murdoch","Birmingham City"],
                   
                    
                },
             
            },
        };
    },
    mounted () {
        if(this.isLoadedSales){
            this.chartOptions.xaxis.categories = this.topUniversities.chartOptions.xaxis.categories;
        }
    },
    props: {
        isLoadedSales: {
            type: Boolean,
        },
        topUniversities: {
            type: Object,
            default: {},
        },
    },
};
</script>
