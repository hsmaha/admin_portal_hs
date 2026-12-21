<template>
  <div>
  <vs-button @click="activePrompt = true">Add New Commission</vs-button>
  <vs-popup title="ADD AGENT COMMISSION" :active.sync="activePrompt" @close="close()">
    <div class="vx-row">
      <div class="vx-col sm:8 w-full mt-4">
        <ValidationProvider
          v-slot="{ errors }"
          name="Select Agent"
          rules="required"
          vid="Select Agent"
        >
          <label><small>Agent Name</small></label>
          <vs-select
            v-model="agent_id"
            class="w-full select-large"
            @input="fetchEnquiries"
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
      <!-- <div class="vx-col sm:w-1/4 w-full mt-4">
        
          <button>
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="16"
                  height="16"
                  fill="currentColor"
                  class="bi bi-search"
                  viewBox="0 0 16 16"
                >
                  <path
                    d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"
                  />
                </svg>
              </button>
        </div> -->
    </div>

    <div class="vx-row">
      <div class="vx-col sm:w-1/1 w-full mt-4">
        <ValidationProvider v-slot="{ errors }" name="Select Country" rules="required">
          <label><small>Country</small></label>
          <vs-select
            v-model="country_id"
            class="w-full select-large"
            placeholder="Select Country"
            autocomplete
          >
            <vs-select-item
              v-for="(item, index) in countries"
              :key="index"
              :value="item.id"
              :text="item.name"
              class="w-full mt-4"
            />
          </vs-select>
          <span class="text-danger text-sm">{{ errors[0] }}</span>
        </ValidationProvider>
      </div>
    </div>
    <div class="vx-row">
      <div class="vx-col sm:w-1/1 w-full mt-4">
        <ValidationProvider v-slot="{ errors }" name="Select University" rules="required">
          <label><small>University</small></label>
          <vs-select
            v-model="university_id"
            class="w-full select-large mt-4"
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
        <ValidationProvider v-slot="{ errors }" name="Select Student" rules="required">
          <label><small>Student Name</small></label>
          <vs-select
            v-model="enquiry_id"
            class="w-full select-large mt-4"
            placeholder="Select Student"
            autocomplete
          >
            <vs-select-item
              v-for="(enquiry, index) in enquiries"
              :key="index"
              :value="enquiry.id"
              :text="
                enquiry.first_name +
                ' ' +
                enquiry.last_name +
                ' - ' +
                enquiry.id +
                ' - ' +
                enquiry.agent_details
              "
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
          name="student_id"
          rules="required|numeric"
          vid="student_id"
        >
          <label><small>Student ID</small></label>
          <vs-input class="w-full mt-4" placeholder="Student ID" v-model="enquiry_id" />
          <span class="text-danger text-sm">{{ errors[0] }}</span>
        </ValidationProvider>
      </div>
    </div>
    <div class="vx-row">
      <div class="vx-col sm:w-1/1 w-full mt-4">
        <ValidationProvider
          v-slot="{ errors }"
          name="fee_in_country"
          vid="fee_in_country"
        >
          <label><small>Tuition</small></label>
          <vs-input
            class="w-full mt-4"
            placeholder="Fee in country"
            v-model="fee_country"
          />
          <span class="text-danger text-sm">{{ errors[0] }}</span>
        </ValidationProvider>
      </div>
    </div>
    <div class="vx-row">
      <div class="vx-col sm:w-1/1 w-full mt-4">
        <ValidationProvider v-slot="{ errors }" name="rate" vid="rate">
          <vs-input class="w-full mt-4" placeholder="Rate" v-model="fee_rate" />
          <span class="text-danger text-sm">{{ errors[0] }}</span>
        </ValidationProvider>
      </div>
    </div>
    <div class="vx-row">
      <div class="vx-col sm:w-1/1 w-full mt-4">
        <ValidationProvider
          v-slot="{ errors }"
          name="commission_due_on_fee"
          vid="commission_due_on_fee"
        >
          <vs-input
            class="w-full mt-4"
            placeholder="Commission due on fee"
            v-model="commission_due_on_fee"
          />
          <span class="text-danger text-sm">{{ errors[0] }}</span>
        </ValidationProvider>
      </div>
    </div>
    <div class="vx-row">
      <div class="vx-col sm:w-1/1 w-full mt-4">
        <ValidationProvider
          v-slot="{ errors }"
          name="comm_due_acc_currency"
          vid="comm_due_acc_currency"
        >
          <vs-input
            class="w-full mt-4"
            placeholder="Commission due"
            v-model="comm_due_acc_currency"
          />
          <span class="text-danger text-sm">{{ errors[0] }}</span>
        </ValidationProvider>
      </div>
    </div>
    <div class="vx-row">
      <div class="vx-col sm:w-1/1 w-full mt-4">
        <ValidationProvider
          v-slot="{ errors }"
          name="comm_due_on_rupees"
          vid="comm_due_on_rupees"
        >
          <vs-input
            class="w-full mt-4"
            placeholder="Commission due in Rupees"
            v-model="comm_due_on_rupees"
          />
          <span class="text-danger text-sm">{{ errors[0] }}</span>
        </ValidationProvider>
      </div>
    </div>
    <div class="vx-row">
      <div class="vx-col sm:w-1/1 w-full mt-4">
        <ValidationProvider v-slot="{ errors }" name="note" vid="note">
          <vs-input class="w-full mt-4" placeholder="Note" v-model="comm_due_on_rupees" />
          <span class="text-danger text-sm">{{ errors[0] }}</span>
        </ValidationProvider>
      </div>
    </div>
    <div class="vx-row">
      <div class="vx-col w-full">
        <div class="mt-8 d-flex justify-content-between">
          <div>
            <label>Commission Paid By</label>
            <vs-button id="button-with-loading" class="mt-2" @click="UploadPay()"
              >Upload</vs-button
            >
          </div>
          <div class="ml-auto float-right">
            <vs-button id="button-with-loading" class="mt-2" @click="ConfirmAdd()"
              >Confirm</vs-button
            >
          </div>

          <!-- <vs-button
                  class="ml-4 mt-2"
                  type="border"
                  color="warning"
                  @click="resetForm"
                  >Reset</vs-button 
                >-->
        </div>
      </div>
    </div>
  </vs-popup>
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
// import ExportExcel from "../ExportExcel";

export default {
  components: {
    AgGridVue,
    // ExportExcel,
  },
  data() {
    return {
      uploadPrompt: false,
      fee_country: "",
      enquiry_id: "",
      enquiries: [],
      agent_id: "",
      agents: [],
      universities: [],
      countries: [],
      country_id: "",
      activePrompt: false,
    };
  },
  watch: {
    country_id(newValue, oldValue) {
      this.fetchUniversities();
    },
    agent_id(new1) {
      console.log("chala to hai");
      this.fetchEnquiries();
    },
    activePrompt() {
      if (this.activePrompt === true) {
        this.fetchCountries();
        this.fetchUniversities();
        this.fetchAgent();
        this.fetchEnquiries();
      }
    },
  },
  mounted() {
    this.fetchEnquiries();
  },
  methods: {
    // openCom() {
    //   console.log("pop");
    //     this.activePrompt = true;
    //   this.fetchCountries();
    //   this.fetchUniversities();
    //   this.fetchAgent();
    //   // this.fetchEnquiries();
    // },
    // close() {
    //   this.$emit("close");
    // },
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
            country_id: this.country_id,
          },
        })
        .then((response) => {
          this.universities = response.data;
          console.log("uni", this.universities);
        });
    },
    // onChangeCountry() {
    //   console.log("ag", this.agent_id);
    //   this.fetchEnquiries();
    // },
    fetchEnquiries() {
      console.log("ag", this.agent_id);

      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/fetchAgentEnq/${this.agent_id}`)
        .then((response) => {
          this.enquiries = response.data.data;
          console.log("response is here", response.data);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchAgent() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/allAgents`)
        .then((response) => {
          console.log("agents", response.data.data);
          this.agents = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    UploadPay() {},
    ConfirmAdd() {
      this.$emit("commission-added");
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
