<template>
    <div id="ag-grid-demo">
        <vx-card
            v-permission="'courses_expired_display'"
            ref="filterCard"
            title="Filters"
            class="user-list-filters mb-4"
            actionButtons
            @refresh="resetColFilters"
            @remove="resetColFilters"
        >
            <div class="vx-row">
                <div class="vx-col md:w-1/4 sm:w-1/2 w-full">
                    <vs-select
                        v-model="countryFilter"
                        class="w-full select-large"
                        label="Select Country"
                        placeholder="Select Country"
                        autocomplete
                    >
                        <vs-select-item
                            :key="index"
                            :value="item.name"
                            :text="item.name"
                            v-for="(item, index) in countries"
                            class="w-full"
                        />
                    </vs-select>
                </div>

                <div class="vx-col md:w-1/4 sm:w-1/2 w-full mt-6">
                    <vs-button @click="resetColFilters()">Reset</vs-button>
                </div>
            </div>
        </vx-card>

        <vx-card v-permission="'courses_expired_display'">
            <!-- TABLE ACTION ROW -->
            <div class="flex flex-wrap justify-between items-center">
                <!-- ITEMS PER PAGE -->
                <div class="mb-4 md:mb-0 mr-4 ag-grid-table-actions-left">
                    <vs-dropdown vs-trigger-click class="cursor-pointer">
                        <div
                            class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
                        >
                            <span class="mr-2">
                                {{
                                    currentPage * paginationPageSize -
                                        (paginationPageSize - 1)
                                }}
                                -
                                {{
                                    courses.length -
                                        currentPage * paginationPageSize >
                                    0
                                        ? currentPage * paginationPageSize
                                        : courses.length
                                }}
                                of {{ courses.length }}
                            </span>
                            <feather-icon
                                icon="ChevronDownIcon"
                                svgClasses="h-4 w-4"
                            />
                        </div>
                        <vs-dropdown-menu>
                            <vs-dropdown-item
                                @click="gridApi.paginationSetPageSize(10)"
                            >
                                <span>10</span>
                            </vs-dropdown-item>
                            <vs-dropdown-item
                                @click="gridApi.paginationSetPageSize(20)"
                            >
                                <span>20</span>
                            </vs-dropdown-item>
                            <vs-dropdown-item
                                @click="gridApi.paginationSetPageSize(25)"
                            >
                                <span>25</span>
                            </vs-dropdown-item>
                            <vs-dropdown-item
                                @click="gridApi.paginationSetPageSize(30)"
                            >
                                <span>30</span>
                            </vs-dropdown-item>
                        </vs-dropdown-menu>
                    </vs-dropdown>
                </div>

                <!-- TABLE ACTION COL-2: SEARCH & EXPORT AS CSV -->
                <div
                    class="flex flex-wrap items-center justify-between ag-grid-table-actions-right"
                >
                    <courses-next-date-dialogue
                        v-on:datechanged="fetchExpiredCourses"
                        type="expired_list"
                    ></courses-next-date-dialogue>

                    <vs-input
                        class="mb-4 md:mb-0 mr-4"
                        v-model="searchQuery"
                        @input="updateSearchQuery"
                        placeholder="Search..."
                    />
                    <export-excel
                        :data="courses"
                        :header-val="headerVal"
                        :header-title="headerTitle"
                    />
                    <!-- CoursesNextDateDialogue -->
                </div>
            </div>
            <ag-grid-vue
                ref="agGridTable"
                :components="components"
                :gridOptions="gridOptions"
                class="ag-theme-material w-100 my-4 ag-grid-table"
                :columnDefs="columnDefs"
                :defaultColDef="defaultColDef"
                :rowData="courses"
                colResizeDefault="shift"
                :animateRows="true"
                :rowSelection="rowSelection"
                :pagination="true"
                :paginationPageSize="paginationPageSize"
                :suppressPaginationPanel="true"
            ></ag-grid-vue>
            <vs-pagination :total="totalPages" v-model="currentPage" />
        </vx-card>
           <not-authorized v-permission:unless="'courses_expired_display'"></not-authorized>
    </div>
</template>

<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import vSelect from "vue-select";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../ExportExcel";
import CellRendererActions from "./cell-renderer/CellRendererActions";
import CoursesNextDateDialogue from "./CoursesNextDateDialogue";
export default {
    components: {
        AgGridVue,
        vSelect,
        CellRendererActions,
        ExportExcel,
        CoursesNextDateDialogue
    },
    data() {
        return {
            selectedUniversity: null,
            rowSelection: null,
            headerTitle: [
                "Country",
                "Course Title",
                "University",
                "Qualification",
                "Next Starting",
                "National Rank"
            ],
            headerVal: [
                "country.name",
                "title",
                "university.title",
                "qualification",
                "start_date",
                "national_rank"
            ],
            countryFilter: { label: "All", value: "all" },
            courses: [],
            countries: [],
            universities: [],
            searchQuery: "",
            gridOptions: {
                rowHeight: 40,
                headerHeight: 35,
                onGridReady(params) {
                    this.gridApi = params.api;
                    this.gridColumnApi = params.columnApi;
                    params.api.sizeColumnsToFit();
                }
            },
            gridApi: null,
            activePrompt: false,
            defaultColDef: {
                sortable: true,
                resizable: true,
                suppressMenu: true
            },
            columnDefs: [
                { headerName: "Country", field: "country.name" },
                { headerName: "Title", field: "title" },
                { headerName: "University", field: "university.title" },
                { headerName: "Qualification", field: "qualification" },
                { headerName: "Next Starting", field: "start_date" },
                { headerName: "National Rank", field: "national_rank" },
                {
                    headerName: "Actions",
                    field: "actions",
                    cellRendererFramework: Vue.extend(CellRendererActions)
                }
            ],
            components: {
                CellRendererActions
            }
        };
    },
    computed: {
        paginationPageSize() {
            if (this.gridApi) return this.gridApi.paginationGetPageSize();
            else return 10;
        },
        totalPages() {
            if (this.gridApi) return this.gridApi.paginationGetTotalPages();
            else return 0;
        },
        currentPage: {
            get() {
                if (this.gridApi)
                    return this.gridApi.paginationGetCurrentPage() + 1;
                else return 1;
            },
            set(val) {
                this.gridApi.paginationGoToPage(val - 1);
            }
        }
    },
    beforeMount() {
        this.rowSelection = "multiple";
        this.fetchExpiredCourses();
    },
    watch: {
        countryFilter(name) {
            this.setColumnFilter("country.name", name);
        }
    },
    methods: {
        fetchExpiredCourses() {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .get(route("admin.courses.expired"), {
                    params: {
                        university: this.$route.params.university
                    }
                })
                .then(response => {
                    this.courses = response.data.courses;
                    this.countries = response.data.countries;
                    this.$vs.loading.close();
                });
        },

        updateSearchQuery(val) {
            this.gridApi.setQuickFilter(val);
        },
        renameKeys(obj, newKeys) {
            const keyValues = Object.keys(obj).map(key => {
                const newKey = newKeys[key] || key;
                return { [newKey]: obj[key] };
            });
            return Object.assign({}, ...keyValues);
        },
        setColumnFilter(column, val) {
            const filter = this.gridApi.getFilterInstance(column);
            let modelObj = null;

            if (val !== "all" || val != "") {
                modelObj = { type: "equals", filter: val };
            }

            filter.setModel(modelObj);
            this.gridApi.onFilterChanged();
        },
        resetColFilters() {
            this.gridApi.setFilterModel(null);
            this.gridApi.onFilterChanged();
            this.$refs.filterCard.removeRefreshAnimation();
        }
    },
    mounted() {
        this.gridApi = this.gridOptions.api;
       
    }
};
</script>
