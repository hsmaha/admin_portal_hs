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

        <!-- 🔹 Use computed 'visibleCounselors' instead of 'counselors' -->
        <option
          v-for="(counselor, index) in visibleCounselors"
          :key="index"
          :selected="counselor.id == counselor_id"
          :value="counselor.id"
        >
          {{ counselor.name }}
          <span v-if="counselor.is_assigned === 1" style="color: green;">&#10029;</span>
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
  data() {
    return {
      counselors: [],
      counselor_id: null,
      assignPopup: false,
      hiddenCounselorIds: [7], // 🔹 Add counselor IDs to hide (e.g., 7)
    };
  },

  mounted() {
    if (this.params.data.user) {
      this.counselor_id = this.params.data.user.id;
    }

    if (this.params && this.params.data) {
      const city = this.params.data.branch_id;
      if (city != 0) {
        this.counselors = this.$store.state.userList.filter((counselor) => {
          if (typeof counselor.branch_id === "string") {
            const ids = counselor.branch_id.split(",").map((id) => Number(id.trim()));
            return ids.includes(Number(city));
          }
          return Number(counselor.branch_id) === Number(city);
        });
      } else {
        this.counselors = this.$store.state.userList;
      }
    }
  },

  // 🔹 Computed property to hide certain counselors
  computed: {
    visibleCounselors() {
      return this.counselors.filter(c => {
        // Always keep current selection visible (even if hidden)
        if (c.id === this.counselor_id) return true;

        // Hide if counselor is in the hidden list
        return !this.hiddenCounselorIds.includes(c.id);
      });
    },
  },

  methods: {
    updateAsignUser(data) {
      axios
        .post(`/api/admin/updateAsignCounselor/${this.counselor_id}`, {
          city: data
        })
        .then((response) => {
          console.log("update counselor", response);
          this.$root.$emit("assign-counselor");
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        });
    },
    HideClose(value) {
      if (!value) this.assignPopup = true;
    },
    closeDialog() {
      this.counselor_id = this.params.data.user ? this.params.data.user.id : null;
      this.assignPopup = false;
    },
    openConfirm() {
      this.counselor_id = this.$refs.counselorSelect.value;
      this.assignPopup = true;
      console.log("Selected counselor_id:", this.counselor_id);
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
  font-size: 10px;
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
</style>
