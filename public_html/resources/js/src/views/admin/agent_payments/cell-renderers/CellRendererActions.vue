<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <vs-dropdown vs-custom-content vs-trigger-click vs-drop-right class="cursor-pointer">
      <feather-icon
        icon="SettingsIcon"
        svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      />
      <vs-dropdown-menu>
        <ul style="min-width: 15rem">
          <li
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="viewRecord()"
          >
            <feather-icon icon="EyeIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">View Record</span>
          </li>

          <vs-divider class="m-1" />
          <li
            v-permission="'enqueries_delete_action'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmDeleteRecord()"
          >
            <feather-icon icon="Trash2Icon" svg-classes="w-4 h-4" />
            <span class="ml-2">Delete</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
    <vs-popup title="Commission Details" :active.sync="commPrompt">
      <div class="mb-2">
        <label><b>Agent Name</b></label>
        <p class="mt-2">{{ this.params.data.ag_name }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2 mb-2">
        <label><b>Country</b></label>
        <p class="mt-2">{{ this.params.data.country }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>University</b></label>
        <p class="mt-2">{{ this.params.data.institute }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>Student ID</b></label>
        <p class="mt-2">{{ this.params.data.std_id }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>Student Name</b></label>
        <p class="mt-2">{{ this.params.data.student_name }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>Tuition Fees</b></label>
        <p class="mt-2">{{ this.params.data.fee_acc_country }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>Rate</b></label>
        <p class="mt-2">{{ this.params.data.rate }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>Commission Due On Fee</b></label>
        <p class="mt-2">{{ this.params.data.comm_due }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>Commission Due</b></label>
        <p class="mt-2">{{ this.params.data.comm_due_acc_country }}</p>
      </div>
      <hr />

      <div class="mt-4 mb-2">
        <label><b>Note</b></label>
        <p class="mt-2">{{ this.params.data.note }}</p>
      </div>
      <hr />
    </vs-popup>
  </div>
</template>

<script>
export default {
  name: "CellRendererActions",
  components: {},
  data() {
    return {
      commPrompt: false,
      agent_name: null,
      country: null,
      institute: null,
    };
  },
  methods: {
    viewRecord() {
      console.log("view record", this.params.data.id);
      this.commPrompt = true;
    },
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Delete",
        text:
          "You are about to delete enquiry " +
          this.params.data.id +
          ". This Action is irreversible",
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },

    deleteRecord() {
      console.log("delete");
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/deleteCom/${this.params.data.id}`)
        .then((resp) => {
          if (resp.data.status === 200) {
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
