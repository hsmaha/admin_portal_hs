<template>
     <vs-popup title="Add More Discount" :active.sync="moredis" 
     @close="$emit('close')">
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
                                    @click.prevent="AddMoreDiscount()"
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
        AddMoreDiscountDialogActive: {
            required: true,
        },
        addMoreDiscountData: {
            required: true,
        },
    },
    data(){
        return{
        id:'',
        payment_actions:["Discount","Self Wave Off","Company Off"],
        isopen:false,
        moredis:false,
        disremovedialog:false,
        payment_action:'',
        total:[5000, 10000, 15000, 20000, 25000,30000, 35000, 40000],
        dis_amount:'',
        disamount:'',
        dues:'',
        dreason:''
        }
    },
    watch: {
        AddMoreDiscountDialogActive(val) {
            this.moredis = val;
            // if (val) {
            //     // this.fetchEnquiries();
            //     this.fetchBanks();
            //     this.fetchCountries();
            // }
        },
        addMoreDiscountData(obj) {
            this.form=obj,
            this.id = obj.enquiry.id,
            this.dues=obj.enquiry.remaining_fees

        },
    },
methods: {
        filterItems: function(items,dues) {
      return items.filter(function(item) {
        return item <= dues;
      })
      
    },
    AddMoreDiscount(){
        this.$vs.loading({
        scale: 0.9
      })
      axios
        .post(`/api/admin/addmore/${this.id}`,{
            dis_amount:this.dis_amount,
            disamount:this.disamount,
            dreason:this.dreason,
            dues:this.dues
        })
        .then(resp => {
          console.log("logss",resp.data.status);
          if (resp.data.status === 200) {
            this.ToasterSuccess(resp.data.message)
            this.clearFields();
            this.moredis= false;
            this.$emit('close');
            this.$emit("more_discount_added");
            this.$vs.loading.close();
          } else {
            this.ToasterFailed(resp.data.message)
            this.$vs.loading.close()
          }
        })
        .catch(err => {
        console.log("error is there",err);
          this.$vs.loading.close()
          this.ToasterFailed(err.response.data.message)
        })
    },
    clearFields() {
        this.id= 0;
        this.dis_amount = null;
        this.disamount = null;
        this.dreason = null;
        this.dues= 0;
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
}
}
</script>