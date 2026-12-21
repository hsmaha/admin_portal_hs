<template>
     <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
      
        <template v-if="isAdmin">
                <label class="container" v-if ="this.checked === 'true'">
                <input v-model="checked" class="input" checked type="checkbox" @change="updatetoggle('false')" v-on:update:modelValue="updt">
                    <span :class="this.textcss"><span class="label ">{{ this.label }}</span></span>
                </label>
                <label class="container" v-else-if ="this.checked === 'false'" >
                    <input class="input" type="checkbox" @change="updatetoggle('true')" >
                    <span :class="this.textcss"> <span class="label ">{{ this.label }}</span></span>
                
                </label>
            </template>
            <template v-else>
                    {{ this.label }}
            </template>

            <vs-popup title="Confirm Payment" :active.sync="activePrompt" button-close-hidden @close="closePopup">
            <vs-input v-model="amount" class="w-full" type="number" label-placeholder="Type amount"/>
            
                <div class="mt-8 flex flex-wrap items-center justify-end" >
                <vs-button @click="commPaid()">Confirm </vs-button>
                <a href="javascript:void(0)" class="ml-4 mr-4" @click="Closedialog()">Cancel</a>
                </div>
            </vs-popup>
    </div>
</template>

<script>


export default {
    
    name: "CellRendererComStatus",
     inheritAttrs: false,
     
    data() {
        return {
            checked:false,
            label:"",
            textcss:"",
            isAdmin: false,
            activePrompt:false,
            amount:""
        }
    },
    methods:{
        updatetoggle(value){
            console.log("val",value);
            this.checked=value;
            if(value === 'false'){
                this.label="Unpaid";
                this.textcss="switch text-right"
                this.$vs.loading({
                    scale: 0.9
                })
                axios
                .post(`/api/admin/councelorCommStatus`, {
                    id: this.params.data.id,
                    status: value,
                })
                .then((resp) => {
                    if (resp.data.status == 200) {
                        this.ToasterSuccess(resp.data.message);
                        this.$root.$emit('update-com')
                    } else {
                        this.ToasterFailed("Something went wrong.");
                    }
                    this.$vs.loading.close();
                })
                .catch((err) => {
                    this.$vs.loading.close();
                    this.ToasterFailed(err);
                });
            }else{
                this.label="Paid";
                this.textcss="switch"
                this.activePrompt=true
            }
            
        },
        closePopup (value)  {
            if (!value) this.activePrompt= true
      
        },
        Closedialog(){
            console.log("before",this.checked);
            this.checked="false";
            this.label="Unpaid";
            this.textcss="switch text-right"
            console.log(this.checked);
            // this.$emit(this.checked);
            this.activePrompt = false
        },
        commPaid(){
            if(this.amount != ""){
                console.log(this.amount,this.checked);
                this.$vs.loading({
                    scale: 0.9
                })
                axios
                .post(`/api/admin/councelorCommStatus`, {
                    id: this.params.data.id,
                    status: this.checked,
                    amount:this.amount
                })
                .then((resp) => {
                    if (resp.data.status == 200) {
                        this.$root.$emit('update-com')
                        this.activePrompt = false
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
            }else{
                this.ToasterFailed("Please fill desired amount");
            }
        },
        updt(){
            console.log("chala");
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
    mounted(){
        const role = JSON.parse(localStorage.getItem("roles"))[0];
        if (["Administrator", "SubAdmin"].includes(role)) {
            this.isAdmin = true;
        }
        this.checked=this.params.data.councelor_commission;
        if(this.params.data.councelor_commission === 'false'){
            this.label="Unpaid";
            this.textcss="switch text-right"
        }else{
            this.label="Paid";
            this.textcss="switch"
        }
        console.log( this.checked,this.label,this.params.data.id);
    },
    
};
</script>

<style scoped>
.container {
  cursor: pointer;
  display: flex;
  align-items: center;
}
.label {
    font-size: 11px;
  margin-left: 9px;
  margin-right: 9px;

  color: #1a202c;
  width: -webkit-fill-available;
  /* justify-self: right; */
  /* Show an ellipsis if the text takes more than one line */
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
/* Visually hide the checkbox input */
.input {
  position: absolute;
  width: 1px;
  height: 1px;
  padding: 0;
  margin: -1px;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  white-space: nowrap;
  border-width: 0;
}
.switch {
  --switch-container-width: 75px;
  --switch-size: 25px;
  --light-gray: #e2e8f0;
  --gray: #cbd5e0;
  --dark-gray: #a0aec0;
  --teal: #4fd1c5;
  --dark-teal: #319795;
  /* Vertically center the inner circle */
  display: flex;
  align-items: center;
  position: relative;
  height:30px;
  flex-basis: var(--switch-container-width);
  /* Make the container element rounded */
  border-radius: var(--switch-size);
  background-color: var(--light-gray);
  /* In case the label gets really long, the toggle shouldn't shrink. */
  flex-shrink: 0;
  transition: background-color 0.25s ease-in-out;
}
.switch::before {
  content: "";
  position: absolute;
  /* Move a little bit the inner circle to the right */
  left: 1px;
  height: calc(var(--switch-size) - 4px);
  width: calc(var(--switch-size) - 4px);
  /* Make the inner circle fully rounded */
  border-radius: 9999px;
  background-color: white;
  border: 2px solid var(--light-gray);
  transition: transform 0.375s ease-in-out;
}
.input:checked + .switch {
  background-color: #896fe9;
}
.input:checked + .switch::before {
  border-color:#896fe9;
  /* Move the inner circle to the right */
  transform: translateX(
    calc(var(--switch-container-width) - var(--switch-size))
  );
}
.input:focus + .switch::before {
  border-color: var(--gray);
}
.input:focus:checked + .switch::before {
  border-color:#896fe9;
}
.input:disabled + .switch {
  background-color: var(--gray);
}
.input:disabled + .switch::before {
  background-color: var(--dark-gray);
  border-color: var(--dark-gray);
}
</style>
