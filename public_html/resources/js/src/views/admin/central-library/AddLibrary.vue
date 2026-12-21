<template>
  <div>
    <vs-button
      color="primary"
      icon-pack="feather"
      icon="icon-plus"
      icon-after
      @click="activePrompt = true"
    >Add New Entry</vs-button>
    <vs-popup
      title="Add New Entry"
      :active.sync="activePrompt"
    >
      <ValidationObserver ref="form">
        <form data-vv-scope="step-1">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Category"
                rules="required"
              >
                <vs-select
                  v-model="library.category_id"
                  class="w-full select-large "
                  placeholder="Select Category"
                  autocomplete
                  @change="selectCategory"
                >
                  <vs-select-item
                    v-for="(item, index) in categories"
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
          <div class="vx-col md:w-1/1 w-full">
            <ValidationProvider
              v-slot="{ errors }"
              name="Title"
              vid="library_title"
              rules="max:250|required"
            >
              <vs-input
                v-model="library.library_title"
                class="w-full mt-4"
                placeholder="Title"
                name="library_title"
              />
              <span class="text-danger text-sm">
                {{ errors[0] }}
              </span>
            </ValidationProvider>
          </div>
          <div class="vx-row">
            <div
              v-show="countryField"
              class="vx-col sm:w-1/2 w-full mt-4 "
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Country"
                rules=""
              >
                <vs-select
                  v-model="library.country_id"
                  class="w-full select-large "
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
            <div
              v-show="universityField"
              class="vx-col sm:w-1/2 w-full mt-4"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Select University"
                rules=""
              >
                <vs-select
                  v-model="library.university_id"
                  class="w-full select-large"
                  placeholder="Select University"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(university,
                            index) in universities"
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
            <div
              v-show="deadlineField"
              class="vx-col sm:w-1/2 w-full mt-4"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Deadline"
                rules=""
                vid="deadline"
              >
                <vx-input-group>
                  <flat-pickr
                    v-model="library.deadline"
                    class="w-full"
                    label="Deadline"
                    placeholder="Deadline"
                  />
                  <template slot="append">
                    <div class="append-text btn-addon">
                      <vs-button
                        color="danger"
                        type="relief"
                        icon-pack="feather"
                        icon="icon-x-circle"
                        @click="library.deadline = null"
                      />
                    </div>
                  </template>
                </vx-input-group>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div
              v-show="amountOrPercentageField"
              class="vx-col md:w-1/2 w-full"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Scholarship Amount Or Percentage"
                vid="amount_or_percentage"
                rules="max:50"
              >
                <vs-input
                  v-model="library.amount_or_percentage"
                  class="w-full mt-4"
                  placeholder="Scholarship Amount Or Percentage"
                  name="amount_or_percentage"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div
              v-show="interviewField"
              class="vx-col md:w-1/2 w-full"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Interview"
                vid="interview"
                rules="max:50"
              >
                <vs-input
                  v-model="library.interview"
                  class="w-full mt-4"
                  placeholder="Interview"
                  name="interview"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div
              v-show="categoryField"
              class="vx-col md:w-1/2 w-full"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Category"
                vid="category"
                rules="max:50"
              >
                <vs-input
                  v-model="library.category"
                  class="w-full mt-4"
                  placeholder="Category"
                  name="category"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div
              v-show="visaFeeField"
              class="vx-col md:w-1/2 w-full"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Visa Fee"
                vid="visa_fee"
                rules="max:50"
              >
                <vs-input
                  v-model="library.visa_fee"
                  class="w-full mt-4"
                  placeholder="Visa Fee"
                  name="visa_fee"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div
              v-show="bioMericsField"
              class="vx-col md:w-1/2 w-full"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Bio Metrics"
                vid="bio_metrics"
                rules="max:50"
              >
                <vs-input
                  v-model="library.bio_metrics"
                  class="w-full mt-4"
                  placeholder="Bio Metrics"
                  name="bio_metrics"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div
              v-show="nhsField"
              class="vx-col md:w-1/2 w-full"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="NHS"
                vid="nhs"
                rules="max:50"
              >
                <vs-input
                  v-model="library.nhs"
                  class="w-full mt-4"
                  placeholder="NHS"
                  name="nhs"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div
              v-show="insuranceField"
              class="vx-col md:w-1/2 w-full"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Insurance"
                vid="insurance"
                rules="max:50"
              >
                <vs-input
                  v-model="library.insurance"
                  class="w-full mt-4"
                  placeholder="Insurance"
                  name="insurance"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div
              v-show="serviceField"
              class="vx-col md:w-1/2 w-full"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Service"
                vid="service"
                rules="max:50"
              >
                <vs-input
                  v-model="library.service"
                  class="w-full mt-4"
                  placeholder="Service"
                  name="service"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div
              v-show="tuitionFeeField"
              class="vx-col md:w-1/2 w-full"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Tuition Fees"
                vid="tuition_fees"
                rules="max:50"
              >
                <vs-input
                  v-model="library.tuition_fees"
                  class="w-full mt-4"
                  placeholder="Tuition Fees"
                  name="tuition_fees"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>

            <div
              v-show="gdlField"
              class="vx-col md:w-1/2 w-full"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="GDL"
                vid="gdl"
                rules="max:50"
              >
                <vs-input
                  v-model="library.gdl"
                  class="w-full mt-4"
                  placeholder="GDL"
                  name="gdl"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>

            <div
              v-show="testNameField"
              class="vx-col md:w-1/2 w-full"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Test Name"
                vid="test_name"
                rules="max:50"
              >
                <vs-input
                  v-model="library.test_name"
                  class="w-full mt-4"
                  placeholder="Test Name"
                  name="test_name"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div
              v-show="testPriceField"
              class="vx-col md:w-1/2 w-full"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Test Price"
                vid="test_price"
                rules="max:50"
              >
                <vs-input
                  v-model="library.test_price"
                  class="w-full mt-4"
                  placeholder="Test Price"
                  name="test_price"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>

            <div
              v-show="programField"
              class="vx-col md:w-1/2 w-full mt-4"
            >
              <ValidationProvider
                v-slot="{ errors }"
                name="Program"
                vid="program"
                rules="max:200"
              >
                <vs-select
                  v-model="library.program"
                  class="w-full select-large"
                  placeholder="Select Program"
                  autocomplete
                >
                  <vs-select-item
                    value=""
                    text="Select Program"
                    class="w-full"
                  />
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

            <div
              v-show="pathwaysField"
              class="vx-col sm:w-1/2 w-full mt-4"
            >
              <vs-select
                v-model="library.pathways"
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
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <!-- <vs-textarea
                                rows="5"
                                placeholder="Add description"
                                v-model="library.description"
                            /> -->
              <ckeditor
                id="post_editor"
                v-model="library.description"
                :config="editorConfig"
                tag-name="textarea"
                editor-url="https://cdn.ckeditor.com/4.15.0/standard/ckeditor.js"
              />
            </div>
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <template v-if="logopreview">
                <div class="img-container w-64 ">
                  <img
                    :src="logopreview"
                    alt="img"
                    class="responsive"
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
                    @click="logopreview = null"
                  >Remove Image</vs-button>
                </div>
              </template>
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
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <div class="upload-img mt-5">
                <input
                  ref="uploadFile"
                  type="file"
                  multiple="multiple"
                >
              </div>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div
                class="mt-8 flex flex-wrap items-center justify-end"
              >
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="saveEntry()"
                >Save library</vs-button>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>

<script>
import flatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'
import CKEditor from 'ckeditor4-vue'
export default {
  components: {
    ckeditor: CKEditor.component,
    flatPickr
  },
  props: {
    categories: {
      type: Array
    }
  },
  data () {
    return {
      editorConfig: {
        uploadUrl:
                    '/ckfinder/connector?command=QuickUpload&type=Files&responseType=json',
        filebrowserBrowseUrl: '/ckfinder/browser',
        filebrowserImageBrowseUrl: '/ckfinder/browser?type=Images',
        filebrowserUploadUrl:
                    '/ckfinder/connector?command=QuickUpload&type=Files',
        filebrowserImageUploadUrl:
                    '/ckfinder/connector?command=QuickUpload&type=Images'
      },
      pathways: [
        'CEG',
        'INTO',
        'Navitas',
        'Educo',
        'Kaplan',
        'Shorelight',
        'Study Group',
        'Holmes Education',
        'Oxford International'
      ],
      programs: [
        'Foundation',
        'Bachelor\'s',
        'Master\'s',
        'Pre Master\'s\'',
        'International Year One',
        'Diploma (Year One) Australia',
        'US acceleration year one'
      ],
      logopreview: null,
      activePrompt: false,
      countryField: false,
      universityField: false,
      deadlineField: false,
      amountOrPercentageField: false,
      interviewField: false,
      categoryField: false,
      visaFeeField: false,
      bioMericsField: false,
      nhsField: false,
      insuranceField: false,
      serviceField: false,
      tuitionFeeField: false,
      gdlField: false,
      testNameField: false,
      testPriceField: false,
      programField: false,
      pathwaysField: false,
      countries: [],
      universities: [],
      library: {
        category_id: null,
        country_id: null,
        university_id: null,
        deadline: null,
        amount_or_percentage: null,
        interview: null,
        category: null,
        visa_fee: null,
        bio_metrics: null,
        nhs: null,
        insurance: null,
        service: null,
        tuition_fees: null,
        gdl: null,
        test_name: null,
        test_price: null,
        program: null,
        pathways: null,
        description: null,
        picture: null,
        library_title: null
      }
    }
  },
  watch: {
    activePrompt () {
      if (this.activePrompt === true) {
        this.fetchCountries()
        this.fetchUniversities()
      }
    }
  },
  methods: {
    clearFields () {
      Object.assign(this.taskLocal, {
        title: '',
        desc: '',
        isCompleted: false,
        isImportant: false,
        isStarred: false,
        tags: []
      })
    },
    updateCurrImg (input) {
      if (input.target.files && input.target.files[0]) {
        const reader = new FileReader()
        reader.onload = e => {
          this.library.picture = input.target.files[0]
          this.logopreview = e.target.result
        }
        reader.readAsDataURL(input.target.files[0])
      }
    },
    saveEntry () {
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
        const rawData = JSON.stringify(this.library)
        const formData = new FormData()
        if (
          typeof this.library.picture !== 'undefined' &&
                    this.library.picture !== null
        ) {
          formData.append(
            'picture',
            this.library.picture,
            this.library.picture.name
          )
        }

        for (let i = 0; i < this.$refs.uploadFile.files.length; i++) {
          const file = this.$refs.uploadFile.files[i]
          formData.append(`files[${  i  }]`, file)
        }

        formData.append('data', rawData)
        axios
          .post(route('admin.library.store'), formData)
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              // this.resetForm();
              this.$emit('library-refresh')
            } else {
              this.ToasterFailed('Something went wrong.')
            }
          })
          .catch(error => {
            if (error.response.status === 422) {
              this.$refs.form.setErrors(
                error.response.data.errors
              )
            }
            this.ToasterFailed(error.response.data.message)
          })
          .finally(() => {
            this.$vs.loading.close(
              '.button-with-loading > .con-vs-loading'
            )
          })
      })
    },
    fetchCountries () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.courses.countries'))
        .then(response => {
          this.countries = response.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    fetchUniversities () {
      axios
        .get(route('admin.application.universities'))
        .then(response => {
          this.universities = response.data
        })
    },

    selectCategory (categoryId) {
      this.countryField = false
      this.universityField = false
      this.deadlineField = false
      this.amountOrPercentageField = false
      this.interviewField = false
      this.categoryField = false
      this.visaFeeField = false
      this.bioMericsField = false
      this.nhsField = false
      this.insuranceField = false
      this.serviceField = false
      this.tuitionFeeField = false
      this.gdlField = false
      this.testNameField = false
      this.testPriceField = false
      this.programField = false
      this.pathwaysField = false
      if (categoryId === 1) {
        this.countryField = true
        this.universityField = true
        this.amountOrPercentageField = true
        this.programField = true

        this.deadlineField = true
      } else if (categoryId === 2) {
        this.countryField = true
        this.universityField = true
        this.deadlineField = true
        this.interviewField = true
      } else if (categoryId === 3) {
        this.countryField = true
        this.universityField = true
        this.categoryField = true
        this.deadlineField = true
        this.programField = true
      } else if (categoryId === 4) {
        this.countryField = true
        this.universityField = true
      } else if (categoryId === 5) {
        this.countryField = true
        this.universityField = true
        this.programField = true
      } else if (categoryId === 6) {
        this.countryField = true
        this.visaFeeField = true
        this.bioMericsField = true
        this.nhsField = true
        this.insuranceField = true
        this.serviceField = true
      } else if (categoryId === 7) {
        this.countryField = true
      } else if (categoryId === 8) {
        this.countryField = true
        this.universityField = true
        this.tuitionFeeField = true
        this.programField = true
        this.pathwaysField = true
      } else if (categoryId === 9) {
        this.universityField = true
        this.gdlField = true
        this.tuitionFeeField = true
      } else if (categoryId === 10) {
        this.countryField = true
        this.universityField = true
        this.testNameField = true
        this.testPriceField = true
      }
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
.con-vs-popup .vs-popup {
    width: 50% !important;
}
</style>