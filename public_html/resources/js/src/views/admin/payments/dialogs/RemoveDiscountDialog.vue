<template>
    <vs-popup title="Remove"  
     :active.sync="isRemoveDialogActive"
        @close="$emit('close')">
        You are about to remove all discounts, Are you sure you want to remove it?
        <vs-button type="submit" class="bg-warning" style="float: right;margin-top:11px" @click="removeDiscount()">
            Remove
        </vs-button>
    </vs-popup>
</template>
<script>
export default {
props: {
        RemoveDisDialogActive: {
            required: true,
        },
        removeDisData: {
            required: true,
        },
    },
    data(){
        return{
        id:'',
        payment_actions:["Discount","Self Wave Off","Company Off"],
        isopen:false,
        isRemoveDialogActive:false,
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
        RemoveDisDialogActive(val) {
            this.isRemoveDialogActive = val;
            // if (val) {
            //     // this.fetchEnquiries();
            //     this.fetchBanks();
            //     this.fetchCountries();
            // }
        },
        removeDisData(obj) {
            this.form=obj,
            this.id = obj.enquiry.id,
            this.dues=obj.enquiry.remaining_fees

        },
    },
    methods: {
        removeDiscount(){
            this.$vs.loading({
                scale: 0.9,
            });
            axios
                .get(`/api/admin/removedis/${this.id}`)
                .then(result => {
                    // const res = result.json();
                    console.log("response",result);
                    if(result.data.status == 200){
                        this.ToasterSuccess(result.data.message)
                        this.isRemoveDialogActive = false
                        this.$emit('close')
                        this.$emit("discount_removed");
                        // this.openPop= !this.openPop;
                    }else{
                        this.ToasterFailed("Something went wrong")
                        // this.params.api.updateRowData()
                    }
                    this.$vs.loading.close();
                
                })
                .catch((err) => {
                    this.$vs.loading.close();
                    this.ToasterFailed(err.response.data.message);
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
    }
}
</script>