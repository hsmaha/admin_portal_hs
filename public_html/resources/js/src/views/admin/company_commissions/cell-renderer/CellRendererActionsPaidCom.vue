<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <vs-dropdown vs-custom-content vs-trigger-click vs-drop-right class="cursor-pointer">
      <feather-icon
        icon="SettingsIcon"
        svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      />
      <vs-dropdown-menu>
        <ul style="min-width: 11rem">
          <!-- <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="editRecord()"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Edit</span>
          </li> -->

          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="viewRecord()"
          >
            <feather-icon icon="PrinterIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">View</span>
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
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
    <vs-popup title="Commission Details" :active.sync="activePrompt" @close="closePopup">
      <div class="vx-row">
        <div class="vx-col sm:w-1/2 w-full mt-4">
          <label><b>Enquiry ID </b></label>
          <p>{{ this.params.data.enq_id }}</p>
        </div>
        <div class="vx-col sm:w-1/2 w-full mt-4">
          <label><b>Student Name</b></label>
          <p>{{ this.std_name }}</p>
        </div>
      </div>
      <div class="vx-row">
        <div class="vx-col sm:w-1/2 w-full mt-4">
          <label><b>Tuition Fee</b></label>
          <p>{{ this.commission_due_on_fee + this.currency }}</p>
        </div>
        <div class="vx-col sm:w-1/2 w-full mt-4">
          <label><b>Dues</b></label>
          <p>{{ this.pending_dues }}</p>
        </div>
      </div>
      <div class="vx-row">
        <div class="vx-col sm:w-1/2 w-full mt-4">
          <label><b>Recieved</b></label>
          <p>{{ this.fee_rate }}</p>
        </div>
        <div class="vx-col sm:w-1/2 w-full mt-4">
          <label><b>Installment</b></label>
          <p>{{ this.installment }}</p>
        </div>
      </div>
      <div class="vx-row">
        <div class="vx-col sm:w-1/2 w-full mt-4">
          <label><b>Rate</b></label>
          <p>{{ this.fee_rate }}</p>
        </div>
        <div class="vx-col sm:w-1/2 w-full mt-4">
          <label><b>In Rupees</b></label>
          <p>{{ this.commission_due_on_fee }}</p>
        </div>
      </div>
    </vs-popup>
    <vs-popup title="Edit Details" :active.sync="editPrompt" @close="closePopup">
      <ValidationObserver ref="commForm">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Tuition Fee"
                vid="fee_in_country"
                rules="required|numeric"
              >
                <label><small>Tuition Fee</small></label>

                <vs-input
                  class="w-full"
                  placeholder="Tuition Fee"
                  v-model="tuition_fee"
                />

                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="sm:w-1/3 mt-2 pt-4">
              <label><small>Currency</small></label>
              <p>{{ currency }}</p>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Commission due on fee"
                vid="commission_due_on_fee"
                rules="required|numeric"
              >
                <label><small>Commission due on fee</small></label>

                <vs-input
                  class="w-full"
                  placeholder="Commission due on fee"
                  v-model="commission_due_on_fee"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Rate"
                vid="rate"
                rules="required"
              >
                <label><small>Rate</small></label>

                <vs-input
                  type="text"
                  class="w-full"
                  placeholder="Rate"
                  v-model="fee_rate"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="mt-8 flex flex-wrap items-center justify-end">
            <vs-button @click="updatePay()">Confirm </vs-button>
            <a href="javascript:void(0)" class="ml-4 mr-4" @click="Closedialog()"
              >Cancel</a
            >
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>

<script>
export default {
  name: "CellRendererActions",
  components: {},
  data() {
    return {
      editPrompt: false,
      tuition_fee: "",
      activePrompt: false,
      commission_due_on_fee: "",
      fee_rate: "",
      currency: null,
      std_name: "",
      enq_id: "",
    };
  },
  mounted() {
    this.enq_id = this.params.data.enq_id;
    this.tuition_fee = this.params.data.tuition_fee;
    this.commission_due_on_fee = this.params.data.com_due_on_fee;
    this.currency = this.params.data.currency;
    this.fee_rate = this.params.data.rate_today;
    this.std_name = this.params.data.first_name + " " + this.params.data.last_name;
    this.pending_dues = this.params.data.pending_dues;
  },
  methods: {
    updatePay() {
      console.log(
        this.tuition_fee,
        this.commission_due_on_fee,
        this.currency,
        this.fee_rate
      );

      this.$vs.loading({
        scale: 0.9,
      });
      this.$refs.commForm.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }
        console.log();
        axios
          .post(`/api/admin/updateComData/${this.params.data.id}`, {
            tuition_fee: this.tuition_fee,
            currency: this.currency,
            rate: this.fee_rate,
            com_due_on_fee: this.commission_due_on_fee,
          })
          .then((response) => {
            console.log("commission update", response.data);
            this.editPrompt = false;
            this.ToasterSuccess("Updated");
            this.$root.$emit("done-payment");
          })
          .finally(() => {
            this.$vs.loading.close();
          });
      });
    },
    editRecord() {
      this.editPrompt = true;
    },
    viewRecord() {
      this.activePrompt = true;
      console.log("view", this.params.data);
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
        .delete(`/api/admin/deleteComPayment/${this.params.data.id}`)
        .then((resp) => {
          // if (resp.data.status) {
          this.removeSelected();
          this.ToasterSuccess(resp.data.message);
          // } else {
          //   this.ToasterFailed("Something went wrong.");
          // }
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
