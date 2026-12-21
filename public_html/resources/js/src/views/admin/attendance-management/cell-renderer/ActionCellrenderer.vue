<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <vs-dropdown vs-custom-content vs-trigger-click vs-drop-right class="cursor-pointer">
      <feather-icon
        icon="SettingsIcon"
        svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      />
      <vs-dropdown-menu>
        <ul style="min-width: 11rem">
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="editRecord()"
            v-permission="'edit_attendance'"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Edit</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>

    <vs-popup
      title="Update Record"
      :active.sync="modalShow"
      button-close-hidden
      @close="hiddenClose"
    >
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="check in"
                vid="check_in"
                rules="required"
              >
                <vs-input
                  v-model="check_in"
                  class="w-full mt-4"
                  label="check in"
                  name="check_in"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="check out"
                vid="check_out"
                rules="required"
              >
                <vs-input
                  v-model="check_out"
                  class="w-full mt-4"
                  label="check out"
                  name="check_out"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
              <ValidationProvider
                v-slot="{ errors }"
                name="late"
                vid="user_late"
                rules="required"
              >
                <vs-input
                  v-model="user_late"
                  class="w-full mt-4"
                  label="late"
                  name="user_late"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>

              <ValidationProvider
                v-slot="{ errors }"
                name="penalty"
                vid="user_penalty"
                rules="required"
              >
                <vs-input
                  v-model="user_penalty"
                  class="w-full mt-4"
                  label="penalty"
                  name="user_penalty"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>

              <ValidationProvider
                v-slot="{ errors }"
                name="halfday"
                vid="user_halfday"
                rules="required"
              >
                <vs-input
                  v-model="user_halfday"
                  class="w-full mt-4"
                  label="halfday"
                  name="user_halfday"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>

              <ValidationProvider
                v-slot="{ errors }"
                name="holiday"
                vid="user_holiday"
                rules="required"
              >
                <vs-input
                  v-model="user_holiday"
                  class="w-full mt-4"
                  label="holiday"
                  name="user_holiday"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>

              <ValidationProvider
                v-slot="{ errors }"
                name="absent"
                vid="user_absent"
                rules="required"
              >
                <vs-input
                  v-model="user_absent"
                  class="w-full mt-4"
                  label="absent"
                  name="user_absent"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>

              <ValidationProvider
                v-slot="{ errors }"
                name="justify"
                vid="user_justify"
                rules="required"
              >
                <vs-input
                  v-model="user_justify"
                  class="w-full mt-4"
                  label="justify"
                  name="user_justify"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <vs-button
            class="btn btn-success"
            style="float: right; margin-top: 10px; margin-right: 5px"
            @click="updateAtten()"
            >Submit Changes</vs-button
          >
          <vs-button
            class="btn btn-success"
            style="float: right; margin-top: 10px; margin-right: 5px"
            @click="closePopup()"
            >Cancel</vs-button
          >
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>

<script>
export default {
  name: "CellRendererActions",
  data() {
    return {
      modalShow: false,
      check_in: "",
      check_out: "",
      user_late: "",
      user_penalty: "",
      user_halfday: "",
      user_holiday: "",
      user_absent: "",
      user_justify: "",
    };
  },
  methods: {
    editRecord() {
      console.log("data get", this.params.data);
      this.modalShow = true;
      this.check_in = this.params.data.check_in;
      this.check_out = this.params.data.check_out;
      this.user_late = this.params.data.late;
      this.user_penalty = this.params.data.penalty;
      this.user_halfday = this.params.data.half_days;
      this.user_holiday = this.params.data.is_holiday;
      this.user_absent = this.params.data.is_absent;
      this.user_justify = this.params.data.justify_reason;
    },
    closePopup() {
      console.log("chala");
      this.modalShow = false;
    },
    hiddenClose(value) {
      if (!value) this.modalShow = true;
    },
    updateAtten() {
      this.$vs.loading({
        scale: 0.9,
      });

      axios
        .post(`/api/admin/updateAtten/${this.params.data.id}`, {
          check_in: this.check_in,
          check_out: this.check_out,
          late: this.user_late,
          penalty: this.user_penalty,
          halfday: this.user_halfday,
          holiday: this.user_holiday,
          absent: this.user_absent,
          user_justify: this.user_justify,
        })
        .then((response) => {
          console.log(response, "update attendance");
          this.modalShow = false;
          this.$root.$emit("attendance-update");
          this.ToasterSuccess("Updated Successfully");
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.ToasterFailed(err);
          this.$vs.loading.close();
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
