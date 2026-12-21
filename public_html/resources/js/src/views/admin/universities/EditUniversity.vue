<template>
  <div>
    <vx-card v-permission="'universities_edit_action'">
      <div class="vx-row">
        <div class="vx-col md:w-3/4 sm:w-3/4 w-full">
          <vs-button
            v-if="selectedcountry"
            icon-pack="feather"
            icon="icon-arrow-left"
            :to="`/admin/universites/${selectedcountry.slug}`"
          >Back to University Listings</vs-button>
        </div>
        <div class="vx-col md:w-1/4 sm:w-1/4 w-full text-right">
          <vs-button
            class="float-right button-with-loading"
            @click.prevent="saveUniversity()"
          >Update University</vs-button>
        </div>
      </div>
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Title"
                rules="max:50|required"
                vid="title"
              >
                <vs-input
                  v-model="form.title"
                  class="w-full"
                  label="University Title"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Category"
              >
                <vs-select
                  v-model="form.category"
                  class="w-full select-large "
                  label="Select Category"
                  placeholder="Select Category"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(item, index) in [
                      'Pathway',
                      'Direct',
                      'Pathway / Direct'
                    ]"
                    :key="index"
                    :value="item"
                    :text="item"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Agreement"
              >
                <vs-select
                  v-model="form.agreement"
                  class="w-full select-large "
                  label="Select Agreement"
                  placeholder="Select Agreement"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(item, index) in [
                      'UG/PG',
                      'PG ( Limited )',
                      'FY / Y1'
                    ]"
                    :key="index"
                    :value="item"
                    :text="item"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Application Medium"
              >
                <vs-select
                  v-model="form.medium"
                  class="w-full select-large "
                  label="Select Application Medium"
                  placeholder="Select Application Medium"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(item, index) in [
                      'Online',
                      'Paper Base'
                    ]"
                    :key="index"
                    :value="item"
                    :text="item"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Application Fees"
                rules="max:50"
                vid="fees"
              >
                <vs-input
                  v-model="form.fees"
                  type="text"
                  class="w-full"
                  label="Application Fees"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Agency Code"
                rules="max:50"
                vid="agency_code"
              >
                <vs-input
                  v-model="form.agency_code"
                  type="text"
                  class="w-full"
                  label="Agency Code"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>

            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Login ID"
                rules="max:50"
                vid="login_id"
              >
                <vs-input
                  v-model="form.login_id"
                  type="text"
                  class="w-full"
                  label="Login ID"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Login Password"
                rules="max:50"
                vid="login_password"
              >
                <vs-input
                  v-model="form.login_password"
                  type="text"
                  class="w-full"
                  label="Login Password"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Account Manager"
                rules="max:50"
                vid="account_manager"
              >
                <vs-input
                  v-model="form.account_manager"
                  type="text"
                  class="w-full"
                  label="Account Manager"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Manager Email"
                rules="max:50"
                vid="manager_email"
              >
                <vs-input
                  v-model="form.manager_email"
                  type="email"
                  class="w-full"
                  label="Manager Email"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Manager WhatsApp"
                rules="max:50"
                vid="manager_whatsapp"
              >
                <vs-input
                  v-model="form.manager_whatsapp"
                  type="text"
                  class="w-full"
                  label="Manager
                            WhatsApp"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="International Office"
                rules="max:50"
                vid="international_office"
              >
                <vs-input
                  v-model="form.international_office"
                  type="text"
                  class="w-full"
                  label="International Office"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Website Link"
                rules="max:255"
                vid="website_link"
              >
                <vs-input
                  v-model="form.website_link"
                  type="url"
                  class="w-full"
                  label="Website Link"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Apply Link"
                rules="max:255"
                vid="apply_link"
              >
                <vs-input
                  v-model="form.apply_link"
                  type="url"
                  class="w-full"
                  label="Apply Link"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Apply Website"
                rules="max:255"
                vid="apply_website"
              >
                <vs-input
                  v-model="form.apply_website"
                  type="url"
                  class="w-full"
                  label="Apply Website"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Rank"
                rules="max:50"
                vid="rank"
              >
                <vs-input
                  v-model="form.rank"
                  type="text"
                  class="w-full"
                  label="University Rank"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/4 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Country"
                rules="required"
              >
                <vs-select
                  v-model="form.country_id"
                  class="w-full select-large "
                  label="Select Country"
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
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/4 w-full mt-4">
              <template v-if="form.logo">
                <div class="img-container w-64 ">
                  <img
                    :src="form.logo"
                    alt="img"
                    class="responsive rounded"
                  >
                </div>

                <div class="modify-img flex mt-5">
                  <input
                    ref="updateImgInput"
                    type="file"
                    class="hidden"
                    accept="image/*"
                    @change="updateCurrImg"
                  >
                  <vs-button
                    class="danger mt-3 mb-4"
                    size="small"
                    @click="removeImage()"
                  >Remove Image</vs-button>
                </div>
              </template>
              <label class="text-sm">Upload University Logo</label>
              <div class="upload-img mt-5">
                <input
                  ref="uploadImgInput"
                  type="file"
                  class="hidden"
                  accept="image/*"
                  @change="updateCurrImg"
                >
                <vs-button @click="$refs.uploadImgInput.click()">
                  Upload Image
                </vs-button>
              </div>
            </div>
          </div>

          <div class="vx-row mb-6 mt-4">
            <div class="vx-col w-full ">
              <label class="text-sm">About</label>
              <editor
                v-model="form.about"
                :init="editorConfig"
              />
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div
                class="mt-8 flex flex-wrap items-center justify-end"
              >
                <vs-button
                  class="float-right button-with-loading"
                  @click.prevent="saveUniversity()"
                >Update University</vs-button>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vx-card>
    <div class="vx-row mb-6 mt-4">
      <div class="vx-col w-full ">
        <file-manager :settings="settings" />
      </div>
    </div>
    <not-authorized
      v-permission:unless="'universities_edit_action'"
    />
  </div>
</template>

<script>
require('../../../vendor/tinymce.min.js')
import Editor from '@tinymce/tinymce-vue'

export default {
  components: {
    Editor
  },
  data () {
    return {
      settings: {
        // axios headers
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Authorization': `Bearer ${window.localStorage.getItem(
            'token'
          )}`
        },
        baseUrl: `${window.location.origin  }/file-manager`,
        windowsConfig: 1 // overwrite config
      },
      editorConfig: {
        height: 400,
        menubar: true,
        plugins: [
          'print preview powerpaste paste casechange searchreplace autolink autosave save directionality tinycomments mentions quickbars linkchecker emoticons advtable',
          'advcode visualblocks visualchars fullscreen image link media mediaembed textpattern noneditable help formatpainter permanentpen',
          'table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists checklist wordcount tinymcespellchecker a11ychecker imagetools pageembed charmap'
        ],
        toolbar:
                    'undo redo | formatselect | bold italic backcolor | \
                alignleft aligncenter alignright alignjustify | \
                bullist numlist outdent indent | removeformat | help'
      },
      new_logo: null,
      selectedcountry: null,
      form: {
        logo: null,
        title: null,
        country_id: null,
        rank: null,
        about: null,
        category: null,
        agency_code: null,
        agreement: null,
        account_manager: null,
        manager_email: null,
        manager_whatsapp: null,
        internation_office: null,
        login_id: null,
        login_password: null,
        visa_grants: null,
        application_number: null,
        website_link: null,
        apply_link: null,
        apply_website: null,
        medium: null,
        fees: null
      },
      countries: []
    }
  },
  created () {
    this.getData()
  },
  methods: {
    updateCurrImg (input) {
      if (input.target.files && input.target.files[0]) {
        const reader = new FileReader()
        reader.onload = e => {
          this.form.logo = e.target.result
          this.new_logo = input.target.files[0]
        }
        reader.readAsDataURL(input.target.files[0])
      }
    },

    onFromChange (selectedDates, dateStr, instance) {
      this.$set(this.configTodateTimePicker, 'minDate', dateStr)
    },
    getData () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.universities.edit', [this.$route.params.id]))
        .then(response => {
          this.countries = response.data.countries
          this.form = response.data.university
          this.selectedcountry = response.data.country
          if (response.data.university.logo !== null) {
            this.form.logo =
                            `/uploads/university/${ 
                              response.data.university.logo}`
          }

          this.$vs.loading.close()
        })
        .catch(err => {
          this.$vs.loading.close()
        })
    },
    saveUniversity () {
      this.$vs.loading({
        container: '.button-with-loading',
        scale: 0.45
      })
      this.$refs.form.validate().then(success => {
        if (!success) {
          this.$vs.loading.close(
            '.button-with-loading > .con-vs-loading'
          )
          return
        }
        const rawData = JSON.stringify(this.form)
        const formData = new FormData()
        if (
          typeof this.new_logo !== 'undefined' &&
                    this.new_logo !== null
        ) {
          formData.append('logo', this.new_logo, this.new_logo.name)
        }
        formData.append('data', rawData)
        formData.append('_method', 'PATCH')
        axios
          .post(
            route('admin.universities.update', [this.$route.params.id]),
            formData
          )
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
            } else {
              this.ToasterFailed('Something went wrong.')
            }
          })
          .catch(err => {
            if (err.response.status === 422) {
              this.$refs.form.setErrors(err.response.data.errors)
            }
            this.ToasterFailed(err.response.data.message)
          })
          .finally(() => {
            this.$vs.loading.close(
              '.button-with-loading > .con-vs-loading'
            )
          })
      })
    },
    removeImage () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.universities.image.delete'), {
          params: {
            id: this.$route.params.id
          }
        })
        .then(response => {
          if (response.data.status === true) {
            this.form.logo = null
            this.ToasterSuccess(response.data.message)
            this.$vs.loading.close(
              '.button-with-loading > .con-vs-loading'
            )
          } else {
            this.ToasterFailed('Something went wrong.')
          }
          this.$vs.loading.close()
        })
        .catch(err => {
          this.$vs.loading.close()
        })
    },
    resetForm () {
      const self = this
      Object.keys(this.form).forEach(function (key, index) {
        self.form[key] = ''
      })
    },
    ToasterSuccess (message) {
      this.$vs.notify({
        title: 'Success',
        text: message,
        color: 'success',
        iconPack: 'feather',
        position: 'bottom-center',
        icon: 'icon-check-circle'
      })
    },
    ToasterFailed (message) {
      this.$vs.notify({
        title: 'Failed',
        text: message,
        color: 'danger',
        iconPack: 'feather',
        position: 'bottom-center',
        icon: 'icon-alert-circle'
      })
    }
  }
}
</script>
<style lang="scss">
.vx-card__body {
    overflow: auto;
}
.fm {
    height: 600px;
}
</style>
