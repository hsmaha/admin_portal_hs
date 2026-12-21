<template>
  <div>
  <div>
    <select
    ref="counselorSelect"
      v-model="counselor_id"
      v-permission="'enquiry_assign_counselor'"
      @input="openConfirm()"
    >
      <option value="" disabled>Select</option>
      <option
        v-for="(counselor, index) in counselors"
        :key="index"
        :selected="counselor.id == counselor_id"
        :value="counselor.id"
      >
      {{ counselor.name }} 
      <span v-if="counselor.is_assigned === 1" style="color:'green !important' ">&#10029;</span>
      <!-- <span class="icon-user-plus">&#x2022;</span> -->
      <!-- <span class="dot" style="color: black;">&#x1F27BE;&#xfe0e;</span> -->
      <!-- <span style="display: inline-block; width: 12px; height: 12px; background-color: green; border-radius: 50%;"
        >&#x1F7E2;</span> -->
    
      </option>
    </select>
    <div
      v-for="(counselor, index) in counselors"
      :key="index"
      v-permission="'counselor_selection_view'"
    >
      <span v-if="counselor.id == params.data.user_id">{{ counselor.name }}</span>
    </div>
    
  </div>
  <vs-popup :title="`Assign Counselor?`" :active.sync="assignPopup" button-close-hidden @close="HideClose()">
      <p v-for="(counselor, index) in counselors" :key="index" :value="counselor.id">
        <span v-if="counselor.id == counselor_id">
          Do you want to assign this lead to {{ counselor.name }}?
        </span>
        <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  id="button-with-loading"
                  @click.prevent="assignCounselor()"
                >Confirm</vs-button>
                <vs-button
                class="mr-4 ml-4"
                  id="button-with-loading"
                  @click.prevent="closeDialog()"
                >Cancel</vs-button>
              </div>
            </div>
          </div>
      </p>
    </vs-popup>
  </div>
</template>

<script>
export default {
  name: "CellRendererSelection",
  components: {},
  data() {
    return {
      // counselors: this.$store.state.activeCounselors,
      counselors: [],
      counselor_id: null,
      assignPopup: false,
    };
  },
  // computed: {
  //   isAssigned() {
  //     return this.counselor.is_assigned === 1;
  //   },
  // },
  mounted() {
    // console.log(this.$store.state.userList);
    
    if (this.params.data.user) {
      this.counselor_id = this.params.data.user.id;
    }
    if (this.params && this.params.data) {
      // const provinceName = this.params.data.province.name.toLowerCase();

      const city = this.params.data.branch_id;
      if (city == 3) {
        this.counselors = this.$store.state.userList.filter(
          (counselor) => counselor.branch_id == city
        ); 
      } else if (city == 1) {
        this.counselors = this.$store.state.userList.filter(
          (counselor) => counselor.branch_id == city
        );
      } else if (city == 2) {
        this.counselors = this.$store.state.userList.filter(
          (counselor) => counselor.branch_id == city
        );
      } else if (city == 4) {
        this.counselors = this.$store.state.userList.filter(
          (counselor) => counselor.branch_id == city
        );
      }else {
        // For "Other" or any other case, return all counselors
        this.counselors = this.$store.state.userList;
      }

      // this.counselors = this.$store.state.userList.filter((counselor) => {
      //   return counselor.city.toLowerCase() === provinceName;
      // });
    }
    // if (this.params.data.user) {
    //   this.counselor_id = this.params.data.user.id;
    // }
  },
 
  methods: {
    updateAsignUser(data) {
      axios 
        .post(`/api/admin/updateAsignCounselor/${this.counselor_id}`,{
          city:data
        })
        .then((response) => {
          console.log("update counselor", response);
          this.$root.$emit("assign-counselor");
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {});
    },
    HideClose (value) {
      if (!value) this.assignPopup = true;
    },
    closeDialog(){
      this.counselor_id = this.params.data.user? this.params.data.user.id : null;
      this.assignPopup=false;
    },
    openConfirm() {
      this.counselor_id = this.$refs.counselorSelect.value;
      this.assignPopup = true;
      console.log('Selected counselor_id:', this.counselor_id);
    },
    assignCounselor() {
      console.log("counselor getting", this.counselor_id);
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(route("admin.enquiry.counselor.assign"), {
          enquiry_id: this.params.data.id,
          counselor_id: this.counselor_id,
        })
        .then((response) => {
          if (response.data.status === true) {
            this.ToasterSuccess(response.data.message);
            this.updateAsignUser(response.data.data);
            // this.clearFields();
          } else {
            this.ToasterFailed(response.data.message);
          }
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {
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
<style scoped>
.small-dot {
  font-size: 10px; /* Adjust the size as needed */
}
.dot {
  height: 15px;
  width: 15px;
  background-color: red;
  border-radius: 50%;
  display: inline-block;
}

span {
  content: "\272D";
}
/* span {
  content: "\27BE";
  color:'&#x27BE';
} */
</style>