<template>
  <div>
    <vs-button
      class="bg-primary-gradient w-full"
      icon-pack="feather"
      icon="icon-edit"
      @click="activePrompt = true"
      >Manage Holidays</vs-button
    >

    <vs-popup title="Manage Holidays" :active.sync="activePrompt">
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
                name="Holiday Date"
                rules="required"
                vid="Holiday Date"
              >
                <label class="vs-select--label">Holiday Date</label>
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
                name="Holiday Description"
                rules="required"
                vid="name"
              >
                <vs-input
                  v-model="item.description"
                  class="w-full"
                  label="Holiday Description"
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
          description: null,
        },
      ],
      pickerConfig: {
        dateFormat: "Y-m-d",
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
      axios.get(route("admin.attendance.fetch.holidays")).then((response) => {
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
