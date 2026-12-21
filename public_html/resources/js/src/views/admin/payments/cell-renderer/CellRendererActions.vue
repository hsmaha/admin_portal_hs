<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <vs-dropdown vs-custom-content vs-trigger-click vs-drop-right class="cursor-pointer">
      <feather-icon
        icon="SettingsIcon"
        svgClasses="h-5 w-5 hover:text-danger cursor-pointer"
      />
      <vs-dropdown-menu>
        <ul style="min-width: 11rem">
          <li
            v-permission="'payment_edit_action'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="editPayment()"
          >
            <feather-icon icon="TargetIcon" svgClasses="w-4 h-4" />
            <span class="ml-2">Edit</span>
          </li>
          <li
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="viewEnquiry()"
          >
            <feather-icon icon="EyeIcon" svgClasses="w-4 h-4" />
            <span class="ml-2">View Enquiry</span>
          </li>
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="generateSlip()"
          >
            <feather-icon icon="PrinterIcon" svgClasses="w-4 h-4" />
            <span class="ml-2">Generate Slip</span>
          </li>
          <li
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="requestIncentiveConfirm()"
          >
            <feather-icon icon="EyeIcon" svgClasses="w-4 h-4" />
            <span class="ml-2">Request Incentive</span>
          </li>
          <li
            v-if="givedis"
            @click="givediscount()"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
          >
            <feather-icon icon="TagIcon" svgClasses="w-4 h-4" />
            <span class="ml-2">Give Discount</span>
          </li>
          <!-- <div v-show="isopen" class="d-flex flex-column px-4 " 
                    v-for="(action, index) in payment_action">
                      <li class="py-2 px-4 cursor-pointer hover:bg-primary hover:text-white" @click="opopenPopup()">{{action}}</li>
                     
                    </div> -->
          <li
            v-permission="'payment_more_discount'"
            v-if="addmore"
            @click="addmoredisc()"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
          >
            <feather-icon icon="TagIcon" svgClasses="w-4 h-4" />
            <span class="ml-2">Add More Discount</span>
          </li>
          <li
            v-permission="'payment_remove_discount'"
            v-if="validated"
            @click="removediscount()"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
          >
            <feather-icon icon="Trash2Icon" svgClasses="w-4 h-4" />
            <span class="ml-2">Remove Discount</span>
          </li>
          <vs-divider class="m-1" />
          <li
            v-permission="'payment_delete_action'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmDeleteRecord()"
          >
            <feather-icon icon="Trash2Icon" svgClasses="w-4 h-4" />
            <span class="ml-2">Delete</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
    <!-- <vs-popup title="Add More Discount" :active.sync="moredis">
            <ValidationObserver ref="form2">
                        <form>
            <ValidationProvider>
                           <div class="w-full" >
                           <vs-select
                                    v-model="dis_amount"
                                    class="w-full select-large mt-2 mb-2"
                                    placeholder="Select How much amount you want to give as a discount"
                                    autocomplete
                                >
                                <vs-select-item
                                    v-for="(dis,index) in filterItems(total,this.dues)"
                                        :key="index"
                                        :value="dis"
                                        :text="dis"
                                        class="w-full"
                                    />
                                <vs-select-item 
                                        value="Other amount"
                                        text="Other amount"
                                        class="w-full"
                                />
                            </vs-select>
                                <vs-input v-if="dis_amount == 'Other amount'" v-model="disamount" class="w-full mt-2 mb-2" label="Type amount here" type="number" name="disamount" />
                                
                                <vs-input v-model="dreason" class="w-full mt-2 mb-2" label="Type reason here" type="text" name="dreason"/>
                                <div class="vx-row">
                        <div class="vx-col w-full">
                            <div
                                class="mt-8 flex flex-wrap items-center justify-end"
                            >
                                <vs-button
                                    class="button-with-loading vs-con-loading__container"
                                    @click.prevent="AddMoreDis()"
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
        <vs-popup title="Add Discount" :active.sync="openPop">
            <ValidationObserver ref="form1">
                        <form>
                            <ValidationProvider
                             v-slot="{ errors }"
                            name="Type"
                            rules="required"
                            vid="Type">
                            <vs-select
                            v-model="payment_action"
                            class="w-full select-large"
                            placeholder="Select Type"
                            autocomplete
                                  >
                         <vs-select-item
                           v-for="(
                               action, index
                           ) in payment_actions"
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
                                    v-for="(dis,index) in filterItems(total,this.dues)"
                                        :key="index"
                                        :value="dis"
                                        :text="dis"
                                        class="w-full"
                                    />
                                <vs-select-item 
                                        value="Other amount"
                                        text="Other amount"
                                        class="w-full"
                                />
                            </vs-select>
                                <vs-input v-if="dis_amount == 'Other amount'" v-model="disamount" class="w-full mt-2 mb-2" label="Type amount here" type="number" name="disamount" />
                                
                                <vs-input v-model="dreason" class="w-full mt-2 mb-2" label="Type reason here" type="text" name="dreason"/>
                                <div class="vx-row">
                        <div class="vx-col w-full">
                            <div
                                class="mt-8 flex flex-wrap items-center justify-end"
                            >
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
                            <div class="w-full" v-if="payment_action == 'Self Wave Off' || payment_action == 'Company Off' ">
                                <vs-input v-model="dreason" class="w-full mt-2 mb-2" label="Type reason here*" type="text" name="dreason" />
                                <div class="vx-row">
                        <div class="vx-col w-full">
                            <div
                                class="mt-8 flex flex-wrap items-center justify-end"
                            >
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
    </vs-popup> -->

    <!-- <vs-popup title="Remove Discount" :active.sync="disremovedialog">
    </vs-popup> -->
  </div>
</template>

<script>
export default {
  name: "CellRendererActions",
  data() {
    return {
      payment_actions: ["Discount", "Self Wave Off", "Company Off"],
      isopen: false,
      openPop: false,
      disremovedialog: false,
      payment_action: "",
      total: [5000, 10000, 15000, 20000, 25000, 30000, 35000, 40000, 50000],
      dis_amount: "",
      disamount: "",
      dues: "",
      dreason: "",
      moredis: false,
    };
  },
  methods: {
    //     filterItems: function(items,dues) {
    //   return items.filter(function(item) {
    //     return item <= dues;
    //   })

    // },
    // openmorediscountdialog(){
    //     this.moredis = !this.moredis;
    //     this.dues=this.params.data.enquiry.remaining_fees;

    // },
    // AddMoreDis(){
    //     this.$vs.loading({
    //     scale: 0.9
    //   })
    //   axios
    //     .post(`/api/admin/addmore/${this.params.data.enquiry.id}`,{
    //         dis_amount:this.dis_amount,
    //         disamount:this.disamount,
    //         dreason:this.dreason,
    //         dues:this.params.data.enquiry.remaining_fees
    //     })
    //     .then(resp => {
    //       console.log("logss",resp.data.status);
    //       if (resp.data.status === 200) {
    //         // this.removeSelected()
    //         this.ToasterSuccess(resp.data.message)
    //         this.activePrompt = false,
    //         this.openPop= !this.openPop;
    //         // this.params.api.refreshCells();
    //         // this.$emit("application-added");
    //         this.$emit("fees_saved");
    //         // this.enquiryPayments();
    //         this.$vs.loading.close();
    //       } else {
    //         this.ToasterFailed(resp.data.message)
    //         this.$vs.loading.close()
    //       }
    //     })
    //     .catch(err => {
    //       this.$vs.loading.close()
    //       this.ToasterFailed(err.response.data.message)
    //     })
    // },
    enquiryPayments() {
      this.$vs.loading({
        scale: 0.9,
      });
      const queryString = this.$helpers.convertObjectToQueryString(this.$route.query);
      axios
        .get(`/api/admin/payments?${queryString}`)
        .then((response) => {
          this.payments = response.data;
          this.calculateTotal(response.data);
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
        });
    },
    // ReloadPage () {
    //     window.location.reload();
    //   },
    // AddTask(){
    //     this.$vs.loading({
    //     scale: 0.9
    //   })
    //   axios
    //     .post(`/api/admin/addiscount`,{
    //     id: this.params.data.enquiry.id,
    //     payment_action:this.payment_action,
    //     dis_amount:this.dis_amount,
    //     disamount:this.disamount,
    //     dreason:this.dreason,
    //     dues:this.params.data.enquiry.remaining_fees
    //     })
    //     .then(resp => {
    //       console.log("logss",resp.data.status);
    //       if (resp.data.status === 200) {
    //         // this.removeSelected()
    //         this.ToasterSuccess(resp.data.message)
    //         this.activePrompt = false,
    //         this.openPop= !this.openPop;
    //         this.params.api.refreshCells();
    //         // this.$emit("application-added");
    //         this.$emit("dues_updated");
    //         this.enquiryPayments();
    //         this.$vs.loading.close();
    //       } else {
    //         this.ToasterFailed(resp.data.message)
    //         this.$vs.loading.close()
    //       }
    //     })
    //     .catch(err => {
    //       this.$vs.loading.close()
    //       this.ToasterFailed(err.response.data.message)
    //     })
    // },
    requestIncentiveConfirm() {
      this.$root.$emit("request-incentive", this.params.data);
      this.$root.$emit("incentive-claimed");
      this.$root.$emit("application-added");
    },
    // opendisremovedialog(){
    //     console.log("-->>",this.params.data);
    //     // this.disremovedialog = !this.disremovedialog;
    //     this.$vs.dialog({
    //         type: "confirm",
    //         color: "warning",
    //         title: `Confirm Remove`,
    //         text: `You are about to remove discount from this entry. This Action is irreversible`,
    //         accept: this.removediscountt,
    //         acceptText: "Remove",
    //     });
    // },
    // removediscountt(){
    //     this.$vs.loading({
    //         scale: 0.9,
    //     });
    //     axios
    //         .get(`/api/admin/removedis/${this.params.data.enquiry.id}`)
    //         .then(result => {
    //             // const res = result.json();
    //             console.log("response",result);
    //             if(result.data.status == 200){
    //                 this.ToasterSuccess(result.data.message)
    //                 this.params.api.updateRowData()
    //                 this.$forceUpdate();
    //                 // this.activePrompt = false,
    //                 // this.openPop= !this.openPop;
    //             }else{
    //                 this.ToasterFailed("Something went wrong")
    //                 // this.params.api.updateRowData()
    //             }
    //             this.$vs.loading.close();

    //         })
    //         .catch((err) => {
    //             this.$vs.loading.close();
    //             this.ToasterFailed(err.response.data.message);
    //         });
    // },
    //     opopenPopup(){
    //        console.log("data is here",this.params.data);
    //     this.openPop= !this.openPop;
    //     this.dues=this.params.data.enquiry.remaining_fees
    //    },
    removediscount() {
      this.$root.$emit("remove-discount", this.params.data);
    },
    givediscount() {
      this.$root.$emit("give-discount", this.params.data);
    },
    editPayment() {
      this.$root.$emit("edit-payment", this.params.data);
    },
    addmoredisc() {
      this.$root.$emit("add-more-discount", this.params.data);
    },
    generateSlip() {
      this.$router.push({
        name: "admin-enquiry-slip",
        params: {
          id: this.params.data.enquiry.id,
        },
      });
    },
    viewEnquiry() {
      let routeData = this.$router.resolve({
        name: "admin-view-enquiry",
        params: {
          id: this.params.data.enquiry.id,
        },
        query: {
          leftPath: "applications/" + this.params.data.enquiry.id,
          leftDisk: "public",
        },
      });
      window.open(routeData.href, "_blank");
    },
    editRecord() {
      this.$router
        .push("/admin/events/edit/" + this.params.data.enquiry.id)
        .catch(() => {});
    },
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: `Confirm Delete`,
        text: `You are about to delete payment entry. This Action is irreversible`,
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },
    deleteRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .delete(route("admin.payments.destroy", [this.params.data.id]))
        .then((resp) => {
          if (resp.data.status === true) {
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
      var selectedData = this.params.api.getSelectedRows();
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
  computed: {
    validated() {
      return (
        this.params.data.enquiry.waveoff != null ||
        this.params.data.enquiry.discount != null
      );
    },
    addmore() {
      return (
        this.params.data.enquiry.discount != null &&
        this.params.data.enquiry.remaining_fees > 0
      );
    },
    givedis() {
      return (
        this.params.data.enquiry.remaining_fees > 0 &&
        this.params.data.enquiry.discount == null &&
        this.params.data.enquiry.waveoff == null
      );
    },
  },
};
</script>
