<template>
    <div id="ag-grid-demo">
        <filters
            title="Office Utilities Filters"
            v-on:filter-change="filterUpdate"
            :banks="banks"
            v-on:filter-reset="resetColFilters"
        />
        <edit-utilitiy-dialog
            :banks="banks"
            v-permission="'office_utilities_edit'"
            :isOfficeUtilityEditActive="isOfficeUtilityEditActive"
            :editOfficeUtility="editOfficeUtility"
            v-on:close="closeEditOfficeUtility()"
            v-on:office-utilities-saved="officeUtilities()"
        />
        <div class="vx-row">
            <div class="vx-col md:w-2/2 sm:w-3/2 justify-end text-left mt-4">
                <add-utilitiy-dialog
                    v-permission="'office_utilities_add'"
                    :banks="banks"
                    v-on:office-utilities-saved="officeUtilities()"
                />
            </div>
        </div>

        <vx-card class="mt-3" v-permission="'office_utilities_view'">
            <div class="flex flex-wrap justify-between items-center">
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
                                    office_utilities.length -
                                        currentPage * paginationPageSize >
                                    0
                                        ? currentPage * paginationPageSize
                                        : office_utilities.length
                                }}

                                of {{ office_utilities.length }}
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
                    <vs-input
                        class="mb-4 md:mb-0 mr-4"
                        v-model="searchQuery"
                        @input="updateSearchQuery"
                        placeholder="Search..."
                    />
                    <export-excel
                        :data="office_utilities"
                        :header-val="headerVal"
                        :header-title="headerTitle"
                    />
                </div>
            </div>

            <ag-grid-vue
                ref="agGridTable"
                :components="components"
                :gridOptions="gridOptions"
                class="ag-theme-material w-100 my-4 ag-grid-table"
                :columnDefs="columnDefs"
                :defaultColDef="defaultColDef"
                :rowData="office_utilities"
                colResizeDefault="shift"
                :animateRows="true"
                rowSelection="multiple"
                :pagination="true"
                :paginationPageSize="paginationPageSize"
                :suppressPaginationPanel="true"
            ></ag-grid-vue>

            <vs-pagination :total="totalPages" v-model="currentPage" />
        </vx-card>
        <not-authorized
            v-permission:unless="'office_utilities_view'"
        ></not-authorized>
    </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import CellRendererActions from "./cell-renderer/CellRendererActions";
import ExportExcel from "../ExportExcel";
import AddUtilitiyDialog from "./dialogs/AddUtilitiyDialog";
import Filters from "./Filters.vue";
import EditUtilitiyDialog from "./dialogs/EditUtilitiyDialog.vue";

export default {
    components: {
        AgGridVue,
        CellRendererActions,
        ExportExcel,
        AddUtilitiyDialog,
        flatPickr,
        Filters,
        EditUtilitiyDialog
    },
    data() {
        return {
            isOfficeUtilityEditActive: false,
            editOfficeUtility: null,
            headerTitle: [
                "ID",
                "Utility Name",
                "Amount",
                "Region",
                "Payment Mode Type",
                "Bank",
                "Date",
                "Created At"
            ],
            headerVal: [
                "id",
                "utility_name",
                "amount",
                "province.name",
                "payment_mode",
                "bank",
                "date",
                "created_at"
            ],
            office_utilities: [],
            banks: [],
            date: null,
            searchQuery: "",
            gridOptions: {
                rowHeight: 40,
                headerHeight: 40,
                onGridReady(params) {
                    this.gridApi = params.api;
                    this.gridColumnApi = params.columnApi;
                    params.api.sizeColumnsToFit();
                }
            },
            filter: {},
            gridApi: null,
            defaultColDef: {
                sortable: true,
                resizable: true,
                suppressMenu: true
            },
            columnDefs: [
                { headerName: "ID", field: "id", width: 90 },
                {
                    headerName: "Utility",
                    field: "utility.title",
                    width: 200
                },
                { headerName: "Amount", field: "amount", width: 120 },
                { headerName: "Region", field: "province.name", width: 120 },
                {
                    headerName: "Payment Mode Type",
                    field: "payment_mode",
                    width: 180
                },
                { headerName: "Bank", field: "bank.title", width: 220 },
                { headerName: "Date", field: "date", width: 150 },
                { headerName: "Created At", field: "created_at", width: 150 },
                {
                    headerName: "Actions",
                    field: "actions",
                    width: 100,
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
    methods: {
        filterUpdate(filterQuery) {
            this.filter = Object.assign({
                ...filterQuery
            });
            this.officeUtilities();
        },
        officeUtilities() {
            this.$vs.loading({
                scale: 0.9
            });

            let queryString = this.$helpers.convertObjectToQueryString(
                this.filter
            );
            axios
                .get("/api/admin/office-utilities?" + queryString)
                .then(response => {
                    this.office_utilities = response.data;
                    this.$vs.loading.close();
                })
                .catch(err => {
                    this.$vs.loading.close();
                });
        },
        fetchBanks() {
            axios
                .get(route("admin.banks.index"))
                .then(resp => {
                    this.banks = resp.data;
                })
                .catch(error => {
                    this.ToasterFailed(error.response.data.message);
                })
                .finally(() => {
                });
        },
        closeEditOfficeUtility() {
            this.isOfficeUtilityEditActive = false;
        },
        updateSearchQuery(val) {
            this.gridApi.setQuickFilter(val);
        },
        resetColFilters() {
            this.gridApi.onFilterChanged();
            this.filter = {};
            this.officeUtilities();
        }
    },
    mounted() {
        this.gridApi = this.gridOptions.api;
        this.officeUtilities();
        this.fetchBanks();
        this.$root.$on("edit-office-utility", obj => {
            this.isOfficeUtilityEditActive = true;
            this.editOfficeUtility = obj;
        });
    }
};
</script>

