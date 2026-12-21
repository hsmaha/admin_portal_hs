<template>
  <div>
    <vs-button
      class="bg-primary-gradient mr-4"
      icon-pack="feather"
      icon="icon-edit"
      @click="activePrompt = true"
      >Change Starting Date</vs-button
    >
    <vs-popup title="Change Starting Date" :active.sync="activePrompt">
      <ValidationObserver ref="form">
        <form @keyup.enter="changeDate()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                name="Start Date"
                v-slot="{ errors }"
                rules="required"
                vid="start_date"
              >
                <label class="vs-select--label">Start Date</label>
                <flat-pickr
                  class="w-full"
                  label="Start Date"
                  placeholder="Start Date"
                  v-model="form.starting_date"
                  :config="configFromdateTimePicker"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>

          <div class="vx-row">
            <div class="vx-col w-full mt-4">
              <ValidationProvider
                name="Select Country"
                v-slot="{ errors }"
                rules="required"
                vid="selected_countries"
              >
                <vs-select
                  v-model="form.selected_countries"
                  class="w-full select-large"
                  label="Select Country"
                  placeholder="Select Country"
                  autocomplete
                  multiple
                >
                  <vs-select-item
                    :key="index"
                    :value="item.id"
                    :text="item.name"
                    v-for="(item, index) in countries"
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
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="changeDate()"
                  >Change Date</vs-button
                >
                <vs-button
                  class="ml-4"
                  type="border"
                  color="warning"
                  @click="clearFields"
                  >Reset</vs-button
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
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
export default {
  props: ['country', 'type'],
  components: {
    flatPickr,
  },
  data() {
    return {
      activePrompt: false,
      configFromdateTimePicker: {
        minDate: new Date(),
        maxDate: null,
      },
      countries: [],
      form: {
        starting_date: null,
        selected_countries: [this.country ? this.country : 0],
        type: this.type
      },
    };
  },

  methods: {
    fetchCountries() {
      axios
        .get(route("admin.courses.countries"))
        .then((response) => {
          this.countries = response.data;
        })
        .finally(() => {
        });
    },
    changeDate() {
      this.$vs.loading({
        container: ".button-with-loading",
        scale: 0.45,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close(".button-with-loading > .con-vs-loading");
          return;
        }

        axios
          .post(route("admin.courses.changenextdate"), this.form)
          .then((response) => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message);
              this.$emit("datechanged");
              // this.clearFields();
            } else {
              this.ToasterFailed("Something went wrong.");
            }
          })
          .catch((error) => {
            if (error.response.status === 422) {
              this.$refs.form.setErrors(error.response.data.errors);
            }
            this.ToasterFailed(error.response.data.message);
          })
          .finally(() => {
            this.$vs.loading.close(".button-with-loading > .con-vs-loading");
          });
      });
    },
    clearFields() {
      this.form.starting_date = null;
        this.form.selected_countries = [];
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
  mounted() {
    this.fetchCountries();
  },
};
</script>
