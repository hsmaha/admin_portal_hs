<template>
  <div>
    <vs-button @click="slipPrompt = true">Add New</vs-button>
    <vs-popup
      title="Add New Legal And Professional Expense"
      :active.sync="slipPrompt"
      @close="close()"
    >
      <ValidationObserver ref="form">
        <form>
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
                  <vs-button
                    id="button-with-loading"
                    class="mt-2"
                    @click="AddLeaglAndProf"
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
      expenseDesc: "",
      expenseAmount: "",
      province_id: "",
    };
  },

  methods: {
    AddLeaglAndProf() {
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
          .post(`/api/admin/AddHeadExp`, {
            heads: "Legal And Professional Expense",
            expenseAmount: this.expenseAmount,
            province_id: this.province_id,
            expenseDesc: this.expenseDesc,
          })
          .then((response) => {
            console.log("add", response);
            if (response.data.status == 200) {
              this.$vs.loading.close();
              this.$emit("legal-prof");
              this.expenseDesc = "";
              this.expenseAmount = "";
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
