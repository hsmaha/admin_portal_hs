<template>
  <vs-popup title="Add Discount" :active.sync="isAddDialogActive" @close="$emit('close')">
    <ValidationObserver ref="form1">
      <form>
        <ValidationProvider v-slot="{ errors }" name="Type" rules="required" vid="Type">
          <vs-select
            v-model="payment_action"
            class="w-full select-large"
            placeholder="Select Type"
            autocomplete
          >
            <vs-select-item
              v-for="(action, index) in payment_actions"
              :key="index"
              :value="action"
              :text="action"
              class="w-full"
            />
          </vs-select>
        </ValidationProvider>

        <ValidationProvider>
          <div class="w-full" v-if="payment_action == 'Discount'">
            <vs-select
              v-model="dis_amount"
              class="w-full select-large mt-2 mb-2"
              placeholder="Select How much amount you want to give as a discount"
              autocomplete
            >
              <vs-select-item
                v-for="(dis, index) in filterItems(total, this.dues)"
                :key="index"
                :value="dis"
                :text="dis"
                class="w-full"
              />
              <vs-select-item value="Other amount" text="Other amount" class="w-full" />
            </vs-select>
            <vs-input
              v-if="dis_amount == 'Other amount'"
              v-model="disamount"
              class="w-full mt-2 mb-2"
              label="Type amount here"
              type="number"
              name="disamount"
            />

            <vs-input
              v-model="dreason"
              class="w-full mt-2 mb-2"
              label="Type reason here"
              type="text"
              name="dreason"
            />
            <div class="vx-row">
              <div class="vx-col w-full">
                <div class="mt-8 flex flex-wrap items-center justify-end">
                  <vs-button
                    class="button-with-loading vs-con-loading__container"
                    @click.prevent="AddTask()"
                    >Submit</vs-button
                  >
                </div>
              </div>
            </div>
          </div>
        </ValidationProvider>
        <ValidationProvider>
          <div
            class="w-full"
            v-if="payment_action == 'Self Wave Off' || payment_action == 'Company Off'"
          >
            <vs-input
              v-model="dreason"
              class="w-full mt-2 mb-2"
              label="Type reason here*"
              type="text"
              name="dreason"
            />
            <div class="vx-row">
              <div class="vx-col w-full">
                <div class="mt-8 flex flex-wrap items-center justify-end">
                  <vs-button
                    class="button-with-loading vs-con-loading__container"
                    @click.prevent="AddTask()"
                    >Submit</vs-button
                  >
                </div>
              </div>
            </div>
          </div>
        </ValidationProvider>
      </form>
    </ValidationObserver>
  </vs-popup>
</template>
<script>
export default {
  props: {
    AddDiscountDialogActive: {
      required: true,
    },
    addDiscountData: {
      required: true,
    },
  },
  data() {
    return {
      id: "",
      payment_actions: ["Discount", "Self Wave Off", "Company Off"],
      isopen: false,
      isAddDialogActive: false,
      disremovedialog: false,
      payment_action: "",
      total: [5000, 10000, 15000, 20000, 25000, 30000, 35000, 40000],
      dis_amount: "",
      disamount: "",
      dues: "",
      dreason: "",
    };
  },
  watch: {
    AddDiscountDialogActive(val) {
      this.isAddDialogActive = val;
      // if (val) {
      //     // this.fetchEnquiries();
      //     this.fetchBanks();
      //     this.fetchCountries();
      // }
    },
    addDiscountData(obj) {
      (this.form = obj),
        (this.id = obj.enquiry.id),
        (this.dues = obj.enquiry.remaining_fees);
    },
  },
  methods: {
    filterItems: function (items, dues) {
      return items.filter(function (item) {
        return item <= dues;
      });
    },
    // ReloadPage () {
    //     window.location.reload();
    //   },
    AddTask() {
      this.$vs.loading({
        scale: 0.9,
      });
      console.log("here we are");
      axios
        .post(`/api/admin/addiscount`, {
          id: this.id,
          payment_action: this.payment_action,
          dis_amount: this.dis_amount,
          disamount: this.disamount,
          dreason: this.dreason,
          dues: this.dues,
        })
        .then((resp) => {
          console.log("logss", resp.data.status);
          if (resp.data.status === 200) {
            // this.removeSelected()
            this.ToasterSuccess(resp.data.message);
            (this.isAddDialogActive = false), this.clearFields();
            this.$emit("close");
            this.$emit("add_discount");
            this.$vs.loading.close();
          } else {
            this.ToasterFailed(resp.data.message);
            this.$vs.loading.close();
          }
        })
        .catch((err) => {
          this.$vs.loading.close();
          this.ToasterFailed(err.response.data.message);
        });
    },
    requestIncentiveConfirm() {
      this.$root.$emit("request-incentive", this.params.data);
    },
    opendisremovedialog() {
      console.log("-->>", this.params.data);
      // this.disremovedialog = !this.disremovedialog;
      this.$vs.dialog({
        type: "confirm",
        color: "warning",
        title: `Confirm Remove`,
        text: `You are about to remove discount from this entry. This Action is irreversible`,
        accept: this.removediscount,
        acceptText: "Remove",
      });
    },
    removediscount() {
      // this.$vs.loading({
      //     scale: 0.9,
      // });
      // axios
      //     .get(`/api/admin/removedis/${this.params.data.enquiry.id}`)
      //     .then(result => {
      //         // const res = result.json();
      //         console.log("response",result);
      //         if(result.data.status == 200){
      //             this.ToasterSuccess(result.data.message)
      //             // this.$emit('')
      //             this.params.api.redrawRows()
      //         }else{
      //             this.ToasterFailed("Something went wrong")
      //             // this.params.api.updateRowData()
      //         }
      //         this.$vs.loading.close();
      //         this.params.api.redrawRows()
      //     })
      //     .catch((err) => {
      //         this.$vs.loading.close();
      //         this.ToasterFailed(err.response.data.message);
      //     });
    },
    opopenPopup() {
      console.log("data is here", this.params.data);
      this.openPop = !this.openPop;
      this.dues = this.params.data.enquiry.remaining_fees;
    },
    clearFields() {
      this.id = 0;
      this.payment_action = null;
      this.dis_amount = null;
      this.disamount = null;
      this.dreason = null;
      this.dues = 0;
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
