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
            @click="editIncentive()"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Edit</span>
          </li>

          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="generateSlip()"
          >
            <feather-icon icon="PrinterIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Generate Slip</span>
          </li>
          <vs-divider class="m-1" />
          <li
            v-permission="'payment_delete_action'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmDeleteRecord()"
          >
            <feather-icon icon="Trash2Icon" svg-classes="w-4 h-4" />
            <span class="ml-2">Delete</span>
          </li>

          <li
            v-if="this.params.data.floor_inc == true"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="claimFloorIncen()"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Claim Floor Incentive</span>
          </li>

          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="claimRefund()"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Refund</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
    <vs-popup title="" :active.sync="modalShow" button-close-hidden @close="hiddenClose">
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Date"
                rules="required"
                vid="start_date"
              >
                <flat-pickr
                  v-model="date"
                  class="w-full"
                  label="Date"
                  placeholder="Date"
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
            @click="RequestRefund()"
            >Ok</vs-button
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
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

export default {
  name: "CellRendererActions",
  components: {
    flatPickr,
  },

  data() {
    return {
      modalShow: false,
      date: null,
    };
  },
  methods: {
    closePopup() {
      console.log("chala");
      this.modalShow = false;
    },
    hiddenClose(value) {
      if (!value) this.modalShow = true;
    },
    claimFloorIncen() {
      console.log("data get", this.params.data);
      this.$vs.dialog({
        type: "confirm",
        color: "success",
        title: "Confirm Claim",
        text: "Request Floor Incentive",
        accept: this.ClaimConfirm,
        acceptText: "Claim",
      });
    },
    claimRefund() {
      console.log("data get", this.params.data);
      this.modalShow = true;
    },
    RequestRefund() {
      this.$vs.loading({
        scale: 0.9,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          console.log("if chala");
          this.$vs.loading.close();
          return;
        }
        axios
          .post(`/api/admin/claimRefund`, {
            incentive_month_year: this.params.data.created_at,
            std_name: this.params.data.enquiry.name,
            enquiry_id: this.params.data.enquiry_id,
            uid: this.params.data.user.id,
            uname: this.params.data.user.name,
            inc_id: this.params.data.id,
            amount: this.params.data.amount / 2,
            audit_date: this.date,
          })
          .then((response) => {
            if (response.data.status == 200) {
              this.ToasterSuccess(response.data.message);
              this.modalShow = false;
              this.date = null;
              this.$root.$emit("refund-claim");
              this.$vs.loading.close();
            } else {
              this.ToasterFailed("Something went wrong.");
            }
          })
          .catch((error) => {
            this.$vs.loading.close();
            this.ToasterFailed(error.response.data.message);
          })
          .finally(() => {
            this.$vs.loading.close();
          });
      });
    },
    ClaimConfirm() {
      const user = JSON.parse(localStorage.getItem("admin_user"));
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/claimFloorInc`, {
          inc_id: this.params.data.id,
          enquiry_id: this.params.data.enquiry_id,
          incentive_month_year: this.params.data.created_at,
          user: this.params.data.user,
          payment_id: this.params.data.payment_id,
          floor_inc_amount: 5000,
          fl_inc_claimed_by: user,
        })
        .then((resp) => {
          if (resp.data.status == 200) {
            this.ToasterSuccess(resp.data.message);
          } else {
            this.ToasterFailed(resp.data.message);
          }
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          this.ToasterFailed(err.response.data.message);
        });
    },
    generateSlip() {
      this.$router.push({
        name: "admin-incentive-slip",
        params: {
          id: this.params.data.id,
        },
      });
    },
    editIncentive() {
      this.$root.$emit("edit-incentive", this.params.data);
    },
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Delete",
        text: "You are about to delete incentive entry. This Action is irreversible",
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },
    deleteRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .delete(route("admin.incentive.destroy", [this.params.data.id]))
        .then((resp) => {
          if (resp.data.status) {
            this.removeSelected();
            this.ToasterSuccess(resp.data.message);
          } else {
            this.ToasterFailed("Something went wrong.");
          }
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          this.ToasterFailed(err.response.data.message);
        });
    },
    removeSelected() {
      const selectedData = this.params.api.getSelectedRows();
      this.params.api.updateRowData({ remove: selectedData });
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
