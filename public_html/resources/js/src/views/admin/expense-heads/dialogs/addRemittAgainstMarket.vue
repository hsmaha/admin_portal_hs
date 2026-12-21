<template>
  <div>
    <vs-button @click="slipPrompt = true">Add New</vs-button>
    <vs-popup
      title="Add New Remittance Against Marketing"
      :active.sync="slipPrompt"
      @close="close()"
    >
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Country"
                rules="required"
              >
                <label><small>Country</small></label>

                <vs-select
                  v-model="country_id"
                  class="w-full select-large"
                  placeholder="Select Country"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(item, index) in countries"
                    :key="index"
                    :value="item.id"
                    :text="item.name"
                    class="w-full mt-4"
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
                name="Select University"
                rules="required"
              >
                <label><small>University</small></label>

                <vs-select
                  v-model="university_id"
                  class="w-full select-large"
                  @input="fetchEnquiries"
                  placeholder="Select University"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(university, index) in universities"
                    :key="index"
                    :value="university.title"
                    :text="university.title"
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
                name="Enter Amount"
                rules="required|integer"
                vid="expenseAmount"
              >
                <vs-input v-model="expenseAmount" class="w-full" label="Enter Amount" />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Description"
                rules="required"
                vid="expenseDesc"
              >
                <vs-input
                  v-model="expenseDesc"
                  class="w-full"
                  label="Enter Description"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <div class="ml-auto float-right">
                  <vs-button id="button-with-loading" class="mt-2" @click="AddRenittance"
                    >Submit</vs-button
                  >
                </div>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>
<script>
export default {
  data() {
    return {
      slipPrompt: false,
      universities: [],
      countries: [],
      expenseDesc: "",
      country_id: "",
      university_id: "",
      expenseAmount: "",
    };
  },
  watch: {
    country_id(newValue, oldValue) {
      this.fetchUniversities();
    },
  },

  mounted() {
    this.fetchCountries();
    this.fetchUniversities();
  },
  methods: {
    fetchCountries() {
      axios
        .get(route("admin.courses.countries"))
        .then((response) => {
          console.log("country");
          this.countries = response.data;
        })
        .finally(() => {});
    },
    fetchUniversities() {
      axios
        .get(route("admin.application.universities"), {
          params: {
            country_id: this.country_id,
          },
        })
        .then((response) => {
          this.universities = response.data;
          console.log("uni", this.universities);
        });
    },
    AddRenittance() {
      this.$vs.loading({
        scale: 0.9,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }
        console.log("chala");
        axios
          .post(`/api/admin/AddRemitMarket`, {
            expenseAmount: this.expenseAmount,
            country: this.country_id,
            university: this.university_id,
            expenseDesc: this.expenseDesc,
          })
          .then((response) => {
            console.log("add", response);
            if (response.data.status == 200) {
              this.$vs.loading.close();
              this.$emit("remit-market");
              this.expenseDesc = "";
              this.expenseAmount = "";
              this.country_id = "";
              this.university_id = "";
              this.slipPrompt = false;
              this.ToasterSuccess("Added Successfully");
            } else {
              this.$vs.loading.close();
              this.ToasterFailed("Something went wrong.");
            }
          })
          .finally(() => {
            this.$vs.loading.close();
          });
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
