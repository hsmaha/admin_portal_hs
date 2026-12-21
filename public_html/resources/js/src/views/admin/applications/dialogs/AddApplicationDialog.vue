<template>
  <div>
    <vs-button
      color="primary"
      icon-pack="feather"
      icon="icon-plus"
      icon-after
      @click="activePrompt = true"
      >ADD NEW APPLICATION</vs-button
    >
    <vs-popup title="ADD NEW APPLICATION" :active.sync="activePrompt">
      <form-wizard
        ref="formWizard"
        color="rgba(var(--vs-primary), 1)"
        error-color="rgba(var(--vs-danger), 1)"
        :title="null"
        :subtitle="null"
        step-size="sm"
        finish-button-text="Submit"
        @on-complete="saveApplication"
        @on-change="tabActivity"
      >
        <tab-content title="Step 1" :before-change="validateStep1">
          <ValidationObserver ref="form1">
            <form data-vv-scope="step-1">
              <div class="vx-row" v-permission="'add_agent_app'">
                <div class="vx-col sm-8 mt-4">
                  <span class="float-right">If Other Agent Click here</span>
                </div>
                <div class="vx-col sm-4 w-full mt-4">
                  <vs-button @click="AddAgent()">Add Agent</vs-button>
                </div>
              </div>
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Select Type"
                    rules="required"
                    vid="Select Type"
                  >
                    <vs-select
                      v-model="application.SelectType"
                      class="w-full select-large"
                      placeholder="Select Type"
                      autocomplete
                    >
                      <vs-select-item value="Counselor" text="Counselor" class="w-full" />
                      <vs-select-item value="Agent" text="Agent" class="w-full" />
                    </vs-select>
                    <span class="text-danger text-sm">
                      {{ errors[0] }}
                    </span>
                  </ValidationProvider>
                </div>
              </div>

              <div class="vx-row" v-if="this.application.SelectType === 'Counselor'">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Select Counselor"
                    rules="required"
                    vid="Select Counselor"
                  >
                    <vs-select
                      v-model="application.SelectUser"
                      class="w-full select-large"
                      placeholder="Select Counselor"
                      autocomplete
                    >
                      <vs-select-item
                        v-for="(counselor, index) in counselors"
                        :key="index"
                        :value="counselor.id"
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
              <div class="vx-row" v-if="this.application.SelectType === 'Agent'">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Select Agent"
                    rules="required"
                    vid="Select Agent"
                  >
                    <vs-select
                      v-model="application.SelectUser"
                      class="w-full select-large"
                      placeholder="Select Agent"
                      autocomplete
                    >
                      <vs-select-item
                        v-for="(agent, index) in agents"
                        :key="index"
                        :value="agent.ag_id"
                        :text="
                          agent.company_name +
                          ' | ' +
                          agent.manager_name +
                          ' - ' +
                          agent.company_city +
                          (agent.branch_add ? ' - ' + agent.branch_add : '')
                        "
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
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Select Student "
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
                      :reduce="(enquiry) => enquiry.id"
                      @search="fetchOptions"
                      :filterable="false"
                    >
                      <template slot="no-options"> Type to search leads</template>
                      <template #option="{ id, name, user, process_status }">
                        {{ name }} - {{ id }} - {{ user ? user.name : "No Counselor" }} -
                        {{ process_status }}
                      </template>
                      <template #selected-option="{ id, name, user, process_status }">
                        {{ name }} - {{ id }} - {{ user ? user.name : "No Counselor" }} -
                        {{ process_status }}
                      </template>
                    </v-select>
                    <span class="text-danger text-sm">{{ errors[0] }}</span>
                  </ValidationProvider>
                </div>
              </div>
              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Uni ID"
                    vid="external_uni_id"
                  >
                    <vs-input
                      v-model="application.external_uni_id"
                      class="w-full"
                      label-placeholder="Uni ID"
                      name="external_uni_id"
                    />
                    <span class="text-danger text-sm">
                      {{ errors[0] }}
                    </span>
                  </ValidationProvider>
                </div>
              </div>
              <div class="vx-row">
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
              </div>
              <div class="vx-row">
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
              </div>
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
                      :value="pahtway.pathway"
                      :text="pahtway.pathway"
                      class="w-full"
                    />
                  </vs-select>
                </div>
              </div>

              <div class="vx-row">
                <div class="vx-col sm:w-1/1 w-full mt-4">
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Operation Manager"
                    rules="required"
                    vid="operation_manager_id"
                  >
                    <vs-select
                      v-model="application.operation_manager_id"
                      class="w-full select-large"
                      placeholder="Select Operation Manager"
                      autocomplete
                    >
                      <vs-select-item
                        v-for="(operation_manager, index) in operation_managers"
                        :key="index"
                        :value="operation_manager.id"
                        :text="operation_manager.name"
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
                  <ValidationProvider
                    v-slot="{ errors }"
                    name="Intake"
                    rules="required"
                    vid="intake"
                  >
                    <flat-pickr
                      v-model="application.intake"
                      :config="pickerConfig"
                      class="w-full"
                      label="Intake"
                      placeholder="Intake"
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
                        v-for="(item, index) in countries"
                        :key="index"
                        :value="item.id"
                        :text="item.name"
                        class="w-full"
                      />
                    </vs-select>
                    <span class="text-danger text-sm">{{ errors[0] }}</span>
                  </ValidationProvider>
                </div>
              </div>
              <div class="vx-row">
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
                        v-for="(university, index) in universities"
                        :key="index"
                        :value="university.id"
                        :text="university.title"
                        class="w-full"
                      />
                    </vs-select>
                    <span class="text-danger text-sm">{{ errors[0] }}</span>
                  </ValidationProvider>
                </div>
              </div>

              <div class="vx-row">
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
              </div>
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

              <div class="vx-row">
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
                        v-for="(province, index) in provinces"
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
              </div>
            </form>
          </ValidationObserver>
        </tab-content>

        <!-- tab 2 content -->
        <tab-content title="Step 2" class="mb-5" :before-change="validateStep2">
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
        </tab-content>
      </form-wizard>
    </vs-popup>

    <vs-popup title="ADD NEW AGENT" :active.sync="agentPrompt">
      <ValidationObserver>
        <form ref="form">
          <div class="vx-row">
            <div class="vx-col md:w-1/1 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Company Name"
                vid="company_name"
              >
                <vs-input
                  v-model="company_name"
                  class="w-full mt-4"
                  label="Company Name"
                  type="text"
                  name="company_name"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/1 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Branch Manager Name"
                vid="branch_manager_name"
              >
                <vs-input
                  v-model="manager_name"
                  class="w-full mt-4"
                  label="Branch Manager Name"
                  type="text"
                  name="branch_manager_name"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/1 w-full">
              <ValidationProvider v-slot="{ errors }" name="Email" vid="email">
                <vs-input
                  v-model="ag_email"
                  class="w-full mt-4"
                  label="Email"
                  type="text"
                  name="email"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>

            <div class="vx-col md:w-1/1 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Phone Number"
                vid="phone_number"
                rules="numeric|max:15"
              >
                <vs-input
                  v-model="phone_number"
                  class="w-full mt-4"
                  label="Phone Number"
                  type="tel"
                  name="phone_number"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/1 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Company City"
                vid="company_city"
                rules="required"
              >
                <label class="text-sm mt-4">Select City</label>
                <vs-select
                  v-model="company_city"
                  class="w-full"
                  placeholder="Select Company City"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(city, index) in cities"
                    :key="index"
                    :value="city"
                    :text="city"
                    class="w-full"
                  />
                  <vs-select-item value="UK" text="UK" class="w-full" />
                  <vs-select-item value="Austrailia" text="Austrailia" class="w-full" />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  id="button-with-loading"
                  class="ml-auto mt-2 float-right"
                  @click="saveAgent()"
                  >Add agent</vs-button
                >
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>
<script>
import debounce from "lodash/debounce";
import vSelect from "vue-select";
import { FormWizard, TabContent } from "vue-form-wizard";
import "vue-form-wizard/dist/vue-form-wizard.min.css";
import flatPickr from "vue-flatpickr-component";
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
      company_name: null,
      manager_name: null,
      ag_email: null,
      company_city: null,
      phone_number: null,
      fileManager: false,
      activePrompt: false,
      agentPrompt: false,
      username: "",
      agents: [],
      counselors: [],
      operation_managers: [],
      provinces: [],
      piorities: ["Normal", "Urgent", "Most Urgent"],
      programs,
      pathways: [],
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
        SelectType: "",
        SelectUser: "",
        Counselor: ["maha", "wara"],
        Agents: ["abc", "xyz"],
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
        agent_details: "",
        province_id: "",
      },
      cities: [
        "Karachi",
        "Lahore",
        "Faisalabad",
        "Rawalpindi",
        "Gujranwala",
        "Peshawar",
        "Multan",
        "Saidu Sharif",
        "Hyderabad City",
        "Islamabad",
        "Quetta",
        "Bahawalpur",
        "Sargodha",
        "Sialkot City",
        "Sukkur",
        "Larkana",
        "Chiniot",
        "Shekhupura",
        "Jhang City",
        "Dera Ghazi Khan",
        "Gujrat",
        "Rahimyar Khan",
        "Kasur",
        "Mardan",
        "Mingaora",
        "Nawabshah",
        "Sahiwal",
        "Mirpur Khas",
        "Okara",
        "Mandi Burewala",
        "Jacobabad",
        "Saddiqabad",
        "Kohat",
        "Muridke",
        "Muzaffargarh",
        "Khanpur",
        "Gojra",
        "Mandi Bahauddin",
        "Abbottabad",
        "Turbat",
        "Dadu",
        "Bahawalnagar",
        "Khuzdar",
        "Pakpattan",
        "Tando Allahyar",
        "Ahmadpur East",
        "Vihari",
        "Jaranwala",
        "New Mirpur",
        "Kamalia",
        "Kot Addu",
        "Nowshera",
        "Swabi",
        "Khushab",
        "Dera Ismail Khan",
        "Chaman",
        "Charsadda",
        "Kandhkot",
        "Chishtian",
        "Hasilpur",
        "Attock Khurd",
        "Muzaffarabad",
        "Mianwali",
        "Jalalpur Jattan",
        "Bhakkar",
        "Zhob",
        "Dipalpur",
        "Kharian",
        "Mian Channun",
        "Bhalwal",
        "Jamshoro",
        "Pattoki",
        "Harunaba",
        "Kahror Pakka",
        "Toba Tek Singh",
        "Samundri",
        "Shakargarh",
        "Sambrial",
        "Shujaabad",
        "Hujra Shah Muqim",
        "Kabirwala",
        "Mansehra",
        "Lala Musa",
        "Chunian",
        "Nankana Sahib",
        "Bannu",
        "Pasrur",
        "Timargara",
        "Parachinar",
        "Chenab Nagar",
        "Gwadar",
        "Abdul Hakim",
        "Hassan Abdal",
        "Tank",
        "Hangu",
        "Risalpur Cantonment",
        "Karak",
        "Kundian",
        "Umarkot",
        "Chitral",
        "Dainyor",
        "Kulachi",
        "Kalat",
        "Kotli",
        "Gilgit",
        "Narowal",
        "Khairpur Mir’s",
        "Khanewal",
        "Jhelum",
        "Haripur",
        "Shikarpur",
        "Rawala Kot",
        "Hafizabad",
        "Lodhran",
        "Malakand",
        "Attock City",
        "Batgram",
        "Matiari",
        "Ghotki",
        "Naushahro Firoz",
        "Alpurai",
        "Bagh",
        "Daggar",
        "Leiah",
        "Tando Muhammad Khan",
        "Chakwal",
        "Badin",
        "Lakki",
        "Rajanpur",
        "Dera Allahyar",
        "Shahdad Kot",
        "Pishin",
        "Sanghar",
        "Upper Dir",
        "Thatta",
        "Dera Murad Jamali",
        "Kohlu",
        "Mastung",
        "Dasu",
        "Athmuqam",
        "Loralai",
        "Barkhan",
        "Musa Khel Bazar",
        "Ziarat",
        "Gandava",
        "Sibi",
        "Dera Bugti",
        "Eidgah",
        "Uthal",
        "Khuzdar",
        "Chilas",
        "Panjgur",
        "Gakuch",
        "Qila Saifullah",
        "Kharan",
        "Aliabad",
        "Awaran",
        "Dalbandin",
      ],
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
        console.log("counr", this.counselors);

        this.$refs.formWizard.reset();
        this.fetchAgent();
        console.log(this.agents);

        this.fetchCountries();
        this.fetchUniversities();
        this.getPathway();
        this.fetchProvinces();
        this.operationsManagers(this.counselors);
      }
    },
  },
  methods: {
    AddAgent() {
      this.activePrompt = false;
      this.agentPrompt = true;

      // const routeData = this.$router.resolve({
      //   name: 'admin-agents-add',
      // })
      // window.open(routeData.href, '_blank')
    },
    saveAgent() {
      axios
        .post(`/api/admin/addAgent`, {
          office_cat: null,
          company_name: this.company_name,
          agent_name: this.manager_name,
          agent_email: this.ag_email,
          nic_number: null,
          manager_name: this.manager_name,
          manager_email: null,
          mobile: this.phone_number,
          secondary_contact_person: null,
          secondary_contact_number: null,
          company_city: this.company_city,
          address: null,
          bank_name: null,
          account_title: null,
          account_number: null,
          bank_city: null,
          bank_address: null,
          name: null,
          ofkin_mobile: null,
          email_address: this.ag_email,
          relation: null,
          ofkin_nic: null,
          avatar: null,
          image_change: false,
          avatar: null,
          is_avatar_public: 1,
        })
        .then((response) => {
          if (response.data.status === 200) {
            this.ToasterSuccess(response.data.message);
            this.$vs.loading.close("#button-with-loading > .con-vs-loading");
            this.resetForm();
            this.activePrompt = true;
            this.agentPrompt = false;
          } else {
            this.ToasterFailed("Something went wrong.");
          }
        })
        .catch((err) => {
          console.log("ab", err);
          if (err.response.data.status === 422) {
            this.$refs.form.setErrors(err.response.data.errors);
          }
          this.ToasterFailed(err.response.data.message);
          this.$vs.loading.close("#button-with-loading > .con-vs-loading");
        });
    },
    resetForm() {
      this.$refs.form.reset();
    },
    fetchAgent() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/allAgents`)
        .then((response) => {
          console.log("agents", response.data);
          this.agents = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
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
      let uid = null;
      let ag_id = null;
      if (role === "Counselor") {
        const user = JSON.parse(localStorage.getItem("admin_user"));
        // this.username=user.name;
        userEnqiry = {
          user_id: user.id,
        };
      }
      if (this.application.SelectType === "Agent") {
        uid = 34;
        ag_id = this.application.SelectUser;
      } else {
        uid = this.application.SelectUser;
      }
      axios
        .get(route("admin.application.enquiries"), {
          params: {
            user_id: uid,
            ag_id: ag_id,
            process_status: ["target", "visa-center"],
            ...userEnqiry,
            search: searchQuery,
          },
        })
        .then((response) => {
          console.log("idd", this.application.SelectUser);
          console.log(response.data, "//", response.data.userName);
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

        return [
          "Operations Manager",
          "Senior Operations Manager",
          "Assistant Operations Manager",
        ].includes(roleName);
      });
      // const operationsManagers = users.filter(function (el) {
      //   if (
      //     [
      //       "Operations Manager",
      //       "Senior Operations Manager",
      //       "Assistant Operations Manager",
      //     ].includes(el.roles[0].name)
      //   ) {
      //     return true;
      //   }
      // });
      this.operation_managers = operationsManagers;
    },
    getPathway() {
      axios
        .get(`/api/admin/get-pathway`)
        .then((response) => {
          this.pathways = response.data.data;
          console.log("path", this.pathways);
        })
        .finally(() => {});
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
  mounted() {
    console.log(this.application.SelectType);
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
