<template>
  <div>
    <vs-button
      class="p-2"
      color="primary"
      icon-pack="feather"
      icon="icon-plus"
      icon-after
      @click="activePrompt = true"
      >ADD AMOUNT</vs-button
    >
    <vs-popup title="ADD AMOUNT" :active.sync="activePrompt">
      <ValidationObserver ref="form">
        <form @keyup.enter="savePettyCash()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Region"
                rules="required"
                vid="province_id"
              >
                <vs-select
                  v-model="form.province_id"
                  class="w-full select-large"
                  placeholder="Select Region"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(province, index) in provinces"
                    :key="index"
                    :value="province.value"
                    :text="province.name"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-col sm:w-1/1 w-full mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Amount"
              rules="required|double"
              vid="amount"
            >
              <vs-input v-model="form.amount" class="w-full" placeholder="Amount" />
              <span class="text-danger text-sm">{{ errors[0] }}</span>
            </ValidationProvider>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Incentive Year and Month"
                rules="required"
                vid="date"
              >
                <label>Select Year and Month</label>
                <flat-pickr
                  v-model="form.date"
                  :config="pickerConfig"
                  class="w-full"
                  label="Incentive Year and Month"
                  placeholder="Incentive Year and Month"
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
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="savePettyCash()"
                  >Save Entry</vs-button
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
import monthSelectPlugin from "flatpickr/dist/plugins/monthSelect/index.js";
import "flatpickr/dist/plugins/monthSelect/style.css";
export default {
  components: {
    flatPickr,
  },
  props: {
    regionId: {
      type: Number,
    },
  },
  data() {
    return {
      activePrompt: false,
      pickerConfig: {
        plugins: [
          new monthSelectPlugin({
            shorthand: true, //defaults to false
            dateFormat: "Y-m-d", //defaults to "F Y"
            altFormat: "F Y", //defaults to "F Y"
          }),
        ],
      },
      provinces: [
        { name: "Karachi DHA", value: "karachi_petty_cash" },
        { name: "Karachi Gulshan", value: "karachigul_petty_cash" },
        { name: "Lahore", value: "lahore_petty_cash" },
        { name: "Islamabad", value: "islamabad_petty_cash" },
      ],
      form: {
        amount: null,
        purpose: null,
        date: null,
        province_id: "",
      },
    };
  },
  // mounted() {
  //   this.fetchProvinces();
  // },
  watch: {
    "form.province_id"(newValue) {
      console.log("Selected date:", newValue); // Log the new value
    },
  },
  methods: {
    savePettyCash() {
      this.$vs.loading({
        container: ".button-with-loading",
        scale: 0.45,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close(".button-with-loading > .con-vs-loading");
          return;
        }
        const formData = {
          ...this.form,
        };
        axios
          .post(route("admin.settings.update"), formData)
          .then((response) => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message);
              this.activePrompt = false;
              this.clearFields();
              this.$emit("petty-cash-saved");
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
      this.form.amount = null;
      this.form.date = null;
      this.form.purpose = null;
    },
    fetchProvinces() {
      axios
        .get(route("admin.provinces"))
        .then((response) => {
          this.provinces = response.data;
        })
        .finally(() => {});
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
