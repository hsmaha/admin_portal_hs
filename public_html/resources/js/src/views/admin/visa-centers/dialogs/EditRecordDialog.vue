<template>
<vs-popup title="Edit Record" :active.sync="activeDialog">
    <ValidationObserver ref="form">
      <form @keyup.enter="updateRecord()">

                            <div class="vx-row">
                                <div class="vx-col sm:w-1/1 w-full mt-4">
                                    <ValidationProvider
                                        name="Select Counselor"
                                        rules="required"
                                    >
                                        <vs-select
                                            v-model="form.counselor"
                                            class="w-full select-large"
                                            placeholder="Select Counselor"
                                            autocomplete
                                        >
                                            <vs-select-item
                                                v-for="(
                                                    counselor, index
                                                ) in counselors"
                                                :key="index"
                                                :value="counselor.id"
                                                :text="counselor.name"
                                                class="w-full"
                                            />
                                        </vs-select>
                                       
                                    </ValidationProvider>
                                </div>
                            </div>
                            
                  <div class="vx-row">
                    <div class="vx-col sm:w-1/1 w-full mt-4">
                      <ValidationProvider
                        v-slot="{ errors }"
                        name="Target ID"
                        vid="target_name"
                        rules="required"
                      >
                        <vs-input
                          v-model="form.target_name"
                          class="w-full "
                          label-placeholder="Target ID"
                          name="target_name"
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
                        name="Intake Year"
                        vid="intake_year"
                        rules="required"
                      >
                        <vs-input
                          v-model="form.intake_year"
                          class="w-full "
                          label-placeholder="Intake Year"
                          name="intake_year"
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
                        name="Intake Month"
                        vid="intake_month_name"
                        rules="required"
                      >
                        <vs-input
                          v-model="form.intake_month_name"
                          class="w-full "
                          label-placeholder="Intake Month"
                          name="intake_month_name"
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
                        name="Region"
                        vid="province_name"
                        rules="required"
                      >
                        <vs-input
                          v-model="form.province_name"
                          class="w-full "
                          label-placeholder="Region"
                          name="province_name"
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
                        name="Select University"
                        rules="required"
                      >
                        <vs-select
                          v-model="form.university_id"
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
                        <span class="text-danger text-sm">{{
                          errors[0]
                        }}</span>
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
                          v-model="form.program"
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
                      <ValidationProvider
                        v-slot="{ errors }"
                        name="Program Study"
                        vid="program_study"
                        rules="required"
                      >
                        <vs-input
                          v-model="form.program_study"
                          class="w-full "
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
                        name="Pathway"
                        rules="required"
                        vid="pathway"
                      >
                        <vs-select
                          v-model="form.pathway"
                          class="w-full select-large"
                          placeholder="Select Pathway"
                          autocomplete
                        >
                          <vs-select-item
                            v-for="(pathway, index) in pathways"
                            :key="index"
                            :value="pathway"
                            :text="pathway"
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
                    <div class="vx-col sm:w-1/1 w-full mt-4 ">
                      <ValidationProvider
                        v-slot="{ errors }"
                        name="Select Country"
                        rules="required"
                      >
                        <vs-select
                          v-model="form.country_id"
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
                  </div>
                  <div class="vx-row">
                    <div class="vx-col sm:w-1/1 w-full mt-4">
                      <ValidationProvider
                        v-slot="{ errors }"
                        name="Student ID"
                        vid="student_id"
                        rules="required"
                      >
                        <vs-input
                          v-model="form.std_id"
                          class="w-full "
                          label-placeholder="Student ID"
                          name="student_id"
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
                        name="Passport number"
                        vid="passport"
                        rules="required"
                      >
                        <vs-input
                          v-model="form.passport"
                          class="w-full "
                          label-placeholder="Passport number"
                          name="passport"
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
                        name="Date of birth"
                        vid="date_of_birth"
                        rules="required"
                      >
                        <vs-input
                          v-model="form.date_of_birth"
                          class="w-full "
                          type="date"
                          label-placeholder="Date of birth"
                          name="date_of_birth"
                        />
                        <span class="text-danger text-sm">
                          {{ errors[0] }}
                        </span>
                      </ValidationProvider>
                    </div>
                  </div>
                  <div class="vx-row">
                    <div class="vx-col w-full">
                      <div
                        class="mt-8 flex flex-wrap items-center justify-end"
                      >
                        <vs-button
                          class="button-with-loading vs-con-loading__container"
                          @click.prevent="updateRecord()"
                        >Update Record</vs-button>
                      </div>
                    </div>
                  </div>
                </form>
              </ValidationObserver>
</vs-popup>
</template>
<script>

import { pathways } from '../../includes/Pathways'
import { programs } from '../../includes/Programs'

export default {
    data(){
        return{
            activeDialog: false,
      universities: [],
      countries: [],
      programs,
      counselors:[],
      pathways,
      enquiryId: null,
      form: {
        counselor:null,
        university_id: null,
        pathway: null,
        program: null,
        program_study: null,
        country_id: null,
        target_name:null,
        intake_year:null,
        intake_month_name:null,
        province_name:null,
        std_id:null,
        passport:null,
        date_of_birth:null,
        counselor_id:null,
        province_id:null
      }
        }
    },
    mounted(){
        this.$root.$on('edit-record', obj => {
            this.activeDialog = true
            if(obj.id){
              this.enquiryId = obj.id
            this.form.country_id = obj.country_id
            this.form.pathway = obj.pathway
            this.form.program_study = obj.program_study
            this.form.program = obj.program
            this.form.university_id = obj.university_id
            this.form.counselor = obj.user.name
            this.form.counselor_id=obj.user.id
            this.form.target_name=obj.target_enquiry?.target_id ? obj.target_enquiry.target_id : ""
            this.form.intake_year=obj.target_enquiry?.intake_year ? obj.target_enquiry.intake_year : ""
            this.form.intake_month_name=obj.target_enquiry?.intake_month_name ? obj.target_enquiry.intake_month_name : ""
            this.form.province_name=obj.province.name
            this.form.passport=obj.pasport_number ? obj.pasport_number :""
            this.form.std_id=obj.student_id ? obj.student_id :""
            this.form.date_of_birth=obj.date_of_birth
            this.form.province_id=obj.province.id
            this.fetchUniversities()
            this.fetchCountries()
            console.log('object', obj);
            this.counselors = this.$store.state.activeCounselors;
            console.log(this.counselors);
            }
           
    })
    },
  methods: {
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
    updateRecord (){
      this.$vs.loading({
        scale: 0.9
      })
      console.log( this.form.counselor_id,this.form.university_id,
      this.form.pathway,
      this.form.program,
      this.form.program_study,
      this.form.country_id,
      this.form.target_name,
      this.form.intake_year,
      this.form.intake_month_name,
      this.form.province_id,
      this.form.std_id,
      this.form.passport,
      this.form.date_of_birth);
              axios
                .post(`/api/admin/editRecord`,{
                  id:this.enquiryId ,
                  counselor_id:this.form.counselor_id,
                  university_id:this.form.university_id,
                  pathway:this.form.pathway,
                  program:this.form.program,
                  program_study:this.form.program_study,
                  country_id:this.form.country_id,
                  target_name:this.form.target_name,
                  intake_year:this.form.intake_year,
                  intake_month_name:this.form.intake_month_name,
                  province_id:this.form.province_id,
                  std_id:this.form.std_id,
                  passport:this.form.passport,
                  date_of_birth:this.form.date_of_birth
                }
                )
                .then((response) => {
                  if (response.data.status === 200) {
                        this.ToasterSuccess(response.data.message);
                        this.$emit('enquiries-refresh')
                        this.activeDialog=false
                        this.$vs.loading.close()
                  }else{
                    this.ToasterFailed(response.data.message);
                    this.$vs.loading.close()

                  }
                })
                .catch((err) => {
                    if (err.response.status === 404) {
                        this.ToasterFailed("Target not found.");
                    }
                })
                .finally(() => {});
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