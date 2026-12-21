<template>
  <div id="page-user-edit">
    <vx-card v-permission="'users_edit_action'">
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
                name="Regions"
                vid="regions"
                rules="required"
              >
                <label class="text-sm">Select Regions</label>
                <v-select
                  v-model="form.province_id"
                  multiple
                  :clearable="true"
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
          <!-- <div class="mt-4">
                        <div class="vx-col md:w-1/2 w-full">
                            <ValidationProvider
                                 name="Successful Visa"
                                vid="successful_visa"
                                v-slot="{ errors }"
                                rules="numeric"
                            >
                                <vs-input
                                    class="w-full mt-4"
                                    label="Successful Visa"
                                    v-model="form.successful_visa"
                                    type="number"
                                    name="successful_visa"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                            <ValidationProvider
                                name="Granted Scholarship"
                                vid="granted_scholarship"
                                v-slot="{ errors }"
                                rules="numeric"
                            >
                                <vs-input
                                    class="w-full mt-4"
                                    label="Granted Scholarship"
                                    v-model="form.granted_scholarship"
                                    type="number"
                                    name="granted_scholarship"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                            <div class="mt-4">
                                <ValidationProvider
                                    name="Ending Date"
                                    v-slot="{ errors }"
                                >
                                    <label class="vs-select--label"
                                        >Ending Date</label
                                    >
                                    <flat-pickr
                                        class="w-full"
                                        label="Ending Date"
                                        placeholder="Ending Date"
                                        v-model="form.ending_date"
                                        :config="configFromdateTimePicker"
                                    />
                                    <span class="text-danger text-sm">
                                        {{ errors[0] }}
                                    </span>
                                </ValidationProvider>
                            </div>
                        </div>
                    </div> -->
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
                rules="min:6"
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
                  :clearable="true"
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
          <!-- <div class="vx-row mt-4">
                        <div class="vx-col w-full">
                            <ValidationProvider
                                name="About"
                                vid="about"
                                v-slot="{ errors }"
                            >
                                <vs-textarea
                                    rows="8"
                                    class="w-full mt-4"
                                    label="About"
                                    v-model="form.about"
                                    type="text"
                                    name="about"
                                />
                                <span class="text-danger text-sm">
                                    {{ errors[0] }}
                                </span>
                            </ValidationProvider>
                        </div>
                    </div> -->
          <!-- Save & Reset Button -->
          <div class="vx-row mt-5">
            <div class="vx-col md:w-1/3 w-full">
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
                  >Update User</vs-button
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

    <vx-card>
      <!-- <vs-button
          style="display: inline-flex"
          icon-pack="feather"
          icon="icon-arrow-left"
          to="/admin/roles"
        >Back to roles</vs-button> -->

      <ValidationObserver ref="perform">
        <form @keyup.enter="updateRole()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <!-- <ValidationProvider
                  v-slot="{ errors }"
                  name="Name"
                  rules="required"
                  vid="name"
                >
                  <vs-input
                    v-model="name"
                    class="w-full"
                    label="Permission Name"
                  />

                  <span class="text-danger text-sm">{{
                    errors[0]
                  }}</span>
                </ValidationProvider> -->
              <ValidationProvider
                v-slot="{ errors }"
                name="Permissions"
                vid="permissions"
                rules="required"
              >
                <div class="mt-4">
                  <label class="text-sm">Permissions</label>
                  <v-select
                    v-model="permissions"
                    multiple
                    label="name"
                    :close-on-select="false"
                    :options="all_permissions"
                    name="permissions"
                    :dir="$vs.rtl ? 'rtl' : 'ltr'"
                    :reduce="(permission) => permission.name"
                  />
                  <span class="text-danger text-sm">
                    {{ errors[0] }}
                  </span>
                </div>
              </ValidationProvider>
            </div>
          </div>

          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  id="btn-with-loading"
                  class="btn-with-loading vs-con-loading__container"
                  @click.prevent="updateRole()"
                  >Update Permission</vs-button
                >
                <vs-button class="ml-4" type="border" color="warning" @click="ResetPer"
                  >Reset</vs-button
                >
                <vs-button class="ml-4" type="border" color="warning" @click="clearFields"
                  >Clear</vs-button
                >
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vx-card>

    <not-authorized v-permission:unless="'users_edit_action'" />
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
      name: null,
      permissions: [],
      all_permissions: [],
      moudles: [],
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
        province_id: [],
        attendance_machine_id: null,
        bank_name: null,
        account_title: null,
        account_number: null,
        bank_city: null,
        bank_address: null,
      },
      expertieses: [],
      provinces: [],
      roles: [],
      banks: [],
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
    this.getUser();
    this.fetchRoles();
    this.fetchBanks();
    this.fetchRole();
    // this.permissions = JSON.parse(localStorage.getItem("permissions")) || [];
    this.fetchPermissions();
    this.getPerm();
    console.log("per", this.permissions);
  },

  methods: {
    fetchBanks() {
      axios
        .get(route("admin.banks.index"))
        .then((resp) => {
          this.banks = resp.data;
          console.log("banks api", this.banks);
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {});
    },
    saveUser() {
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
          .put(route("admin.users.update", [this.$route.params.id]), this.form)
          .then((response) => {
            if (response.data.status) {
              this.ToasterSuccess(response.data.message);
            } else {
              this.ToasterFailed("Something went wrong.");
            }
          })
          .catch((err) => {
            if (err.response.status === 422) {
              this.$refs.form.setErrors(err.response.data.errors);
            }
            this.ToasterFailed(err.response.data.message);
          })
          .finally(() => {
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
    getUser() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.users.edit", [this.$route.params.id]))
        .then((response) => {
          this.form = response.data;
          console.log("user check", this.form, this.form.id);

          this.getProvinces();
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

    getPerm() {
      console.log("getperm chala");
      axios
        .get(`/api/admin/getPerm/${this.$route.params.id}`)
        .then((response) => {
          console.log("res perm", response.data.data);
          // console.log('res perm check',response.data.data.data);

          this.permissions = response.data.data;
        })
        .catch((err) => {
          console.log("getperm3 chala");
        })
        .finally(() => {
          console.log("getperm2 chala");
          this.$vs.loading.close();
        });
    },
    updateRole() {
      this.$vs.loading({
        container: "#btn-with-loading",
        scale: 0.45,
      });
      this.$refs.perform.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close("#btn-with-loading > .con-vs-loading");
          return;
        }
        // const localSt = JSON.parse(localStorage.getItem("admin_user"))
        // console.log('worky',localSt.id);
        axios
          .post(`/api/admin/assignPer`, {
            id: this.$route.params.id,
            perm: this.permissions,
          })
          .then((response) => {
            this.ToasterSuccess("permission updated");
            console.log("res", response);
            this.getPerm();
          })
          .finally(() => {
            this.$vs.loading.close("#btn-with-loading > .con-vs-loading");
          });
      });
      //   axios
      //     .put(route('admin.roles.update', this.$route.params.id), {
      //       name: this.name,
      //       permissions: this.permissions
      //     })
      //     .then(response => {
      //       if (response.data.status) {
      //         this.ToasterSuccess(response.data.message)
      //       } else {
      //         this.ToasterFailed('Something went wrong.')
      //       }
      //     })
      //     .catch(error => {
      //       if (error.response.status === 422) {
      //         this.$refs.form.setErrors(
      //           error.response.data.errors
      //         )
      //       }
      //       this.ToasterFailed(error.response.data.message)
      //     })
      //     .finally(() => {
      //       this.$vs.loading.close(
      //         '#button-with-loading > .con-vs-loading'
      //       )
      //     })
    },
    fetchPermissions() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.permissions.index"))
        .then((response) => {
          this.all_permissions = response.data;
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    ResetPer() {
      this.getPerm();
    },
    clearFields() {
      this.name = null;
      this.permissions = [];
    },
    fetchRole() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.roles.show", this.$route.params.id))
        .then((resp) => {
          this.name = resp.data.name;
          this.permissions = resp.data.permissions;
        })
        .finally(() => {
          this.$vs.loading.close();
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
