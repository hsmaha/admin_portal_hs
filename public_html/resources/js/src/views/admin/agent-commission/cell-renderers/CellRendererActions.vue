<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <vs-dropdown vs-custom-content vs-trigger-click vs-drop-right class="cursor-pointer">
      <feather-icon
        icon="SettingsIcon"
        svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      />
      <vs-dropdown-menu>
        <ul style="min-width: 15rem">
          <li
            v-permission="'view_agent_commission'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="viewRecord()"
          >
            <feather-icon icon="EyeIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">View Record</span>
          </li>
          <li
            v-permission="'edit_agent_commission'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="editRecord()"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Edit Record</span>
          </li>
          <vs-divider class="m-1" />
          <li
            v-permission="'enqueries_delete_action'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmDeleteRecord()"
          >
            <feather-icon icon="Trash2Icon" svg-classes="w-4 h-4" />
            <span class="ml-2">Delete</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
    <vs-popup title="Commission Details" :active.sync="commPrompt">
      <div class="mb-2">
        <label><b>Agent Name</b></label>
        <p class="mt-2">{{ this.params.data.ag_name }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2 mb-2">
        <label><b>Country</b></label>
        <p class="mt-2">{{ this.params.data.country }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>University</b></label>
        <p class="mt-2">{{ this.params.data.institute }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>Student ID</b></label>
        <p class="mt-2">{{ this.params.data.std_id }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>Student Name</b></label>
        <p class="mt-2">{{ this.params.data.student_name }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>Tuition Fees</b></label>
        <p class="mt-2">{{ this.params.data.fee_acc_country }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>Rate</b></label>
        <p class="mt-2">{{ this.params.data.rate }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>Commission Due On Fee</b></label>
        <p class="mt-2">{{ this.params.data.comm_due }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>Commission Due</b></label>
        <p class="mt-2">{{ this.params.data.comm_due_acc_country }}</p>
      </div>
      <hr />

      <!-- <div class="mt-4 mb-2">
        <label><b>Commission Paid By</b></label>
        <p class="mt-2">{{ this.params.data.payment_type }}</p>
      </div>
      <hr /> -->

      <div v-if="this.params.data.payment_type == 'Cheque'">
        <div>
          <label><b>Bank Name</b></label>
          <p class="mt-2">{{ this.params.data.bank_name }}</p>
        </div>

        <div>
          <label><b>Cheque No.</b></label>
          <p class="mt-2">{{ this.params.data.check_num }}</p>
        </div>
        <div>
          <div>
            <label><b>Cheque </b></label>
          </div>
          <div class="text-center">
            <!-- <img :src="'/storage/payments/' + this.params.data.image" height="" /> -->
            <img
              src="https://tse4.mm.bing.net/th?id=OIP.Jc9gHh74JLUo6eJOVKRcAgHaE7&pid=Api&P=0&h=180"
              height="50%"
              width="50%"
            />
          </div>
        </div>
      </div>
      <div v-if="this.params.data.payment_type == 'Online Deposit'">
        <div>
          <label><b>Bank Name</b></label>
          <p class="mt-2">{{ this.params.data.bank_name }}</p>
        </div>
        <div>
          <div>
            <label><b>Receipt</b></label>
          </div>
          <div class="text-center">
            <!-- <img :src="'/storage/payments/' + this.params.data.image" /> -->
            <img
              src="https://tse4.mm.bing.net/th?id=OIP.Jc9gHh74JLUo6eJOVKRcAgHaE7&pid=Api&P=0&h=180"
              height="50%"
              width="50%"
            />
          </div>
        </div>
      </div>
      <div v-if="this.params.data.payment_type == 'Cash'">
        <div>
          <label><b>Cash Recieved</b></label>
          <p class="mt-2">{{ this.params.data.receive_cash }}</p>
        </div>
      </div>
      <div class="mt-4 mb-2">
        <label><b>Note</b></label>
        <p class="mt-2">{{ this.params.data.note }}</p>
      </div>
      <hr />
    </vs-popup>
    <vs-popup title="Edit Commission Details" :active.sync="editPrompt">
      <ValidationObserver ref="commForm">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:1/1 w-full mt-4">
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
          </div>

          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Country"
                rules="required"
              >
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
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select University"
                rules="required"
              >
                <label><small>University</small></label>

                <vs-select
                  v-model="university_id"
                  class="w-full select-large"
                  @input="fetchEnquiries"
                  placeholder="Select University"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(university, index) in universities"
                    :key="index"
                    :value="university"
                    :text="university.title"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <label><small>Student Name</small></label>
              <vs-input
                type="text"
                class="w-full"
                :value="params.data.student_name"
                readonly
              />
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Student ID"
                rules="required|numeric"
                vid="student_id"
              >
                <label><small>HS Portal ID</small></label>

                <vs-input
                  class="w-full"
                  placeholder="Student ID"
                  v-model="enquiry_id"
                  readonly
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="University ID"
                rules="required|numeric"
                vid="university_id"
              >
                <label><small>University ID</small></label>

                <vs-input
                  class="w-full"
                  placeholder="University ID"
                  v-model="university_std"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/3 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Tuition Fee"
                vid="fee_in_country"
                rules="required"
              >
                <label><small>Tuition Fee</small></label>

                <vs-input
                  class="w-full"
                  placeholder="Tuition Fee"
                  v-model="fee_country"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="sm:w-1/6 mt-4 pt-4">
              <ValidationProvider v-slot="{ errors }" name="Currency" rules="required">
                <vs-select
                  v-model="currency"
                  class="w-full select-large pt-1"
                  placeholder="Currency"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(currency, index) in currencies"
                    :key="index"
                    :value="currency"
                    :text="currency"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>

          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Commission due on fee"
                vid="commission_due_on_fee"
                rules="required"
              >
                <label><small>Commission due on fee</small></label>

                <vs-input
                  class="w-full mt-4"
                  placeholder="Commission due on fee"
                  v-model="commission_due_on_fee"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Rate"
                vid="rate"
                rules="required"
              >
                <label><small>Rate</small></label>

                <vs-input
                  type="text"
                  class="w-full mt-4"
                  placeholder="Rate"
                  v-model="fee_rate"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Commission Due"
                vid="comm_due_acc_currency"
                rules="required"
              >
                <label><small>Commission Due</small></label>

                <vs-input
                  class="w-full mt-4"
                  placeholder="Commission Due"
                  v-model="comm_due_acc_currency"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/3 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Company Share"
                vid="company_share"
                rules="required"
              >
                <label><small>Company Share</small></label>

                <vs-input
                  class="w-full mt-4"
                  placeholder="Company Share"
                  v-model="company_share"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="sm:w-1/6 mt-4 pt-4">
              <ValidationProvider v-slot="{ errors }" name="Currency" rules="required">
                <vs-select
                  v-model="share_currency"
                  class="w-full select-large mt-4 pt-2"
                  placeholder="Currency"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(currency, index) in currencies"
                    :key="index"
                    :value="currency"
                    :text="currency"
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
                name="note"
                vid="note"
                rules="required"
              >
                <label><small>Note</small></label>

                <vs-input
                  class="w-full mt-4"
                  placeholder="Note"
                  v-model="note"
                  rules="required"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <div class="ml-auto float-right">
                  <vs-button id="button-with-loading" class="mt-2" @click="editComm"
                    >Confirm</vs-button
                  >
                </div>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>

<script>
export default {
  name: "CellRendererActions",
  components: {},
  data() {
    return {
      curragent: [],
      agents: [],
      editPrompt: false,
      commPrompt: false,
      agent_name: null,
      country: null,
      institute: null,
      agent_id: "",
      country_id: "",
      countries: [],
      university_id: "",
      universities: [],
      enquiry_id: "",
      university_std: "",
      fee_country: "",
      note: "",
      fee_rate: "",
      comm_due_acc_currency: "",
      commission_due_on_fee: "",
      share_currency: "",
      company_share: "",
      currency: null,
      currencies: [],
      text: "",
      numbers: "",
    };
  },
  watch: {
    country_id(newValue, oldValue) {
      console.log("run run");
      this.fetchUniversities();
    },
    // agent_id(new1) {
    //   console.log("chala to hai");
    //   this.fetchEnquiries();
    // },
    university_id(value) {
      this.fetchEnquiries();
    },
  },
  // mounted() {
  //   this.$root.$on("edit-agent-commission", (obj) => {
  //     console.log("chala chala");
  //     this.fetchAgentCommission();
  //   });
  // },
  methods: {
    editRecord() {
      console.log("edit record", this.params.data);
      const matches = this.params.data.company_share.match(/([A-Za-z]+)|([0-9]+)/g);

      if (matches) {
        this.text = matches.filter((match) => isNaN(match)).join(" ");
        this.numbers = matches.filter((match) => !isNaN(match)).join(" ");
      }
      this.editPrompt = true;
      this.agent_id = this.params.data.ag_id;
      this.country_id = this.params.data.country_id;
      this.university_id = this.params.data.institute;
      this.enquiry_id = this.params.data.std_id;
      this.university_std = this.params.data.uni_id;
      this.fee_country = this.params.data.fee_acc_country;
      this.commission_due_on_fee = this.params.data.comm_due;
      this.fee_rate = this.params.data.rate;
      this.comm_due_acc_currency = this.params.data.comm_due_acc_country;
      this.company_share = this.numbers;
      this.share_currency = this.text;
      this.note = this.params.data.note;
      this.currency = this.params.data.currency;
      console.log("latest", this.text, this.numbers);
      this.fetchcurrAgent();
      this.fetchAgent();
      this.fetchCountries();
      this.fetchUniversities();
      this.fetchCurrencies();
    },
    viewRecord() {
      console.log("view record", this.params.data.id);
      this.commPrompt = true;
    },
    fetchcurrAgent() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/getAgent/${this.params.data.ag_id}`)
        .then((response) => {
          console.log("agentscurr", response.data.data[0]);
          // this.agent_id = response.data.data[0].agent_name;
          // this.agent_id =
          //   response.data.data[0].agent_name +
          //   " | " +
          //   response.data.data[0].manager_name +
          //   " - " +
          //   response.data.data[0].company_city +
          //   (response.data.data[0].branch_add
          //     ? " - " + response.data.data[0].branch_add
          //     : "");
        })
        .catch((err) => {
          this.ToasterFailed(err);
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
    fetchCurrencies() {
      axios
        .get(`/api/admin/currencies`)
        .then((response) => {
          console.log("currency", response.data);
          this.currencies = response.data.data;
        })
        .finally(() => {
          console.log("currency");
        });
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
            country_id: this.country_id,
          },
        })
        .then((response) => {
          this.universities = response.data;
          console.log("country_id", this.country_id);
          console.log("uni", this.universities);
        });
    },
    fetchEnquiries() {
      console.log("ag", this.agent_id);

      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/fetchAgentEnq`, {
          ag_id: this.agent_id,
          uni_id: this.university_id.id,
        })
        .then((response) => {
          this.enquiries = response.data.data;
          console.log("response is here", response.data);
          console.log("enq", this.enquiries);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Delete",
        text:
          "You are about to delete enquiry " +
          this.params.data.id +
          ". This Action is irreversible",
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },

    deleteRecord() {
      console.log("delete");
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/deleteCom/${this.params.data.id}`)
        .then((resp) => {
          if (resp.data.status === 200) {
            this.removeSelected();
            this.ToasterSuccess(resp.data.message);
          } else {
            this.ToasterFailed("Something went wrong.");
          }
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          this.ToasterFailed(err.response.data.message);
        });
    },
    removeSelected() {
      const selectedData = this.params.api.getSelectedRows();
      this.params.api.updateRowData({ remove: selectedData });
    },
    editComm() {
      this.$vs.loading({
        scale: 0.9,
      });
      this.$refs.commForm.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }
        axios
          .post(`/api/admin/editAgentComm/${this.params.data.id}`, {
            agent_id: this.agent_id,
            country_id: this.country_id,
            university_id: this.university_id,
            enquiry_id: this.enquiry_id,
            university_std: this.university_std,
            fee_country: this.fee_country,
            commission_due_on_fee: this.commission_due_on_fee,
            fee_rate: this.fee_rate,
            comm_due_acc_currency: this.comm_due_acc_currency,
            company_share: this.company_share + this.share_currency,
            note: this.note,
            currency: this.currency,
          })
          .then((response) => {
            // this.enquiries = response.data.data;
            this.ToasterSuccess(response.data.message);
            console.log("response is here", response.data);
            this.$root.$emit("agent-commission");
            this.editPrompt = false;
            // console.log("enq", this.enquiries);
            this.$vs.loading.close();
          })
          .catch((err) => {
            this.$vs.loading.close();
            this.ToasterFailed(err.response.data.message);
          });
      });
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
