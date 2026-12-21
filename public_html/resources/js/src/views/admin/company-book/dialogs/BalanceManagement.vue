<template>
  <div>
    <vs-button
      class="bg-primary-gradient w-full"
      icon-pack="feather"
      icon="icon-edit"
      @click="activePrompt = true"
      >Manage Bank Balance</vs-button
    >

    <vs-popup title="Manage Bank Balance" :active.sync="activePrompt">
      <ValidationObserver ref="form">
        <form @keyup.enter="saveHolidays()">
          <div
            v-for="(item, index) in items"
            :id="item.id"
            :key="index"
            class="flex vx-row"
          >
            <div class="flex-1 vx-col">
              <ValidationProvider
                v-slot="{ errors }"
                name="Month"
                rules="required"
                vid="Month"
              >
                <label class="vs-select--label">Month</label>
                <flat-pickr
                  v-model="item.date"
                  :config="pickerConfig"
                  class="w-full"
                  label="Date"
                  placeholder="Date"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>

            <div class="flex-1 vx-col">
              <ValidationProvider
                v-slot="{ errors }"
                name="Initial Balance"
                rules="required"
                vid="name"
              >
                <vs-input
                  v-model="item.initialBalance"
                  class="w-full"
                  label="Initial Balance"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>

            <div class="vx-col sm:w-1/4 w-full mt-4">
              <vs-button
                class="mt-4"
                type="border"
                color="danger"
                icon-pack="feather"
                icon="icon-minus"
                icon-after
                @click="removeItem(index)"
              />
            </div>
          </div>
          <div class="vx-col w-full mt-4">
            <hr />
            <vs-button
              class="mt-4"
              type="border"
              color="success"
              icon-pack="feather"
              icon="icon-plus"
              icon-after
              @click="repeateAgain"
            />
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="saveHolidays()"
                  >Save</vs-button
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
import monthSelectPlugin from "flatpickr/dist/plugins/monthSelect";
import "flatpickr/dist/flatpickr.css";
export default {
  components: {
    flatPickr,
  },
  data() {
    return {
      activePrompt: false,
      reviews: [],
      items: [
        {
          id: 1,
          date: null,
          initialBalance: null,
        },
      ],
      pickerConfig: {
        dateFormat: "Y-m",
        altInput: true,
        altFormat: "F Y", // Displays "March 2025" instead of "2025-03"
        plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: "Y-m" })],
      },
      nextBoxId: 2,
    };
  },
  watch: {
    activePrompt() {
      if (this.activePrompt === true) {
        this.fetchHolidays();
      }
    },
  },

  methods: {
    repeateAgain() {
      this.items.push({
        id: (this.nextBoxId += 1),
        date: null,
        description: null,
      });
    },
    removeItem(index) {
      this.items.splice(index, 1);
    },
    saveHolidays() {
      // return;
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
          .post(route("admin.attendance.holidays"), this.items)
          .then((response) => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message);
              this.$emit("holidaysaved");
              this.clearFields();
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
    fetchHolidays() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios.get("/api/admin/getbalances").then((response) => {
        console.log("bal", response);

        if (response.data.length > 0) {
          this.items = response.data;
        }
        this.$vs.loading.close();
      });
    },
    clearFields() {
      this.title = null;
      this.parent_category_id = null;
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
<style lang="scss">
.con-vs-popup .vs-popup {
  width: 800px;
}
</style>
