<template>
  <vs-popup
    title="Fill Information before moving lead to Visa Center"
    :active.sync="activePrompt"
    @close="close()"
  >
    <ValidationObserver ref="form">
      <form @keyup.enter="moveRecordToVisaCenter()">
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
              <span class="text-danger text-sm">{{ errors[0] }}</span>
            </ValidationProvider>
          </div>
        </div>

        <div class="vx-row" v-if="form.university_id === 202">
          <div class="vx-col sm:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="other university"
              vid="other_university"
              rules="required"
            >
              <vs-input
                v-model="form.other_university"
                class="w-full"
                label-placeholder="Enter Other University name"
                name="other_university"
                type="text"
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
              name="Program Study"
              vid="program_study"
              rules="required"
            >
              <vs-input
                v-model="form.program_study"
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
          <div class="vx-col sm:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Select Country"
              rules="required"
            >
              <vs-select
                v-model="form.country_id"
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
              name="Student ID"
              vid="student_id"
              rules="required"
            >
              <vs-input
                v-model="form.student_id"
                class="w-full"
                label-placeholder="Student ID"
                name="student_id"
                type="number"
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
              name="Pasport Number"
              vid="pasport_number"
              rules="required"
            >
              <vs-input
                v-model="form.pasport_number"
                class="w-full"
                label-placeholder="Pasport Number"
                name="pasport_number"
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
              name="Date of Birth"
              vid="date_of_birth"
              rules="required"
            >
              <label>Date of Birth</label>
              <vs-input
                v-model="form.date_of_birth"
                class="w-full"
                name="date_of_birth"
                type="date"
              />
              <span class="text-danger text-sm">
                {{ errors[0] }}
              </span>
            </ValidationProvider>
          </div>
        </div>
        <div class="vx-row">
          <div class="vx-col w-full">
            <div class="mt-8 flex flex-wrap items-center justify-end">
              <vs-button class="mr-3" @click.prevent="moveRecordToVisaCenter()"
                >Save & Move</vs-button
              >
              <vs-button class="" color="danger" @click="activePrompt = false"
                >Cancel</vs-button
              >
            </div>
          </div>
        </div>
      </form>
    </ValidationObserver>
  </vs-popup>
</template>

<script>
import { pathways } from "../../includes/Pathways.js";
import { programs } from "../../includes/Programs.js";
export default {
  props: {
    isMoveVisaCenterActive: {
      type: Boolean,
    },
    enquiryId: {
      required: true,
    },
  },
  data() {
    return {
      activePrompt: false,
      universities: [],
      countries: [],
      programs,
      pathways,
      form: {
        university_id: null,
        pathway: null,
        program: null,
        program_study: null,
        country_id: null,
        other_university: null,
      },
    };
  },
  watch: {
    isMoveVisaCenterActive(val) {
      this.activePrompt = val;
      if (val) {
        this.fetchUniversities();
        this.fetchCountries();
      }
    },
  },

  methods: {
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
    moveRecordToVisaCenter() {
      this.$vs.loading({
        scale: 0.9,
      });

      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }
        axios
          .post(route("admin.enquiry.move-to-visacenter", this.enquiryId), this.form)
          .then((resp) => {
            if (resp.data.status === true) {
              this.$emit("enquiries-refresh");
              this.activePrompt = false;
              this.ToasterSuccess(resp.data.message);
            } else {
              this.ToasterFailed("Something went wrong.");
            }
          })
          .catch((err) => {
            this.ToasterFailed(err.response.data.message);
          })
          .finally(() => {
            this.$vs.loading.close();
          });
      });
    },
    fetchUniversities() {
      axios.get(route("admin.application.universities")).then((response) => {
        this.universities = response.data;
      });
    },
    close() {
      this.$emit("close");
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
