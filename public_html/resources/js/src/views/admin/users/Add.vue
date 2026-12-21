<template>
  <div id="page-user-edit">
    <vx-card v-permission="'users_add_action'">
      <!-- Content Row -->
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Given Name"
                vid="name"
                rules="required"
              >
                <vs-input
                  v-model="form.name"
                  class="w-full mt-4"
                  label="Given Name"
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
                name="Sur Name"
                vid="sur_name"
                rules="required"
              >
                <vs-input
                  v-model="form.sur_name"
                  class="w-full mt-4"
                  label="Sur Name"
                  name="sur_name"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Father Name"
                vid="father_name"
                rules="required"
              >
                <vs-input
                  v-model="form.father_name"
                  class="w-full mt-4"
                  label="Father Name"
                  name="father_name"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col md:w-1/6 w-full mt-4">
              <ValidationProvider v-slot="{ errors }" name="Date of Birth">
                <label class="vs-select--label">Date of Birth</label>
                <flat-pickr
                  v-model="form.dob"
                  class="w-full"
                  label="Date of Birth"
                  placeholder="Date of Birth"
                  :config="configFromdateTimePicker"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/6 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="City"
                vid="city"
                rules="required"
              >
                <vs-input
                  v-model="form.city"
                  class="w-full mt-4"
                  label="City"
                  name="city"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Full Address"
                vid="address"
                rules="required"
              >
                <vs-input
                  v-model="form.address"
                  class="w-full mt-4"
                  label="Full Address"
                  name="address"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full mt-5">
              <ValidationProvider
                v-slot="{ errors }"
                name="Province"
                vid="province"
                rules="required"
              >
                <label class="text-sm">Select Regions</label>
                <v-select
                  v-model="form.province_id"
                  multiple
                  :close-on-select="false"
                  :options="provinces"
                  name="provinces"
                  label="name"
                  :reduce="(province) => province.id"
                  :dir="$vs.rtl ? 'rtl' : 'ltr'"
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
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="HS Email Address"
                vid="email"
                rules="required|email"
              >
                <vs-input
                  v-model="form.email"
                  class="w-full mt-4"
                  label="HS Email Address"
                  type="email"
                  name="email"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Personal Email Address"
                vid="personal_email"
                rules="required|email"
              >
                <vs-input
                  v-model="form.personal_email"
                  class="w-full mt-4"
                  label="Personal Email Address"
                  type="email"
                  name="personal_email"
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
                name="HS Mobile Number"
                vid="hs_mobile"
                rules="numeric"
              >
                <vs-input
                  v-model="form.hs_mobile"
                  class="w-full mt-4"
                  label="HS Mobile Number"
                  type="number"
                  name="hs_mobile"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Personal Number"
                vid="personal_mobile"
                rules="numeric|required"
              >
                <vs-input
                  v-model="form.personal_mobile"
                  class="w-full mt-4"
                  label="Personal Number"
                  type="number"
                  name="personal_mobile"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Highest Education"
                vid="education"
              >
                <vs-input
                  v-model="form.education"
                  class="w-full mt-4"
                  label="Highest Education"
                  name="education"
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
                name="Area of Expertise"
                vid="expertise"
              >
                <div class="mt-4">
                  <label class="text-sm">Area of Expertise</label>
                  <v-select
                    v-model="form.expertise"
                    multiple
                    :close-on-select="false"
                    :options="expertieses"
                    name="expertise"
                    taggable
                    push-tags
                    :dir="$vs.rtl ? 'rtl' : 'ltr'"
                  />
                  <span class="text-danger text-sm">
                    {{ errors[0] }}
                  </span>
                </div>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="HS Job Designation"
                vid="designation"
                rules="required"
              >
                <vs-input
                  v-model="form.designation"
                  class="w-full mt-4"
                  label="HS Job Designation"
                  type="text"
                  name="designation"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Countries Expertise"
                vid="countries_expertise"
              >
                <div class="mt-4">
                  <label class="text-sm">Countries Expertise</label>
                  <v-select
                    v-model="form.countries_expertise"
                    multiple
                    :close-on-select="false"
                    :options="expertieses"
                    name="countries_expertise"
                    taggable
                    push-tags
                    :dir="$vs.rtl ? 'rtl' : 'ltr'"
                  />
                  <span class="text-danger text-sm">
                    {{ errors[0] }}
                  </span>
                </div>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Career Counseling Experience"
                vid="counseling_experience"
                rules="numeric|max_value:99"
              >
                <vs-input
                  v-model="form.counseling_experience"
                  class="w-full mt-4"
                  label="Career Counseling Experience"
                  type="number"
                  name="counseling_experience"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Study abroad Industry Experience"
                vid="abroad_experience"
                rules="numeric|max_value:99"
              >
                <vs-input
                  v-model="form.abroad_experience"
                  class="w-full mt-4"
                  label="Study abroad Industry Experience"
                  type="number"
                  name="abroad_experience"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="HS Consultants  Experience"
                vid="hs_consultants_experience"
                rules="numeric|max_value:99"
              >
                <vs-input
                  v-model="form.hs_consultants_experience"
                  class="w-full mt-4"
                  label="HS Consultants  Experience"
                  type="number"
                  name="hs_consultants_experience"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>

          <div class="vx-row mt-4">
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider v-slot="{ errors }" name="HS Consultants Joining Date">
                <label class="vs-select--label">HS Consultants Joining Date</label>
                <flat-pickr
                  v-model="form.joining_date"
                  class="w-full"
                  label="HS Consultants Joining Date"
                  placeholder="HS Consultants Joining Date"
                  :config="configFromdateTimePicker"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Password"
                vid="password"
                rules="required|min:6"
              >
                <vs-input
                  v-model="form.password"
                  class="w-full"
                  label="Password"
                  type="password"
                  name="password"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Role"
                vid="role"
                rules="required"
              >
                <label class="vs-input--label">Role</label>
                <v-select
                  v-model="form.roles"
                  :clearable="false"
                  :options="roles"
                  label="name"
                  name="roles"
                  :dir="$vs.rtl ? 'rtl' : 'ltr'"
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
                name="Attendance Machine ID"
                vid="attendance_machine_id"
                rules="numeric|required"
              >
                <vs-input
                  v-model="form.attendance_machine_id"
                  class="w-full mt-4"
                  label="Attendance Machine ID"
                  type="number"
                  name="attendance_machine_id"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>

          <div class="vx-row mt-5">
            <div class="vx-col md:w-1/3 w-full">
              <ValidationProvider
                v-slot="{ errors }"
                name="Gender"
                vid="gender"
                rules="required"
              >
                <label class="vs-input--label mb-4" style="display: block">Gender</label>

                <vs-radio v-model="form.gender" vs-name="gender" vs-value="1"
                  >Male</vs-radio
                >
                <vs-radio v-model="form.gender" vs-name="gender" vs-value="0"
                  >Female</vs-radio
                >
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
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
                <vs-radio
                  v-model="form.is_avatar_public"
                  vs-name="is_avatar_public"
                  vs-value="1"
                  >Yes</vs-radio
                >
                <vs-radio
                  v-model="form.is_avatar_public"
                  vs-name="is_avatar_public"
                  vs-value="0"
                  >No</vs-radio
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
                :src="form.avatar"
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
                  @click.prevent="saveUser()"
                  >Add User</vs-button
                >
                <vs-button
                  class="ml-4 mt-2"
                  type="border"
                  color="warning"
                  @click="resetForm"
                  >Reset</vs-button
                >
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vx-card>
    <not-authorized v-permission:unless="'users_add_action'" />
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
        name: null,
        sur_name: null,
        father_name: null,
        email: null,
        password: null,
        hs_mobile: null,
        personal_mobile: null,
        designation: null,
        joining_date: null,
        ending_date: null,
        education: null,
        successful_visa: null,
        granted_scholarship: null,
        nic_number: null,
        dob: null,
        city: null,
        address: null,
        expertise: null,
        countries_expertise: null,
        counseling_experience: null,
        abroad_experience: null,
        hs_consultants_experience: null,
        image_change: false,
        avatar: null,
        gender: 1,
        status: 1,
        is_avatar_public: 1,
        province_id: null,
        attendance_machine_id: null,
      },
      provinces: [],
      expertieses: [],
      roles: [],
    };
  },
  mounted() {
    this.fetchRoles();
    this.getProvinces();
  },

  methods: {
    saveUser() {
      console.log("user", this.form);
      this.$vs.loading({
        container: "#button-with-loading",
        scale: 0.45,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close("#button-with-loading > .con-vs-loading");
          return;
        }
        axios
          .post(route("admin.users.store"), this.form)
          .then((response) => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message);
              this.$vs.loading.close("#button-with-loading > .con-vs-loading");
              this.resetForm();
            } else {
              this.ToasterFailed("Something went wrong.");
            }
          })
          .catch((err) => {
            if (err.response.status === 422) {
              this.$refs.form.setErrors(err.response.data.errors);
            }
            this.ToasterFailed(err.response.data.message);
            this.$vs.loading.close("#button-with-loading > .con-vs-loading");
          });
      });
    },
    cropperHandler(cropper) {
      this.form.avatar = cropper.getCroppedCanvas().toDataURL(this.cropperOutputMime);
      this.form.image_change = true;
    },
    setFileObject(file) {
      this.form.fileObject = file;
    },
    handleUploadError(message, type, xhr) {},
    fetchRoles() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios.get(route("admin.roles.index")).then((response) => {
        this.roles = response.data;
        this.$vs.loading.close();
      });
    },
    getProvinces() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios.get(route("admin.provinces")).then((response) => {
        this.provinces = response.data;
        this.$vs.loading.close();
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
