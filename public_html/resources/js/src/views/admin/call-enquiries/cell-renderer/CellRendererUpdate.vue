<template>
  <div>
    <button class="payButton" @click="ConfirmUpdate()">
      <a class="text-white" href="javascript:void(0)">Update</a>
    </button>

    <vs-popup title="Confirm Lead" :active.sync="confimPrompt">
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <p><b>What is the highest level of education you have completed?</b></p>
              <ValidationProvider
                v-slot="{ errors }"
                name="Program"
                vid="program"
                rules="required"
              >
                <vs-select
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
              <p><b>When did you finish your most recent qualification?</b></p>
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Year Completion"
                vid="year_completion"
                rules="required"
              >
                <vs-select
                  class="w-full select-large"
                  placeholder="Select Year Completion"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(year, index) in years"
                    :key="index"
                    :value="year"
                    :text="year"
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
              <p><b>Do you have any study gap?</b></p>
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Option"
                vid="study_gap"
                rules="required"
                ><vs-select
                  class="w-full select-large"
                  placeholder="Any study gap?"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(gap, index) in gapOpt"
                    :key="index"
                    :value="gap"
                    :text="gap"
                    class="w-full"
                  />
                </vs-select>

                <!-- <vs-input class="w-full" name="study_gap" /> -->
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <p>
                <b>
                  Have you taken any English language proficiency tests? If yes Please
                  specify the test score</b
                >
              </p>
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Option"
                vid="ielts"
                rules="required"
                ><vs-select
                  v-model="ielts"
                  class="w-full select-large"
                  placeholder="Select Option"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(ielts, index) in ieltsOpt"
                    :key="index"
                    :value="ielts"
                    :text="ielts"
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
              <vs-input
                v-if="this.ielts == 'Yes'"
                class="w-full"
                name="score"
                placeholder="IELTS Score"
              />
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="updateEnquiry()"
                  >Submit</vs-button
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
import { programs } from "../../includes/Programs";
export default {
  name: "UpdateStatus",
  components: {},
  data() {
    return {
      years: [],
      confimPrompt: false,
      programs,
      gapOpt: ["Yes", "No"],
      ieltsOpt: ["Yes", "No"],
      ielts: "",
    };
  },
  methods: {
    ConfirmUpdate() {
      console.log("clicked");
      this.confimPrompt = true;
      this.generateYears();
      console.log("clicked", this.confimPrompt);
    },
    generateYears() {
      const yearsTemp = [];
      for (let i = new Date().getFullYear(); i >= new Date().getFullYear() - 10; i--) {
        yearsTemp.push(i);
      }
      this.years = yearsTemp;
    },
    updateEnquiry() {
      axios
        .post(`/api/admin/timez`)
        .then((response) => {
          console.log(response);
        })
        .catch((error) => {
          console.log(error);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
  },
};
</script>
<style>
.payButton {
  padding: 0.3rem 2rem !important;
  background-color: #7367f0;
  border-radius: 10%;
  border: none;
}
.afont {
  color: white !important;
}
</style>
