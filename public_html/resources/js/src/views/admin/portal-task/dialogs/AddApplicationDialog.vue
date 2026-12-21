<template>
  <div>
    <vs-button
      color="primary"
      icon-pack="feather"
      icon="icon-plus"
      icon-after
      @click="activePrompt = true"
      >ADD NEW TASK</vs-button
    >
    <vs-popup title="CREATING NEW TASK" :active.sync="activePrompt">
      <!-- <form-wizard
                ref="formWizard"
                color="rgba(var(--vs-primary), 1)"
                error-color="rgba(var(--vs-danger), 1)"
                :title="null"
                :subtitle="null"
                step-size="sm"
            > -->
      <!-- <tab-content title="Step 1" :before-change="validateStep1"> -->
      <ValidationObserver ref="form1">
        <form>
          <!-- <div class="vx-row">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                     <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Select Student"
                                        rules="required"
                                    >
                                     <v-select
                                            v-model="application.enquiry_id"
                                            class="w-full"
                                            placeholder="Type here to search student"
                                            label-placeholder="Type here to search student"
                                            :clearable="false"
                                            :options="enquiries"
                                            @input="enquirySelect"
                                            :reduce="enquiry => enquiry.id"
                                            @search="fetchOptions"
                                            :filterable="false"
                                        >
                                        <template slot="no-options">
                                          type to search leads..
                                        </template>
                                            <template #option="{ id, name }">
                                                {{ name }} {{ id }}
                                            </template>
                                            <template #selected-option="{ id, name }">
                                              {{ name }} {{ id }}
                                            </template>
                                        </v-select> 
                                        <span class="text-danger text-sm">{{
                                            errors[0]
                                        }}</span>
                                    </ValidationProvider> 
                                </div>
                            </div> -->
          <!-- <div class="vx-row">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Uni ID"
                                        vid="external_uni_id"
                                    >
                                        <vs-input
                                            v-model="
                                                application.external_uni_id
                                            "
                                            class="w-full"
                                            label-placeholder="Uni ID"
                                            name="external_uni_id"
                                        />
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                            </div> -->
          <!-- <div class="vx-row">
                                <div class="vx-col sm:w-1/1 w-full">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Agent Details"
                                        vid="agent_details"
                                    >
                                        <vs-input
                                            v-model="application.agent_details"
                                            class="w-full"
                                            label-placeholder="Agent Details"
                                            name="agent_details"
                                        />
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                            </div> -->
          <!-- <div class="vx-row">
                                <div class="vx-col sm:w-1/1 w-full">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Program Study"
                                        vid="program_study"
                                        rules="required"
                                    >
                                        <vs-input
                                            v-model="application.program_study"
                                            class="w-full"
                                            label-placeholder="Program Study"
                                            name="program_study"
                                        />
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                            </div> -->
          <!-- <div class="vx-row">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Program"
                                        rules="required"
                                        vid="program"
                                    >
                                        <vs-select
                                            v-model="application.program"
                                            class="w-full select-large"
                                            placeholder="Select Program"
                                            autocomplete
                                        >
                                            <vs-select-item
                                                v-for="(
                                                    program, index
                                                ) in programs"
                                                :key="index"
                                                :value="program"
                                                :text="program"
                                                class="w-full"
                                            />
                                        </vs-select>
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                            </div> -->
          <!-- <div class="vx-row">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <vs-select
                                        v-model="application.pathways"
                                        class="w-full select-large"
                                        placeholder="Select Pathways"
                                        autocomplete
                                    >
                                        <vs-select-item
                                            value=""
                                            text="Select Pathways"
                                            class="w-full"
                                        />
                                        <vs-select-item
                                            v-for="(pahtway, index) in pathways"
                                            :key="index"
                                            :value="pahtway"
                                            :text="pahtway"
                                            class="w-full"
                                        />
                                    </vs-select>
                                </div>
                            </div> -->

          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Counselor"
                rules="required"
                vid="Counselor"
              >
                <vs-select
                  v-model="application.counselor_id"
                  class="w-full select-large"
                  placeholder="Select Counselor"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(counselor, index) in counselors"
                    :key="index"
                    :value="counselor.name"
                    :text="counselor.name"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <!-- <div class="vx-row">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Category"
                                        rules="required"
                                        vid="Category"
                                    >
                                        <vs-select
                                        v-model="application.tCategory"
                                            class="w-full select-large"
                                            placeholder="Select Category"
                                            autocomplete
                                        >
                                            <vs-select-item
                                                value="Project"
                                                text="Project"
                                                class="w-full"
                                            />
                                            <vs-select-item
                                                value="Task"
                                                text="Task"
                                                class="w-full"
                                            />
                                        </vs-select>
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                            </div> -->
          <!-- <div class="vx-row" v-if="application.tCategory == 'Project'">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Project Title"
                                        rules="required"
                                        vid="Project Title"
                                    >
                                         <vs-input
                                            v-model="application.navigation"
                                            class="w-full"
                                            label-placeholder="Project Title"
                                            name="navigation"
                                        />
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                            </div> -->
          <!-- <div class="vx-row">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Select Country"
                                        rules="required"
                                    >
                                        <vs-select
                                            v-model="application.country_id"
                                            class="w-full select-large"
                                            placeholder="Select Country"
                                            autocomplete
                                        >
                                            <vs-select-item
                                                v-for="(
                                                    item, index
                                                ) in countries"
                                                :key="index"
                                                :value="item.id"
                                                :text="item.name"
                                                class="w-full"
                                            />
                                        </vs-select>
                                        <span class="text-danger text-sm">{{
                                            errors[0]
                                        }}</span>
                                    </ValidationProvider>
                                </div>
                            </div> -->
          <!-- <div class="vx-row" v-if="application.tCategory == 'Task'"> 
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Navigation"
                                        rules="required"
                                        vid="Navigation"
                                    >
                                        <vs-select
                                            v-model="application.navigation"
                                            class="w-full select-large"
                                            placeholder="Select Navigation"
                                            autocomplete
                                        >
                                            <vs-select-item
                                                v-for="(
                                                    item, index
                                                ) in navigations"
                                                :key="index"
                                                :value="item"
                                                :text="item"
                                                class="w-full"
                                            />
                                        </vs-select>
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                            </div> -->
          <!-- <div class="vx-row" v-if="application.navigation == 'Other'">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Task Title"
                                        rules="required"
                                        vid="Task Title"
                                    >
                                         <vs-input
                                            v-model="application.task_title"
                                            class="w-full"
                                            label-placeholder="Task Title"
                                            name="task_title"
                                        />
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                            </div> -->
          <!-- <div class="vx-row" v-if="application.tCategory == 'Task' || application.tCategory == 'Project' ">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Description"
                                        rules="required"
                                        vid="Description"
                                    >
                                         <vs-input
                                            v-model="application.task_details"
                                            class="w-full"
                                            label-placeholder="Description"
                                            name="task_details"
                                        />
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                            </div> -->

          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Program"
                rules="required"
                vid="program"
              >
                <vs-select
                  v-model="application.program"
                  class="w-full select-large"
                  placeholder="Select Program"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(program, index) in programs"
                    :key="index"
                    :value="program"
                    :text="program"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <vs-select
                v-model="application.pathways"
                class="w-full select-large"
                placeholder="Select Pathways"
                autocomplete
              >
                <vs-select-item value="" text="Select Pathways" class="w-full" />
                <vs-select-item
                  v-for="(pahtway, index) in pathways"
                  :key="index"
                  :value="pahtway"
                  :text="pahtway"
                  class="w-full"
                />
              </vs-select>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Description"
                rules="required"
                vid="Description"
              >
                <vs-input
                  v-model="application.task_details"
                  class="w-full"
                  label-placeholder="Description"
                  name="task_details"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Start Date"
                rules="required"
                vid="Start Date"
              >
                <label>Start Date</label>
                <vs-input
                  v-model="application.start_date"
                  class="w-full"
                  name="start_date"
                  type="date"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="End Date"
                rules="required"
                vid="End Date"
              >
                <label>End Date</label>
                <vs-input
                  v-model="application.end_date"
                  class="w-full"
                  name="end_date"
                  type="date"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <!-- <div class="vx-row">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Select Country"
                                        rules="required"
                                    >
                                        <vs-select
                                            v-model="application.country_id"
                                            class="w-full select-large"
                                            placeholder="Select Country"
                                            autocomplete
                                        >
                                            <vs-select-item
                                                v-for="(
                                                    item, index
                                                ) in countries"
                                                :key="index"
                                                :value="item.id"
                                                :text="item.name"
                                                class="w-full"
                                            />
                                        </vs-select>
                                        <span class="text-danger text-sm">{{
                                            errors[0]
                                        }}</span>
                                    </ValidationProvider>
                                </div>
                            </div> -->
          <!-- <div class="vx-row">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Select University"
                                        rules="required"
                                    >
                                        <vs-select
                                            v-model="application.university_id"
                                            class="w-full select-large"
                                            placeholder="Select University"
                                            autocomplete
                                        >
                                            <vs-select-item
                                                v-for="(
                                                    university, index
                                                ) in universities"
                                                :key="index"
                                                :value="university.id"
                                                :text="university.title"
                                                class="w-full"
                                            />
                                        </vs-select>
                                        <span class="text-danger text-sm">{{
                                            errors[0]
                                        }}</span>
                                    </ValidationProvider>
                                </div>
                            </div> -->

          <!-- <div class="vx-row">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Date"
                                        rules="required"
                                        vid="date"
                                    >
                                        <flat-pickr
                                            v-model="application.date"
                                            class="w-full"
                                            label="Date"
                                            placeholder="Date"
                                        />
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                            </div> -->
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Piority"
                rules="required"
                vid="piority"
              >
                <vs-select
                  v-model="application.piority"
                  class="w-full select-large"
                  placeholder="Select Piority"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(piority, index) in piorities"
                    :key="index"
                    :value="piority"
                    :text="piority"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>

          <!-- <div class="vx-row">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Region"
                                        rules="required"
                                        vid="province_id"
                                    >
                                        <vs-select
                                            v-model="application.province_id"
                                            class="w-full select-large"
                                            placeholder="Select Region"
                                            autocomplete
                                        >
                                            <vs-select-item
                                                v-for="(
                                                    province, index
                                                ) in provinces"
                                                :key="index"
                                                :value="province.id"
                                                :text="province.name"
                                                class="w-full"
                                            />
                                        </vs-select>
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                            </div> -->
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="AddTask()"
                  >Add Task</vs-button
                >
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
      <!-- </tab-content> -->

      <!-- tab 2 content -->
      <!-- <tab-content
                    title="Step 2"
                    class="mb-5"
                    :before-change="validateStep2"
                >
                    <ValidationObserver ref="form2">
                        <form data-vv-scope="step-2">
                            <div class="vx-row">
                                <div class="vx-col md:w-1/2 w-full">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="First Name"
                                        vid="first_name"
                                        rules="required|max:50"
                                    >
                                        <vs-input
                                            v-model="enquiry.first_name"
                                            class="w-full mt-4"
                                            label="First Name"
                                            name="first_name"
                                        />
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                                <div class="vx-col md:w-1/2 w-full">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Sur Name"
                                        vid="sur_name"
                                        rules="required|max:50"
                                    >
                                        <vs-input
                                            v-model="enquiry.last_name"
                                            class="w-full mt-4"
                                            label="Sur Name"
                                            name="sur_name"
                                        />
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                                <div class="vx-col md:w-1/2 w-full">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Email Address"
                                        vid="email"
                                        rules="required|email"
                                    >
                                        <vs-input
                                            v-model="enquiry.email"
                                            class="w-full mt-4"
                                            label="Email Address"
                                            type="email"
                                            name="email"
                                        />
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>

                                <div class="vx-col md:w-1/2 w-full">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Mobile Number"
                                        vid="mobile"
                                        rules="numeric|max:15"
                                    >
                                        <vs-input
                                            v-model="enquiry.mobile_number"
                                            class="w-full mt-4"
                                            label="Mobile Number"
                                            type="number"
                                            name="mobile"
                                        />
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>

                                <div class="vx-col md:w-1/1 w-full">
                                    <ValidationProvider
                                        v-slot="{ errors }"
                                        name="Travel HistoryAddress"
                                        vid="address"
                                    >
                                        <vs-textarea
                                            v-model="enquiry.address"
                                            rows="4"
                                            class="w-full mt-4"
                                            label="Address"
                                            type="text"
                                            name="address"
                                        />
                                        <span class="text-danger text-sm">
                                            {{ errors[0] }}
                                        </span>
                                    </ValidationProvider>
                                </div>
                            </div>
                        </form>
                        <file-manager v-if="fileManager" :settings="settings" />
                    </ValidationObserver>
                </tab-content> -->
      <!-- </form-wizard> -->
    </vs-popup>
  </div>
</template>
<script>
import debounce from "lodash/debounce";
import vSelect from "vue-select";
import { FormWizard, TabContent } from "vue-form-wizard";
import "vue-form-wizard/dist/vue-form-wizard.min.css";
import flatPickr from "vue-flatpickr-component";
// task.scss does not exist in resources/sass/vuexy/apps — restore this line if the file is added
// import "../../../../../../sass/vuexy/apps/task.scss";
import "flatpickr/dist/flatpickr.css";
import monthSelectPlugin from "flatpickr/dist/plugins/monthSelect/index.js";
import "flatpickr/dist/plugins/monthSelect/style.css";
import { programs } from "../../includes/Programs";
import { pathways } from "../../includes/Pathways";
export default {
  components: {
    vSelect,
    flatPickr,
    FormWizard,
    TabContent,
  },
  data() {
    return {
      fileManager: false,
      activePrompt: false,
      counselors: [],
      operation_managers: [],
      provinces: [],
      piorities: ["Normal", "Urgent", "Most Urgent"],
      programs,
      pathways,
      navigations: [
        "Dashboard",
        "Live Chat",
        "Master Leads",
        "Targets",
        "Visa Center",
        "Applications",
        "Attendance",
        "Human Resources/Payments",
        "Human Resources/Credit Card logs",
        "Human Resources/Office Utilities",
        "Human Resources/Petty Cash",
        "Human Resources/Salary Invoices",
        "Commissions",
        "Central Library",
        "University Courses/UK",
        "University Courses/USA",
        "University Courses/Canada",
        "University Courses/Austrailia",
        "University Courses/Malaysia",
        "University Courses/Germany",
        "University Courses/Ireland",
        "University Courses/Sweden",
        "University Courses/UAE",
        "User Management/Users",
        "User Management/Roles",
        "User Management/Permissions",
        "QR (Visit)/Codes",
        "QR (Visit)/Leads",
        "Extra Resources/Website Traffic",
        "Extra Resources/Backup",
        "Extra Resources/Campaigns",
        "Extra Resources/Categories",
        "Extra Resources/Locations",
        "Extra Resources/Expired Courses",
        "Extra Resources/Deleted Universities",
        "Extra Resources/Home Page",
        "Extra Resources/Blogs/Posts",
        "Extra Resources/Blogs/Posts Tags",
        "SOP",
        "Task Assignment",
        "Other",
      ],
      enquiries: [],
      countries: [],
      universities: [],
      settings: {
        headers: {
          "X-Requested-With": "XMLHttpRequest",
          Authorization: `Bearer ${window.localStorage.getItem("token")}`,
        },
        baseUrl: `${window.location.origin}/file-manager`,
        windowsConfig: 1, // overwrite config
      },
      pickerConfig: {
        plugins: [
          new monthSelectPlugin({
            shorthand: true,
            dateFormat: "m/Y",
          }),
        ],
      },
      application: {
        external_uni_id: "",
        program: "",
        program_study: "",
        operation_manager_id: "",
        intake: "",
        university_id: "",
        country_id: "",
        enquiry_id: "",
        date: "",
        piority: "",
        navigation: "",
        agent_details: "",
        task_details: "",
        province_id: "",
        tCategory: "",
        start_date: "",
        end_date: "",
      },
      enquiry: {
        first_name: null,
        last_name: null,
        mobile_number: null,
        address: null,
        email: null,
      },
    };
  },
  watch: {
    "application.country_id"(newValue, oldValue) {
      this.fetchUniversities();
    },
    activePrompt() {
      if (this.activePrompt === true) {
        this.counselors = this.$store.state.activeCounselors;
        this.$refs.formWizard.reset();
        this.fetchCountries();
        this.fetchUniversities();
        this.operationsManagers(this.counselors);
        this.fetchProvinces();
      }
    },
  },
  methods: {
    fetchOptions(search, loading) {
      if (search.length) {
        loading(true);
        this.searchEnquiries(loading, search, this);
      }
    },
    searchEnquiries: debounce((loading, search, vm) => {
      vm.fetchEnquiries(search);
      loading(false);
    }),
    validateStep1() {
      // return true;
      return new Promise((resolve, reject) => {
        this.$refs.form1.validate().then((result) => {
          if (result) {
            resolve(true);
          } else {
            reject("correct all values");
          }
        });
      });
    },
    validateStep2() {
      return new Promise((resolve, reject) => {
        this.$refs.form2.validate().then((result) => {
          if (result) {
            resolve(true);
          } else {
            reject("correct all values");
          }
        });
      });
    },
    enquirySelect(enquiyrId) {
      const params = {
        leftPath: `applications/${enquiyrId}`,
        leftDisk: "public",
      };
      history.pushState(
        {},
        null,
        `${this.$route.path}?${Object.keys(params)
          .map((key) => {
            return `${encodeURIComponent(key)}=${encodeURIComponent(params[key])}`;
          })
          .join("&")}`
      );

      this.enquiryViewData(enquiyrId);
      this.fileManager = true;
    },
    enquiryViewData(enquiyrId) {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.enquiry.view", [enquiyrId]))
        .then((response) => {
          this.handleEnquiryResponse(response.data);
        })
        .catch((err) => {
          if (err.response.status === 404) {
            this.ToasterFailed("Enquiry not found.");
          }
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    AddTask() {
      this.$vs.loading({
        scale: 0.9,
      });

      const formData = {
        counselor: this.application.counselor_id,
        nav: this.application.navigation,
        task_desc: this.application.task_details,
        priority: this.application.piority,
        category: this.application.tCategory,
        start_date: this.application.start_date,
        end_date: this.application.end_date,
      };
      axios
        .post(`/api/admin/addtask`, formData)
        // .then((result) => result.json)
        .then((response) => {
          console.log("resp", response.data);

          // console.log("respo",response.message)
          if (response.data.status == 200) {
            this.application.counselor_id = "";
            this.application.navigation = "";
            this.application.task_details = "";
            this.application.piority = "";
            this.application.tCategory = "";
            this.start_date = "";
            this.end_date = "";
            this.activePrompt = false;
            this.$refs.form1.reset();
            this.ToasterSuccess(response.data.message);
            this.$emit("application-added");
          } else {
            this.ToasterFailed(response.data.message);
          }

          this.$vs.loading.close();
        })
        .catch((error) => {
          console.log("errot", error.response);
          if (error.response.status === 422) {
            this.$refs.form1.setErrors(error.response.data.message.errors);
            // this.$refs.form2.setErrors(error.message.errors);
          }
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    handleEnquiryResponse(enquiry) {
      this.enquiry.first_name = enquiry.first_name;
      this.enquiry.last_name = enquiry.last_name;
      this.enquiry.mobile_number = enquiry.mobile_number;
      this.enquiry.address = enquiry.address;
      this.enquiry.email = enquiry.email;
    },
    tabActivity(prevtab, nexttab) {
      if (prevtab > nexttab) {
        // goind backward
        this.fileManager = false;
      }
      if (nexttab > prevtab) {
        // goind farward
        this.fileManager = true;
      }
    },
    saveApplication() {
      this.$vs.loading({
        scale: 0.9,
      });
      const formData = {
        application: this.application,
        enquiry: this.enquiry,
      };
      axios
        .post(route("admin.applications.store"), formData)
        .then((response) => {
          if (response.data.status === true) {
            this.activePrompt = false;
            this.$refs.formWizard.reset();
            this.ToasterSuccess(response.data.message);
            this.$emit("application-added");
          } else {
            this.ToasterFailed("Something went wrong.");
          }
        })
        .catch((error) => {
          if (error.response.status === 422) {
            this.$refs.form1.setErrors(error.response.data.errors);
            this.$refs.form2.setErrors(error.response.data.errors);
          }
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchEnquiries(searchQuery) {
      const role = JSON.parse(localStorage.getItem("roles"))[0];
      let userEnqiry = null;
      if (role === "Counselor") {
        const user = JSON.parse(localStorage.getItem("admin_user"));
        userEnqiry = {
          user_id: user.id,
        };
      }
      axios
        .get(route("admin.application.enquiries"), {
          params: {
            process_status: ["target", "visa-center"],
            ...userEnqiry,
            search: searchQuery,
          },
        })
        .then((response) => {
          this.enquiries = response.data;
        })
        .finally(() => {});
    },
    fetchCountries() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.courses.countries"))
        .then((response) => {
          this.countries = response.data;
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchUniversities() {
      axios
        .get(route("admin.application.universities"), {
          params: {
            country_id: this.application.country_id,
          },
        })
        .then((response) => {
          this.universities = response.data;
        });
    },
    operationsManagers(users) {
      const operationsManagers = users.filter(function (el) {
        const roleName = el.roles[0]?.name;

        return ["Operations Manager", "Senior Operations Manager"].includes(roleName);
      });
      this.operation_managers = operationsManagers;
    },
    fetchProvinces() {
      axios
        .get(route("admin.provinces"))
        .then((response) => {
          this.provinces = response.data;
        })
        .finally(() => {});
    },
    ToasterSuccess(message) {
      this.$vs.notify({
        title: "Success",
        text: message,
        color: "success",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-check-circle",
      });
    },
    ToasterFailed(message) {
      this.$vs.notify({
        title: "Failed",
        text: message,
        color: "danger",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-alert-circle",
      });
    },
  },
};
</script>

<style lang="scss">
@import "https://use.fontawesome.com/releases/v5.7.0/css/all.css";
@import "https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css";
.btn-group button {
  padding: 0.375rem 0.75rem !important;
}
.con-vs-popup .vs-popup {
  width: 50% !important;
}
.fm {
  height: 400px;
}
.fm-body {
  height: 310px !important;
}
</style>
