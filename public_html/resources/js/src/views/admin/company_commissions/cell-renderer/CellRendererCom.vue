<template>
  <div>
    <div v-if="this.params.data.councelor_commission === 'false'">
      <button class="payButton" @click="UpdateCommission()">
        <a class="text-white" href="javascript:void(0)">Add Commission</a>
      </button>
    </div>
    <div v-else class="mt-4">
      <vs-chip class="ag-grid-cell-chip" color="success">
        <span>Updated</span>
      </vs-chip>
    </div>
    <vs-popup
      title="Confirm Payment"
      :active.sync="activePrompt"
      button-close-hidden
      @close="closePopup"
    >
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
            <div class="sm:w-1/3 mt-4 pt-4">
              <ValidationProvider v-slot="{ errors }" name="Currency" rules="required">
                <vs-select
                  v-model="currency"
                  class="w-full select-large pt-1"
                  placeholder="Currency"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(currency, index) in currencies"
                    :key="index"
                    :value="currency"
                    :text="currency"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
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
            <vs-button @click="commPaid()">Confirm </vs-button>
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
  name: "CellRendererPay",
  components: {},
  data() {
    return {
      activePrompt: false,
      Installments: [
        "1st Installment",
        "2nd Installment",
        "3rd Installment",
        "4th Installment",
        "5th Installment",
        "Full Payment",
      ],
      currency: null,
      currencies: [],
      fee_rate: "",
      commission_due_on_fee: "",
      tuition_fee: "",
    };
  },
  mounted() {
    this.fetchCurrencies();
  },
  methods: {
    UpdateCommission() {
      console.log("changes", this.params.data);
      console.log("data", this.params.data.id);
      this.activePrompt = true;
    },
    Closedialog() {
      this.activePrompt = false;
    },
    fetchCurrencies() {
      axios
        .get(`/api/admin/currencies`)
        .then((response) => {
          console.log("currency", response.data);
          this.currencies = response.data.data;
        })
        .finally(() => {
          console.log("currency");
        });
    },
    commPaid() {
      this.$vs.loading({
        scale: 0.9,
      });
      this.$refs.commForm.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }
        axios
          .post(`/api/admin/updateStaffCom`, {
            enq_id: this.params.data.id,
            tuition_fee: this.tuition_fee,
            currency: this.currency,
            rate: this.fee_rate,
            com_due_on_fee: this.commission_due_on_fee,
          })
          .then((response) => {
            console.log("currency", response.data);
            this.activePrompt = false;
            this.ToasterSuccess("Updated");
            this.$root.$emit("updated-commission");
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
