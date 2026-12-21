<template>
  <div id="page-user-edit">
    <vx-card v-permission="'agents_edit_action'">
      <!-- Content Row -->
      <ValidationObserver ref="form">
        <form>
          <h3 class="text-center">Company Owner Details</h3>
          <div class="vx-row">
            <div class="vx-col md:w-1/2 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Company Name"
                vid="company_name"
                rules="required"
              >
                <vs-input
                  v-model="form.company_name"
                  class="w-full mt-4"
                  label="Company Name"
                  name="company_name"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/2 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Your Name"
                vid="agent_name"
                rules="required"
              >
                <vs-input
                  v-model="form.agent_name"
                  class="w-full mt-4"
                  label="Enter Your Name"
                  name="agent_name"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>

          <div class="vx-row">
            <div class="vx-col md:w-1/2 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Email Address"
                vid="agent_email"
                rules="required|email"
              >
                <vs-input
                  v-model="form.agent_email"
                  class="w-full mt-4"
                  label="Email Address"
                  type="email"
                  name="agent_email"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/2 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Nic Number"
                vid="nic_number"
                rules="required|numeric"
              >
                <vs-input
                  v-model="form.nic_number"
                  class="w-full mt-4"
                  label="Nic Number"
                  name="nic_number"
                  type="number"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>

          <h3 class="text-center mt-4">Other Details</h3>
          <div class="vx-row">
            <div class="vx-col mt-4 md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Category"
                vid="office_cat"
                rules="required"
              >
                <label class="text-sm">Select Category</label>
                <vs-select
                  v-model="form.category"
                  class="w-full"
                  placeholder="Select Category (Head office/Branch)"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(cat, index) in office_cate"
                    :key="index"
                    :value="cat"
                    :text="cat"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col mt-4 md:w-1/3 w-full">
              <vs-input
                v-model="form.branch_add"
                class="w-full mt-4"
                label="Branch Address"
                name="branch_add"
              />
            </div>
            <div class="vx-col mt-4 md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Company City"
                vid="company_city"
                rules="required"
              >
                <label class="text-sm">Select Company City</label>
                <vs-select
                  v-model="form.company_city"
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

            <!-- <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Agent Branch"
                vid="agent_branch"
                rules="required"
              >
                <vs-input
                  v-model="form.agent_branch"
                  class="w-full mt-4"
                  label="Agent Branch"
                  name="agent_branch"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div> -->
          </div>
          <div class="vx-row">
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Manager Name"
                vid="mame "
                rules="required"
              >
                <vs-input
                  v-model="form.manager_name"
                  class="w-full mt-4"
                  label="Manager Name"
                  type="text"
                  name="manager_name"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Secondary Contact Person"
                vid="secondary_contact_person"
                rules="required"
              >
                <vs-input
                  v-model="form.secondary_contact_person"
                  class="w-full mt-4"
                  label="Secondary Contact Person"
                  type="text"
                  name="secondary_contact_person"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Secondary Contact number"
                vid="secondary_contact_number"
                rules="required|numeric"
              >
                <vs-input
                  v-model="form.secondary_contact_number"
                  class="w-full mt-4"
                  label="Secondary Contact number"
                  type="number"
                  name="secondary_contact_number"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Address"
                vid="address"
                rules="required"
              >
                <vs-input
                  v-model="form.address"
                  class="w-full mt-4"
                  label="Address"
                  name="address"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Manager Email Address"
                vid="manager_email"
                rules="required|email"
              >
                <vs-input
                  v-model="form.manager_email"
                  class="w-full mt-4"
                  label="Manager Email Address"
                  type="email"
                  name="manager_email"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Mobile Number"
                vid="mobile"
                rules="required|numeric"
              >
                <vs-input
                  v-model="form.mobile"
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
          </div>
          <h3 class="text-center mt-4">Commission Account Details</h3>
          <div class="vx-row">
            <div class="vx-col mt-4 md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Bank"
                vid="bank_name"
                rules="required"
              >
                <label class="text-sm">Select Bank</label>
                <vs-select
                  v-model="form.bank_name"
                  class="w-full"
                  placeholder="Select Bank"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(bank, index) in banks"
                    :key="index"
                    :value="bank.title"
                    :text="bank.title"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <!-- <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Bank Name"
                vid="bank_name"
                rules="required"
              >
                <vs-input
                  v-model="form.bank_name"
                  class="w-full mt-4"
                  label="Bank Name"
                  name="bank_name"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div> -->
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Back Account Title"
                vid="account_title"
                rules="required"
              >
                <vs-input
                  v-model="form.account_title"
                  class="w-full mt-4"
                  label="Back Account Title"
                  name="account_title"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Bank Account Number"
                vid="account_number"
                rules="required"
              >
                <vs-input
                  v-model="form.account_number"
                  class="w-full mt-4"
                  label="Bank Account Number"
                  name="account_number"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col mt-4 md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Bank City"
                vid="bank_city"
                rules="required"
              >
                <label class="text-sm">Select Bank City</label>
                <vs-select
                  v-model="form.bank_city"
                  class="w-full"
                  placeholder="Select Bank City"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(city, index) in cities"
                    :key="index"
                    :value="city"
                    :text="city"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Bank Address"
                vid="bank_address"
                rules="required"
              >
                <vs-input
                  v-model="form.bank_address"
                  class="w-full mt-4"
                  label="Bank Address"
                  name="bank_address"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <h3 class="text-center mt-4">
            Commission Corresponding Contact Person or Next Of Kin
          </h3>
          <div class="vx-row">
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Name"
                vid="name"
                rules="required"
              >
                <vs-input
                  v-model="form.name"
                  class="w-full mt-4"
                  label="Name"
                  name="name"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="mobile"
                vid="mobile"
                rules="required"
              >
                <vs-input
                  v-model="form.ofkin_mobile"
                  class="w-full mt-4"
                  label="Mobile"
                  name="mobile"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Email address"
                vid="email_address"
                rules="required"
              >
                <vs-input
                  v-model="form.email_address"
                  class="w-full mt-4"
                  label="Email address"
                  name="email_address"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Relation with Owner"
                vid="relation"
                rules="required"
              >
                <vs-input
                  v-model="form.relation"
                  class="w-full mt-4"
                  label="Relation with Owner"
                  name="relation"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="NIC Number"
                vid="nic_number"
                rules="required|numeric"
              >
                <vs-input
                  v-model="form.ofkin_nic"
                  class="w-full mt-4"
                  label="Nic Number"
                  name="nic_number"
                  type="number"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <!-- <div class="vx-row mt-5">
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Account Status"
                vid="status"
                rules="required"
              >
                <label class="vs-input--label mb-4" style="display: block"
                  >Account Status</label
                >

                <vs-radio v-model="form.status" vs-name="status" vs-value="1"
                  >Active</vs-radio
                >
                <vs-radio v-model="form.status" vs-name="status" vs-value="0"
                  >Deactivate</vs-radio
                >
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div> -->
          <div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Profile Public"
                vid="is_avatar_public"
                rules="required"
              >
                <label class="vs-input--label mb-4" style="display: block"
                  >Want to show your photo in public forms?</label
                >
                <vs-radio v-model="form.status" vs-name="is_avatar_public" vs-value="1"
                  >Activated</vs-radio
                >
                <vs-radio v-model="form.status" vs-name="is_avatar_public" vs-value="0"
                  >Deactivated</vs-radio
                >
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col md:w-1/3 w-full mt-5">
              <vs-avatar
                v-if="form.avatar"
                :src="'/storage/admin/' + form.avatar"
                size="70px"
                class="mr-4 mb-4"
                style="display: block"
              />
              <vs-button id="pick-avatar" class="mr-4 sm:mb-0 mb-2"
                >Browse photo</vs-button
              >
              <p class="text-sm mt-2">Allowed JPG, GIF or PNG. Max size of 800kB</p>
              <avatar-cropper
                :labels="{ submit: 'Submit', cancel: 'Cancel' }"
                :cropper-options="cropperOptions"
                :output-options="cropperOutputOptions"
                :output-quality="0.8"
                :upload-handler="cropperHandler"
                trigger="#pick-avatar"
                @changed="setFileObject"
                @error="handleUploadError"
              />
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  id="button-with-loading"
                  class="ml-auto mt-2 float-right"
                  @click.prevent="UpdateAgent()"
                  >Update agent</vs-button
                >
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
        </form>
      </ValidationObserver>
    </vx-card>
    <not-authorized v-permission:unless="'agents_edit_action'" />
  </div>
</template>

<script>
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import vSelect from "vue-select";
import AvatarCropper from "vue-avatar-cropper";

export default {
  components: {
    flatPickr,
    vSelect,
    AvatarCropper,
  },
  data() {
    return {
      configFromdateTimePicker: {
        minDate: null,
        maxDate: null,
      },
      cropperOutputOptions: {
        width: 150,
        height: 150,
      },
      cropperOptions: {
        autoCropArea: 1,
        viewMode: 0,
        movable: true,
        zoomable: true,
      },
      form: {
        branch_add: null,
        category: null,
        company_name: null,
        agent_name: null,
        agent_email: null,
        nic_number: null,
        manager_name: null,
        manager_email: null,
        mobile: null,
        secondary_contact_person: null,
        secondary_contact_number: null,
        company_city: null,
        address: null,
        bank_name: null,
        account_title: null,
        account_number: null,
        bank_city: null,
        bank_address: null,
        name: null,
        ofkin_mobile: null,
        email_address: null,
        relation: null,
        ofkin_nic: null,
        avatar: null,
        image_change: false,
        avatar: null,
        is_avatar_public: 1,
      },
      provinces: [],
      expertieses: [],
      roles: [],
      banks: [],
      office_cate: ["Head Office", "Branch"],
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
    };
  },

  created() {
    console.log("param", this.$route.params);
    this.getAgent();
    this.fetchRoles();
    this.fetchBanks();
  },

  methods: {
    fetchBanks() {
      axios
        .get(route("admin.banks.index"))
        .then((resp) => {
          console.log("bank resp", resp.data);
          this.banks = resp.data;
          console.log("banks api", this.banks);
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {});
    },
    // saveUser() {
    //   this.$vs.loading({
    //     container: "#button-with-loading",
    //     scale: 0.45,
    //   });
    //   this.$refs.form.validate().then((success) => {
    //     if (!success) {
    //       this.$vs.loading.close("#button-with-loading > .con-vs-loading");
    //       return;
    //     }
    //     axios
    //       .put(route("admin.users.update", [this.$route.params.ag_id]), this.form)
    //       .then((response) => {
    //         if (response.data.status) {
    //           this.ToasterSuccess(response.data.message);
    //         } else {
    //           this.ToasterFailed("Something went wrong.");
    //         }
    //       })
    //       .catch((err) => {
    //         if (err.response.status === 422) {
    //           this.$refs.form.setErrors(err.response.data.errors);
    //         }
    //         this.ToasterFailed(err.response.data.message);
    //       })
    //       .finally(() => {
    //         this.$vs.loading.close("#button-with-loading > .con-vs-loading");
    //       });
    //   });
    // },
    cropperHandler(cropper) {
      this.form.avatar = cropper.getCroppedCanvas().toDataURL(this.cropperOutputMime);
      this.form.image_change = true;
    },
    setFileObject(file) {
      this.form.fileObject = file;
    },
    handleUploadError(message, type, xhr) {},
    UpdateAgent() {
      this.$vs.loading({
        container: "#button-with-loading",
        scale: 0.45,
      });
      console.log("formdata", this.form);
      axios
        .post(`/api/admin/editAgent/${this.$route.params.id}`, this.form)
        .then((response) => {
          // this.form = response.data;
          console.log("agent detail", response.data);
          this.ToasterSuccess(response.data.message);
          this.$vs.loading.close("#button-with-loading > .con-vs-loading");
          // console.log("img", "http://127.0.0.1:8000/storage/admin/ " + form?.avatar);

          // this.getProvinces();
        })
        .finally(() => {
          this.$vs.loading.close("#button-with-loading > .con-vs-loading");
        });
    },
    getAgent() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/getAgent/${this.$route.params.id}`)
        .then((response) => {
          this.form = response.data.data[0];
          console.log("agent detail", this.form);
          // console.log("img", "http://127.0.0.1:8000/storage/admin/ " + form?.avatar);

          // this.getProvinces();
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchRoles() {
      axios.get(route("admin.roles.index")).then((response) => {
        this.roles = response.data;
      });
    },
    getProvinces() {
      axios.get(route("admin.provinces")).then((response) => {
        this.provinces = response.data;
      });
    },

    resetForm() {
      const self = this;
      Object.keys(this.form).forEach(function (key, index) {
        self.form[key] = null;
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
